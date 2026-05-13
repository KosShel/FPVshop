<?php

declare(strict_types=1);

namespace App\Actions\Cart;

use App\Http\Requests\Cart\UpdateCartQuantityRequest;
use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCartItemQuantityAction
{
    use AsAction;

    public function handle(int $cartItemId, int $quantity): void
    {
        CartItem::query()
            ->where('id', $cartItemId)
            ->update(['quantity' => $quantity]);
    }

    public function asController(UpdateCartQuantityRequest $request, int $cartItemId): RedirectResponse
    {
        $this->handle($cartItemId, (int) $request->validated('quantity'));

        return back()->with('success', 'Cart updated!');
    }
}
