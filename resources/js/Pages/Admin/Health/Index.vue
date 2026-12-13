<script setup>
/**
 * System health.
 *
 * Read-only results from HealthController. The page only displays what the server
 * reports; it offers no action and never shows secrets or server paths.
 */
import { Head } from '@inertiajs/vue3';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';

defineProps({
    title: { type: String, required: true },
    checks: { type: Array, required: true },
    counts: { type: Object, required: true },
    checkedAt: { type: String, required: true },
});

const STATUS_LABELS = { pass: 'Pass', warn: 'Warning', fail: 'Fail', info: 'Info' };

function statusClass(status) {
    return {
        pass: 'psd-pill--success',
        warn: 'psd-pill--warning',
        fail: 'psd-pill--danger',
    }[status] ?? '';
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                Read-only checks of configuration and the server. Checked {{ checkedAt }}.
            </p>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Health totals">
        <PsdStatCard label="Passing" :value="counts.pass" hint="Checks that passed" icon="check" tone="blue" />
        <PsdStatCard label="Warnings" :value="counts.warn" hint="Worth reviewing" icon="warning" tone="amber" />
        <PsdStatCard label="Failing" :value="counts.fail" hint="Needs attention" icon="warning" tone="violet" />
    </section>

    <section class="psd-data-card" aria-label="Health checks">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Health checks and their results</caption>
                <thead>
                    <tr>
                        <th scope="col">Check</th>
                        <th scope="col">Status</th>
                        <th scope="col">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="check in checks" :key="check.key">
                        <th scope="row">{{ check.label }}</th>
                        <td>
                            <span class="psd-pill" :class="statusClass(check.status)">
                                {{ STATUS_LABELS[check.status] ?? check.status }}
                            </span>
                        </td>
                        <td>{{ check.detail }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="psd-data-card__note text-body-secondary small mt-3 mb-0">
            Dependency advisories are not checked on this page. Run <code>composer audit</code> from the project root.
        </p>
    </section>
</template>
