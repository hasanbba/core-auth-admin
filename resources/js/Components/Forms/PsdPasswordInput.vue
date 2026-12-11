<script setup>
import { computed, ref } from 'vue';
import PsdInput from './PsdInput.vue';
import ShellIcon from '../AdminShell/ShellIcon.vue';

defineOptions({ name: 'PsdPasswordInput', inheritAttrs: false });

/**
 * Password field with a show/hide toggle. When `minimum` is given, it also shows a
 * strength meter for new passwords. The server remains the authority: this meter
 * only guides the user, and it does not check the common-password list.
 */
const props = defineProps({
    modelValue: { type: String, default: '' },
    id: { type: String, required: true },
    describedby: { type: String, default: undefined },
    invalid: { type: Boolean, default: false },
    required: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    autocomplete: { type: String, default: undefined },
    minimum: { type: Number, default: 0 },
    /** Optional leading icon name from ShellIcon, shown as an input-group addon. */
    icon: { type: String, default: '' },
});

defineEmits(['update:modelValue']);

const visible = ref(false);

function characterClasses(value) {
    let count = 0;
    if (/[a-z]/.test(value)) count += 1;
    if (/[A-Z]/.test(value)) count += 1;
    if (/\d/.test(value)) count += 1;
    if (/[^A-Za-z0-9]/.test(value)) count += 1;

    return count;
}

const strength = computed(() => {
    const value = props.modelValue;
    const length = [...value].length;

    if (props.minimum <= 0 || length === 0) {
        return null;
    }

    if (length < props.minimum) {
        return { level: 'weak', label: `Weak. Use at least ${props.minimum} characters.`, percent: 33, variant: 'bg-danger' };
    }

    if (characterClasses(value) >= 3 || length >= props.minimum + 8) {
        return { level: 'strong', label: 'Strong.', percent: 100, variant: 'bg-success' };
    }

    return { level: 'fair', label: 'Fair. Mix letters, numbers and symbols to make it stronger.', percent: 66, variant: 'bg-warning' };
});
</script>

<template>
    <div class="psd-password-input">
        <div class="input-group">
            <span v-if="icon" class="input-group-text psd-input-addon" aria-hidden="true">
                <ShellIcon :name="icon" />
            </span>
            <PsdInput
                v-bind="$attrs"
                :id="id"
                :model-value="modelValue"
                :describedby="describedby"
                :invalid="invalid"
                :required="required"
                :disabled="disabled"
                :autocomplete="autocomplete"
                :type="visible ? 'text' : 'password'"
                @update:model-value="$emit('update:modelValue', $event)"
            />
            <button
                type="button"
                class="btn btn-outline-secondary"
                :aria-pressed="visible ? 'true' : 'false'"
                :aria-label="visible ? 'Hide password' : 'Show password'"
                :disabled="disabled"
                @click="visible = !visible"
            >
                {{ visible ? 'Hide' : 'Show' }}
            </button>
        </div>

        <div v-if="strength" class="mt-2" role="status" aria-live="polite">
            <div class="progress" style="height: 6px;" aria-hidden="true">
                <div class="progress-bar" :class="strength.variant" :style="{ width: strength.percent + '%' }"></div>
            </div>
            <div class="form-text" :data-strength="strength.level">{{ strength.label }}</div>
        </div>
    </div>
</template>
