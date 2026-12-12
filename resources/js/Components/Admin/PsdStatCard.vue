<script setup>
/**
 * KPI tile for administration overviews.
 *
 * The tone only changes presentation (top rule and icon tile colours); it
 * carries no business meaning. The icon is a ShellIcon name.
 */
import ShellIcon from '../AdminShell/ShellIcon.vue';

defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    hint: { type: String, default: '' },
    icon: { type: String, default: 'overview' },
    tone: {
        type: String,
        default: 'blue',
        validator: (value) => ['blue', 'green', 'amber', 'violet'].includes(value),
    },
});
</script>

<template>
    <div class="psd-stat" :class="`psd-stat--${tone}`">
        <span class="psd-stat__icon" aria-hidden="true">
            <ShellIcon :name="icon" />
        </span>
        <div class="psd-stat__label">{{ label }}</div>
        <div class="psd-stat__value">{{ value }}</div>
        <div v-if="hint" class="psd-stat__hint">{{ hint }}</div>
    </div>
</template>
