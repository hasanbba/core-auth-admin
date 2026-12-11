<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import PsdAlert from '../../Components/Feedback/PsdAlert.vue';
import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdInput from '../../Components/Forms/PsdInput.vue';
import PsdPasswordInput from '../../Components/Forms/PsdPasswordInput.vue';

defineProps({
    title: { type: String, required: true },
});

const page = usePage();

const form = useForm({
    login: '',
    password: '',
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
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
        <h1 class="psd-auth__title">Sign in</h1>
        <p class="psd-auth__subtitle">Use your username or email and password.</p>

        <PsdAlert v-if="page.props.flash?.status" variant="success" class="mb-3">{{ page.props.flash.status }}</PsdAlert>

        <form novalidate @submit.prevent="submit">
            <PsdField
                id="login"
                label="Username or email"
                :error="form.errors.login"
                required
            >
                <template #default="slotProps">
                    <PsdInput
                        v-bind="slotProps"
                        v-model="form.login"
                        type="text"
                        autocomplete="username"
                        :required="true"
                        :disabled="form.processing"
                    />
                </template>
            </PsdField>

            <PsdField
                id="password"
                label="Password"
                :error="form.errors.password"
                required
            >
                <template #default="slotProps">
                    <PsdPasswordInput
                        v-bind="slotProps"
                        v-model="form.password"
                        autocomplete="current-password"
                        :required="true"
                        :disabled="form.processing"
                    />
                </template>
            </PsdField>

            <PsdButton
                type="submit"
                block
                :loading="form.processing"
                loading-label="Signing in"
            >
                Sign in
            </PsdButton>
        </form>

        <p class="psd-auth__subtitle mt-3 mb-0">
            <Link href="/forgot-password">Forgot password?</Link>
        </p>
      </div>
    </main>
</template>
