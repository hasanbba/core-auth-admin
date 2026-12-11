<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdInput from '../../Components/Forms/PsdInput.vue';

const props = defineProps({
    title: { type: String, required: true },
    token: { type: String, required: true },
});

const page = usePage();

const form = useForm({
    token: props.token,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post('/reset-password', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head :title="title" />
    <main class="psd-auth">
      <div class="psd-auth__card">
        <div class="psd-auth__brand">
            <span class="psd-auth__mark" aria-hidden="true">C</span>
            <span>{{ page.props.site?.name ?? 'Core administration' }}</span>
        </div>
        <h1 class="psd-auth__title">Choose a new password</h1>
        <p class="psd-auth__subtitle">Use at least 12 characters. All other sessions will be signed out.</p>

        <div v-if="form.errors.token" class="alert alert-danger mb-3" role="alert">{{ form.errors.token }}</div>

        <form novalidate @submit.prevent="submit">
            <PsdField
                id="password"
                label="New password"
                :error="form.errors.password"
                required
            >
                <template #default="slotProps">
                    <PsdInput
                        v-bind="slotProps"
                        v-model="form.password"
                        type="password"
                        autocomplete="new-password"
                        :required="true"
                        :disabled="form.processing"
                    />
                </template>
            </PsdField>

            <PsdField
                id="password_confirmation"
                label="Confirm new password"
                required
            >
                <template #default="slotProps">
                    <PsdInput
                        v-bind="slotProps"
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        :required="true"
                        :disabled="form.processing"
                    />
                </template>
            </PsdField>

            <PsdButton
                type="submit"
                block
                :loading="form.processing"
                loading-label="Saving"
            >
                Reset password
            </PsdButton>
        </form>

        <p class="psd-auth__subtitle mt-3 mb-0">
            <Link href="/login">Back to sign in</Link>
        </p>
      </div>
    </main>
</template>
