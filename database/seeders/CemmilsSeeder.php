<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CemmilsSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account (cannot be registered via public form)
        User::updateOrCreate(
            ['email' => 'admin@cemmils.id'],
            [
                'name' => 'Admin Cemmils',
                'phone' => '081100000001',
                'password' => Hash::make('CemmilsAdmin2027!'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // Demo customer account
        User::updateOrCreate(
            ['email' => 'pelanggan@cemmils.id'],
            [
                'name' => 'Nadia Putri',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ]
        );

        // Store settings
        $settings = [
            'shipping_fee' => '8000',
            'whatsapp_number' => '6281234567890',
            'whatsapp_hours' => 'Setiap hari, 08.00 - 21.00 WIB',
            'store_address' => 'Jl. Kampus Merdeka No. 12, Sukmajaya (Dekat Gerbang Utama)',
            'bank_accounts' => "BCA 1234567890 a.n. Cemmils Snack\nBRI 0987654321 a.n. Cemmils Snack\nDANA / GoPay 081234567890 a.n. Cemmils",
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $catalog = [
            [
                'category' => [
                    'name' => 'Keripik Pisang',
                    'slug' => 'keripik-pisang',
                    'description' => 'Keripik pisang kepok pilihan dengan balutan bumbu lumer kekinian.',
                    'sort_order' => 1,
                ],
                'product' => [
                    'name' => 'Keripik Pisang Lumer Cemmils',
                    'slug' => 'keripik-pisang-lumer-cemmils',
                    'description' => 'Irisan pisang kepok tipis super renyah yang dibalut cokelat, matcha, dan keju manis premium. Cocok buat teman nugas atau nongkrong.',
                    'image_path' => 'images/keripik-pisang.svg',
                    'is_featured' => true,
                ],
                'variants' => [
                    ['flavor' => 'Cokelat Lumer', 'size_label' => '100g', 'price' => 15000, 'stock' => 45],
                    ['flavor' => 'Cokelat Lumer', 'size_label' => '250g', 'price' => 32000, 'stock' => 25],
                    ['flavor' => 'Matcha Creamy', 'size_label' => '100g', 'price' => 16000, 'stock' => 30],
                    ['flavor' => 'Keju Manis', 'size_label' => '100g', 'price' => 15000, 'stock' => 35],
                ],
            ],
            [
                'category' => [
                    'name' => 'Keripik Ubi',
                    'slug' => 'keripik-ubi',
                    'description' => 'Keripik ubi ungu dan ubi madu renyah tanpa pengawet.',
                    'sort_order' => 2,
                ],
                'product' => [
                    'name' => 'Keripik Ubi Ungu & Madu Crispy',
                    'slug' => 'keripik-ubi-ungu-madu-crispy',
                    'description' => 'Dibuat dari ubi ungu dan ubi madu segar, digoreng dengan suhu terjaga sehingga renyah tahan lama dan tidak berminyak.',
                    'image_path' => 'images/keripik-ubi.svg',
                    'is_featured' => true,
                ],
                'variants' => [
                    ['flavor' => 'Ungu Original', 'size_label' => '100g', 'price' => 13000, 'stock' => 40],
                    ['flavor' => 'Balado Pedas', 'size_label' => '100g', 'price' => 14000, 'stock' => 30],
                    ['flavor' => 'Caramel Madu', 'size_label' => '250g', 'price' => 29000, 'stock' => 20],
                ],
            ],
            [
                'category' => [
                    'name' => 'Keripik Tempe',
                    'slug' => 'keripik-tempe',
                    'description' => 'Keripik tempe tipis gurih dengan aroma daun jeruk segar.',
                    'sort_order' => 3,
                ],
                'product' => [
                    'name' => 'Keripik Tempe Daun Jeruk',
                    'slug' => 'keripik-tempe-daun-jeruk',
                    'description' => 'Tempe kedelai pilihan diiris super tipis dan dibumbui rempah nusantara serta irisan daun jeruk wangi.',
                    'image_path' => 'images/keripik-tempe.svg',
                    'is_featured' => true,
                ],
                'variants' => [
                    ['flavor' => 'Daun Jeruk Gurih', 'size_label' => '100g', 'price' => 12000, 'stock' => 50],
                    ['flavor' => 'Pedas Rawit', 'size_label' => '100g', 'price' => 13000, 'stock' => 40],
                    ['flavor' => 'Original Renyah', 'size_label' => '200g', 'price' => 22000, 'stock' => 28],
                ],
            ],
            [
                'category' => [
                    'name' => 'Basreng',
                    'slug' => 'basreng',
                    'description' => 'Bakso goreng renyah kriuk dengan bumbu cabai daun jeruk.',
                    'sort_order' => 4,
                ],
                'product' => [
                    'name' => 'Basreng Kriuk Daun Jeruk',
                    'slug' => 'basreng-kriuk-daun-jeruk',
                    'description' => 'Basreng ikan tenggiri renyah (tidak keras) dengan taburan bumbu cabai kering dan daun jeruk yang bikin susah berhenti ngunyah.',
                    'image_path' => 'images/basreng.svg',
                    'is_featured' => true,
                ],
                'variants' => [
                    ['flavor' => 'Pedas Daun Jeruk', 'size_label' => '100g', 'price' => 14000, 'stock' => 60],
                    ['flavor' => 'Extra Pedas', 'size_label' => '100g', 'price' => 15000, 'stock' => 45],
                    ['flavor' => 'Original Gurih', 'size_label' => '250g', 'price' => 30000, 'stock' => 22],
                ],
            ],
        ];

        foreach ($catalog as $entry) {
            $category = Category::updateOrCreate(
                ['slug' => $entry['category']['slug']],
                $entry['category']
            );

            $product = Product::updateOrCreate(
                ['slug' => $entry['product']['slug']],
                array_merge($entry['product'], [
                    'category_id' => $category->id,
                    'is_active' => true,
                ])
            );

            foreach ($entry['variants'] as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'flavor' => $variant['flavor'],
                        'size_label' => $variant['size_label'],
                    ],
                    [
                        'price' => $variant['price'],
                        'stock' => $variant['stock'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
