<script setup>
/**
 * Audit log.
 *
 * Read-only view of recorded events. The event filter and the newer/older
 * links both go through the server, so pagination and filtering stay in the
 * server's control. Context is shown as key/value chips for readability; the
 * stored JSON is never rendered as HTML.
 */
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';

const props = defineProps({
    title: { type: String, required: true },
    stats: { type: Object, required: true },
    events: { type: Array, required: true },
    filter: { type: Object, required: true },
    eventKeys: { type: Array, required: true },
    pagination: { type: Object, required: true },
});

const PER_PAGE_OPTIONS = [5, 10, 25, 50];

const selected = ref(props.filter.event ?? '');

// Every filter and page change goes through the server, so the URL always reflects the current view.
function go(overrides = {}) {
    router.get('/admin/audit', {
        event: selected.value,
        per_page: props.filter.per_page,
        page: props.pagination.current,
        ...overrides,
    }, { preserveState: true, preserveScroll: true, replace: true });
}

function applyFilter() {
    go({ page: 1 });
}

// SL numbers run across pages: the first row of page 2 at 10 per page is 11.
const slOffset = computed(() => (props.pagination.current - 1) * Number(props.filter.per_page));

function outcomeClass(outcome) {
    return {
        success: 'psd-pill--success',
        denied: 'psd-pill--warning',
        failure: 'psd-pill--danger',
    }[outcome] ?? '';
}

/* Returns [key, value] pairs from the stored JSON context; malformed context yields none. */
function contextEntries(json) {
    try {
        return Object.entries(JSON.parse(json));
    } catch {
        return [];
    }
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">Every change to users and roles, newest first.</p>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Audit totals">
        <PsdStatCard label="Total events" :value="stats.total ?? 0" hint="Every recorded event" icon="audit" tone="violet" />
        <PsdStatCard label="Successful" :value="stats.success ?? 0" hint="Completed changes" icon="check" tone="blue" />
        <PsdStatCard label="Denied" :value="stats.denied ?? 0" hint="Blocked by permission rules" icon="lock" tone="green" />
        <PsdStatCard label="Failed" :value="stats.failure ?? 0" hint="Did not complete" icon="warning" tone="amber" />
    </section>

    <section class="psd-data-card" aria-label="Audit events">
        <div class="psd-toolbar">
            <label for="audit-event" class="psd-audit-filter__label">Event</label>
            <select id="audit-event" v-model="selected" class="form-select psd-audit-filter__select" @change="applyFilter">
                <option value="">All events</option>
                <option v-for="key in eventKeys" :key="key" :value="key">{{ key }}</option>
            </select>

            <label class="psd-toolbar__field ms-auto">
                <span class="visually-hidden">Rows per page</span>
                <select class="form-select form-select-sm" :value="filter.per_page"
                    @change="go({ per_page: Number($event.target.value), page: 1 })">
                    <option v-for="size in PER_PAGE_OPTIONS" :key="size" :value="size">Show {{ size }}</option>
                </select>
            </label>
        </div>

        <div class="psd-table-wrap psd-table-wrap--flat">
            <table class="table psd-table psd-table--striped psd-table--colour">
                <thead>
                    <tr>
                        <th scope="col" class="text-center">SL</th>
                        <th scope="col">When</th>
                        <th scope="col">Actor</th>
                        <th scope="col">Event</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Outcome</th>
                        <th scope="col">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(e, index) in events" :key="e.id">
                        <td class="text-center text-body-secondary">{{ slOffset + index + 1 }}</td>
                        <td class="text-nowrap psd-audit-time">{{ e.occurred_at }}</td>
                        <td class="psd-audit-actor">{{ e.actor }}</td>
                        <td><code class="psd-audit-event">{{ e.event_key }}</code></td>
                        <td class="psd-audit-subject">{{ e.subject_ref }}</td>
                        <td><span class="psd-pill" :class="outcomeClass(e.outcome)">{{ e.outcome }}</span></td>
                        <td>
                            <div class="psd-chips">
                                <span v-for="[key, value] in contextEntries(e.context)" :key="key" class="psd-chip">
                                    <span class="psd-chip__key">{{ key }}</span>
                                    <span class="psd-chip__value">{{ value }}</span>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="events.length === 0">
                        <td colspan="7" class="psd-empty">No audit events yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav class="psd-pager" aria-label="Audit pages">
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
</template>
