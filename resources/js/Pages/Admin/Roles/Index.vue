<script setup>
/**
 * Roles list.
 *
 * Search, status filter, sorting and paging go through the server. Bulk actions
 * and row actions post to the server, which enforces every guard (protected roles,
 * assigned roles, core.role.define). The client only hides or disables controls that
 * the server would refuse.
 */
import { computed, reactive, ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';
import ShellIcon from '../../../Components/AdminShell/ShellIcon.vue';
import PsdConfirm from '../../../Components/Feedback/PsdConfirm.vue';

const props = defineProps({
    title: { type: String, required: true },
    stats: { type: Object, default: () => ({}) },
    roles: { type: Array, required: true },
    pagination: { type: Object, required: true },
    filters: { type: Object, required: true },
});

const STATUS_TABS = [
    { value: 'all', label: 'All' },
    { value: 'active', label: 'Active' },
    { value: 'disabled', label: 'Disabled' },
    { value: 'trash', label: 'Trash' },
];
const PER_PAGE_OPTIONS = [5, 10, 25, 50];

const page = usePage();
const inTrash = computed(() => props.filters.status === 'trash');

/* ---- CSV import: preview is read-only on the server; Import applies the reviewed rows only. ---- */
const importFile = ref(null);
const importBusy = ref(false);
const importReport = computed(() => page.props.flash?.role_import ?? null);

function previewImport() {
    const file = importFile.value?.files?.[0];

    if (!file) {
        return;
    }

    const data = new FormData();
    data.append('file', file);

    router.post('/admin/roles/import/preview', data, {
        preserveScroll: true,
        onStart: () => { importBusy.value = true; },
        onFinish: () => { importBusy.value = false; },
    });
}

function applyImport() {
    router.post('/admin/roles/import', {}, { preserveScroll: true });
}

/* ---- Search, filters, sort and pages all go through the server. ---- */
const search = ref(props.filters.q);
let searchTimer = null;

watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => go({ page: 1 }), 350);
});

