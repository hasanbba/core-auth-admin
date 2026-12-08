<script setup>
import { computed } from 'vue';

defineOptions({ name: 'PsdCheckbox' });

const props = defineProps({
    /** Boolean for a single checkbox or an Array for a checkbox group. */
    modelValue: { type: [Boolean, Array], default: false },
    /** Group value used when modelValue is an Array. */
    value: { type: [String, Number, Boolean], default: 'on' },
    id: { type: String, required: true },
    label: { type: String, required: true },
    describedby: { type: String, default: undefined },
    invalid: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const checked = computed(() => Array.isArray(props.modelValue)
    ? props.modelValue.includes(props.value)
    : Boolean(props.modelValue));

function onChange(event) {
    if (Array.isArray(props.modelValue)) {
        const next = event.target.checked
            ? [...props.modelValue, props.value]
            : props.modelValue.filter((item) => item !== props.value);
        emit('update:modelValue', next);
        return;
    }
    emit('update:modelValue', event.target.checked);
}
</script>

<template>
    <div class="form-check mb-2">
        <input
            :id="id"
            class="form-check-input"
            type="checkbox"
            :checked="checked"
            :aria-describedby="describedby"
            :aria-invalid="invalid ? 'true' : undefined"
            :disabled="disabled"
            @change="onChange"
        >
        <label :for="id" class="form-check-label">{{ label }}</label>
    </div>
</template>
