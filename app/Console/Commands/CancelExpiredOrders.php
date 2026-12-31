<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'orders:cancel-expired';

    protected $description = 'Cancel unpaid transfer orders past their 24-hour payment deadline and restore stock.';

    public function handle(): int
    {
        $expiredOrders = Order::where('status', Order::STATUS_AWAITING_PAYMENT)
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->with('items')
            ->get();

        $count = 0;
        foreach ($expiredOrders as $order) {
            if ($order->cancelIfExpired()) {
                $count++;
            }
        }

        $this->info("Cancelled {$count} expired order(s).");

        return self::SUCCESS;
    }
}
