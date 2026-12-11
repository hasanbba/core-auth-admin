<script setup>
import { Head } from '@inertiajs/vue3';
import PsdBadge from '../../../Components/Feedback/PsdBadge.vue';

defineProps({
    title: { type: String, required: true },
    plugins: { type: Array, required: true },
});
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                Plugin manifests found in the plugins folder. This list is read-only: plugins are not installed,
                activated or run from here.
            </p>
        </div>
    </header>

    <div v-if="plugins.length === 0" class="psd-panel px-4 py-4">
        <p class="mb-0">No plugin manifests were found.</p>
    </div>

    <div v-else class="psd-table-wrap">
        <table class="table psd-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Key</th>
                    <th scope="col">Version</th>
                    <th scope="col">Status</th>
                    <th scope="col">Notes</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="plugin in plugins" :key="plugin.folder">
                    <td>{{ plugin.name ?? plugin.folder }}</td>
                    <td><code>{{ plugin.key ?? plugin.folder }}</code></td>
                    <td>{{ plugin.version ?? '—' }}</td>
                    <td>
                        <PsdBadge v-if="plugin.valid" variant="success" label="Status">Valid</PsdBadge>
                        <PsdBadge v-else variant="danger" label="Status">Invalid</PsdBadge>
                    </td>
                    <td>
                        <span v-if="plugin.errors.length === 0" class="text-body-secondary">
                            {{ plugin.description ?? 'No description.' }}
                        </span>
                        <ul v-else class="mb-0 ps-3">
                            <li v-for="error in plugin.errors" :key="error">{{ error }}</li>
                        </ul>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
