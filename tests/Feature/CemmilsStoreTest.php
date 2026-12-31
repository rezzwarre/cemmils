<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\CemmilsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CemmilsStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CemmilsSeeder::class);
    }

    public function test_landing_page_displays_catalog_and_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Cemmils');
        $response->assertSee('Keripik Pisang Lumer Cemmils');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_hidden_products_are_not_shown_on_catalog_or_detail(): void
    {
        $product = Product::first();
        $product->update(['is_active' => false]);

        $this->get('/')->assertDontSee($product->name);
        $this->get(route('products.show', $product->slug))->assertStatus(404);
    }

    public function test_registration_forces_customer_role_and_supports_phone_login(): void
    {
        $response = $this->post('/daftar', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081299998888',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'role' => 'admin', // Attempted privilege escalation
        ]);

        $response->assertRedirect(route('home'));

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);

        $this->post('/keluar');

        $loginResponse = $this->post('/masuk', [
            'identifier' => '081299998888',
            'password' => 'SecretPass123!',
        ]);

        $loginResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);
    }

    public function test_customer_cannot_view_other_customers_order_or_payment_proof(): void
    {
        Storage::fake('local');

        $customerA = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $customerB = User::factory()->create([
            'phone' => '081277776666',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $variant = ProductVariant::firstOrFail();

        $this->actingAs($customerA)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($customerA)->post(route('checkout.store'), [
            'recipient_name' => 'Customer A',
            'recipient_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'payment_method' => 'transfer',
        ]);

        $order = Order::firstOrFail();

        $this->actingAs($customerA)->post(route('orders.upload-proof', $order), [
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $payment = Payment::firstOrFail();

        // Customer B is strictly forbidden
        $this->actingAs($customerB)->get(route('orders.show', $order))->assertStatus(403);
        $this->actingAs($customerB)->get(route('orders.proof.show', [$order, $payment]))->assertStatus(403);

        // Customer A & Admin can view proof
        $this->actingAs($customerA)->get(route('orders.proof.show', [$order, $payment]))->assertStatus(200);

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $this->actingAs($admin)->get(route('orders.proof.show', [$order, $payment]))->assertStatus(200);
    }

    public function test_full_transfer_order_lifecycle_including_rejection_and_reupload(): void
    {
        Storage::fake('local');

        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $variant = ProductVariant::firstOrFail();
        $initialStock = $variant->stock;

        $this->actingAs($customer)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'recipient_name' => 'Nadia Putri',
            'recipient_phone' => '081234567890',
            'delivery_method' => 'delivery',
            'payment_method' => 'transfer',
            'shipping_address' => 'Jl. Mawar No. 5',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(Order::STATUS_AWAITING_PAYMENT, $order->status);
        $this->assertSame(8000, $order->shipping_fee);
        $this->assertSame($initialStock - 2, $variant->fresh()->stock);

        // Upload proof
        $this->actingAs($customer)->post(route('orders.upload-proof', $order), [
            'proof' => UploadedFile::fake()->create('transfer.pdf', 200, 'application/pdf'),
        ]);
        $this->assertSame(Order::STATUS_AWAITING_CONFIRMATION, $order->fresh()->status);

        // Admin rejects proof
        $this->actingAs($admin)->post(route('admin.orders.reject-payment', $order), [
            'rejection_reason' => 'Foto buram, mohon unggah ulang.',
        ]);
        $this->assertSame(Order::STATUS_PROOF_REJECTED, $order->fresh()->status);

        // Customer re-uploads proof
        $this->actingAs($customer)->post(route('orders.upload-proof', $order), [
            'proof' => UploadedFile::fake()->image('transfer-jelas.png'),
        ]);
        $this->assertSame(Order::STATUS_AWAITING_CONFIRMATION, $order->fresh()->status);

        // Admin approves proof -> Diproses
        $this->actingAs($admin)->post(route('admin.orders.approve-payment', $order));
        $this->assertSame(Order::STATUS_PROCESSING, $order->fresh()->status);

        // Admin marks delivering
        $this->actingAs($admin)->post(route('admin.orders.ready', $order));
        $this->assertSame(Order::STATUS_READY_OR_DELIVERING, $order->fresh()->status);

        // Customer confirms received -> Selesai
        $this->actingAs($customer)->post(route('orders.confirm-received', $order));
        $this->assertSame(Order::STATUS_COMPLETED, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->completed_at);
    }

    public function test_expired_unpaid_transfer_order_cancels_and_restores_stock(): void
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $variant = ProductVariant::firstOrFail();
        $initialStock = $variant->stock;

        $this->actingAs($customer)->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 3,
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'recipient_name' => 'Nadia Putri',
            'recipient_phone' => '081234567890',
            'delivery_method' => 'pickup',
            'payment_method' => 'transfer',
        ]);

        $order = Order::firstOrFail();
        $this->assertSame($initialStock - 3, $variant->fresh()->stock);

        $order->update(['payment_deadline' => now()->subMinute()]);

        $this->actingAs($customer)->get(route('orders.show', $order))->assertStatus(200);

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame($initialStock, $variant->fresh()->stock);
    }

    public function test_admin_can_manage_categories_and_non_admin_is_forbidden(): void
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        // Non-admin blocked
        $this->actingAs($customer)->get(route('admin.categories.index'))->assertStatus(403);
        $this->actingAs($customer)->post(route('admin.categories.store'), ['name' => 'Hack'])->assertStatus(403);

        // Admin creates category
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Makaroni Bantet',
            'description' => 'Makaroni pedas renyah.',
            'sort_order' => 5,
        ])->assertRedirect();

        $created = Category::where('name', 'Makaroni Bantet')->firstOrFail();
        $this->assertSame('makaroni-bantet', $created->slug);

        // Admin updates category
        $this->actingAs($admin)->put(route('admin.categories.update', $created), [
            'name' => 'Makaroni Spiral',
            'description' => 'Varian spiral.',
            'sort_order' => 6,
        ])->assertRedirect();

        $this->assertSame('Makaroni Spiral', $created->fresh()->name);
        $this->assertSame('makaroni-spiral', $created->fresh()->slug);

        // Admin deletes empty category
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $created))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $created->id]);

        // Admin cannot delete category that still has products
        $usedCategory = Category::has('products')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $usedCategory))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);
    }
}
