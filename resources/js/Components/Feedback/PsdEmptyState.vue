<script setup>
defineOptions({ name: 'PsdEmptyState' });

defineProps({
    title: { type: String, default: 'Nothing here yet' },
    message: { type: String, default: null },
});
</script>

<template>
    <div class="psd-empty-state">
        <p class="fw-semibold mb-0">{{ title }}</p>
        <p v-if="message" class="mb-0">{{ message }}</p>
        <div v-if="$slots.action">
            <slot name="action" />
        </div>
    </div>
</template>
