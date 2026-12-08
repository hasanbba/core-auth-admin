<script setup>
import PsdButton from '../Actions/PsdButton.vue';
import PsdModal from './PsdModal.vue';

defineOptions({ name: 'PsdConfirmDialog' });

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    title: { type: String, default: 'Confirm action' },
    message: { type: String, default: null },
    confirmLabel: { type: String, default: 'Confirm' },
    cancelLabel: { type: String, default: 'Cancel' },
    /** Bootstrap theme for the confirming action. */
    variant: { type: String, default: 'danger' },
    /** Pending server outcome; all user dismissal and action paths are disabled. */
    busy: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'confirm', 'cancel']);

function cancel() {
    if (props.busy) return;
    emit('cancel');
    emit('update:modelValue', false);
}

function confirm() {
    if (!props.busy) emit('confirm');
}
</script>

<template>
    <PsdModal
        :model-value="modelValue"
        :title="title"
        :dismiss-disabled="busy"
        @update:model-value="emit('update:modelValue', $event)"
    >
        <p v-if="message" class="mb-0">{{ message }}</p>
        <slot />
        <template #footer>
            <PsdButton variant="outline-secondary" :disabled="busy" @click="cancel">{{ cancelLabel }}</PsdButton>
            <!-- Confirmation does not auto-close: the owner decides after the server outcome. -->
            <PsdButton :variant="variant" :loading="busy" @click="confirm">{{ confirmLabel }}</PsdButton>
        </template>
    </PsdModal>
</template>
