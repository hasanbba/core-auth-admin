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

// Group colours are presentation only, assigned by position in the list.
function groupTone(index) {
    return `var(--psd-tone-${(index % 6) + 1})`;
}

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
        <div class="row g-4">
            <div class="col-lg-4">
                <section class="psd-panel psd-form">
                    <h2 class="psd-panel__title">Role details</h2>
                    <div class="row g-3">
                        <div class="col-12">
                            <PsdField id="role_key" label="Role key" :error="form.errors.role_key" required
                                help="3–64 characters: lowercase letters, digits, dash or underscore. Starts with a letter.">
                                <template #default="slotProps">
                                    <PsdInput v-bind="slotProps" v-model="form.role_key" :required="true" :disabled="form.processing" maxlength="64" />
                                </template>
                            </PsdField>
                        </div>
                        <div class="col-12">
                            <label for="role-status" class="form-label">Status</label>
                            <select id="role-status" v-model="form.status" class="form-select" :disabled="form.processing">
                                <option value="active">Active</option>
                                <option value="disabled">Disabled</option>
                            </select>
                            <div v-if="form.errors.status" class="text-danger small mt-1">{{ form.errors.status }}</div>
                        </div>
                    </div>
                </section>

                <section class="psd-panel psd-aside" aria-labelledby="role-rules-heading">
                    <h2 id="role-rules-heading" class="psd-panel__title">How roles work</h2>
                    <ul class="psd-aside__list">
                        <li>A role groups permissions that can be granted to users.</li>
                        <li>Changing a role's permissions applies to every user who holds it.</li>
                        <li>A new role is never protected. Its permissions can be changed later.</li>
                    </ul>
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
                            <label v-for="permission in group.items" :key="permission.id" class="psd-perm">
                                <input v-model="form.permissions" class="form-check-input psd-perm__input" type="checkbox"
                                    :value="permission.id" :disabled="form.processing">
                                <span class="psd-perm__body"><code>{{ permission.capability_key }}</code></span>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <PsdButton type="submit" :loading="form.processing" loading-label="Creating">Create role</PsdButton>
                        <Link href="/admin/roles" class="btn btn-outline-secondary">Cancel</Link>
                    </div>
                </section>
            </div>
        </div>
    </form>
</template>
