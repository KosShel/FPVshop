<script setup>
import { useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';

const form = useForm({
    country: '',
    city: '',
    street: '',
    zip_code: '',
});

const submit = () => {
    form.post(route('address.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="bg-gray-50 p-4 rounded-lg mt-4">
        <h4 class="font-semibold text-md mb-3">Add New Address</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <InputLabel for="country" value="Country" />
                <TextInput id="country" v-model="form.country" class="mt-1 block w-full" required />
            </div>
            <div>
                <InputLabel for="city" value="City" />
                <TextInput id="city" v-model="form.city" class="mt-1 block w-full" required />
            </div>
            <div>
                <InputLabel for="street" value="Street" />
                <TextInput id="street" v-model="form.street" class="mt-1 block w-full" required />
            </div>
            <div>
                <InputLabel for="zip_code" value="Post Code" />
                <TextInput id="zip_code" v-model="form.zip_code" class="mt-1 block w-full" required />
            </div>
        </div>
        <PrimaryButton class="mt-4" type="submit">Add Address</PrimaryButton>
    </form>
</template>
