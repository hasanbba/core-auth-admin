<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdInput from '../../Components/Forms/PsdInput.vue';

defineProps({
    title: { type: String, required: true },
});

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function submit() {
    form.put('/account/password', {
        onFinish: () => form.reset('current_password', 'password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Account</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">Use at least 12 characters. You will stay signed in on this device.</p>
        </div>
    </header>

    <div class="psd-panel col-lg-7 px-4 py-4 psd-form">
        <form novalidate @submit.prevent="submit">
            <PsdField id="current_password" label="Current password" :error="form.errors.current_password" required>
                <template #default="slotProps">
                    <PsdInput v-bind="slotProps" v-model="form.current_password" type="password" :required="true" :disabled="form.processing" autocomplete="current-password" />
                </template>
            </PsdField>

            <PsdField id="password" label="New password" :error="form.errors.password" required>
                <template #default="slotProps">
                    <PsdInput v-bind="slotProps" v-model="form.password" type="password" :required="true" :disabled="form.processing" autocomplete="new-password" />
                </template>
            </PsdField>

            <PsdField id="password_confirmation" label="Confirm new password" :error="form.errors.password_confirmation" required>
                <template #default="slotProps">
                    <PsdInput v-bind="slotProps" v-model="form.password_confirmation" type="password" :required="true" :disabled="form.processing" autocomplete="new-password" />
                </template>
            </PsdField>

            <PsdButton type="submit" :loading="form.processing" loading-label="Saving">Change password</PsdButton>
        </form>
    </div>
</template>
