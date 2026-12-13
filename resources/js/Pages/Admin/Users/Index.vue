<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';
import ShellIcon from '../../../Components/AdminShell/ShellIcon.vue';
import PsdConfirm from '../../../Components/Feedback/PsdConfirm.vue';

const props = defineProps({
    title: { type: String, required: true },
    stats: { type: Object, default: () => ({}) },
    users: { type: Array, required: true },
    pagination: { type: Object, required: true },
    filters: { type: Object, required: true },
    canManage: { type: Boolean, default: false },
    currentUserId: { type: Number, default: null },
});

const STATUS_TABS = [
    { value: 'all', label: 'All' },
    { value: 'active', label: 'Active' },
    { value: 'disabled', label: 'Disabled' },
    { value: 'trash', label: 'Trash' },
];
const PER_PAGE_OPTIONS = [5, 10, 25, 50];
const COLUMN_KEY = 'psd.users.columns';

/* Column visibility is remembered per browser. Username and email are optional. */
const columnDefaults = { username: true, email: false, status: true, id: true };
const columns = reactive(loadColumns());
const columnMenuOpen = ref(false);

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

/* ---- Search, filters, sort and pages all go through the server. ---- */
const search = ref(props.filters.q);
let searchTimer = null;

watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => go({ page: 1 }), 350);
});

