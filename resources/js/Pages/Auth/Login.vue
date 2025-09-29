<script setup>

import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import TextInput from '@/Components/Fields/TextInput.vue';
import PasswordInput from '@/Components/Fields/PasswordInput.vue';
import SubmitButton from '@/Components/Fields/SubmitButton.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Log in" />

        <div class="w-[50%] mx-auto border shadow p-4 rounded-[20px] bg-white mt-[90px]" >
            <h3 class="text-3xl mb-3 text-center">Login</h3>
            <form @submit.prevent="submit">
                <div class="mb-[15px]">
                    <TextInput
                        v-model="form.email"
                        :error="form?.errors?.email"
                        label="Email"
                        placeholder="Enter your name"
                    />
                </div>

                <div>
                    <PasswordInput
                        v-model="form.password"
                        label="Password"
                        :error="form?.errors?.password"
                        placeholder="Enter your password"
                        clearable
                        toggle-visibility
                    />
                </div>

                <div class="flex justify-end mt-8">
                    <SubmitButton />
                </div>
            </form>
        </div>
    </AppLayout>
</template>
