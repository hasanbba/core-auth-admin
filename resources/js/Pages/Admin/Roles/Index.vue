<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: { type: String, required: true },
    roles: { type: Array, required: true },
});

function statusClass(status) {
    return status === 'active' ? 'psd-pill--success' : 'psd-pill--muted';
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                Roles grant permissions to users. Open a role to change its status or permissions.
            </p>
        </div>
        <Link href="/admin/roles/create" class="btn btn-primary">New role</Link>
    </header>

    <div class="psd-table-wrap">
        <table class="table psd-table psd-table--striped">
            <thead>
                <tr>
                    <th scope="col">Role</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Permissions</th>
                    <th scope="col" class="text-end">Users</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="role in roles" :key="role.id">
                    <td>
                        <code>{{ role.role_key }}</code>
                        <span v-if="role.protected" class="psd-pill psd-pill--muted ms-2">protected</span>
                    </td>
                    <td>
                        <span class="psd-pill" :class="statusClass(role.status)">{{ role.status }}</span>
                    </td>
                    <td class="text-end text-body-secondary">{{ role.permission_count }}</td>
                    <td class="text-end text-body-secondary">{{ role.user_count }}</td>
                    <td class="text-end">
                        <Link :href="`/admin/roles/${role.id}`" class="btn btn-sm btn-outline-primary">Edit</Link>
                    </td>
                </tr>
                <tr v-if="roles.length === 0">
                    <td colspan="5" class="psd-empty">No roles yet.</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