function go(overrides = {}) {
    router.get('/admin/users', {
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

const exportUrl = computed(() => {
    const params = new URLSearchParams({
        q: search.value,
        status: props.filters.status,
        sort: props.filters.sort,
        dir: props.filters.dir,
    });
    return `/admin/users/export?${params.toString()}`;
});

/* SL numbers run across pages: the first row of page 2 at 10 per page is 11. */
const slOffset = computed(() => (props.pagination.current - 1) * Number(props.filters.per_page));

/* ---- Header actions: reload keeps the current filters, back returns to the previous page. ---- */
function refresh() {
    router.reload({ preserveScroll: true });
}

function goBack() {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        router.visit('/admin/users');
    }
}

/* ---- Selection. Selection is cleared whenever the list reloads. ---- */
const selected = ref([]);
const selectableCount = computed(() => props.users.filter(canActOn).length);
const allOnPageSelected = computed(() => selectableCount.value > 0 && selected.value.length === selectableCount.value);
const inTrash = computed(() => props.filters.status === 'trash');

watch(() => props.users, () => {
    selected.value = [];
});

/* Select-all skips the current user's own row: the server refuses to deactivate it. */
function toggleAll() {
    selected.value = allOnPageSelected.value ? [] : props.users.filter(canActOn).map((user) => user.id);
}

/* ---- Actions that change accounts always open the confirmation dialog first. ---- */
const pending = ref(null);
const busy = ref(false);

function runAction(url, payload) {
    busy.value = true;
    router.post(url, payload, {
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
        title: ids.length === 1 ? 'Move this account to Trash?' : `Move ${ids.length} accounts to Trash?`,
        message: 'Trashed accounts cannot sign in. Their history is kept, and you can restore them from Trash.',
        confirmLabel: 'Move to Trash',
        variant: 'danger',
        run: () => runAction('/admin/users/bulk-status', { ids, action: 'deactivate' }),
    };
}

function askRestore(ids) {
    pending.value = {
        title: ids.length === 1 ? 'Restore this account?' : `Restore ${ids.length} accounts?`,
        message: 'Restored accounts become active again and can sign in.',
        confirmLabel: 'Restore',
        variant: 'primary',
        run: () => runAction('/admin/users/bulk-status', { ids, action: 'restore' }),
    };
}

function askDisable(user) {
    pending.value = {
        title: `Disable ${user.display_name}?`,
        message: 'A disabled account cannot sign in. It stays in the list and can be enabled again.',
        confirmLabel: 'Disable',
        variant: 'danger',
        run: () => setAccountStatus(user, 'disabled'),
    };
}

function setAccountStatus(user, status) {
    busy.value = true;
    router.patch(`/admin/users/${user.id}`, { display_name: user.display_name, status }, {
        preserveScroll: true,
        onFinish: () => {
            busy.value = false;
            pending.value = null;
        },
    });
}

function confirmPending() {
    pending.value?.run();
}

function cancelPending() {
    if (!busy.value) pending.value = null;
}

/* ---- Preview shows the account summary without leaving the list. ---- */
const preview = ref(null);

function initials(name) {
    return name.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0].toUpperCase()).join('');
}

/* Avatar colour is stable per account, so the same user always gets the same tone. */
function avatarTone(id) {
    return `psd-avatar--tone-${(Math.abs(Number(id)) % 6) + 1}`;
}

function pillClass(status) {
    return {
        active: 'psd-pill--success',
        disabled: 'psd-pill--danger',
        suspended: 'psd-pill--warning',
        deactivated: 'psd-pill--muted',
    }[status] ?? '';
}

function statusLabel(status) {
    return status === 'deactivated' ? 'trashed' : status;
}

function canActOn(user) {
    return props.canManage && user.id !== props.currentUserId;
}

const columnList = [
    { key: 'username', label: 'Username' },
    { key: 'email', label: 'Email' },
    { key: 'status', label: 'Status' },
    { key: 'id', label: 'ID' },
];
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">Accounts that can sign in to this panel.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary" title="Go back" aria-label="Go back" @click="goBack">
                <ShellIcon name="back" /> <span>Back</span>
            </button>
            <button type="button" class="btn btn-outline-secondary" title="Refresh the list" aria-label="Refresh the list" @click="refresh">
                <ShellIcon name="refresh" /> <span>Refresh</span>
            </button>
            <Link v-if="canManage" href="/admin/users/create" class="btn btn-primary">New user</Link>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Account totals">
        <PsdStatCard label="Total users" :value="stats.total ?? 0" hint="Registered accounts" icon="users" tone="green" />
        <PsdStatCard label="Active users" :value="stats.active ?? 0" hint="Enabled to sign in" icon="check" tone="amber" />
        <PsdStatCard label="Disabled users" :value="stats.disabled ?? 0" hint="Currently disabled" icon="ban" tone="violet" />
        <PsdStatCard label="Trash" :value="stats.trash ?? 0" hint="Deactivated, restorable" icon="trash" tone="blue" />
    </section>

    <section class="psd-data-card" aria-label="User list">
    <div class="psd-toolbar">
        <div class="psd-search">
            <ShellIcon name="search" />
            <input v-model="search" type="search" class="form-control" placeholder="Search name, username or email"
                aria-label="Search users">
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

    <div v-if="selected.length" class="psd-bulkbar" role="region" aria-label="Selected accounts">
        <span>{{ selected.length }} selected</span>
        <div class="d-flex gap-2">
            <button v-if="canManage && inTrash" type="button" class="btn btn-sm btn-outline-success psd-icon-btn"
                title="Restore selected" aria-label="Restore selected" @click="askRestore(selected)">
                <ShellIcon name="restore" />
            </button>
            <button v-if="canManage && !inTrash" type="button" class="btn btn-sm btn-outline-danger psd-icon-btn"
                title="Move selected to Trash" aria-label="Move selected to Trash" @click="askTrash(selected)">
                <ShellIcon name="trash" />
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary psd-icon-btn" title="Clear selection"
                aria-label="Clear selection" @click="selected = []">
                <ShellIcon name="close" />
            </button>
        </div>
    </div>

    <div class="psd-table-wrap">
        <table class="table psd-table psd-table--striped psd-table--colour">
            <thead>
                <tr>
                    <th scope="col" class="psd-check">
                        <input type="checkbox" class="form-check-input" :checked="allOnPageSelected"
                            :disabled="selectableCount === 0" aria-label="Select all on this page" @change="toggleAll">
                    </th>
                    <th scope="col" class="text-center">SL</th>
                    <th scope="col" :aria-sort="ariaSort('name')">
                        <button type="button" class="psd-sort" @click="sortBy('name')">
                            Name <span class="psd-sort__mark" aria-hidden="true">{{ filters.sort === 'name' ? (filters.dir === 'asc' ? '▲' : '▼') : '↕' }}</span>
                        </button>
                    </th>
                    <th v-if="columns.username" scope="col">Username</th>
                    <th v-if="columns.email" scope="col">Email</th>
                    <th v-if="columns.status" scope="col" :aria-sort="ariaSort('status')">
                        <button type="button" class="psd-sort" @click="sortBy('status')">
                            Status <span class="psd-sort__mark" aria-hidden="true">{{ filters.sort === 'status' ? (filters.dir === 'asc' ? '▲' : '▼') : '↕' }}</span>
                        </button>
                    </th>
                    <th v-if="columns.id" scope="col" class="text-end" :aria-sort="ariaSort('id')">
                        <button type="button" class="psd-sort psd-sort--end" @click="sortBy('id')">
                            ID <span class="psd-sort__mark" aria-hidden="true">{{ filters.sort === 'id' ? (filters.dir === 'asc' ? '▲' : '▼') : '↕' }}</span>
                        </button>
                    </th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(user, index) in users" :key="user.id" :class="{ 'table-active': selected.includes(user.id) }">
                    <td class="psd-check">
                        <input v-model="selected" type="checkbox" class="form-check-input" :value="user.id"
                            :disabled="!canActOn(user)" :aria-label="`Select ${user.display_name}`">
                    </td>
                    <td class="text-center fw-bold">{{ slOffset + index + 1 }}</td>
                    <td>
                        <img v-if="user.avatar_url" :src="user.avatar_url" alt="" class="psd-avatar psd-avatar--photo">
                        <span v-else class="psd-avatar" :class="avatarTone(user.id)" aria-hidden="true">{{ initials(user.display_name) }}</span>
                        <Link :href="`/admin/users/${user.id}`">{{ user.display_name }}</Link>
                    </td>
                    <td v-if="columns.username" class="text-body-secondary">{{ user.username ?? '—' }}</td>
                    <td v-if="columns.email" class="text-body-secondary">{{ user.email ?? '—' }}</td>
                    <td v-if="columns.status">
                        <span class="psd-pill" :class="pillClass(user.status)">{{ statusLabel(user.status) }}</span>
                    </td>
                    <td v-if="columns.id" class="text-end text-body-secondary">#{{ user.id }}</td>
                    <td class="text-end text-nowrap">
                        <div class="psd-row-actions" role="group" :aria-label="`Actions for ${user.display_name}`">
                            <button type="button" class="btn btn-sm btn-outline-secondary psd-icon-btn"
                                :title="`Preview ${user.display_name}`" :aria-label="`Preview ${user.display_name}`"
                                @click="preview = user"><ShellIcon name="eye" /></button>
                            <Link v-if="canManage" class="btn btn-sm btn-outline-primary psd-icon-btn"
                                :href="`/admin/users/${user.id}#profile`"
                                :title="`Edit ${user.display_name}`" :aria-label="`Edit ${user.display_name}`">
                                <ShellIcon name="edit" />
                            </Link>
                            <button v-if="canActOn(user) && !inTrash && user.status === 'active'" type="button"
                                class="btn btn-sm btn-outline-warning psd-icon-btn" title="Disable account"
                                :aria-label="`Disable ${user.display_name}`" @click="askDisable(user)">
                                <ShellIcon name="ban" />
                            </button>
                            <button v-if="canActOn(user) && !inTrash && user.status === 'disabled'" type="button"
                                class="btn btn-sm btn-outline-success psd-icon-btn" title="Enable account"
                                :aria-label="`Enable ${user.display_name}`" @click="setAccountStatus(user, 'active')">
                                <ShellIcon name="check" />
                            </button>
                            <button v-if="canActOn(user) && !inTrash" type="button"
                                class="btn btn-sm btn-outline-danger psd-icon-btn" title="Move to Trash"
                                :aria-label="`Move ${user.display_name} to Trash`" @click="askTrash([user.id])">
                                <ShellIcon name="trash" />
                            </button>
                            <button v-if="canActOn(user) && inTrash" type="button"
                                class="btn btn-sm btn-outline-success psd-icon-btn" title="Restore account"
                                :aria-label="`Restore ${user.display_name}`" @click="askRestore([user.id])">
                                <ShellIcon name="restore" />
                            </button>
                        </div>
                    </td>
                </tr>
                <tr v-if="users.length === 0">
                    <td :colspan="8" class="psd-empty">
                        {{ filters.q ? 'No accounts match this search.' : (inTrash ? 'Trash is empty.' : 'No users yet.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <nav class="psd-pager" aria-label="Users pages">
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

    <div v-if="preview" class="psd-overlay" @click.self="preview = null">
        <div class="psd-dialog psd-dialog--wide" role="dialog" aria-modal="true" aria-labelledby="psd-preview-title">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img v-if="preview.avatar_url" :src="preview.avatar_url" alt="" class="psd-avatar psd-avatar--lg psd-avatar--photo">
                <span v-else class="psd-avatar psd-avatar--lg" aria-hidden="true">{{ initials(preview.display_name) }}</span>
                <div>
                    <h2 id="psd-preview-title" class="psd-dialog__title mb-0">{{ preview.display_name }}</h2>
                    <span class="psd-pill mt-1" :class="pillClass(preview.status)">{{ statusLabel(preview.status) }}</span>
                </div>
            </div>
            <dl class="psd-preview-list">
                <dt>Username</dt><dd>{{ preview.username ?? '—' }}</dd>
                <dt>Email</dt><dd>{{ preview.email ?? '—' }}</dd>
                <dt>ID</dt><dd>#{{ preview.id }}</dd>
            </dl>
            <div class="psd-dialog__actions">
                <button type="button" class="btn btn-outline-secondary" @click="preview = null">Close</button>
                <Link class="btn btn-primary" :href="`/admin/users/${preview.id}`">Open account</Link>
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
