<script setup>
/**
 * Profile page for the signed-in account.
 *
 * Only the profile picture can change here. Upload and removal go to the server,
 * which checks the file type and size, stores it under a generated name, and
 * records the change in the audit log.
 */
import { Head, router, useForm } from '@inertiajs/vue3';
import PsdButton from '../../Components/Actions/PsdButton.vue';

const props = defineProps({
    title: { type: String, required: true },
    profile: { type: Object, required: true },
});

const form = useForm({ file: null });

function uploadAvatar() {
    form.post('/account/profile/avatar', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

function removeAvatar() {
    if (!window.confirm('Remove your profile picture? Your initials will be shown instead.')) {
        return;
    }

    router.delete('/account/profile/avatar', { preserveScroll: true });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Account</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">Your profile picture appears in the header and the user menu.</p>
        </div>
    </header>

    <section class="psd-panel psd-form" aria-labelledby="avatar-heading">
        <h2 id="avatar-heading" class="psd-panel__title">Profile picture</h2>

        <div class="psd-avatar-current">
            <img
                v-if="profile.avatar_url"
                :src="profile.avatar_url"
                alt="Your current profile picture"
                class="psd-avatar psd-avatar--xl psd-avatar--photo"
            >
            <span v-else class="psd-avatar psd-avatar--xl" aria-hidden="true">
                {{ profile.display_name.charAt(0).toUpperCase() }}
            </span>
            <p class="text-body-secondary mb-0">
                {{ profile.avatar_url ? 'Shown across the admin panel.' : 'No picture yet. Your initials are shown.' }}
            </p>
        </div>

        <form novalidate class="psd-avatar-form" @submit.prevent="uploadAvatar">
            <label for="avatar-file" class="form-label">Choose a picture</label>
            <input
                id="avatar-file"
                type="file"
                class="form-control"
                accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp"
                aria-describedby="avatar-help"
                :disabled="form.processing"
                @change="form.file = $event.target.files[0] ?? null"
            >
            <p id="avatar-help" class="psd-branding__help mt-1">PNG, JPG or WebP, up to 1 MB.</p>
            <p v-if="form.errors.file" class="text-danger small mt-1 mb-0" role="alert">{{ form.errors.file }}</p>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <PsdButton type="submit" :disabled="!form.file" :loading="form.processing" loading-label="Uploading">
                    Upload picture
                </PsdButton>
                <PsdButton v-if="profile.avatar_url" type="button" variant="outline-danger" @click="removeAvatar">
                    Remove picture
                </PsdButton>
            </div>
        </form>
    </section>
</template>
