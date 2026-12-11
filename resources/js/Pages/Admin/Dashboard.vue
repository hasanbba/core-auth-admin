<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: { type: String, required: true },
});
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">You are signed in.</p>
        </div>
        <Link href="/logout" method="post" as="button" class="btn btn-outline-secondary">Sign out</Link>
    </header>
</template>
