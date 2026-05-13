<?php

use App\Actions\Cart\SyncGuestCartAction;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;

test('guest can add product to cart', function () {
    $product = Product::factory()->create();

    $response = $this->post(route('cart.add'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('carts', [
        'user_id' => null,
    ]);
    $this->assertDatabaseHas('cart_items', [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
});

test('authenticated user can add product to cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.add'), [
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('carts', [
        'user_id' => $user->id,
    ]);
    $this->assertDatabaseHas('cart_items', [
        'product_id' => $product->id,
        'quantity' => 1,
    ]);
});

test('user can remove product from cart', function () {
    $product = Product::factory()->create();
    $cart = Cart::create(['session_id' => 'test-session']);
    $item = $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response = $this->delete(route('cart.remove', $item->id));

    $response->assertRedirect();
    $this->assertDatabaseMissing('cart_items', [
        'id' => $item->id,
    ]);
});

test('cart page can be rendered', function () {
    $response = $this->get(route('cart.show'));

    $response->assertStatus(200);
});

test('guest cart is synced to user cart upon login', function () {
    $product = Product::factory()->create();
    $sessionId = 'test-session';

    // Create guest cart
    $cart = Cart::create(['session_id' => $sessionId]);
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $user = User::factory()->create();

    // We simulate the login action call directly to test the sync logic
    SyncGuestCartAction::run($user, $sessionId);

    $this->assertDatabaseHas('carts', [
        'user_id' => $user->id,
    ]);
    $this->assertDatabaseHas('cart_items', [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
});
