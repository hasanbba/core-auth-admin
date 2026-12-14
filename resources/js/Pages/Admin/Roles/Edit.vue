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

// Permissions are grouped by their module prefix, for example "core" in "core.user.read".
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

// Group colours are presentation only, assigned by position in the list.
function groupTone(index) {
    return `var(--psd-tone-${(index % 6) + 1})`;
}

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
        <div class="row g-4">
            <div class="col-lg-4">
                <section class="psd-panel psd-form">
                    <h2 class="psd-panel__title">Role status</h2>
                    <label for="role-status" class="form-label">Status</label>
                    <select id="role-status" v-model="form.status" class="form-select" :disabled="locked || form.processing">
                        <option value="active">Active</option>
                        <option value="disabled">Disabled</option>
                    </select>
                    <div v-if="form.errors.status" class="text-danger small mt-1">{{ form.errors.status }}</div>
                </section>

                <section v-if="locked" class="psd-panel psd-aside" aria-labelledby="locked-heading">
                    <h2 id="locked-heading" class="psd-panel__title">Protected role</h2>
                    <p class="psd-aside__text mb-0">
                        This role always stays active and keeps every permission, so its status and permissions cannot be changed here.
                    </p>
                </section>
            </div>

            <div class="col-lg-8">
                <section class="psd-panel psd-form">
                    <h2 class="psd-panel__title">Permissions</h2>
                    <div v-if="form.errors.permissions" class="text-danger small mb-3">{{ form.errors.permissions }}</div>

                    <div v-for="(group, index) in groups" :key="group.module" class="psd-perm-group"
                        :style="{ '--psd-group-tone': groupTone(index) }">
                        <h3 class="psd-perm-group__title">{{ group.module }}</h3>
                        <div class="psd-perm-grid">
                            <label v-for="permission in group.items" :key="permission.id" class="psd-perm"
                                :class="{ 'psd-perm--protected': permission.protected }">
                                <input v-model="form.permissions" class="form-check-input psd-perm__input" type="checkbox"
                                    :value="permission.id" :disabled="locked || permission.protected || form.processing">
                                <span class="psd-perm__body">
                                    <code>{{ permission.capability_key }}</code>
                                    <span v-if="permission.protected" class="psd-pill psd-pill--muted">protected</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <PsdButton v-if="!locked" type="submit" :loading="form.processing" loading-label="Saving">Save role</PsdButton>
                        <Link href="/admin/roles" class="btn btn-outline-secondary">Back to roles</Link>
                    </div>
                </section>
            </div>
        </div>
    </form>
</template>
