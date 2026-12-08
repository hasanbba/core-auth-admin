<script setup>
import { computed } from 'vue';

defineOptions({ name: 'PsdButton' });

const props = defineProps({
    /** Bootstrap theme name; outline variants use e.g. "outline-secondary". */
    variant: { type: String, default: 'primary' },
    /** sm | md | lg */
    size: { type: String, default: 'md', validator: (value) => ['sm', 'md', 'lg'].includes(value) },
    /** Native button type; defaults to button so it never submits a form accidentally. */
    type: { type: String, default: 'button', validator: (value) => ['button', 'submit', 'reset'].includes(value) },
    disabled: { type: Boolean, default: false },
    /** Pending state: native disabled plus aria-busy; suppresses click emission. */
    loading: { type: Boolean, default: false },
    loadingLabel: { type: String, default: 'Working' },
    block: { type: Boolean, default: false },
    /** Icon-only buttons MUST supply an accessible label. */
    iconOnly: { type: Boolean, default: false },
    label: { type: String, default: null },
});

const emit = defineEmits(['click']);

const classes = computed(() => [
    `btn-${props.variant}`,
    { sm: 'btn-sm', lg: 'btn-lg' }[props.size] ?? '',
    { 'psd-btn--icon': props.iconOnly, 'psd-btn--block': props.block },
]);

const unavailable = computed(() => props.disabled || props.loading);

function onClick(event) {
    // A pending or disabled action must not emit duplicate intent.
    if (unavailable.value) {
        event.preventDefault();
        return;
    }
    emit('click', event);
}
</script>

<template>
    <button
        :type="type"
        class="btn psd-btn"
        :class="classes"
        :disabled="unavailable"
        :aria-busy="loading ? 'true' : undefined"
        :aria-label="iconOnly ? label : undefined"
        @click="onClick"
    >
        <span v-if="loading" class="spinner-border spinner-border-sm" aria-hidden="true"></span>
        <span v-if="loading" class="visually-hidden">{{ loadingLabel }}</span>
        <slot />
    </button>
</template>
