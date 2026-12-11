<script setup>
import { onMounted, ref } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import PsdAlert from '../../Components/Feedback/PsdAlert.vue';
import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdInput from '../../Components/Forms/PsdInput.vue';
import PsdPasswordInput from '../../Components/Forms/PsdPasswordInput.vue';
import ShellIcon from '../../Components/AdminShell/ShellIcon.vue';

/**
 * Sign-in page. The server remains the only authority for credentials,
 * rate limits and lockout; the client only improves entry (focus, Caps Lock
 * hint, password visibility) and never decides whether a sign-in succeeds.
 */
defineProps({
    title: { type: String, required: true },
});

const page = usePage();
const capsLockOn = ref(false);

const form = useForm({
    login: '',
    password: '',
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}

/** Reads the Caps Lock state from keyboard events inside the password field. */
function trackCapsLock(event) {
    if (typeof event.getModifierState === 'function') {
        capsLockOn.value = event.getModifierState('CapsLock');
    }
}

onMounted(() => {
    // Start on the first field so the user can sign in without a click.
    document.getElementById('login')?.focus();
});
</script>

<template>
    <Head :title="title" />
    <main class="psd-login">
        <aside class="psd-login__brand" aria-label="About this administration area">
            <div class="psd-login__brand-name">
                <span class="psd-auth__mark" aria-hidden="true">C</span>
                <span>{{ page.props.site?.name ?? 'Core administration' }}</span>
            </div>

            <div class="psd-login__content">
                <div class="psd-login__hero">
                    <span class="psd-login__eyebrow">Secure administration</span>
                    <h2 class="psd-login__brand-title">Administration for every account, every change.</h2>
                    <p class="psd-login__brand-lead">
                        Sign in to manage users, roles, settings and installed plugins from one secure place.
                    </p>
                </div>

                <ul class="psd-login__points">
                    <li>Role-based access: each account sees only what its roles allow.</li>
                    <li>Sign-in and administrative actions are recorded in the audit log.</li>
                    <li>Passwords follow length rules by account level and are checked against common choices.</li>
                </ul>
            </div>
        </aside>

        <div class="psd-login__main">
            <div class="psd-login__card">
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
                            <div class="input-group">
                                <span class="input-group-text psd-input-addon" aria-hidden="true">
                                    <ShellIcon name="user" />
                                </span>
                                <PsdInput
                                    v-bind="slotProps"
                                    v-model="form.login"
                                    type="text"
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    :required="true"
                                    :disabled="form.processing"
                                />
                            </div>
                        </template>
                    </PsdField>

                    <div @keydown="trackCapsLock" @keyup="trackCapsLock">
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
                                    icon="lock"
                                    autocomplete="current-password"
                                    :required="true"
                                    :disabled="form.processing"
                                />
                            </template>
                        </PsdField>
                    </div>

                    <p v-if="capsLockOn" class="psd-login__caps" role="status">
                        Caps Lock is on. Passwords are case-sensitive.
                    </p>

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
        </div>
    </main>
</template>
