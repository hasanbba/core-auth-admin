<script setup>
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import PsdAlert from '../../../Components/Feedback/PsdAlert.vue';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdInput from '../../../Components/Forms/PsdInput.vue';
import PsdPasswordInput from '../../../Components/Forms/PsdPasswordInput.vue';
import PsdSelect from '../../../Components/Forms/PsdSelect.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    minimumPassword: { type: Number, default: 15 },
    title: { type: String, required: true },
    user: { type: Object, required: true },
    roles: { type: Array, required: true },
    assignments: { type: Array, required: true },
    statuses: { type: Array, required: true },
    canManage: { type: Boolean, default: false },
    canManageRoles: { type: Boolean, default: false },
    canReleaseIdentifiers: { type: Boolean, default: false },
});

const statusOptions = props.statuses.map((s) => ({ value: s, label: s }));
// A deactivated account is restored from the Users list, not from this form, and the update
// endpoint accepts only active or disabled. So the profile form is read-only while deactivated.
const isDeactivated = computed(() => props.user.status === 'deactivated');
const pageErrors = usePage().props.errors ?? {};

const profile = useForm({
    display_name: props.user.display_name,
    status: props.user.status,
});

const reset = useForm({
    password: '',
    password_confirmation: '',
});

function submitReset() {
    reset.put(`/admin/users/${props.user.id}/password`, {
        onFinish: () => reset.reset(),
    });
}

const grantRoleId = ref('');
const assignedIds = computed(() => new Set(props.assignments.map((a) => a.role_id)));
const grantable = computed(() => props.roles.filter((r) => !assignedIds.value.has(r.id)));

const initials = computed(() => props.user.display_name.split(' ').filter(Boolean).slice(0, 2)
    .map((p) => p[0].toUpperCase()).join(''));

function saveProfile() {
    profile.patch(`/admin/users/${props.user.id}`);
}

function grantRole() {
    if (!grantRoleId.value) return;
    router.post(`/admin/users/${props.user.id}/roles`, { role_id: grantRoleId.value }, {
        onSuccess: () => { grantRoleId.value = ''; },
    });
}

function revokeRole(roleId) {
    router.delete(`/admin/users/${props.user.id}/roles/${roleId}`);
}

// Releasing is permanent for the old owner: the username and email can then be claimed by
// another account. The confirmation makes that effect explicit before the request is sent.
function releaseIdentifiers() {
    if (!window.confirm('Release this account\'s username and email? Another account can then claim them. This cannot be undone.')) {
        return;
    }
    router.post(`/admin/users/${props.user.id}/identifiers/release`, {}, { preserveScroll: true });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div class="d-flex align-items-center gap-3">
            <img v-if="user.avatar_url" :src="user.avatar_url" alt="" class="psd-avatar psd-avatar--xl psd-avatar--photo">
            <span v-else class="psd-avatar psd-avatar--xl" aria-hidden="true">{{ initials }}</span>
            <div>
                <div class="psd-breadcrumb"><Link href="/admin/users">Users</Link> / Profile</div>
                <h1 class="psd-page-header__title">{{ user.display_name }}</h1>
                <p class="psd-page-header__description">
                    <span class="psd-pill" :class="user.status === 'active' ? 'psd-pill--success' : 'psd-pill--danger'">{{ user.status }}</span>
                </p>
            </div>
        </div>
    </header>

    <div class="row g-4">
        <div class="col-lg-7">
            <section id="profile" class="psd-panel">
                <h2 class="psd-panel__title">Profile</h2>
                <form novalidate class="psd-form" @submit.prevent="saveProfile">
                    <PsdField id="display_name" label="Display name" :error="profile.errors.display_name">
                        <template #default="slotProps">
                            <PsdInput v-bind="slotProps" v-model="profile.display_name" :required="true" :disabled="!canManage || isDeactivated || profile.processing" />
                        </template>
                    </PsdField>
                    <PsdField id="status" label="Status" :error="profile.errors.status">
                        <template #default="slotProps">
                            <p v-if="isDeactivated" class="form-control-plaintext mb-0">deactivated (restore from the Users list)</p>
                        </template>
                    </PsdField>
                    <PsdButton v-if="canManage && !isDeactivated" type="submit" :loading="profile.processing" loading-label="Saving">Save changes</PsdButton>
                </form>
            </section>

            <section v-if="canManage" class="psd-panel psd-form">
                <h2 class="psd-panel__title">Reset password</h2>
                <p class="text-body-secondary small mb-3">Set a new password for this user. Tell them to change it after signing in.</p>
                <PsdAlert v-if="pageErrors.password" variant="danger" class="mb-3">{{ pageErrors.password }}</PsdAlert>
                <form novalidate @submit.prevent="submitReset">
                    <PsdField id="reset_password" label="New password" :error="reset.errors.password" required>
                        <template #default="slotProps">
                            <PsdPasswordInput :minimum="minimumPassword" v-bind="slotProps" v-model="reset.password" :required="true" :disabled="reset.processing" autocomplete="new-password" />
                        </template>
                    </PsdField>
                    <PsdField id="reset_password_confirmation" label="Confirm new password" :error="reset.errors.password_confirmation" required>
                        <template #default="slotProps">
                            <PsdPasswordInput v-bind="slotProps" v-model="reset.password_confirmation" :required="true" :disabled="reset.processing" autocomplete="new-password" />
                        </template>
                    </PsdField>
                    <PsdButton type="submit" variant="outline-danger" :loading="reset.processing" loading-label="Resetting">Reset password</PsdButton>
                </form>
            </section>

            <section class="psd-panel">
                <h2 class="psd-panel__title">Sign-in identifiers</h2>
                <dl v-if="user.identifiers.length" class="psd-details">
                    <template v-for="(id, index) in user.identifiers" :key="index">
                        <dt>{{ id.kind }}</dt>
                        <dd>{{ id.value }}</dd>
                    </template>
                </dl>
                <p v-else class="text-body-secondary mb-0">None</p>
                <div v-if="canReleaseIdentifiers && user.status === 'deactivated' && user.identifiers.length" class="mt-3">
                    <PsdButton variant="outline-danger" @click="releaseIdentifiers">Release username and email</PsdButton>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="psd-panel">
                <h2 class="psd-panel__title">Roles</h2>
                <PsdAlert v-if="pageErrors.role" variant="danger" class="mb-3">{{ pageErrors.role }}</PsdAlert>

                <ul class="psd-role-list list-unstyled mb-3">
                    <li v-for="a in assignments" :key="a.role_id" class="psd-role-list__item">
                        <span class="psd-pill psd-pill--success">{{ a.role_key }}</span>
                        <button v-if="canManageRoles" type="button" class="btn btn-sm btn-outline-danger" @click="revokeRole(a.role_id)">Revoke</button>
                    </li>
                    <li v-if="assignments.length === 0" class="psd-role-list__empty">No roles assigned.</li>
                </ul>

                <div v-if="canManageRoles && grantable.length" class="d-flex gap-2">
                    <select v-model="grantRoleId" class="form-select" aria-label="Role to assign">
                        <option value="" disabled>Choose a role</option>
                        <option v-for="r in grantable" :key="r.id" :value="r.id">{{ r.role_key }}</option>
                    </select>
                    <PsdButton variant="outline-primary" :disabled="!grantRoleId" @click="grantRole">Assign</PsdButton>
                </div>
            </section>
        </div>
    </div>
</template>
