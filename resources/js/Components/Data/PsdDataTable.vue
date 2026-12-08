<script setup>
import PsdSpinner from '../Feedback/PsdSpinner.vue';

defineOptions({ name: 'PsdDataTable' });

const props = defineProps({
    /** Array of { key, label, sortable?, align?, width? }. */
    columns: { type: Array, required: true },
    rows: { type: Array, default: () => [] },
    rowKey: { type: String, default: 'id' },
    caption: { type: String, default: null },
    loading: { type: Boolean, default: false },
    loadingLabel: { type: String, default: 'Loading records' },
    emptyMessage: { type: String, default: 'No records to display.' },
    sortKey: { type: String, default: null },
    sortDirection: { type: String, default: null, validator: (value) => [null, 'asc', 'desc'].includes(value) },
});

const emit = defineEmits(['sort']);

function ariaSort(column) {
    if (!column.sortable) return undefined;
    if (props.sortKey !== column.key) return 'none';
    return props.sortDirection === 'desc' ? 'descending' : 'ascending';
}

function sortIndicator(column) {
    if (props.sortKey !== column.key) return '↕';
    return props.sortDirection === 'desc' ? '▼' : '▲';
}
</script>

<template>
    <div class="table-responsive">
        <table class="table table-hover align-middle psd-table mb-0">
            <caption v-if="caption">{{ caption }}</caption>
            <thead>
                <tr>
                    <th
                        v-for="column in columns"
                        :key="column.key"
                        scope="col"
                        :style="{ width: column.width }"
                        :class="{ [`text-${column.align}`]: column.align }"
                        :aria-sort="ariaSort(column)"
                    >
                        <button
                            v-if="column.sortable"
                            type="button"
                            class="psd-table__sort"
                            @click="emit('sort', column.key)"
                        >
                            {{ column.label }}
                            <span class="psd-table__sort-indicator" aria-hidden="true">{{ sortIndicator(column) }}</span>
                        </button>
                        <template v-else>{{ column.label }}</template>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="loading">
                    <td :colspan="columns.length">
                        <span class="d-inline-flex align-items-center gap-2">
                            <PsdSpinner :label="loadingLabel" />{{ loadingLabel }}…
                        </span>
                    </td>
                </tr>
                <tr v-else-if="rows.length === 0">
                    <td :colspan="columns.length" class="text-center psd-text-muted py-4">{{ emptyMessage }}</td>
                </tr>
                <template v-else>
                    <tr v-for="row in rows" :key="row[rowKey]">
                        <td
                            v-for="column in columns"
                            :key="column.key"
                            :class="{ [`text-${column.align}`]: column.align }"
                        >
                            <slot :name="`cell-${column.key}`" :row="row" :value="row[column.key]">
                                {{ row[column.key] }}
                            </slot>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</template>
