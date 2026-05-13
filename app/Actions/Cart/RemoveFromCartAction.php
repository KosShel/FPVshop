<?php

declare(strict_types=1);

namespace App\Actions\Cart;

use App\Models\CartItem;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class RemoveFromCartAction
{
    use AsAction;

    public function handle(int $cartItemId): void
    {
        CartItem::query()->where('id', $cartItemId)->delete();
    }

    public function asController(int $cartItemId): RedirectResponse
    {
        $this->handle($cartItemId);

        return back()->with('success', 'Product removed from cart!');
    }
}
