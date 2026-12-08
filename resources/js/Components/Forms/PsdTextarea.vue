<script setup>
defineOptions({ name: 'PsdTextarea' });

defineProps({
    modelValue: { type: String, default: '' },
    id: { type: String, required: true },
    rows: { type: Number, default: 3 },
    describedby: { type: String, default: undefined },
    invalid: { type: Boolean, default: false },
    required: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    readonly: { type: Boolean, default: false },
    placeholder: { type: String, default: undefined },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <textarea
        :id="id"
        class="form-control"
        :class="{ 'is-invalid': invalid }"
        :rows="rows"
        :value="modelValue"
        :aria-describedby="describedby"
        :aria-invalid="invalid ? 'true' : undefined"
        :required="required"
        :disabled="disabled"
        :readonly="readonly"
        :placeholder="placeholder"
        @input="$emit('update:modelValue', $event.target.value)"
    ></textarea>
</template>
