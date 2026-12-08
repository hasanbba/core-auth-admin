<script setup>
defineOptions({ name: 'PsdSkeleton' });

defineProps({
    width: { type: String, default: '100%' },
    height: { type: String, default: '1rem' },
    rounded: { type: Boolean, default: false },
});
</script>

<template>
    <!-- Decorative placeholder: the owning region must expose aria-busy and a text status. -->
    <span
        class="psd-skeleton"
        :class="{ 'rounded-pill': rounded }"
        :style="{ width, height }"
        aria-hidden="true"
    ></span>
</template>
