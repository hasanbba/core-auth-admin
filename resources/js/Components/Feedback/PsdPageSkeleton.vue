<script setup>
/**
 * Page-shaped loading placeholder.
 *
 * Each variant mirrors the layout of the admin page it stands in for, so the
 * content area does not jump when the real page arrives. The variant is chosen
 * from the destination URL by AdminLayout. It is decorative: it is hidden from
 * assistive technology, and the layout announces the loading state.
 */
defineProps({
    variant: {
        type: String,
        default: 'panel',
        validator: (value) => ['dashboard', 'list', 'table', 'form', 'panel'].includes(value),
    },
});
</script>

<template>
    <div class="psd-page-skeleton" aria-hidden="true">
        <header class="psd-page-skeleton__header">
            <span class="psd-skel psd-skel--crumb"></span>
            <span class="psd-skel psd-skel--title"></span>
            <span class="psd-skel psd-skel--line"></span>
        </header>

        <template v-if="variant === 'dashboard'">
            <div class="psd-kpi-grid">
                <div v-for="n in 4" :key="n" class="psd-skel-card">
                    <span class="psd-skel psd-skel--label"></span>
                    <span class="psd-skel psd-skel--value"></span>
                    <span class="psd-skel psd-skel--line psd-skel--short"></span>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <div class="psd-skel-panel">
                        <span class="psd-skel psd-skel--heading"></span>
                        <span v-for="n in 5" :key="n" class="psd-skel psd-skel--row"></span>
                    </div>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="psd-skel-panel">
                        <span class="psd-skel psd-skel--heading"></span>
                        <span v-for="n in 4" :key="n" class="psd-skel psd-skel--tile"></span>
                    </div>
                </div>
            </div>
        </template>

        <template v-else-if="variant === 'list' || variant === 'table'">
            <div v-if="variant === 'list'" class="psd-kpi-grid">
                <div v-for="n in 4" :key="n" class="psd-skel-card">
                    <span class="psd-skel psd-skel--label"></span>
                    <span class="psd-skel psd-skel--value"></span>
                    <span class="psd-skel psd-skel--line psd-skel--short"></span>
                </div>
            </div>
            <div class="psd-skel-panel psd-skel-panel--flush">
                <div class="psd-skel-toolbar">
                    <span class="psd-skel psd-skel--input"></span>
                    <span v-for="n in 4" :key="n" class="psd-skel psd-skel--pill"></span>
                </div>
                <div class="psd-skel-table">
                    <span class="psd-skel psd-skel--row-head"></span>
                    <span v-for="n in 6" :key="n" class="psd-skel psd-skel--row"></span>
                </div>
            </div>
        </template>

        <template v-else-if="variant === 'form'">
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="psd-skel-panel">
                        <span class="psd-skel psd-skel--heading"></span>
                        <div class="row g-3">
                            <div v-for="n in 6" :key="n" class="col-12 col-md-6">
                                <span class="psd-skel psd-skel--label"></span>
                                <span class="psd-skel psd-skel--input"></span>
                            </div>
                        </div>
                        <span class="psd-skel psd-skel--button"></span>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="psd-skel-panel">
                        <span class="psd-skel psd-skel--heading"></span>
                        <span v-for="n in 3" :key="n" class="psd-skel psd-skel--line"></span>
                    </div>
                </div>
            </div>
        </template>

        <template v-else>
            <div class="psd-skel-panel">
                <span class="psd-skel psd-skel--heading"></span>
                <span v-for="n in 6" :key="n" class="psd-skel psd-skel--line"></span>
            </div>
        </template>
    </div>
</template>
