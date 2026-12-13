<script setup>
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PsdBadge from '../../../Components/Feedback/PsdBadge.vue';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';

const props = defineProps({
    title: { type: String, required: true },
    plugins: { type: Array, required: true },
    stats: { type: Object, required: true },
    canManage: { type: Boolean, default: false },
});

const page = usePage();
const packageReport = computed(() => page.props.flash?.package_report ?? null);

// Verification only: the package is checked and reported, never stored or installed.
const packageForm = useForm({ package: null });

function verifyPackage() {
    packageForm.post('/admin/plugins/packages/verify', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => packageForm.reset(),
    });
}

// Install takes the verified staged copy and the digest the admin reviewed; the server re-checks both.
const installing = ref(false);

function installPackage() {
    if (!packageReport.value) {
        return;
    }

    router.post(
        '/admin/plugins/packages/install',
        { staging_id: packageReport.value.staging_id, digest: packageReport.value.digest },
        {
            preserveScroll: true,
            onStart: () => (installing.value = true),
            onFinish: () => (installing.value = false),
        },
    );
}

// Folders whose intent request is in flight, so a double click cannot send two changes.
const pending = ref(new Set());

function nextIntent(plugin) {
    return plugin.intent === 'enabled' ? 'disabled' : 'enabled';
}

function changeIntent(plugin) {
    if (pending.value.has(plugin.key)) {
        return;
    }

    pending.value.add(plugin.key);
    router.patch(
        `/admin/plugins/${plugin.key}/intent`,
        { intent: nextIntent(plugin) },
        {
            preserveScroll: true,
            onFinish: () => pending.value.delete(plugin.key),
        },
    );
}

// Uninstall keeps data and history; only the plugin files are removed.
function canUninstall(plugin) {
    return plugin.state === 'installed_inactive' && plugin.intent === 'disabled';
}

// Retained plugins have no folder. Reinstall uses the same verify and install steps as a new package.
function isRetained(plugin) {
    return plugin.state === 'uninstalled_retained';
}

// Technical activation is a separate step from intent: enable first, then activate.
function canActivate(plugin) {
    return plugin.state === 'installed_inactive' && plugin.intent === 'enabled';
}

function canDeactivate(plugin) {
    return plugin.state === 'active';
}

function changeActivation(plugin, method) {
    if (pending.value.has(plugin.key)) {
        return;
    }

    pending.value.add(plugin.key);

    const url = `/admin/plugins/${plugin.key}/activation`;
    const options = {
        preserveScroll: true,
        onFinish: () => pending.value.delete(plugin.key),
    };

    // router.delete takes (url, options); router.post takes (url, data, options).
    // Passing a data argument to delete would drop onFinish, which left the row spinning.
    if (method === 'delete') {
        router.delete(url, options);
    } else {
        router.post(url, {}, options);
    }
}

function stateLabel(state) {
    return {
        installed_inactive: 'Installed (inactive)',
        active: 'Active (technical)',
        uninstalled_retained: 'Uninstalled, data kept',
    }[state] ?? null;
}

/* Avatar tone is derived from the folder name, so a plugin keeps its colour across visits. */
function pluginTone(folder) {
    let hash = 0;
    for (const char of folder) {
        hash = (hash * 31 + char.charCodeAt(0)) >>> 0;
    }
    return `psd-avatar--tone-${(hash % 6) + 1}`;
}

/* Permanent delete: only for uninstalled plugins, and only after the key is typed exactly. */
const purgeTarget = ref(null);
const purgeConfirm = ref('');
const purgeBusy = ref(false);
const purgeError = computed(() => page.props.errors?.purge ?? page.props.errors?.confirm ?? null);

function canPurge(plugin) {
    return plugin.state === 'uninstalled_retained';
}

function openPurge(plugin) {
    purgeTarget.value = plugin;
    purgeConfirm.value = '';
}

function closePurge() {
    if (!purgeBusy.value) {
        purgeTarget.value = null;
    }
}

function submitPurge() {
    if (!purgeTarget.value || purgeBusy.value || purgeConfirm.value !== purgeTarget.value.key) {
        return;
    }

    purgeBusy.value = true;
    router.delete(`/admin/plugins/${purgeTarget.value.key}/data`, {
        data: { confirm: purgeConfirm.value },
        preserveScroll: true,
        onSuccess: () => {
            purgeTarget.value = null;
        },
        onFinish: () => {
            purgeBusy.value = false;
        },
    });
}

