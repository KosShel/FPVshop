<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function show(Request $request): Response
    {
        return Inertia::render('Checkout/Index', [
            'addresses' => $request->user()->deliveryAddresses ?? [],
        ]);
    }
}