function go(overrides = {}) {
    router.get('/admin/roles', {
        q: search.value,
        status: props.filters.status,
        sort: props.filters.sort,
        dir: props.filters.dir,
        per_page: props.filters.per_page,
        page: props.pagination.current,
        ...overrides,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function setStatus(status) {
    go({ status, page: 1 });
}

function sortBy(key) {
    if (props.filters.sort === key) {
        go({ dir: props.filters.dir === 'asc' ? 'desc' : 'asc', page: 1 });
    } else {
        go({ sort: key, dir: 'asc', page: 1 });
    }
}

function ariaSort(key) {
    if (props.filters.sort !== key) return 'none';
    return props.filters.dir === 'asc' ? 'ascending' : 'descending';
}

function sortMark(key) {
    if (props.filters.sort !== key) return '↕';
    return props.filters.dir === 'asc' ? '▲' : '▼';
}

/* ---- Selection. Protected roles cannot be changed here, so they cannot be selected. ---- */
const selected = ref([]);
const selectableRoles = computed(() => props.roles.filter((role) => !role.protected));
const allOnPageSelected = computed(() => selectableRoles.value.length > 0 && selected.value.length === selectableRoles.value.length);

watch(() => props.roles, () => {
    selected.value = [];
});

function toggleAll() {
    selected.value = allOnPageSelected.value ? [] : selectableRoles.value.map((role) => role.id);
}

/* ---- Actions. Changes that remove access always open the confirmation dialog first. ---- */
const pending = ref(null);
const busy = ref(false);

function runBulk(action, ids) {
    busy.value = true;
    router.post('/admin/roles/bulk-status', { ids, action }, {
        preserveScroll: true,
        onSuccess: () => {
            selected.value = [];
        },
        onFinish: () => {
            busy.value = false;
            pending.value = null;
        },
    });
}

function askTrash(ids) {
    pending.value = {
        title: ids.length === 1 ? 'Move this role to Trash?' : `Move ${ids.length} roles to Trash?`,
        message: 'A trashed role grants no permissions. Roles that still have users cannot be trashed. You can restore them from Trash.',
        confirmLabel: 'Move to Trash',
        variant: 'danger',
        run: () => runBulk('trash', ids),
    };
}

function askRestore(ids) {
    pending.value = {
        title: ids.length === 1 ? 'Restore this role?' : `Restore ${ids.length} roles?`,
        message: 'Restored roles return to the status they had before they were trashed.',
        confirmLabel: 'Restore',
        variant: 'primary',
        run: () => runBulk('restore', ids),
    };
}

function askDisable(ids) {
    pending.value = {
        title: ids.length === 1 ? 'Disable this role?' : `Disable ${ids.length} roles?`,
        message: 'Users who hold a disabled role lose its permissions until it is enabled again.',
        confirmLabel: 'Disable',
        variant: 'danger',
        run: () => runBulk('disable', ids),
    };
}

function confirmPending() {
    pending.value?.run();
}

function cancelPending() {
    if (!busy.value) pending.value = null;
}

function canChangeStatus(role) {
    return !role.protected && !role.trashed;
}

function canTrash(role) {
    return canChangeStatus(role) && role.user_count === 0;
}

function statusClass(status) {
    return status === 'active' ? 'psd-pill--success' : 'psd-pill--muted';
}

/* ---- Columns. The choice is remembered per browser; the role name and actions always show. ---- */
const COLUMN_KEY = 'psd.roles.columns';
const columnDefaults = { id: true, status: true, permissions: true, users: true };
const columns = reactive(loadColumns());
const columnMenuOpen = ref(false);
const columnList = [
    { key: 'id', label: 'ID' },
    { key: 'status', label: 'Status' },
    { key: 'permissions', label: 'Permissions' },
    { key: 'users', label: 'Users' },
];

function loadColumns() {
    try {
        return { ...columnDefaults, ...JSON.parse(localStorage.getItem(COLUMN_KEY) || '{}') };
    } catch {
        return { ...columnDefaults };
    }
}

watch(columns, (value) => {
    try {
        localStorage.setItem(COLUMN_KEY, JSON.stringify(value));
    } catch {
        /* Storage can be unavailable; the choice then lasts for this page only. */
    }
}, { deep: true });

/* SL numbers run across pages: the first row of page 2 at 10 per page is 11. */
const slOffset = computed(() => (props.pagination.current - 1) * Number(props.filters.per_page));

/* Checkbox, SL, role name and actions are always shown; the rest follow the menu. */
const columnCount = computed(() => 4 + columnList.filter((column) => columns[column.key]).length);

/* ---- Header and toolbar actions. ---- */
const exportUrl = computed(() => {
    const params = new URLSearchParams({
        q: search.value,
        status: props.filters.status,
        sort: props.filters.sort,
        dir: props.filters.dir,
    });
    return `/admin/roles/export?${params.toString()}`;
});

function refresh() {
    router.reload({ preserveScroll: true });
}

function goBack() {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        router.visit('/admin/roles');
    }
}

/* ---- Permanent delete: only for trashed roles, and only after the role key is typed exactly. ---- */
const purgeTarget = ref(null);
const purgeConfirm = ref('');
const purgeBusy = ref(false);
const purgeError = computed(() => page.props.errors?.confirm ?? page.props.errors?.role ?? null);

function openPurge(role) {
    purgeTarget.value = role;
    purgeConfirm.value = '';
}

function closePurge() {
    if (!purgeBusy.value) {
        purgeTarget.value = null;
    }
}

function submitPurge() {
    if (!purgeTarget.value || purgeBusy.value || purgeConfirm.value !== purgeTarget.value.role_key) {
        return;
    }

    purgeBusy.value = true;
    router.delete(`/admin/roles/${purgeTarget.value.id}/purge`, {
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
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary" title="Go back" aria-label="Go back" @click="goBack">
                <ShellIcon name="back" /> <span>Back</span>
            </button>
            <button type="button" class="btn btn-outline-secondary" title="Refresh the list" aria-label="Refresh the list" @click="refresh">
                <ShellIcon name="refresh" /> <span>Refresh</span>
            </button>
            <Link href="/admin/roles/create" class="btn btn-primary">New role</Link>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Role totals">
        <PsdStatCard label="Total roles" :value="stats.total ?? 0" hint="Roles, excluding Trash" icon="lock" tone="amber" />
        <PsdStatCard label="Active roles" :value="stats.active ?? 0" hint="Roles that can be granted" icon="check" tone="violet" />
        <PsdStatCard label="Protected roles" :value="stats.protected ?? 0" hint="System roles that cannot be changed" icon="warning" tone="blue" />
        <PsdStatCard label="Trash" :value="stats.trash ?? 0" hint="Trashed, restorable" icon="trash" tone="green" />
    </section>

    <section class="psd-data-card mb-4" aria-label="Import roles from CSV">
        <h2 class="h6 mb-1">Import roles from CSV</h2>
        <p class="text-body-secondary small mb-3">
            Header row: <code>role_key,status,permissions</code>. Separate permissions with semicolons, for example
            <code>core.user.read;core.role.define</code>. Existing keys are skipped, never changed. Up to 100 rows, 512 KB.
        </p>

        <div class="d-flex flex-wrap gap-2 align-items-center">
            <input ref="importFile" type="file" accept=".csv,text/csv" class="form-control form-control-sm w-auto"
                aria-label="Roles CSV file" :disabled="importBusy">
            <button type="button" class="btn btn-sm btn-outline-primary" :disabled="importBusy" @click="previewImport">
                <span v-if="importBusy" class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                <span>Preview</span>
            </button>
        </div>

        <div v-if="importReport?.error" class="alert alert-danger mt-3 mb-0 small" role="alert">{{ importReport.error }}</div>

        <div v-else-if="importReport" class="mt-3">
            <p class="small mb-2">
                <strong>{{ importReport.counts.create }}</strong> to create,
                <strong>{{ importReport.counts.skip }}</strong> to skip,
                <strong>{{ importReport.counts.error }}</strong> with errors.
            </p>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-2">
                    <caption class="visually-hidden">Preview of the CSV rows</caption>
                    <thead>
                        <tr>
                            <th scope="col">Line</th>
                            <th scope="col">Role key</th>
                            <th scope="col">Status</th>
                            <th scope="col">Permissions</th>
                            <th scope="col">Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="row in importReport.rows" :key="row.line">
                            <td>{{ row.line }}</td>
                            <td><code>{{ row.role_key }}</code></td>
                            <td>{{ row.status }}</td>
                            <td>{{ row.permissions.join(', ') || '—' }}</td>
                            <td :class="row.result === 'error' ? 'text-danger' : (row.result === 'skip' ? 'text-warning' : 'text-success')">
                                {{ row.message }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button v-if="importReport.counts.create > 0" type="button" class="btn btn-sm btn-primary"
                @click="applyImport">
                Import {{ importReport.counts.create }} role(s)
            </button>
            <p v-else class="small text-body-secondary mb-0">Nothing to import. Fix the errors and preview again.</p>
        </div>
    </section>

    <section class="psd-data-card" aria-label="Role list">
        <div class="psd-toolbar">
            <div class="psd-search">
                <ShellIcon name="search" />
                <input v-model="search" type="search" class="form-control" placeholder="Search role key"
                    aria-label="Search roles">
            </div>

            <div class="btn-group" role="group" aria-label="Filter by status">
                <button v-for="tab in STATUS_TABS" :key="tab.value" type="button" class="btn btn-sm"
                    :class="filters.status === tab.value ? 'btn-primary' : 'btn-outline-secondary'"
                    :aria-pressed="filters.status === tab.value ? 'true' : 'false'" @click="setStatus(tab.value)">
                    {{ tab.label }}
                </button>
            </div>

            <label class="psd-toolbar__field">
                <span class="visually-hidden">Rows per page</span>
                <select class="form-select form-select-sm" :value="filters.per_page"
                    @change="go({ per_page: Number($event.target.value), page: 1 })">
                    <option v-for="size in PER_PAGE_OPTIONS" :key="size" :value="size">Show {{ size }}</option>
                </select>
            </label>

            <div class="psd-toolbar__columns">
                <button type="button" class="btn btn-sm btn-outline-secondary" :aria-expanded="columnMenuOpen ? 'true' : 'false'"
                    title="Show or hide columns" @click="columnMenuOpen = !columnMenuOpen">
                    <ShellIcon name="columns" /> <span>Columns</span>
                </button>
                <div v-if="columnMenuOpen" class="psd-columns-menu">
                    <label v-for="col in columnList" :key="col.key" class="form-check">
                        <input v-model="columns[col.key]" class="form-check-input" type="checkbox">
                        <span class="form-check-label">{{ col.label }}</span>
                    </label>
                </div>
            </div>

            <a class="btn btn-sm btn-outline-secondary" :href="exportUrl" title="Download the current list as CSV">
                <ShellIcon name="download" /> <span>Export CSV</span>
            </a>
        </div>

        <div v-if="selected.length" class="psd-bulkbar" role="region" aria-label="Selected roles">
            <span>{{ selected.length }} selected</span>
            <div class="d-flex gap-2 flex-wrap">
                <button v-if="inTrash" type="button" class="btn btn-sm btn-outline-success"
                    @click="askRestore(selected)">
                    <ShellIcon name="restore" /> <span>Restore</span>
                </button>
                <template v-else>
                    <button type="button" class="btn btn-sm btn-outline-warning" @click="askDisable(selected)">
                        <ShellIcon name="ban" /> <span>Disable</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" @click="askTrash(selected)">
                        <ShellIcon name="trash" /> <span>Move to Trash</span>
                    </button>
                </template>
                <button type="button" class="btn btn-sm btn-outline-secondary" @click="selected = []">
                    <ShellIcon name="close" /> <span>Clear</span>
                </button>
            </div>
        </div>

        <div class="psd-table-wrap psd-table-wrap--flat">
            <table class="table psd-table psd-table--striped psd-table--colour">
                <thead>
                    <tr>
                        <th scope="col" class="psd-check">
                            <input type="checkbox" class="form-check-input" :checked="allOnPageSelected"
                                :disabled="selectableRoles.length === 0" aria-label="Select all on this page"
                                @change="toggleAll">
                        </th>
                        <th scope="col" class="text-center">SL</th>
                        <th scope="col" :aria-sort="ariaSort('role_key')">
                            <button type="button" class="psd-sort" @click="sortBy('role_key')">
                                Role <span class="psd-sort__mark" aria-hidden="true">{{ sortMark('role_key') }}</span>
                            </button>
                        </th>
                        <th v-if="columns.status" scope="col" :aria-sort="ariaSort('status')">
                            <button type="button" class="psd-sort" @click="sortBy('status')">
                                Status <span class="psd-sort__mark" aria-hidden="true">{{ sortMark('status') }}</span>
                            </button>
                        </th>
                        <th v-if="columns.permissions" scope="col" class="text-end">Permissions</th>
                        <th v-if="columns.users" scope="col" class="text-end">Users</th>
                        <th v-if="columns.id" scope="col" class="text-end" :aria-sort="ariaSort('id')">
                            <button type="button" class="psd-sort psd-sort--end" @click="sortBy('id')">
                                ID <span class="psd-sort__mark" aria-hidden="true">{{ sortMark('id') }}</span>
                            </button>
                        </th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(role, index) in roles" :key="role.id" :class="{ 'table-active': selected.includes(role.id) }">
                        <td class="psd-check">
                            <input v-model="selected" type="checkbox" class="form-check-input" :value="role.id"
                                :disabled="role.protected" :aria-label="`Select ${role.role_key}`">
                        </td>
                        <td class="text-center fw-bold">{{ slOffset + index + 1 }}</td>
                        <td>
                            <Link v-if="!role.trashed" :href="`/admin/roles/${role.id}`"><code class="psd-role-key">{{ role.role_key }}</code></Link>
                            <code v-else class="psd-role-key">{{ role.role_key }}</code>
                            <span v-if="role.protected" class="psd-pill psd-pill--muted ms-2">protected</span>
                            <span v-if="role.trashed" class="psd-pill psd-pill--danger ms-2">trashed</span>
                        </td>
                        <td v-if="columns.status">
                            <span class="psd-pill" :class="statusClass(role.status)">{{ role.status }}</span>
                        </td>
                        <td v-if="columns.permissions" class="text-end text-body-secondary">{{ role.permission_count }}</td>
                        <td v-if="columns.users" class="text-end text-body-secondary">{{ role.user_count }}</td>
                        <td v-if="columns.id" class="text-end text-body-secondary">#{{ role.id }}</td>
                        <td class="text-end text-nowrap">
                            <div class="psd-row-actions" role="group" :aria-label="`Actions for ${role.role_key}`">
                                <Link v-if="!role.trashed" :href="`/admin/roles/${role.id}`" class="btn btn-sm btn-outline-primary"
                                    :title="`Edit ${role.role_key}`" :aria-label="`Edit ${role.role_key}`">
                                    <ShellIcon name="edit" />
                                </Link>
                                <button v-if="canChangeStatus(role) && role.status === 'active'" type="button"
                                    class="btn btn-sm btn-outline-warning" title="Disable role"
                                    :aria-label="`Disable ${role.role_key}`" @click="askDisable([role.id])">
                                    <ShellIcon name="ban" />
                                </button>
                                <button v-if="canChangeStatus(role) && role.status === 'disabled'" type="button"
                                    class="btn btn-sm btn-outline-success" title="Enable role"
                                    :aria-label="`Enable ${role.role_key}`"
                                    @click="runBulk('enable', [role.id])">
                                    <ShellIcon name="check" />
                                </button>
                                <button v-if="canChangeStatus(role)" type="button" class="btn btn-sm btn-outline-danger"
                                    :disabled="!canTrash(role)"
                                    :title="canTrash(role) ? 'Move to Trash' : 'Remove users from this role first'"
                                    :aria-label="`Move ${role.role_key} to Trash`" @click="askTrash([role.id])">
                                    <ShellIcon name="trash" />
                                </button>
                                <button v-if="role.trashed" type="button" class="btn btn-sm btn-outline-success"
                                    title="Restore role" :aria-label="`Restore ${role.role_key}`"
                                    @click="askRestore([role.id])">
                                    <ShellIcon name="restore" />
                                </button>
                                <button v-if="role.trashed" type="button" class="btn btn-sm btn-outline-danger"
                                    title="Delete permanently" :aria-label="`Delete ${role.role_key} permanently`"
                                    @click="openPurge(role)">
                                    <ShellIcon name="close" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="roles.length === 0">
                        <td :colspan="columnCount" class="psd-empty">
                            {{ filters.q ? 'No roles match this search.' : (inTrash ? 'Trash is empty.' : 'No roles yet.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav class="psd-pager" aria-label="Roles pages">
            <span class="psd-pager__summary">
                Showing {{ pagination.from }}–{{ pagination.to }} of {{ pagination.total }}
            </span>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" :disabled="pagination.current <= 1"
                    @click="go({ page: pagination.current - 1 })">Previous</button>
                <span class="psd-pager__page">Page {{ pagination.current }} of {{ pagination.last }}</span>
                <button type="button" class="btn btn-sm btn-outline-secondary" :disabled="pagination.current >= pagination.last"
                    @click="go({ page: pagination.current + 1 })">Next</button>
            </div>
        </nav>
    </section>

    <div v-if="purgeTarget" class="psd-overlay" @click.self="closePurge">
        <div class="psd-dialog" role="dialog" aria-modal="true" aria-labelledby="purge-role-title">
            <h2 id="purge-role-title" class="psd-dialog__title">Delete {{ purgeTarget.role_key }} permanently?</h2>
            <p class="psd-dialog__message">
                This removes the role and its permission links. It cannot be undone. Type
                <code>{{ purgeTarget.role_key }}</code> to confirm.
            </p>
            <input v-model="purgeConfirm" type="text" class="form-control mb-3" autocomplete="off"
                :placeholder="purgeTarget.role_key" :aria-label="`Type ${purgeTarget.role_key} to confirm`">
            <p v-if="purgeError" class="text-danger small mb-3">{{ purgeError }}</p>
            <div class="psd-dialog__actions">
                <button type="button" class="btn btn-outline-secondary" :disabled="purgeBusy" @click="closePurge">Cancel</button>
                <button type="button" class="btn btn-danger" :disabled="purgeBusy || purgeConfirm !== purgeTarget.role_key"
                    @click="submitPurge">Delete permanently</button>
            </div>
        </div>
    </div>

    <PsdConfirm
        :open="pending !== null"
        :title="pending?.title ?? ''"
        :message="pending?.message ?? ''"
        :confirm-label="pending?.confirmLabel ?? 'Confirm'"
        :variant="pending?.variant ?? 'primary'"
        :busy="busy"
        @confirm="confirmPending"
        @cancel="cancelPending"
    />
</template>
