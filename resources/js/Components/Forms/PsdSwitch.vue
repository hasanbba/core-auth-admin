<script setup>
defineOptions({ name: 'PsdSwitch' });

defineProps({
    modelValue: { type: Boolean, default: false },
    id: { type: String, required: true },
    label: { type: String, required: true },
    describedby: { type: String, default: undefined },
    disabled: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <div class="form-check form-switch mb-2">
        <input
            :id="id"
            class="form-check-input"
            type="checkbox"
            role="switch"
            :checked="modelValue"
            :aria-checked="modelValue"
            :aria-describedby="describedby"
            :disabled="disabled"
            @change="$emit('update:modelValue', $event.target.checked)"
        >
        <label :for="id" class="form-check-label">{{ label }}</label>
    </div>
</template>
