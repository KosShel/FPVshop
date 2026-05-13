<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    cart: Object,
});

const items = computed(() => props.cart?.items || []);

const total = computed(() => {
    return items.value.reduce((acc, item) => {
        return acc + (item.product.price * item.quantity);
    }, 0);
});

const formatPrice = (price) => {
    return '$' + (price / 100).toFixed(2);
};

const removeFromCart = (itemId) => {
    if (confirm('Are you sure you want to remove this item?')) {
        router.delete(route('cart.remove', itemId), {
            preserveScroll: true,
        });
    }
};

const updateQuantity = (itemId, quantity) => {
    if (quantity < 1) return;
    router.patch(route('cart.update', itemId), {
        quantity: quantity
    }, {
        preserveScroll: true,
        preserveState: true,
    });
};

const clearCart = () => {
    if (confirm('Are you sure you want to clear your cart?')) {
        router.delete(route('cart.clear'), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Your Cart" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Your Cart</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="$page.props.flash.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
                    {{ $page.props.flash.success }}
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div v-if="items.length > 0">
                        <div class="flow-root">
                            <ul role="list" class="-my-6 divide-y divide-gray-200">
                                <li v-for="item in items" :key="item.id" class="flex py-6">
                                    <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                        <img :src="item.product.image_url" :alt="item.product.name" class="h-full w-full object-cover object-center" />
                                    </div>

                                    <div class="ml-4 flex flex-1 flex-col">
                                        <div>
                                            <div class="flex justify-between text-base font-medium text-gray-900">
                                                <h3>{{ item.product.name }}</h3>
                                                <p class="ml-4">{{ formatPrice(item.product.price * item.quantity) }}</p>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500 line-clamp-1">{{ item.product.description }}</p>
                                        </div>
                                        <div class="flex flex-1 items-end justify-between text-sm">
                                            <div class="flex items-center gap-3">
                                                <button 
                                                    @click="updateQuantity(item.id, item.quantity - 1)"
                                                    :disabled="item.quantity <= 1"
                                                    class="p-1 rounded-md border border-gray-300 hover:bg-gray-50 disabled:opacity-30 transition-colors"
                                                    aria-label="Decrease quantity"
                                                >
                                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <span class="font-medium text-gray-700 min-w-[1rem] text-center">{{ item.quantity }}</span>
                                                <button 
                                                    @click="updateQuantity(item.id, item.quantity + 1)"
                                                    class="p-1 rounded-md border border-gray-300 hover:bg-gray-50 transition-colors"
                                                    aria-label="Increase quantity"
                                                >
                                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex">
                                                <button 
                                                    @click="removeFromCart(item.id)"
                                                    type="button" 
                                                    class="font-medium text-indigo-600 hover:text-indigo-500"
                                                >
                                                    Remove
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="border-t border-gray-200 mt-10 pt-6">
                            <div class="flex justify-between text-base font-medium text-gray-900">
                                <p>Subtotal</p>
                                <p>{{ formatPrice(total) }}</p>
                            </div>
                            <p class="mt-0.5 text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
                            <div class="mt-6 flex justify-between gap-4">
                                <button 
                                    @click="clearCart"
                                    type="button"
                                    class="text-red-600 hover:text-red-500 font-medium text-sm"
                                >
                                    Clear Cart
                                </button>
                                <div class="flex gap-4">
                                    <Link :href="route('catalogue')">
                                        <SecondaryButton>Continue Shopping</SecondaryButton>
                                    </Link>
                                    <Link :href="route('checkout')">
                                        <PrimaryButton>Checkout</PrimaryButton>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div v-else class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Your cart is empty</h3>
                        <p class="mt-1 text-sm text-gray-500">Start adding some high-performance drone parts!</p>
                        <div class="mt-6">
                            <Link :href="route('catalogue')">
                                <PrimaryButton>Go to Catalogue</PrimaryButton>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
