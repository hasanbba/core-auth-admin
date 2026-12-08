<script setup>
defineOptions({ name: 'PsdStatusIndicator' });

defineProps({
    /** success | warning | danger | info | neutral */
    status: {
        type: String,
        default: 'neutral',
        validator: (value) => ['success', 'warning', 'danger', 'info', 'neutral'].includes(value),
    },
    /** Visible text is the non-color meaning of the status. */
    label: { type: String, required: true },
});
</script>

<template>
    <span class="psd-status" :class="`psd-status--${status}`">
        <span class="psd-status__dot" aria-hidden="true"></span>
        <span>{{ label }}</span>
    </span>
</template>
