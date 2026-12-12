<script setup>
/**
 * Administration overview.
 *
 * Every figure comes from the server-side DashboardController payload. The
 * status breakdown is presentation only: it shares out the total account
 * count and does not change what the server reports or allows. Navigation
 * links are shown only when the server-side permission flags allow them.
 */
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PsdStatCard from '../../Components/Admin/PsdStatCard.vue';
import ShellIcon from '../../Components/AdminShell/ShellIcon.vue';

const props = defineProps({
    title: { type: String, required: true },
    stats: { type: Object, required: true },
    recent: { type: Array, default: () => [] },
    canViewUsers: { type: Boolean, default: false },
    canManageUsers: { type: Boolean, default: false },
    canViewAudit: { type: Boolean, default: false },
});

/* Share of accounts by status. A zero total yields zero widths, never NaN. */
const breakdown = computed(() => {
    const total = Number(props.stats.total) || 0;
    const share = (value) => (total > 0 ? Math.round(((Number(value) || 0) / total) * 100) : 0);

    return [
        { key: 'active', label: 'Active', value: props.stats.active ?? 0, percent: share(props.stats.active) },
        { key: 'disabled', label: 'Disabled', value: props.stats.disabled ?? 0, percent: share(props.stats.disabled) },
    ];
});

const pendingPasswordPercent = computed(() => {
    const total = Number(props.stats.total) || 0;
    return total > 0 ? Math.round(((Number(props.stats.must_change) || 0) / total) * 100) : 0;
});

const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return 'Good morning';
    if (hour < 18) return 'Good afternoon';
    return 'Good evening';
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

    <header class="psd-page-header psd-dashboard-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ greeting }}</h1>
            <p class="psd-page-header__description">Here is the state of accounts and recent activity.</p>
        </div>
        <div class="psd-dashboard-actions">
            <Link v-if="canManageUsers" href="/admin/users/create" class="btn btn-primary">
                <ShellIcon name="users" /> <span>New user</span>
            </Link>
            <Link v-if="canViewUsers" href="/admin/users" class="btn btn-outline-secondary">All users</Link>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Key figures">
        <PsdStatCard label="Total users" :value="stats.total" hint="Registered accounts" icon="users" tone="blue" />
        <PsdStatCard label="Active users" :value="stats.active" hint="Enabled to sign in" icon="check" tone="green" />
        <PsdStatCard label="Disabled users" :value="stats.disabled" hint="Currently disabled" icon="ban" tone="amber" />
        <PsdStatCard label="Must change password" :value="stats.must_change" hint="Awaiting a new password" icon="lock" tone="violet" />
    </section>

    <div class="row g-4">
        <div class="col-12 col-xl-8 d-flex flex-column gap-4">
            <section class="psd-panel mb-0" aria-labelledby="status-heading">
                <div class="psd-panel__head">
                    <div>
                        <h2 id="status-heading" class="psd-panel__title">Account status</h2>
                        <p class="psd-panel__subtitle">Share of all registered accounts</p>
                    </div>
                    <Link v-if="canViewUsers" href="/admin/users" class="psd-link-arrow">Manage users</Link>
                </div>

                <div class="psd-status-bar" role="img"
                    :aria-label="`Active ${breakdown[0].percent}%, disabled ${breakdown[1].percent}%`">
                    <span class="psd-status-bar__segment psd-status-bar__segment--active"
                        :style="{ inlineSize: breakdown[0].percent + '%' }"></span>
                    <span class="psd-status-bar__segment psd-status-bar__segment--disabled"
                        :style="{ inlineSize: breakdown[1].percent + '%' }"></span>
                </div>

                <ul class="psd-status-legend list-unstyled">
                    <li v-for="item in breakdown" :key="item.key" class="psd-status-legend__item">
                        <span class="psd-status-legend__dot" :class="`psd-status-legend__dot--${item.key}`" aria-hidden="true"></span>
                        <span class="psd-status-legend__label">{{ item.label }}</span>
                        <span class="psd-status-legend__value">{{ item.value }}</span>
                        <span class="psd-status-legend__percent">{{ item.percent }}%</span>
                    </li>
                    <li class="psd-status-legend__item">
                        <span class="psd-status-legend__dot psd-status-legend__dot--pending" aria-hidden="true"></span>
                        <span class="psd-status-legend__label">Password change pending</span>
                        <span class="psd-status-legend__value">{{ stats.must_change }}</span>
                        <span class="psd-status-legend__percent">{{ pendingPasswordPercent }}%</span>
                    </li>
                </ul>
            </section>

            <section v-if="canViewAudit" class="psd-panel mb-0" aria-labelledby="activity-heading">
                <div class="psd-panel__head">
                    <div>
                        <h2 id="activity-heading" class="psd-panel__title">Recent activity</h2>
                        <p class="psd-panel__subtitle">Latest recorded audit events</p>
                    </div>
                    <Link href="/admin/audit" class="psd-link-arrow">View all</Link>
                </div>
                <div class="psd-table-wrap psd-table-wrap--flat">
                    <table class="table psd-table psd-table--striped mb-0">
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
            <section class="psd-panel h-100 mb-0" aria-labelledby="quick-heading">
                <div class="psd-panel__head">
                    <div>
                        <h2 id="quick-heading" class="psd-panel__title">Quick actions</h2>
                        <p class="psd-panel__subtitle">Common administration tasks</p>
                    </div>
                </div>
                <div class="psd-quick-grid">
                    <Link v-if="canViewUsers" href="/admin/users" class="psd-quick-tile">
                        <span class="psd-quick-tile__icon psd-quick-tile__icon--blue"><ShellIcon name="users" /></span>
                        <span class="psd-quick-tile__label">Manage users</span>
                    </Link>
                    <Link href="/admin/roles" class="psd-quick-tile">
                        <span class="psd-quick-tile__icon psd-quick-tile__icon--violet"><ShellIcon name="lock" /></span>
                        <span class="psd-quick-tile__label">Roles and access</span>
                    </Link>
                    <Link v-if="canViewAudit" href="/admin/audit" class="psd-quick-tile">
                        <span class="psd-quick-tile__icon psd-quick-tile__icon--amber"><ShellIcon name="audit" /></span>
                        <span class="psd-quick-tile__label">Audit log</span>
                    </Link>
                    <Link href="/admin/plugins" class="psd-quick-tile">
                        <span class="psd-quick-tile__icon psd-quick-tile__icon--green"><ShellIcon name="plugins" /></span>
                        <span class="psd-quick-tile__label">Plugins</span>
                    </Link>
                    <Link href="/admin/settings" class="psd-quick-tile">
                        <span class="psd-quick-tile__icon psd-quick-tile__icon--neutral"><ShellIcon name="settings" /></span>
                        <span class="psd-quick-tile__label">Settings</span>
                    </Link>
                </div>
            </section>
        </div>
    </div>
</template>
