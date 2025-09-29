<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PasswordInput from '@/Components/Fields/PasswordInput.vue';
import TextInput from '@/Components/Fields/TextInput.vue';
import SubmitButton from '@/Components/Fields/SubmitButton.vue';
import SelectOption from '@/Components/Fields/SelectOption.vue';
import { armenianRegions } from '@/data/region.js';
import PhoneInput from '@/Components/Fields/PhoneInput.vue';

const form = useForm({
    'first_name': "",
    'last_name': "",
    'email': "",
    'phone': "",
    'region': "",
    'city': "",
    'address': "",
    'password': "",
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Register" />

        <div class="w-[70%] mx-auto border shadow p-4 rounded-[20px] bg-white mt-[90px]" >
            <h3 class="text-3xl mb-3 text-center">Register</h3>
            <form @submit.prevent="submit">
                <div class="flex items-start gap-5">
                    <div class="flex-1 flex flex-col gap-[20px]" >
                        <div >
                            <TextInput
                                v-model="form.first_name"
                                :error="form?.errors?.first_name"
                                label="First Name"
                                placeholder="Enter your first name"
                            />
                        </div>

                        <div >
                            <TextInput
                                v-model="form.last_name"
                                :error="form?.errors?.last_name"
                                label="Last Name"
                                placeholder="Enter your last name"
                            />
                        </div>

                        <div >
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
                    </div>
                    <div class="flex-1 flex flex-col gap-[20px]">
                        <div >
                            <SelectOption
                                v-model="form.region"
                                :options="armenianRegions"
                                label-key="label"
                                value-key="value"
                                :multiple="false"
                                :searchable="true"
                                placeholder="Select your region"
                                label="Region"
                            ></SelectOption>
                        </div>
                        <div >
                            <TextInput
                                v-model="form.city"
                                :error="form?.errors?.city"
                                label="City"
                                placeholder="Enter city"
                            />
                        </div>

                        <div >
                            <TextInput
                                v-model="form.address"
                                :error="form?.errors?.address"
                                label="Address"
                                placeholder="Enter your address"
                            />
                        </div>

                        <div >
                            <PhoneInput
                                v-model="form.phone"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-8">
                    <SubmitButton />
                </div>
            </form>
        </div>
    </AppLayout>
</template>
