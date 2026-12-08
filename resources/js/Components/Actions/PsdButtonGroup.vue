<script setup>
defineOptions({ name: 'PsdButtonGroup' });

defineProps({
    /** Accessible name for the grouped actions. */
    label: { type: String, required: true },
    vertical: { type: Boolean, default: false },
});
</script>

<template>
    <div class="btn-group" :class="{ 'btn-group-vertical': vertical }" role="group" :aria-label="label">
        <slot />
    </div>
</template>
