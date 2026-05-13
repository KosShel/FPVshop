<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps({
    featuredProducts: Array,
});
</script>

<template>
    <Head title="Welcome to FPVshop" />

    <AuthenticatedLayout>
        <!-- Hero Section -->
        <div class="relative bg-gray-900 text-white py-24">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h1 class="text-5xl font-extrabold mb-6">Fly the Future.</h1>
                <p class="text-xl mb-10 text-gray-300">Discover top-tier FPV drones, precision parts, and accessories for every pilot.</p>
                <Link :href="route('catalogue')">
                    <PrimaryButton class="px-8 py-3 text-lg">Shop Catalogue</PrimaryButton>
                </Link>
            </div>
        </div>

        <!-- Featured Products -->
        <div class="py-16 max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-10 text-center">Featured Gear</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div v-for="product in featuredProducts" :key="product.id" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                    <img :src="product.image_url" :alt="product.name" class="w-full h-48 object-cover rounded-md mb-4" />
                    <h3 class="font-bold text-xl mb-2">{{ product.name }}</h3>
                    <p class="text-gray-600 mb-4">{{ product.price / 100 }} $</p>
                    <Link :href="route('catalogue')">
                        <PrimaryButton>View Details</PrimaryButton>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
