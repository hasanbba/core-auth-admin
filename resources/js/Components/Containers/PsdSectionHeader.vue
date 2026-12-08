<script setup>
defineOptions({ name: 'PsdSectionHeader' });

defineProps({
    title: { type: String, required: true },
    description: { type: String, default: null },
    /** Heading level 2-6; pages own their h1. */
    level: { type: Number, default: 2, validator: (value) => value >= 2 && value <= 6 },
});
</script>

<template>
    <div class="psd-section-header d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
        <div>
            <component :is="`h${level}`" class="psd-section-header__title mb-1">{{ title }}</component>
            <p v-if="description" class="psd-text-muted mb-0">{{ description }}</p>
        </div>
        <div v-if="$slots.actions">
            <slot name="actions" />
        </div>
    </div>
</template>
