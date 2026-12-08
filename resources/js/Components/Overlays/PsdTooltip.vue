<script setup>
import { computed, onMounted, onUnmounted, ref, useId } from 'vue';

defineOptions({ name: 'PsdTooltip' });

defineProps({
    /** Plain text only; never rendered as HTML. */
    text: { type: String, required: true },
    placement: { type: String, default: 'top', validator: (value) => ['top', 'bottom'].includes(value) },
});

const tooltipId = useId();
const hovered = ref(false);
const focused = ref(false);
const requested = ref(false);
const dismissed = ref(false);
const visible = computed(() => !dismissed.value && (hovered.value || focused.value || requested.value));
let leaveTimer;

function show() {
    dismissed.value = false;
    requested.value = true;
}

function hide() {
    requested.value = false;
    dismissed.value = true;
}

function enter() {
    clearTimeout(leaveTimer);
    if (!hovered.value) dismissed.value = false;
    hovered.value = true;
}

function leave() {
    leaveTimer = setTimeout(() => { hovered.value = false; }, 120);
}

function focusIn(event) {
    if (event.currentTarget.contains(event.relatedTarget)) return;
    focused.value = true;
    dismissed.value = false;
}

function focusOut(event) {
    if (!event.currentTarget.contains(event.relatedTarget)) focused.value = false;
}

function dismissOnEscape(event) {
    if (event.key === 'Escape' && visible.value) hide();
}

onMounted(() => document.addEventListener('keydown', dismissOnEscape));
onUnmounted(() => {
    document.removeEventListener('keydown', dismissOnEscape);
    clearTimeout(leaveTimer);
});
</script>

<template>
    <span
        class="psd-tooltip-anchor"
        @mouseenter="enter"
        @mouseleave="leave"
        @focusin="focusIn"
        @focusout="focusOut"
    >
        <!-- The consumer binds :aria-describedby to its actual trigger element. -->
        <slot :describedby="tooltipId" :show="show" :hide="hide" />
        <span
            :id="tooltipId"
            :class="visible ? ['psd-tooltip', { 'psd-tooltip--bottom': placement === 'bottom' }] : 'visually-hidden'"
            role="tooltip"
        >{{ text }}</span>
    </span>
</template>
