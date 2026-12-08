<script setup>
import { nextTick, ref, watch } from 'vue';

defineOptions({ name: 'PsdValidationSummary' });

const props = defineProps({
    /** Array of { id?, message }. id links to the invalid control's error element. */
    errors: { type: Array, default: () => [] },
    title: { type: String, default: 'Please correct the following' },
});

const summary = ref(null);

function focus() {
    summary.value?.focus();
}

// Move focus to the summary when validation errors appear so keyboard and
// assistive users are taken to the actionable list.
watch(() => props.errors.length, async (count) => {
    if (count > 0) {
        await nextTick();
        focus();
    }
});

defineExpose({ focus });
</script>

<template>
    <div
        v-if="errors.length"
        ref="summary"
        class="alert alert-danger psd-validation-summary"
        role="alert"
        tabindex="-1"
    >
        <p class="fw-semibold mb-1">{{ title }}</p>
        <ul class="mb-0">
            <li v-for="(error, index) in errors" :key="index">
                <a v-if="error.id" :href="`#${error.id}`">{{ error.message }}</a>
                <span v-else>{{ error.message }}</span>
            </li>
        </ul>
    </div>
</template>
