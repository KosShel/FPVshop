<?php

declare(strict_types=1);

namespace App\Actions\Cart;

use App\Models\Cart;
use App\Models\User;
use Lorisleiva\Actions\Concerns\AsAction;

class SyncGuestCartAction
{
    use AsAction;

    public function handle(User $user, string $sessionId): void
    {
        $guestCart = Cart::query()->where('session_id', $sessionId)->whereNull('user_id')->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::query()->where('user_id', $user->id)->first();

        if ($userCart) {
            // Merge items
            foreach ($guestCart->items as $item) {
                $existingItem = $userCart->items()->where('product_id', $item->product_id)->first();
                if ($existingItem) {
                    $existingItem->increment('quantity', $item->quantity);
                    $item->delete();
                } else {
                    $item->update(['cart_id' => $userCart->id]);
                }
            }
            $guestCart->delete();
        } else {
            // Reassign cart
            $guestCart->update(['user_id' => $user->id]);
        }
    }
}