function uninstall(plugin) {
    if (pending.value.has(plugin.key)) {
        return;
    }

    if (!window.confirm(`Uninstall ${plugin.key}? Its files are removed. Its version history and audit records are kept.`)) {
        return;
    }

    pending.value.add(plugin.key);
    router.delete(`/admin/plugins/${plugin.key}/install`, {
        preserveScroll: true,
        onFinish: () => pending.value.delete(plugin.key),
    });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                Plugin manifests found in the plugins folder. Changing intent only records what an administrator
                asked for. Nothing is installed, activated or run from here.
            </p>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Plugin totals">
        <PsdStatCard label="Total plugins" :value="stats.total ?? 0" hint="Manifests and retained records" icon="plugins" tone="blue" />
        <PsdStatCard label="Valid" :value="stats.valid ?? 0" hint="Pass manifest and file checks" icon="check" tone="amber" />
        <PsdStatCard label="Active" :value="stats.active ?? 0" hint="Technically active right now" icon="dashboard" tone="green" />
        <PsdStatCard label="Data kept" :value="stats.retained ?? 0" hint="Uninstalled, history retained" icon="restore" tone="violet" />
    </section>

    <section v-if="canManage" class="psd-panel mb-4" aria-labelledby="package-heading">
        <h2 id="package-heading" class="psd-panel__title">Verify a plugin package</h2>
        <p class="text-body-secondary">
            Checks the signature, manifest and file hashes. Nothing is extracted to the plugins folder, installed or run.
            To reinstall an uninstalled plugin, verify its package here and install it again.
        </p>
        <form novalidate @submit.prevent="verifyPackage">
            <PsdField id="package" label="Package (.zip)" :error="packageForm.errors.package" required>
                <template #default="slotProps">
                    <input
                        v-bind="slotProps"
                        type="file"
                        class="form-control"
                        accept=".zip,application/zip"
                        required
                        :disabled="packageForm.processing"
                        @change="packageForm.package = $event.target.files[0] ?? null"
                    />
                </template>
            </PsdField>
            <PsdButton type="submit" :loading="packageForm.processing" loading-label="Verifying">Verify package</PsdButton>
        </form>

        <div v-if="packageReport" class="alert alert-success mt-3 mb-0" role="status">
            <p class="psd-alert__label mb-1">Package verified</p>
            <p class="mb-0">
                <code>{{ packageReport.key }}</code> {{ packageReport.version }} by publisher
                <code>{{ packageReport.publisher }}</code>, {{ packageReport.files }} files,
                {{ packageReport.bytes }} bytes. Nothing was installed.
            </p>
            <p class="mb-0 mt-1 small">
                SHA-256: <code class="text-break">{{ packageReport.digest }}</code>
            </p>
            <p class="mb-0 mt-1 small">
                Staged privately as <code>{{ packageReport.staging_id }}</code>. Staged copies are removed by
                <code>plugins:clean-staging</code>.
            </p>

            <form v-if="canManage" novalidate class="mt-3" @submit.prevent="installPackage">
                <PsdButton type="submit" :loading="installing" loading-label="Installing">Install as inactive</PsdButton>
                <p class="small text-body-secondary mt-2 mb-0">
                    Files are written into the plugins folder and recorded as installed but disabled.
                    Nothing is activated or run.
                </p>
                <p v-if="page.props.errors?.package" class="text-danger small mt-2 mb-0" role="alert">
                    {{ page.props.errors.package }}
                </p>
            </form>
        </div>
    </section>

    <div v-if="page.props.errors?.plugin" class="alert alert-danger" role="alert">
        {{ page.props.errors.plugin }}
    </div>

    <div v-if="plugins.length === 0" class="psd-panel px-4 py-4">
        <p class="mb-0">No plugin manifests were found.</p>
    </div>

    <section v-else class="psd-data-card" aria-label="Plugin list">
        <div class="psd-table-wrap psd-table-wrap--flat">
        <table class="table psd-table psd-table--colour">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Key</th>
                    <th scope="col">Version</th>
                    <th scope="col">Status</th>
                    <th scope="col">Intent</th>
                    <th scope="col">Notes</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="plugin in plugins" :key="plugin.folder">
                    <td class="psd-plugin-name">
                        <span class="psd-avatar" :class="pluginTone(plugin.folder)" aria-hidden="true">{{ (plugin.name ?? plugin.folder).charAt(0).toUpperCase() }}</span>
                        <span>{{ plugin.name ?? plugin.folder }}</span>
                    </td>
                    <td><code>{{ plugin.key ?? plugin.folder }}</code></td>
                    <td>{{ plugin.version ?? '—' }}</td>
                    <td>
                        <PsdBadge v-if="plugin.valid" variant="success" label="Status">Valid</PsdBadge>
                        <PsdBadge v-else variant="danger" label="Status">Invalid</PsdBadge>
                        <div v-if="stateLabel(plugin.state)" class="small text-body-secondary mt-1">
                            {{ stateLabel(plugin.state) }}
                        </div>
                    </td>
                    <td>
                        <template v-if="plugin.valid">
                        <div class="psd-plugin-actions">
                            <PsdBadge :variant="plugin.intent === 'enabled' ? 'primary' : 'secondary'" label="Intent">
                                {{ plugin.intent === 'enabled' ? 'Enabled' : 'Disabled' }}
                            </PsdBadge>
                            <PsdButton
                                v-if="canManage"
                                size="sm"
                                variant="outline-secondary"
                                :loading="pending.has(plugin.key)"
                                loading-label="Saving"
                                @click="changeIntent(plugin)"
                            >
                                {{ plugin.intent === 'enabled' ? 'Disable' : 'Enable' }}
                            </PsdButton>
                            <PsdButton
                                v-if="canManage && canActivate(plugin)"
                                size="sm"
                                variant="outline-primary"
                                :loading="pending.has(plugin.key)"
                                loading-label="Activating"
                                @click="changeActivation(plugin, 'post')"
                            >
                                Activate
                            </PsdButton>
                            <PsdButton
                                v-if="canManage && canDeactivate(plugin)"
                                size="sm"
                                variant="outline-secondary"
                                :loading="pending.has(plugin.key)"
                                loading-label="Deactivating"
                                @click="changeActivation(plugin, 'delete')"
                            >
                                Deactivate
                            </PsdButton>
                            <PsdButton
                                v-if="canManage && canUninstall(plugin)"
                                size="sm"
                                variant="outline-danger"
                                :loading="pending.has(plugin.key)"
                                loading-label="Uninstalling"
                                @click="uninstall(plugin)"
                            >
                                Uninstall
                            </PsdButton>
                        </div>
                        </template>
                        <template v-else>
                            <PsdButton
                                v-if="canManage && canPurge(plugin)"
                                size="sm"
                                variant="outline-danger"
                                @click="openPurge(plugin)"
                            >
                                Delete permanently
                            </PsdButton>
                            <span v-else class="text-body-secondary">Not available</span>
                        </template>
                    </td>
                    <td>
                        <ul v-if="plugin.errors.length > 0" class="mb-0 ps-3">
                            <li v-for="error in plugin.errors" :key="error">{{ error }}</li>
                        </ul>
                        <span v-else class="text-body-secondary">{{ plugin.description ?? 'No description.' }}</span>
                        <ul v-if="plugin.pages && plugin.pages.length > 0" class="list-unstyled small mt-2 mb-0">
                            <li v-for="page in plugin.pages" :key="page">
                                <Link :href="`/admin/plugin-pages/${plugin.key}/${page}`">Open {{ page }}</Link>
                            </li>
                        </ul>
                        <p v-if="isRetained(plugin)" class="small mt-2 mb-0">
                            To reinstall, verify the same package above and install it as inactive. The same version
                            with the same package, or a newer version, is accepted. Nothing is activated.
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </section>

    <div v-if="purgeTarget" class="psd-overlay" @click.self="closePurge">
        <div class="psd-dialog" role="dialog" aria-modal="true" aria-labelledby="purge-title">
            <h2 id="purge-title" class="psd-dialog__title">Delete {{ purgeTarget.key }} permanently?</h2>
            <p class="psd-dialog__message">
                This removes the plugin record and its version history. It cannot be undone. Audit records are kept.
                Type <code>{{ purgeTarget.key }}</code> to confirm.
            </p>
            <input v-model="purgeConfirm" type="text" class="form-control mb-3" autocomplete="off"
                :placeholder="purgeTarget.key" :aria-label="`Type ${purgeTarget.key} to confirm`">
            <p v-if="purgeError" class="text-danger small mb-3">{{ purgeError }}</p>
            <div class="psd-dialog__actions">
                <button type="button" class="btn btn-outline-secondary" :disabled="purgeBusy" @click="closePurge">Cancel</button>
                <button type="button" class="btn btn-danger" :disabled="purgeBusy || purgeConfirm !== purgeTarget.key"
                    @click="submitPurge">Delete permanently</button>
            </div>
        </div>
    </div>
</template>
