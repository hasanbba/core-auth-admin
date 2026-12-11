<script setup>
import { computed } from 'vue';

const props = defineProps({ name: { type: String, default: '' } });
const paths = new Map([
    ['overview', 'M3 10 12 3l9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z M9 21v-7h6v7'],
    ['details', 'M6 3h8l4 4v14H6z M14 3v5h4 M9 12h6 M9 16h6'],
    ['design', 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
    ['users', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
    ['menu', 'M4 5h16v14H4z M9 5v14'],
    ['close', 'm6 6 12 12 M18 6 6 18'],
    ['chevron', 'm6 9 6 6 6-6'],
    ['user', 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
    ['mail', 'M3 5h18v14H3z M3 7l9 6 9-6'],
    ['lock', 'M5 11h14v10H5z M8 11V7a4 4 0 0 1 8 0v4'],
]);
const path = computed(() => paths.get(props.name) ?? 'M6 6h12v12H6z');
</script>

<template>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path :d="path" />
    </svg>
</template>
