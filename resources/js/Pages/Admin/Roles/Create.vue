<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdInput from '../../../Components/Forms/PsdInput.vue';

const props = defineProps({
    title: { type: String, required: true },
    permissions: { type: Array, required: true },
});

const form = useForm({
    role_key: '',
    status: 'active',
    permissions: [],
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

function submit() {
    form.post('/admin/roles');
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb"><Link href="/admin/roles">Roles</Link> / New</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                A new role is never protected. Its permissions can be changed later.
            </p>
        </div>
    </header>

    <form novalidate @submit.prevent="submit">
        <div class="psd-panel px-4 py-4 psd-form mb-3">
            <h2 class="psd-panel__title">Role</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <PsdField id="role_key" label="Role key" :error="form.errors.role_key" required
                        help="3–64 characters: lowercase letters, digits, dash or underscore. Starts with a letter.">
                        <template #default="slotProps">
                            <PsdInput v-bind="slotProps" v-model="form.role_key" :required="true" :disabled="form.processing" maxlength="64" />
                        </template>
                    </PsdField>
                </div>
                <div class="col-md-6">
                    <label for="role-status" class="form-label">Status</label>
                    <select id="role-status" v-model="form.status" class="form-select" :disabled="form.processing">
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
                                :value="permission.id" :disabled="form.processing">
                            <span class="form-check-label"><code>{{ permission.capability_key }}</code></span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 pt-2">
                <PsdButton type="submit" :loading="form.processing" loading-label="Creating">Create role</PsdButton>
                <Link href="/admin/roles" class="btn btn-outline-secondary">Cancel</Link>
            </div>
        </div>
    </form>
</template>
