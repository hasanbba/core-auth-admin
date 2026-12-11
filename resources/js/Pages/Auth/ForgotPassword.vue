<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import PsdAlert from '../../Components/Feedback/PsdAlert.vue';
import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdInput from '../../Components/Forms/PsdInput.vue';
import ShellIcon from '../../Components/AdminShell/ShellIcon.vue';

defineProps({
    title: { type: String, required: true },
});

const page = usePage();

const form = useForm({
    email: '',
});

function submit() {
    form.post('/forgot-password');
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
        <h1 class="psd-auth__title">Forgot password</h1>
        <p class="psd-auth__subtitle">Enter your account email. If it exists, we will send a reset link.</p>

        <PsdAlert v-if="page.props.flash?.status" variant="success" class="mb-3">{{ page.props.flash.status }}</PsdAlert>

        <form novalidate @submit.prevent="submit">
            <PsdField
                id="email"
                label="Email"
                :error="form.errors.email"
                required
            >
                <template #default="slotProps">
                    <div class="input-group">
                        <span class="input-group-text psd-input-addon" aria-hidden="true">
                            <ShellIcon name="mail" />
                        </span>
                        <PsdInput
                            v-bind="slotProps"
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            :required="true"
                            :disabled="form.processing"
                        />
                    </div>
                </template>
            </PsdField>

            <PsdButton
                type="submit"
                block
                :loading="form.processing"
                loading-label="Sending"
            >
                Send reset link
            </PsdButton>
        </form>

        <p class="psd-auth__subtitle mt-3 mb-0">
            <Link href="/login">Back to sign in</Link>
        </p>
      </div>
    </main>
</template>
