<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function uploadProof(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->canUploadProof();
    }

    public function addNote(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function confirmReceived(User $user, Order $order): bool
    {
        return $order->user_id === $user->id
            && $order->status === Order::STATUS_READY_OR_DELIVERING;
    }

    public function viewProof(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }
}
