<script setup>
defineOptions({ name: 'PsdCard' });

defineProps({
    /** When false the body wrapper omits Bootstrap card padding. */
    padded: { type: Boolean, default: true },
});
</script>

<template>
    <div class="card psd-card">
        <div v-if="$slots.header" class="card-header">
            <slot name="header" />
        </div>
        <div :class="{ 'card-body': padded }">
            <slot />
        </div>
        <div v-if="$slots.footer" class="card-footer">
            <slot name="footer" />
        </div>
    </div>
</template>
