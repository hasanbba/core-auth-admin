<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdInput from '../../../Components/Forms/PsdInput.vue';
import PsdPasswordInput from '../../../Components/Forms/PsdPasswordInput.vue';

defineProps({
    minimumPassword: { type: Number, default: 15 },
    title: { type: String, required: true },
});

const form = useForm({
    display_name: '',
    username: '',
    email: '',
    password: '',
});

function submit() {
    form.post('/admin/users', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb"><Link href="/admin/users">Users</Link> / New</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">The user can sign in with the username or email below.</p>
        </div>
    </header>

    <div class="row g-4">
    <div class="col-lg-8">
    <div class="psd-panel psd-form">
        <form novalidate @submit.prevent="submit">
            <h2 class="psd-panel__title">Account details</h2>

            <div class="row g-3">
                <div class="col-md-4">
                    <PsdField id="display_name" label="Display name" :error="form.errors.display_name" required>
                        <template #default="slotProps">
                            <PsdInput v-bind="slotProps" v-model="form.display_name" :required="true" :disabled="form.processing" />
                        </template>
                    </PsdField>
                </div>
                <div class="col-md-4">
                    <PsdField id="username" label="Username" :error="form.errors.username" help="3–64 characters: letters, digits, dot, dash, underscore." required>
                        <template #default="slotProps">
                            <PsdInput v-bind="slotProps" v-model="form.username" :required="true" :disabled="form.processing" autocomplete="off" />
                        </template>
                    </PsdField>
                </div>
                <div class="col-md-4">
                    <PsdField id="email" label="Email (optional)" :error="form.errors.email">
                        <template #default="slotProps">
                            <PsdInput v-bind="slotProps" v-model="form.email" type="email" :disabled="form.processing" autocomplete="off" />
                        </template>
                    </PsdField>
                </div>
                <div class="col-md-4">
                    <PsdField id="password" label="Initial password" :error="form.errors.password" help="The user can change it later." required>
                        <template #default="slotProps">
                            <PsdPasswordInput :minimum="minimumPassword" v-bind="slotProps" v-model="form.password" :required="true" :disabled="form.processing" autocomplete="new-password" />
                        </template>
                    </PsdField>
                </div>
            </div>

            <div class="d-flex gap-2 pt-3">
                <PsdButton type="submit" :loading="form.processing" loading-label="Saving">Create user</PsdButton>
                <Link href="/admin/users" class="btn btn-outline-secondary">Cancel</Link>
            </div>
        </form>
    </div>
    </div>

    <aside class="col-lg-4" aria-labelledby="account-rules-heading">
        <section class="psd-panel psd-aside">
            <h2 id="account-rules-heading" class="psd-panel__title">Before you create</h2>
            <ul class="psd-aside__list">
                <li>The username is the sign-in name and must be unique.</li>
                <li>The email is optional and is used for password recovery.</li>
                <li>The initial password should be shared securely; the user can change it after signing in.</li>
                <li>New accounts start active, and you can disable or move them to Trash later.</li>
            </ul>
        </section>
    </aside>
    </div>
</template>
