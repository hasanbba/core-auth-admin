<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdInput from '../../../Components/Forms/PsdInput.vue';

const props = defineProps({
    title: { type: String, required: true },
    home: { type: Object, default: null },
});

// Starts from the saved name, or the manifest name when none is saved yet.
const form = useForm({
    display_name: props.home?.display_name ?? props.home?.manifest_name ?? '',
});

function submit() {
    form.patch('/admin/plugins/home', { preserveScroll: true });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb"><Link href="/admin/plugins">Plugins</Link> / Home page name</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">
                The name shown on the public home page while the home-page plugin is active.
            </p>
        </div>
    </header>

    <div class="row g-4">
    <div class="col-lg-8">
    <div class="psd-panel psd-form">
        <p v-if="!home" class="mb-0">
            No active plugin provides a home page. Activate one on the <Link href="/admin/plugins">Plugins</Link> page.
        </p>

        <form v-else novalidate @submit.prevent="submit">
            <p class="text-body-secondary">
                Plugin: <strong>{{ home.manifest_name }}</strong>
                <code class="ms-1">{{ home.key }}</code>
            </p>

            <div class="row g-3">
                <div class="col-md-6">
                    <PsdField id="display_name" label="Home page name" :error="form.errors.display_name" required
                        help="Up to 120 characters. Shown as plain text.">
                        <template #default="slotProps">
                            <PsdInput v-bind="slotProps" v-model="form.display_name" :required="true" :disabled="form.processing" maxlength="120" />
                        </template>
                    </PsdField>
                </div>
            </div>

            <div class="d-flex gap-2 pt-3">
                <PsdButton type="submit" :loading="form.processing" loading-label="Saving">Save name</PsdButton>
                <Link href="/admin/plugins" class="btn btn-outline-secondary">Back to plugins</Link>
            </div>
        </form>
    </div>
    </div>

    <aside class="col-lg-4" aria-labelledby="home-name-aside-heading">
        <section class="psd-panel psd-aside">
            <h2 id="home-name-aside-heading" class="psd-panel__title">About this name</h2>
            <ul class="psd-aside__list">
                <li>It is shown as plain text on the public home page.</li>
                <li>It applies only while the home-page plugin is active.</li>
            </ul>
        </section>
    </aside>
    </div>
</template>
