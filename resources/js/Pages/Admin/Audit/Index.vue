<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    title: { type: String, required: true },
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

function formatContext(json) {
    try {
        return Object.entries(JSON.parse(json))
            .map(([k, v]) => `${k}: ${v}`)
            .join(', ');
    } catch {
        return '';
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

    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <label for="audit-event" class="form-label mb-0 text-body-secondary">Event</label>
        <select id="audit-event" v-model="selected" class="form-select w-auto" @change="applyFilter">
            <option value="">All events</option>
            <option v-for="key in eventKeys" :key="key" :value="key">{{ key }}</option>
        </select>
    </div>

    <div class="psd-table-wrap">
        <table class="table psd-table">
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
                    <td class="text-nowrap text-body-secondary">{{ e.occurred_at }}</td>
                    <td>{{ e.actor }}</td>
                    <td><code>{{ e.event_key }}</code></td>
                    <td>{{ e.subject_ref }}</td>
                    <td><span class="psd-pill" :class="outcomeClass(e.outcome)">{{ e.outcome }}</span></td>
                    <td class="text-body-secondary small">{{ formatContext(e.context) }}</td>
                </tr>
                <tr v-if="events.length === 0">
                    <td colspan="6" class="psd-empty">No audit events yet.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <nav class="d-flex justify-content-between mt-3" aria-label="Pagination">
        <Link v-if="prevUrl" :href="prevUrl" class="btn btn-outline-secondary btn-sm">← Newer</Link>
        <span v-else></span>
        <Link v-if="nextUrl" :href="nextUrl" class="btn btn-outline-secondary btn-sm">Older →</Link>
    </nav>
</template>
