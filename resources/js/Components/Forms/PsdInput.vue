<script setup>
defineOptions({ name: 'PsdInput', inheritAttrs: false });

defineProps({
    modelValue: { type: [String, Number], default: '' },
    id: { type: String, required: true },
    describedby: { type: String, default: undefined },
    invalid: { type: Boolean, default: false },
    required: { type: Boolean, default: false },
    type: { type: String, default: 'text' },
    disabled: { type: Boolean, default: false },
    readonly: { type: Boolean, default: false },
    placeholder: { type: String, default: undefined },
    autocomplete: { type: String, default: undefined },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <input
        :id="id"
        :type="type"
        class="form-control"
        :class="{ 'is-invalid': invalid }"
        :value="modelValue"
        :aria-describedby="describedby"
        :aria-invalid="invalid ? 'true' : undefined"
        :required="required"
        :disabled="disabled"
        :readonly="readonly"
        :placeholder="placeholder"
        :autocomplete="autocomplete"
        v-bind="$attrs"
        @input="$emit('update:modelValue', $event.target.value)"
    >
</template>
