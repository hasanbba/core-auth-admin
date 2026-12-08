<script setup>
import { computed } from 'vue';

defineOptions({ name: 'PsdPagination' });

const props = defineProps({
    /** Current 1-based page. */
    page: { type: Number, required: true },
    pageCount: { type: Number, required: true },
    label: { type: String, default: 'Pagination' },
});

const emit = defineEmits(['update:page']);

// Bounded page window with ellipses so long result sets stay keyboard-friendly.
const pages = computed(() => {
    const total = props.pageCount;
    const current = props.page;
    if (total <= 7) return Array.from({ length: total }, (_, index) => index + 1);

    const visible = new Set([1, total, current, current - 1, current + 1]);
    if (current <= 3) [2, 3, 4].forEach((page) => visible.add(page));
    if (current >= total - 2) [total - 3, total - 2, total - 1].forEach((page) => visible.add(page));

    const sorted = [...visible].filter((page) => page >= 1 && page <= total).sort((a, b) => a - b);
    const output = [];
    let previous = 0;
    for (const page of sorted) {
        if (page - previous > 1) output.push('…');
        output.push(page);
        previous = page;
    }
    return output;
});

function go(page) {
    if (page < 1 || page > props.pageCount || page === props.page) return;
    emit('update:page', page);
}
</script>

<template>
    <nav :aria-label="label">
        <ul class="pagination psd-pagination mb-0">
            <li class="page-item" :class="{ disabled: page <= 1 }">
                <button class="page-link" type="button" :disabled="page <= 1" @click="go(page - 1)">Previous</button>
            </li>
            <li
                v-for="(entry, index) in pages"
                :key="`${entry}-${index}`"
                class="page-item"
                :class="{ active: entry === page, disabled: entry === '…' }"
            >
                <span v-if="entry === '…'" class="page-link" aria-hidden="true">…</span>
                <button
                    v-else
                    class="page-link"
                    type="button"
                    :aria-current="entry === page ? 'page' : undefined"
                    @click="go(entry)"
                >
                    {{ entry }}
                </button>
            </li>
            <li class="page-item" :class="{ disabled: page >= pageCount }">
                <button class="page-link" type="button" :disabled="page >= pageCount" @click="go(page + 1)">Next</button>
            </li>
        </ul>
    </nav>
</template>
