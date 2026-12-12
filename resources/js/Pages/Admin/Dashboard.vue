<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PsdStatCard from '../../Components/Admin/PsdStatCard.vue';
import ShellIcon from '../../Components/AdminShell/ShellIcon.vue';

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
            <PsdStatCard label="Total users" :value="stats.total" hint="Registered accounts" icon="users" tone="blue" />
        </div>
        <div class="col-6 col-xl-3">
            <PsdStatCard label="Active users" :value="stats.active" hint="Accounts enabled to sign in" icon="check" tone="green" />
        </div>
        <div class="col-6 col-xl-3">
            <PsdStatCard label="Disabled users" :value="stats.disabled" hint="Accounts currently disabled" icon="ban" tone="amber" />
        </div>
        <div class="col-6 col-xl-3">
            <PsdStatCard label="Must change password" :value="stats.must_change" hint="Awaiting a new password" icon="lock" tone="violet" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <section v-if="canViewAudit" class="psd-panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="psd-panel__title mb-0">Recent activity</h2>
                        <p class="small text-body-secondary mb-0">Latest recorded audit events</p>
                    </div>
                    <Link href="/admin/audit" class="small">View all →</Link>
                </div>
                <div class="psd-table-wrap">
                    <table class="table psd-table psd-table--striped">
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
        </div>

        <div class="col-12 col-xl-4">
            <section class="psd-panel h-100">
                <h2 class="psd-panel__title">Quick links</h2>
                <p class="small text-body-secondary">Common administration tasks.</p>
                <div class="d-grid gap-2">
                    <Link v-if="canViewUsers" href="/admin/users" class="psd-quick-link">
                        <ShellIcon name="users" /> <span>Manage users</span>
                    </Link>
                    <Link href="/admin/roles" class="psd-quick-link">
                        <ShellIcon name="lock" /> <span>Roles and access</span>
                    </Link>
                    <Link v-if="canViewAudit" href="/admin/audit" class="psd-quick-link">
                        <ShellIcon name="audit" /> <span>Audit log</span>
                    </Link>
                    <Link href="/admin/plugins" class="psd-quick-link">
                        <ShellIcon name="plugins" /> <span>Plugins</span>
                    </Link>
                    <Link href="/admin/settings" class="psd-quick-link">
                        <ShellIcon name="settings" /> <span>Settings</span>
                    </Link>
                </div>
            </section>
        </div>
    </div>
</template>
