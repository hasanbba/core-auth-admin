<script setup>
defineOptions({ name: 'PsdRadio' });

defineProps({
    modelValue: { type: [String, Number, Boolean], default: null },
    /** This radio's value within the named group. */
    value: { type: [String, Number, Boolean], required: true },
    /** Shared group name. */
    name: { type: String, required: true },
    id: { type: String, required: true },
    label: { type: String, required: true },
    describedby: { type: String, default: undefined },
    invalid: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <div class="form-check mb-2">
        <input
            :id="id"
            class="form-check-input"
            type="radio"
            :name="name"
            :checked="modelValue === value"
            :aria-describedby="describedby"
            :aria-invalid="invalid ? 'true' : undefined"
            :disabled="disabled"
            @change="$emit('update:modelValue', value)"
        >
        <label :for="id" class="form-check-label">{{ label }}</label>
    </div>
</template>
