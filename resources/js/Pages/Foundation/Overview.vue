<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: { type: String, required: true },
    navigation: { type: Array, required: true },
});
</script>

<template>
    <Head :title="title" />
    <h1 class="display-6 fw-semibold mb-3">{{ title }}</h1>
    <p class="foundation-summary text-body-secondary">
        This private preview demonstrates navigation inside the Core administration layout.
        Both pages use synthetic content.
    </p>
    <Link class="btn btn-outline-secondary mt-2" :href="navigation[1].href">View details</Link>
</template>
