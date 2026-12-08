<script setup>
import { computed } from 'vue';

defineOptions({ name: 'PsdAlert' });

const props = defineProps({
    /** success | warning | danger | info | neutral */
    variant: { type: String, default: 'info' },
    title: { type: String, default: null },
    dismissible: { type: Boolean, default: false },
    /** Reserve role="alert" for urgent messages; static feedback defaults to role="status". */
    urgent: { type: Boolean, default: false },
});

const emit = defineEmits(['dismissed']);

const labels = {
    success: 'Success',
    warning: 'Warning',
    danger: 'Error',
    info: 'Information',
    neutral: 'Notice',
};

const label = computed(() => labels[props.variant] ?? 'Notice');
const bootstrapVariant = computed(() => (props.variant === 'neutral' ? 'secondary' : props.variant));
</script>

<template>
    <div class="alert" :class="`alert-${bootstrapVariant}`" :role="urgent ? 'alert' : 'status'">
        <div class="d-flex align-items-start gap-2">
            <div class="flex-grow-1">
                <p class="psd-alert__label mb-1">
                    {{ label }}<template v-if="title">: {{ title }}</template>
                </p>
                <slot />
            </div>
            <button
                v-if="dismissible"
                type="button"
                class="btn-close"
                :aria-label="`Dismiss ${label.toLowerCase()}`"
                @click="emit('dismissed')"
            ></button>
        </div>
    </div>
</template>
