<?php

declare(strict_types=1);

namespace App\Actions\Cart;

use App\Http\Requests\Cart\AddToCartRequest;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Lorisleiva\Actions\Concerns\AsAction;

class AddToCartAction
{
    use AsAction;

    public function handle(int $productId, int $quantity = 1): CartItem
    {
        $cart = $this->getOrCreateCart();

        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            $cartItem = $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        return $cartItem;
    }

    private function getOrCreateCart(): Cart
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        if ($userId) {
            return Cart::firstOrCreate(['user_id' => $userId], ['session_id' => $sessionId]);
        }

        return Cart::firstOrCreate(['session_id' => $sessionId], ['user_id' => null]);
    }

    public function asController(AddToCartRequest $request): RedirectResponse
    {
        $this->handle(
            (int) $request->validated('product_id'),
            (int) $request->validated('quantity')
        );

        return back()->with('success', 'Product added to cart!');
    }
}
