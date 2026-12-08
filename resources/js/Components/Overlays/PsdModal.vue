<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, useId, watch } from 'vue';

defineOptions({ name: 'PsdModal' });

const props = defineProps({
    /** v-model open state. */
    modelValue: { type: Boolean, default: false },
    title: { type: String, required: true },
    size: { type: String, default: 'md', validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value) },
    closeOnBackdrop: { type: Boolean, default: true },
    closeOnEscape: { type: Boolean, default: true },
    /** Blocks user dismissal while leaving the model under consumer control. */
    dismissDisabled: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue', 'closed']);

const titleId = useId();
const dialog = ref(null);
const overlay = ref(null);
const source = ref(null);
const theme = ref('light');
let active = null;
let focusRevision = 0;

const focusableSelector = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(',');

function focusables() {
    if (!dialog.value) return [];
    return [...dialog.value.querySelectorAll(focusableSelector)]
        .filter((element) => element.tabIndex >= 0
            && !element.matches(':disabled')
            && !element.closest('[inert]')
            && element.getClientRects().length > 0
            && getComputedStyle(element).visibility === 'visible');
}

function enter() {
    focusRevision += 1;
    const body = document.body;
    const layer = overlay.value;
    const opener = document.activeElement;
    const ownedInert = new Set();
    const ownsScrollLock = !body.classList.contains('psd-modal-open');

    function syncTheme() {
        theme.value = source.value?.closest('[data-bs-theme]')?.getAttribute('data-bs-theme') || 'light';
    }

    function isolateBackground() {
        for (const sibling of body.children) {
            if (sibling !== layer && !sibling.inert) {
                sibling.inert = true;
                ownedInert.add(sibling);
            }
        }
    }

    const observer = new MutationObserver(() => {
        syncTheme();
        isolateBackground();
    });
    for (let ancestor = source.value; ancestor; ancestor = ancestor.parentElement) {
        observer.observe(ancestor, {
            attributes: true,
            attributeFilter: ['data-bs-theme'],
            childList: ancestor === body,
        });
    }
    active = { opener, ownedInert, ownsScrollLock, observer };
    syncTheme();
    body.classList.add('psd-modal-open');
    isolateBackground();
    const [first] = focusables();
    (first ?? dialog.value).focus({ preventScroll: true });
}

function leave() {
    if (!active) return;
    const { opener, ownedInert, ownsScrollLock, observer } = active;
    active = null;
    observer.disconnect();
    for (const element of ownedInert) element.inert = false;
    if (ownsScrollLock) document.body.classList.remove('psd-modal-open');

    const revision = ++focusRevision;
    nextTick(() => {
        if (revision !== focusRevision) return;
        if (opener?.isConnected && opener !== document.body
            && !opener.matches(':disabled') && !opener.closest('[inert]')
            && opener.getClientRects().length > 0) {
            opener.focus({ preventScroll: true });
            if (document.activeElement === opener) return;
        }

        const fallback = document.querySelector('main:not([inert])') ?? document.body;
        const needsTabIndex = !fallback.hasAttribute('tabindex');
        if (needsTabIndex) fallback.setAttribute('tabindex', '-1');
        fallback.focus({ preventScroll: true });
        if (needsTabIndex) fallback.removeAttribute('tabindex');
    });
}

function close(reason = 'dismiss') {
    if (props.dismissDisabled) return;
    emit('update:modelValue', false);
    emit('closed', reason);
}

function onKeydown(event) {
    if (event.key === 'Escape') {
        event.stopPropagation();
        if (props.closeOnEscape) close('escape');
        return;
    }
    if (event.key !== 'Tab') return;

    const entries = focusables();
    if (entries.length === 0) {
        event.preventDefault();
        dialog.value?.focus();
        return;
    }
    const first = entries[0];
    const last = entries[entries.length - 1];
    const outsideEntries = !entries.includes(document.activeElement);
    if (event.shiftKey && (outsideEntries || document.activeElement === first)) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && (outsideEntries || document.activeElement === last)) {
        event.preventDefault();
        first.focus();
    }
}

function onBackdrop(event) {
    if (props.closeOnBackdrop && event.target === event.currentTarget) close('backdrop');
}

function reconcileOpenState() {
    if (props.modelValue && dialog.value && overlay.value && !active) enter();
    if (!props.modelValue) leave();
}

onMounted(reconcileOpenState);
watch(() => props.modelValue, reconcileOpenState, { flush: 'post' });

watch(() => props.dismissDisabled, () => {
    if (active && !dialog.value?.contains(document.activeElement)) {
        (focusables()[0] ?? dialog.value)?.focus({ preventScroll: true });
    }
}, { flush: 'post' });

onBeforeUnmount(leave);
</script>

<template>
    <span ref="source" hidden></span>
    <Teleport to="body">
        <div
            v-if="modelValue"
            ref="overlay"
            class="psd-modal"
            :class="`psd-modal--${size}`"
            :data-bs-theme="theme"
            @click.self="onBackdrop"
            @keydown="onKeydown"
        >
            <div
                ref="dialog"
                class="psd-modal__dialog"
                role="dialog"
                aria-modal="true"
                :aria-labelledby="titleId"
                tabindex="-1"
            >
                <div class="psd-modal__content">
                    <div class="d-flex align-items-center justify-content-between gap-3 border-bottom p-3">
                        <h2 :id="titleId" class="h5 mb-0">{{ title }}</h2>
                        <button type="button" class="btn-close" aria-label="Close dialog" :disabled="dismissDisabled" @click="close('close-button')"></button>
                    </div>
                    <div class="p-3">
                        <slot />
                    </div>
                    <div v-if="$slots.footer" class="border-top p-3 d-flex justify-content-end gap-2">
                        <slot name="footer" />
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>
