<script setup>
defineOptions({ name: 'PsdSpinner' });

defineProps({
    label: { type: String, default: 'Loading' },
    /** sm | md */
    size: { type: String, default: 'sm', validator: (value) => ['sm', 'md'].includes(value) },
});
</script>

<template>
    <span class="spinner-border" :class="{ 'spinner-border-sm': size === 'sm' }" role="status">
        <span class="visually-hidden">{{ label }}</span>
    </span>
</template>
