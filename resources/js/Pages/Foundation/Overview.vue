<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: { type: String, required: true },
});
</script>

<template>
    <Head :title="title" />
    <h1 class="display-6 fw-semibold mb-3">{{ title }}</h1>
    <p class="foundation-summary text-body-secondary">
        This private preview demonstrates navigation inside the Core administration layout.
        The preview pages use synthetic content.
    </p>
    <Link class="btn btn-outline-secondary mt-2" href="/foundation/details">View details</Link>
</template>
