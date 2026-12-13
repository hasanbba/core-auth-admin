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
    ['dashboard', 'M3 14a9 9 0 0 1 18 0 M12 14l4-4 M7 18h10'],
    ['audit', 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z M9 12l2 2 4-4'],
    ['settings', 'M4 7h16 M4 17h16 M9 5v4 M15 15v4'],
    ['plugins', 'M9 2v6 M15 2v6 M6 8h12v4a6 6 0 0 1-12 0z M12 18v4'],
    ['password', 'M7.5 15.5a3.5 3.5 0 1 1 0-.1 M10 13l8-8 M16 7l3 3 M14 9l2 2'],
    ['eye', 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z'],
    ['edit', 'M4 20h4L19 9l-4-4L4 16z M14 6l4 4'],
    ['ban', 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z M5.6 5.6l12.8 12.8'],
    ['check', 'M4 12l5 5L20 6'],
    ['search', 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14z M20 20l-4-4'],
    ['trash', 'M4 7h16 M9 7V4h6v3 M6 7l1 13h10l1-13'],
    ['restore', 'M4 4v6h6 M5 10a8 8 0 1 1 2.3 6.6'],
    ['download', 'M12 4v11 M7 11l5 5 5-5 M4 20h16'],
    ['columns', 'M4 4h5v16H4z M10 4h5v16h-5z M16 4h4v16h-4z'],
    ['refresh', 'M20 11a8 8 0 1 0-2.3 5.7 M20 4v7h-7'],
    ['back', 'M19 12H5 M11 6l-6 6 6 6'],
    ['up', 'M12 19V5 M5 12l7-7 7 7'],
    ['warning', 'M12 3l10 18H2z M12 10v5 M12 18v.01'],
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
