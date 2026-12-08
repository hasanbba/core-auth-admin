<script setup>
defineOptions({ name: 'PsdBadge' });

defineProps({
    /** Bootstrap text-bg-* theme name. */
    variant: { type: String, default: 'secondary' },
    /** Optional spoken prefix so the badge meaning is not color-only. */
    label: { type: String, default: null },
});
</script>

<template>
    <span class="badge" :class="`text-bg-${variant}`">
        <span v-if="label" class="visually-hidden">{{ label }}: </span><slot />
    </span>
</template>
