<script setup>
import { computed } from 'vue';

defineOptions({ name: 'PsdField' });

const props = defineProps({
    /** Unique base id; controls receive `${id}-input`, help `${id}-help`, error `${id}-error`. */
    id: { type: String, required: true },
    label: { type: String, required: true },
    help: { type: String, default: null },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
});

const describedBy = computed(() => {
    const ids = [];
    if (props.help) ids.push(`${props.id}-help`);
    if (props.error) ids.push(`${props.id}-error`);
    return ids.length ? ids.join(' ') : undefined;
});
</script>

<template>
    <div class="psd-field mb-3">
        <label :for="`${id}-input`" class="form-label">
            {{ label }}
            <span v-if="required" class="psd-required-marker" aria-hidden="true">*</span>
            <span v-if="required" class="visually-hidden">(required)</span>
        </label>
        <slot
            :id="`${id}-input`"
            :describedby="describedBy"
            :invalid="Boolean(error)"
            :required="required"
        />
        <div v-if="help" :id="`${id}-help`" class="form-text">{{ help }}</div>
        <div v-if="error" :id="`${id}-error`" class="psd-field__error form-text">{{ error }}</div>
    </div>
</template>
