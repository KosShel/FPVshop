<?php

declare(strict_types=1);

namespace App\Actions\Cart;

use App\Models\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;

class ClearCartAction
{
    use AsAction;

    public function handle(): void
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        $cart = Cart::query()
            ->when($userId, fn ($query) => $query->where('user_id', $userId), fn ($query) => $query->where('session_id', $sessionId))
            ->first();

        if ($cart) {
            $cart->items()->delete();
        }
    }

    public function asController(): RedirectResponse
    {
        $this->handle();

        return back()->with('success', 'Cart cleared!');
    }
}
