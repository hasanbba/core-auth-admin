<script setup>
/**
 * Audit log.
 *
 * Read-only view of recorded events. The event filter and the newer/older
 * links both go through the server, so pagination and filtering stay in the
 * server's control. Context is shown as key/value chips for readability; the
 * stored JSON is never rendered as HTML.
 */
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';

const props = defineProps({
    title: { type: String, required: true },
    stats: { type: Object, required: true },
    events: { type: Array, required: true },
    filter: { type: Object, required: true },
    eventKeys: { type: Array, required: true },
    prevUrl: { type: String, default: null },
    nextUrl: { type: String, default: null },
});

const selected = ref(props.filter.event ?? '');

function applyFilter() {
    router.get('/admin/audit', selected.value ? { event: selected.value } : {}, { preserveState: true });
}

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
        </div>

        <div class="psd-table-wrap psd-table-wrap--flat">
            <table class="table psd-table psd-table--striped psd-table--colour">
                <thead>
                    <tr>
                        <th scope="col">When</th>
                        <th scope="col">Actor</th>
                        <th scope="col">Event</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Outcome</th>
                        <th scope="col">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="e in events" :key="e.id">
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
                        <td colspan="6" class="psd-empty">No audit events yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav class="psd-pager" aria-label="Pagination">
            <Link v-if="prevUrl" :href="prevUrl" class="btn btn-outline-secondary btn-sm">← Newer</Link>
            <span v-else></span>
            <Link v-if="nextUrl" :href="nextUrl" class="btn btn-outline-secondary btn-sm">Older →</Link>
        </nav>
    </section>
</template>
