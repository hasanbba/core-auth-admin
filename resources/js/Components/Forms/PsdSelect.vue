<script setup>
defineOptions({ name: 'PsdSelect' });

defineProps({
    modelValue: { type: [String, Number], default: '' },
    id: { type: String, required: true },
    /** Array of { value, label, disabled? }. */
    options: { type: Array, default: () => [] },
    describedby: { type: String, default: undefined },
    invalid: { type: Boolean, default: false },
    required: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    placeholder: { type: String, default: null },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <select
        :id="id"
        class="form-select"
        :class="{ 'is-invalid': invalid }"
        :value="modelValue"
        :aria-describedby="describedby"
        :aria-invalid="invalid ? 'true' : undefined"
        :required="required"
        :disabled="disabled"
        @change="$emit('update:modelValue', $event.target.value)"
    >
        <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
        <option v-for="option in options" :key="option.value" :value="option.value" :disabled="option.disabled">
            {{ option.label }}
        </option>
    </select>
</template>
