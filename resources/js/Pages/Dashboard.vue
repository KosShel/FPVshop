<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    user: Object,
    recentOrders: Array,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- User Status -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-2">Account Overview</h3>
                    <p>Welcome back, <strong>{{ user.name }}</strong>!</p>
                    <p class="text-gray-600">Member since: {{ user.created_at }}</p>
                    <div class="mt-4 flex gap-4">
                        <Link :href="route('profile.edit')" class="text-indigo-600 hover:text-indigo-900 underline">Edit Profile</Link>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Recent Orders</h3>
                    <div v-if="recentOrders.length > 0">
                        <ul class="divide-y divide-gray-200">
                            <li v-for="order in recentOrders" :key="order.id" class="py-3 flex justify-between">
                                <span>Order #{{ order.id }} - {{ order.status }}</span>
                                <span>{{ order.total_price / 100 }} $</span>
                            </li>
                        </ul>
                    </div>
                    <div v-else>
                        <p class="text-gray-500">No recent orders.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
