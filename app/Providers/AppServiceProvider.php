<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Setting;
use App\Policies\OrderPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Order::class, OrderPolicy::class);

        View::composer('*', function ($view) {
            $cart = session('cart', []);
            $cartCount = array_sum(array_map('intval', $cart));

            $waNumber = '6281234567890';
            try {
                if (Schema::hasTable('settings')) {
                    $waNumber = Setting::getValue('whatsapp_number', '6281234567890') ?? '6281234567890';
                }
            } catch (\Throwable) {
                // Ignore during early boot/migrations
            }

            $view->with([
                'globalCartCount' => $cartCount,
                'globalWaNumber' => preg_replace('/[^0-9]/', '', $waNumber),
            ]);
        });
    }
}
