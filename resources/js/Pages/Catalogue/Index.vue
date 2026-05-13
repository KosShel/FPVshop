<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    products: Array,
    categories: Array,
    filters: Object,
});

const selectedCategories = ref(props.filters.categories || []);

watch(selectedCategories, (value) => {
    router.get(route('catalogue'), {
        categories: value.join(','),
    }, {
        preserveState: true,
        replace: true,
    });
});

const addToCart = (productId) => {
    router.post(route('cart.add'), {
        product_id: productId,
        quantity: 1,
    }, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Catalogue" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catalogue</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="$page.props.flash.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
                    {{ $page.props.flash.success }}
                </div>

                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Sidebar -->
                    <div class="w-full md:w-1/4">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="font-bold text-lg mb-4">Categories</h3>
                            <div class="space-y-2">
                                <div v-for="category in categories" :key="category.id" class="flex items-center">
                                    <input
                                        type="checkbox"
                                        :id="`category-${category.id}`"
                                        :value="category.slug"
                                        v-model="selectedCategories"
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    />
                                    <label :for="`category-${category.id}`" class="ml-2 text-sm text-gray-600 cursor-pointer">
                                        {{ category.name }}
                                    </label>
                                </div>
                            </div>
                            
                            <div v-if="selectedCategories.length > 0" class="mt-6">
                                <button 
                                    @click="selectedCategories = []"
                                    class="text-sm text-indigo-600 hover:text-indigo-900"
                                >
                                    Clear Filters
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Product Grid -->
                    <div class="w-full md:w-3/4">
                        <div v-if="products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div v-for="product in products" :key="product.id" class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                                <img :src="product.image_url" :alt="product.name" class="w-full h-48 object-cover" />
                                <div class="p-6 flex-grow flex flex-col">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-bold text-lg">{{ product.name }}</h4>
                                        <span class="text-indigo-600 font-semibold">{{ product.price_for_display }}</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ product.description }}</p>
                                    
                                    <div class="mt-auto space-y-4">
                                        <div class="flex flex-wrap gap-1">
                                            <span v-for="cat in product.categories" :key="cat.id" class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded">
                                                {{ cat.name }}
                                            </span>
                                        </div>
                                        
                                        <PrimaryButton @click="addToCart(product.id)" class="w-full justify-center">
                                            Add to Cart
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-12 text-center text-gray-500">
                            No products found for the selected filters.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
