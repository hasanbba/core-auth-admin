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
        This second fixture can be opened directly or through the Foundation menu.
        The administration layout stays in place during an internal visit.
    </p>
    <Link class="btn btn-outline-secondary mt-2" :href="navigation[0].href">Back to overview</Link>
</template>
