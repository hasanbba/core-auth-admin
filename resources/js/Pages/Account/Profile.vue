<script setup>
/**
 * Profile page for the signed-in account.
 *
 * The display name and profile picture change here, each through its own form and
 * server action. Username, email, roles and status are shown read-only; only an
 * administrator changes them. Password changes stay on the password page.
 */
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import PsdButton from '../../Components/Actions/PsdButton.vue';

const props = defineProps({
    title: { type: String, required: true },
    profile: { type: Object, required: true },
});

const nameForm = useForm({ display_name: props.profile.display_name });

function saveName() {
    nameForm.patch('/account/profile/name', { preserveScroll: true });
}

const avatarForm = useForm({ file: null });

function uploadAvatar() {
    avatarForm.post('/account/profile/avatar', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => avatarForm.reset(),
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
            <p class="psd-page-header__description">Your name, picture and sign-in details.</p>
        </div>
    </header>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="psd-panel psd-form mb-4" aria-labelledby="details-heading">
                <h2 id="details-heading" class="psd-panel__title">Account details</h2>
                <dl class="psd-profile-details">
                    <dt>Username</dt>
                    <dd>{{ profile.username ?? '—' }}</dd>
                    <dt>Email</dt>
                    <dd>{{ profile.email ?? '—' }}</dd>
                    <dt>Roles</dt>
                    <dd>
                        <span v-if="profile.roles.length === 0" class="text-body-secondary">No roles assigned</span>
                        <code v-for="role in profile.roles" :key="role" class="me-2">{{ role }}</code>
                    </dd>
                    <dt>Status</dt>
                    <dd class="text-capitalize">{{ profile.status }}</dd>
                </dl>
                <p class="small text-body-secondary mb-0">
                    To change your username, email or roles, ask an administrator.
                </p>
            </section>

            <section class="psd-panel psd-form" aria-labelledby="name-heading">
                <h2 id="name-heading" class="psd-panel__title">Display name</h2>
                <form novalidate @submit.prevent="saveName">
                    <label for="display-name" class="form-label">Name shown across the panel</label>
                    <input
                        id="display-name"
                        v-model="nameForm.display_name"
                        type="text"
                        class="form-control"
                        maxlength="160"
                        required
                        autocomplete="name"
                        :disabled="nameForm.processing"
                        :aria-invalid="nameForm.errors.display_name ? 'true' : 'false'"
                    >
                    <p v-if="nameForm.errors.display_name" class="text-danger small mt-1 mb-0" role="alert">
                        {{ nameForm.errors.display_name }}
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <PsdButton type="submit" :disabled="!nameForm.isDirty" :loading="nameForm.processing" loading-label="Saving">
                            Save name
                        </PsdButton>
                        <Link href="/account/password" class="btn btn-outline-secondary">Change password</Link>
                    </div>
                </form>
            </section>
        </div>

        <div class="col-lg-5">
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
                        :disabled="avatarForm.processing"
                        @change="avatarForm.file = $event.target.files[0] ?? null"
                    >
                    <p id="avatar-help" class="psd-branding__help mt-1">PNG, JPG or WebP, up to 1 MB.</p>
                    <p v-if="avatarForm.errors.file" class="text-danger small mt-1 mb-0" role="alert">{{ avatarForm.errors.file }}</p>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <PsdButton type="submit" :disabled="!avatarForm.file" :loading="avatarForm.processing" loading-label="Uploading">
                            Upload picture
                        </PsdButton>
                        <PsdButton v-if="profile.avatar_url" type="button" variant="outline-danger" @click="removeAvatar">
                            Remove picture
                        </PsdButton>
                    </div>
                </form>
            </section>
        </div>
    </div>
</template>
