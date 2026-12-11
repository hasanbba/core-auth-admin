<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import ShellIcon from '../../../Components/AdminShell/ShellIcon.vue';

const props = defineProps({
    title: { type: String, required: true },
    users: { type: Array, required: true },
    canManage: { type: Boolean, default: false },
    currentUserId: { type: Number, default: null },
});

/**
 * Disable and enable use the existing profile update route. Soft deletion is the
 * disabled state: the account keeps its history and can be re-enabled. The server
 * refuses to disable the signed-in administrator.
 */
function setStatus(user, status) {
    router.patch(`/admin/users/${user.id}`, { display_name: user.display_name, status }, { preserveScroll: true });
}

function canChangeStatus(user) {
    return user.id !== props.currentUserId;
}

function initials(name) {
    return name.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0].toUpperCase()).join('');
}

function pillClass(status) {
    return {
        active: 'psd-pill--success',
        disabled: 'psd-pill--danger',
        suspended: 'psd-pill--warning',
    }[status] ?? '';
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">Accounts that can sign in to this panel.</p>
        </div>
        <Link v-if="canManage" href="/admin/users/create" class="btn btn-primary">New user</Link>
    </header>

    <div class="psd-table-wrap">
        <table class="table psd-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Username</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">ID</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id">
                    <td>
                        <span class="psd-avatar" aria-hidden="true">{{ initials(user.display_name) }}</span>
                        <Link :href="`/admin/users/${user.id}`">{{ user.display_name }}</Link>
                    </td>
                    <td class="text-body-secondary">{{ user.username ?? '—' }}</td>
                    <td><span class="psd-pill" :class="pillClass(user.status)">{{ user.status }}</span></td>
                    <td class="text-end text-body-secondary">#{{ user.id }}</td>
                    <td class="text-end text-nowrap">
                        <div class="d-inline-flex gap-2">
                            <Link
                                class="btn btn-sm btn-outline-secondary psd-icon-btn"
                                :href="`/admin/users/${user.id}`"
                                :title="`View ${user.display_name}`"
                                :aria-label="`View ${user.display_name}`"
                            ><ShellIcon name="eye" /></Link>
                            <Link
                                v-if="canManage"
                                class="btn btn-sm btn-outline-primary psd-icon-btn"
                                :href="`/admin/users/${user.id}#profile`"
                                :title="`Edit ${user.display_name}`"
                                :aria-label="`Edit ${user.display_name}`"
                            ><ShellIcon name="edit" /></Link>
                            <button
                                v-if="canManage && canChangeStatus(user) && user.status === 'active'"
                                type="button"
                                class="btn btn-sm btn-outline-danger psd-icon-btn"
                                title="Disable account"
                                :aria-label="`Disable ${user.display_name}`"
                                @click="setStatus(user, 'disabled')"
                            ><ShellIcon name="ban" /></button>
                            <button
                                v-if="canManage && canChangeStatus(user) && user.status !== 'active'"
                                type="button"
                                class="btn btn-sm btn-outline-success psd-icon-btn"
                                title="Enable account"
                                :aria-label="`Enable ${user.display_name}`"
                                @click="setStatus(user, 'active')"
                            ><ShellIcon name="check" /></button>
                        </div>
                    </td>
                </tr>
                <tr v-if="users.length === 0">
                    <td colspan="5" class="psd-empty">No users yet.</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
