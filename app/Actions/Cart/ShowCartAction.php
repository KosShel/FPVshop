<?php

declare(strict_types=1);

namespace App\Actions\Cart;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowCartAction
{
    use AsAction;

    public function handle(): ?Cart
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        $query = Cart::query()->with(['items' => function ($query) {
            $query->orderBy('created_at', 'asc');
        }, 'items.product']);

        if ($userId) {
            return $query->where('user_id', $userId)->first();
        }

        return $query->where('session_id', $sessionId)->first();
    }

    public function asController(): Response
    {
        $cart = $this->handle();

        return Inertia::render('Cart/Show', [
            'cart' => $cart,
        ]);
    }
}
