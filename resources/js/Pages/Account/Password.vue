<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdPasswordInput from '../../Components/Forms/PsdPasswordInput.vue';

defineProps({
    minimumPassword: { type: Number, default: 15 },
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
            <p class="psd-page-header__description">Use at least {{ minimumPassword }} characters. You will stay signed in on this device.</p>
        </div>
    </header>

    <div class="psd-panel psd-form">
        <form novalidate @submit.prevent="submit">
            <div class="row g-3">
                <div class="col-md-4">
                    <PsdField id="current_password" label="Current password" :error="form.errors.current_password" required>
                        <template #default="slotProps">
                            <PsdPasswordInput v-bind="slotProps" v-model="form.current_password" :required="true" :disabled="form.processing" autocomplete="current-password" />
                        </template>
                    </PsdField>
                </div>

                <div class="col-md-4">
                    <PsdField id="password" label="New password" :error="form.errors.password" required>
                        <template #default="slotProps">
                            <PsdPasswordInput :minimum="minimumPassword" v-bind="slotProps" v-model="form.password" :required="true" :disabled="form.processing" autocomplete="new-password" />
                        </template>
                    </PsdField>
                </div>

                <div class="col-md-4">
                    <PsdField id="password_confirmation" label="Confirm new password" :error="form.errors.password_confirmation" required>
                        <template #default="slotProps">
                            <PsdPasswordInput v-bind="slotProps" v-model="form.password_confirmation" :required="true" :disabled="form.processing" autocomplete="new-password" />
                        </template>
                    </PsdField>
                </div>
            </div>

            <div class="d-flex pt-3">
                <PsdButton type="submit" :loading="form.processing" loading-label="Saving">Change password</PsdButton>
            </div>
        </form>
    </div>
</template>
