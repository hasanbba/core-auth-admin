<script setup>
import { nextTick, onUnmounted, ref } from 'vue';

defineOptions({ name: 'PsdDropdown' });

defineProps({
    /** Accessible name for the trigger and menu. */
    label: { type: String, required: true },
    /** Array of { key, label, disabled? }. */
    items: { type: Array, default: () => [] },
    align: { type: String, default: 'start', validator: (value) => ['start', 'end'].includes(value) },
    variant: { type: String, default: 'outline-secondary' },
});

const emit = defineEmits(['select']);

const open = ref(false);
const trigger = ref(null);
const menu = ref(null);
let stopOutside = null;

async function openMenu() {
    if (open.value) return;
    open.value = true;
    await nextTick();
    menu.value?.querySelector('[role="menuitem"]:not([disabled])')?.focus();
    document.addEventListener('pointerdown', onOutside, true);
    stopOutside = () => document.removeEventListener('pointerdown', onOutside, true);
}

function closeMenu(refocus = true) {
    open.value = false;
    stopOutside?.();
    stopOutside = null;
    if (refocus) trigger.value?.focus();
}

function onOutside(event) {
    if (menu.value?.contains(event.target) || trigger.value?.contains(event.target)) return;
    closeMenu(false);
}

function entries() {
    return menu.value ? [...menu.value.querySelectorAll('[role="menuitem"]:not([disabled])')] : [];
}

function onMenuKeydown(event) {
    const items = entries();
    const index = items.indexOf(document.activeElement);

    if (event.key === 'Escape') {
        event.preventDefault();
        closeMenu();
    } else if (event.key === 'ArrowDown') {
        event.preventDefault();
        items[(index + 1) % items.length]?.focus();
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        items[(index - 1 + items.length) % items.length]?.focus();
    } else if (event.key === 'Home') {
        event.preventDefault();
        items[0]?.focus();
    } else if (event.key === 'End') {
        event.preventDefault();
        items.at(-1)?.focus();
    } else if (event.key === 'Tab') {
        closeMenu(false);
    }
}

function select(item) {
    if (item.disabled) return;
    emit('select', item.key);
    closeMenu();
}

onUnmounted(() => stopOutside?.());
</script>

<template>
    <div class="psd-dropdown">
        <button
            ref="trigger"
            type="button"
            class="btn btn-sm"
            :class="`btn-${variant}`"
            aria-haspopup="menu"
            :aria-expanded="open"
            @click="open ? closeMenu() : openMenu()"
            @keydown.down.prevent="openMenu"
            @keydown.esc="closeMenu()"
        >
            {{ label }} <span aria-hidden="true">▾</span>
        </button>
        <ul
            v-if="open"
            ref="menu"
            class="psd-dropdown__menu list-unstyled mb-0"
            :class="`psd-dropdown__menu--${align}`"
            role="menu"
            :aria-label="label"
            @keydown="onMenuKeydown"
        >
            <li v-for="item in items" :key="item.key" role="none">
                <button
                    type="button"
                    class="psd-dropdown__item"
                    role="menuitem"
                    :disabled="item.disabled"
                    @click="select(item)"
                >
                    {{ item.label }}
                </button>
            </li>
            <li v-if="items.length === 0" class="psd-dropdown__item text-muted">No actions</li>
        </ul>
    </div>
</template>
