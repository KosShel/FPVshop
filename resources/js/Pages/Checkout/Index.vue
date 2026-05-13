<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { Head, useForm } from '@inertiajs/vue3';
import AddAddressForm from './Partials/AddAddressForm.vue';

const showCvv = ref(false);

const props = defineProps({
    addresses: Array,
});

const form = useForm({
    address_id: (props.addresses || []).find(a => a.is_default)?.id || '',
    delivery_type: 'standard',
    payment_method: 'credit_card',
    card_number: '',
    card_expiry: '',
    card_cvv: '',
});

const submit = () => {
    form.post(route('checkout.store'));
};
</script>

<template>
    <Head title="Checkout" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Checkout</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4">Delivery Address</h3>
                    <div class="space-y-4 mb-6">
                        <label v-for="address in addresses" :key="address.id" class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" v-model="form.address_id" :value="address.id" class="mt-1 mr-3">
                            <div>
                                <span class="font-medium text-gray-900">{{ address.street }}</span><br>
                                <span class="text-gray-600">{{ address.city }}, {{ address.zip_code }}</span><br>
                                <span class="text-gray-600">{{ address.country }}</span>
                            </div>
                        </label>
                    </div>

                    <AddAddressForm />

                    <h3 class="font-bold text-lg mb-4 mt-6">Delivery Type</h3>
                    <div class="space-y-2 mb-6">
                        <label class="flex items-center"><input type="radio" v-model="form.delivery_type" value="standard" class="mr-2"> Standard</label>
                        <label class="flex items-center"><input type="radio" v-model="form.delivery_type" value="express" class="mr-2"> Express</label>
                    </div>

                    <h3 class="font-bold text-lg mb-4">Payment Method</h3>
                    <div class="space-y-2 mb-6">
                        <label class="flex items-center"><input type="radio" v-model="form.payment_method" value="credit_card" class="mr-2"> Credit Card</label>
                        <div class="ml-8 mt-2 p-4 bg-gray-50 rounded-lg border space-y-4 transition-all duration-300" :class="form.payment_method === 'credit_card' ? 'block' : 'hidden'">
                            <div>
                                <InputLabel for="card_number" value="Card Number" />
                                <TextInput id="card_number" v-model="form.card_number" class="mt-1 block w-full" placeholder="0000 0000 0000 0000" />
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <InputLabel for="card_expiry" value="Expiry" />
                                    <TextInput id="card_expiry" v-model="form.card_expiry" class="mt-1 block w-full" placeholder="MM/YY" />
                                </div>
                                <div>
                                    <InputLabel for="card_cvv" value="CVV" />
                                    <div class="relative mt-1">
                                        <TextInput 
                                            id="card_cvv" 
                                            :type="showCvv ? 'text' : 'password'" 
                                            v-model="form.card_cvv" 
                                            class="block w-full pr-14" 
                                            placeholder="123" 
                                        />
                                        <button 
                                            type="button" 
                                            @click="showCvv = !showCvv" 
                                            class="absolute inset-y-0 right-0 px-3 flex items-center text-xs text-gray-500 hover:text-gray-700"
                                        >
                                            {{ showCvv ? 'Hide' : 'Show' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <label class="flex items-center"><input type="radio" v-model="form.payment_method" value="paypal" class="mr-2"> PayPal</label>
                        <label class="flex items-center"><input type="radio" v-model="form.payment_method" value="bank_transfer" class="mr-2"> Bank Transfer</label>
                    </div>

                    <PrimaryButton type="submit">Place Order</PrimaryButton>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
