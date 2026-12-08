<script setup>
import { computed } from 'vue';

defineOptions({ name: 'PsdContainer' });

const props = defineProps({
    /** narrow | default | wide | fluid */
    size: { type: String, default: 'default', validator: (value) => ['narrow', 'default', 'wide', 'fluid'].includes(value) },
});

const maxWidth = computed(() => ({
    narrow: '48rem',
    default: '72rem',
    wide: '90rem',
    fluid: '100%',
})[props.size]);
</script>

<template>
    <div class="psd-container mx-auto w-100" :style="{ maxWidth }">
        <slot />
    </div>
</template>
