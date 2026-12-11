<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: { type: String, required: true },
    stats: { type: Object, required: true },
    recent: { type: Array, default: () => [] },
    canViewUsers: { type: Boolean, default: false },
    canManageUsers: { type: Boolean, default: false },
    canViewAudit: { type: Boolean, default: false },
});

function outcomeClass(outcome) {
    return {
        success: 'psd-pill--success',
        denied: 'psd-pill--warning',
        failure: 'psd-pill--danger',
    }[outcome] ?? '';
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">An overview of accounts and recent activity.</p>
        </div>
        <div class="d-flex gap-2">
            <Link v-if="canManageUsers" href="/admin/users/create" class="btn btn-primary">New user</Link>
            <Link v-if="canViewUsers" href="/admin/users" class="btn btn-outline-secondary">All users</Link>
        </div>
    </header>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="psd-panel h-100 mb-0">
                <div class="text-body-secondary small">Total users</div>
                <div class="fs-2 fw-semibold">{{ stats.total }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="psd-panel h-100 mb-0">
                <div class="text-body-secondary small">Active</div>
                <div class="fs-2 fw-semibold">{{ stats.active }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="psd-panel h-100 mb-0">
                <div class="text-body-secondary small">Disabled</div>
                <div class="fs-2 fw-semibold">{{ stats.disabled }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="psd-panel h-100 mb-0">
                <div class="text-body-secondary small">Must change password</div>
                <div class="fs-2 fw-semibold">{{ stats.must_change }}</div>
            </div>
        </div>
    </div>

    <section v-if="canViewAudit">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="psd-panel__title mb-0">Recent activity</h2>
            <Link href="/admin/audit" class="small">View all →</Link>
        </div>
        <div class="psd-table-wrap">
            <table class="table psd-table">
                <thead>
                    <tr>
                        <th scope="col">When</th>
                        <th scope="col">Actor</th>
                        <th scope="col">Event</th>
                        <th scope="col">Outcome</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="e in recent" :key="e.id">
                        <td class="text-nowrap text-body-secondary">{{ e.occurred_at }}</td>
                        <td>{{ e.actor }}</td>
                        <td><code>{{ e.event_key }}</code></td>
                        <td><span class="psd-pill" :class="outcomeClass(e.outcome)">{{ e.outcome }}</span></td>
                    </tr>
                    <tr v-if="recent.length === 0">
                        <td colspan="4" class="psd-empty">No activity yet.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <div class="d-flex justify-content-end mt-4">
        <Link href="/logout" method="post" as="button" class="btn btn-outline-secondary">Sign out</Link>
    </div>
</template>
