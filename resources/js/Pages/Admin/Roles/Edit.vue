<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import PsdButton from '../../../Components/Actions/PsdButton.vue';

const props = defineProps({
    title: { type: String, required: true },
    role: { type: Object, required: true },
    permissions: { type: Array, required: true },
    selected: { type: Array, required: true },
});

const form = useForm({
    status: props.role.status,
    permissions: [...props.selected],
});

// Permissions are grouped by their module prefix, for example "users" in "users.view".
const groups = computed(() => {
    const map = new Map();
    for (const permission of props.permissions) {
        const module = permission.capability_key.split('.')[0];
        if (!map.has(module)) {
            map.set(module, []);
        }
        map.get(module).push(permission);
    }
    return [...map.entries()].map(([module, items]) => ({ module, items }));
});

// The protected Super Admin role is read-only: it must stay active with every permission.
const locked = computed(() => props.role.protected);

function submit() {
    form.patch(`/admin/roles/${props.role.id}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb"><Link href="/admin/roles">Roles</Link> / {{ role.role_key }}</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                <template v-if="locked">
                    This is the protected Super Admin role. It always stays active and keeps every permission.
                </template>
                <template v-else>
                    Choose the permissions this role grants. Changes apply to every user who holds the role.
                </template>
            </p>
        </div>
    </header>

    <form novalidate @submit.prevent="submit">
        <div class="psd-panel px-4 py-4 psd-form mb-3">
            <h2 class="psd-panel__title">Status</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="role-status" class="form-label">Role status</label>
                    <select id="role-status" v-model="form.status" class="form-select" :disabled="locked || form.processing">
                        <option value="active">Active</option>
                        <option value="disabled">Disabled</option>
                    </select>
                    <div v-if="form.errors.status" class="text-danger small mt-1">{{ form.errors.status }}</div>
                </div>
            </div>
        </div>

        <div class="psd-panel px-4 py-4 psd-form">
            <h2 class="psd-panel__title">Permissions</h2>
            <div v-if="form.errors.permissions" class="text-danger small mb-3">{{ form.errors.permissions }}</div>

            <div v-for="group in groups" :key="group.module" class="mb-4">
                <h3 class="h6 text-uppercase text-body-secondary mb-2">{{ group.module }}</h3>
                <div class="row g-2">
                    <div v-for="permission in group.items" :key="permission.id" class="col-md-6 col-lg-4">
                        <label class="form-check">
                            <input v-model="form.permissions" class="form-check-input" type="checkbox"
                                :value="permission.id" :disabled="locked || permission.protected || form.processing">
                            <span class="form-check-label">
                                <code>{{ permission.capability_key }}</code>
                                <span v-if="permission.protected" class="psd-pill psd-pill--muted ms-1">protected</span>
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 pt-2">
                <PsdButton v-if="!locked" type="submit" :loading="form.processing" loading-label="Saving">Save role</PsdButton>
                <Link href="/admin/roles" class="btn btn-outline-secondary">Back to roles</Link>
            </div>
        </div>
    </form>
</template>
