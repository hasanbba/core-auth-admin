<script setup>
import { nextTick, onBeforeUnmount, ref, watch } from 'vue';
import ShellIcon from '../AdminShell/ShellIcon.vue';

/**
 * In-page confirmation dialog. It replaces window.confirm so the message, the
 * consequence and the buttons match the admin design, and it never blocks the page.
 * Escape and the backdrop cancel; the confirm button is never focused by default.
 */
const props = defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, required: true },
    message: { type: String, default: '' },
    confirmLabel: { type: String, default: 'Confirm' },
    variant: { type: String, default: 'primary' },
    busy: { type: Boolean, default: false },
});

const emit = defineEmits(['confirm', 'cancel']);
const cancelButton = ref(null);

function onKeydown(event) {
    if (event.key === 'Escape' && props.open && !props.busy) {
        emit('cancel');
    }
}

watch(
    () => props.open,
    async (isOpen) => {
        if (isOpen) {
            window.addEventListener('keydown', onKeydown);
            await nextTick();
            cancelButton.value?.focus();
        } else {
            window.removeEventListener('keydown', onKeydown);
        }
    },
);

onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <div v-if="open" class="psd-overlay" @click.self="!busy && emit('cancel')">
        <div class="psd-dialog" role="alertdialog" aria-modal="true" aria-labelledby="psd-confirm-title"
            aria-describedby="psd-confirm-message">
            <div class="psd-dialog__icon" :class="`psd-dialog__icon--${variant}`" aria-hidden="true">
                <ShellIcon name="warning" />
            </div>
            <h2 id="psd-confirm-title" class="psd-dialog__title">{{ title }}</h2>
            <p id="psd-confirm-message" class="psd-dialog__message">{{ message }}</p>
            <div class="psd-dialog__actions">
                <button ref="cancelButton" type="button" class="btn btn-outline-secondary" :disabled="busy"
                    @click="emit('cancel')">Cancel</button>
                <button type="button" class="btn" :class="variant === 'danger' ? 'btn-danger' : 'btn-primary'"
                    :disabled="busy" @click="emit('confirm')">
                    {{ busy ? 'Working' : confirmLabel }}
                </button>
            </div>
        </div>
    </div>
</template>
