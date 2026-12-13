<script setup>
/**
 * Global settings.
 *
 * The general form holds every text, choice and number setting. The server
 * validates each key against its stored definition and reports errors under the
 * "__" field names used by SettingsController. Image settings (logo, favicon)
 * are not part of that form: they upload and remove through BrandingController
 * on the Branding tab. Fields are disabled, and the save actions hidden, when
 * the server reports the account cannot manage settings.
 */
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdInput from '../../../Components/Forms/PsdInput.vue';
import PsdSelect from '../../../Components/Forms/PsdSelect.vue';
import PsdStatCard from '../../../Components/Admin/PsdStatCard.vue';

const props = defineProps({
    title: { type: String, required: true },
    settings: { type: Array, required: true },
    canManage: { type: Boolean, default: false },
});

const page = usePage();

/*
 * Tab grouping is a presentation choice made here. A setting key missing from
 * every group falls back to General, so a new server-defined setting still appears.
 */
const TABS = [
    { id: 'general', label: 'General', keys: ['site.name'] },
    { id: 'regional', label: 'Regional', keys: ['site.timezone', 'site.date_format'] },
    { id: 'branding', label: 'Branding', keys: ['site.logo', 'site.favicon'] },
];

function tabFor(key) {
    return TABS.find((tab) => tab.keys.includes(key))?.id ?? 'general';
}

// Image settings are managed by the Branding tab, not by the general form.
const formSettings = computed(() => props.settings.filter((s) => s.kind !== 'image'));

const form = useForm({
    settings: Object.fromEntries(formSettings.value.map((s) => [s.key, s.value])),
});

const activeTab = ref(TABS[0].id);

// Only tabs that hold at least one setting are shown.
const visibleTabs = computed(() => TABS.filter((tab) => props.settings.some((s) => tabFor(s.key) === tab.id)));

const visibleSettings = computed(() => formSettings.value.filter((s) => tabFor(s.key) === activeTab.value));

const isBrandingTab = computed(() => activeTab.value === 'branding');

function countIn(tabId) {
    return props.settings.filter((s) => tabFor(s.key) === tabId).length;
}

// Laravel reports errors under the "__" field names used by SettingsController.
function errorFor(key) {
    return form.errors[key.replace(/\./g, '__')] ?? null;
}

// The save covers every tab, so a failed save switches to the tab holding the first error.
watch(
    () => form.errors,
    (errors) => {
        const first = Object.keys(errors)[0];
        const setting = formSettings.value.find((s) => s.key.replace(/\./g, '__') === first);

        if (setting) {
            activeTab.value = tabFor(setting.key);
        }
    },
);

function fieldId(key) {
    return key.replace(/\./g, '-');
}

function optionsFor(setting) {
    return (setting.rules.options ?? []).map((o) => ({ value: o.value, label: o.label }));
}

function save() {
    form.patch('/admin/settings', { preserveScroll: true });
}

/* ---- Branding: each asset uploads on its own form, so one failure does not block the other. ---- */
const BRANDING_ASSETS = [
    { asset: 'logo', label: 'Logo', key: 'site.logo', accept: '.png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp', urlProp: 'logoUrl' },
    { asset: 'favicon', label: 'Favicon', key: 'site.favicon', accept: '.png,.webp,.ico,image/png,image/webp,image/x-icon', urlProp: 'faviconUrl' },
];

const brandingForms = {
    logo: useForm({ file: null }),
    favicon: useForm({ file: null }),
};

function brandingSetting(key) {
    return props.settings.find((s) => s.key === key) ?? null;
}

function currentBrandingUrl(urlProp) {
    return page.props.branding?.[urlProp] ?? null;
}

function uploadBranding(asset) {
    brandingForms[asset].post(`/admin/settings/branding/${asset}`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => brandingForms[asset].reset(),
    });
}

function removeBranding(asset, label) {
    if (!window.confirm(`Remove the ${label.toLowerCase()}? The default will be used.`)) {
        return;
    }

    router.delete(`/admin/settings/branding/${asset}`, { preserveScroll: true });
}
</script>

<template>
    <Head :title="title" />

    <header class="psd-page-header">
        <div>
            <div class="psd-breadcrumb">Administration</div>
            <h1 class="psd-page-header__title">{{ title }}</h1>
            <p class="psd-page-header__description">Global settings for this installation.</p>
        </div>
    </header>

    <section class="psd-kpi-grid" aria-label="Settings totals">
        <PsdStatCard label="Total settings" :value="settings.length" hint="Defined for this installation" icon="settings" tone="blue" />
        <PsdStatCard label="General" :value="countIn('general')" hint="Site identity" icon="overview" tone="violet" />
        <PsdStatCard label="Regional" :value="countIn('regional')" hint="Time zone and date display" icon="design" tone="green" />
        <PsdStatCard label="Editable" :value="canManage ? settings.length : 0" hint="Changeable by your account" icon="lock" tone="amber" />
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            <form novalidate class="psd-panel psd-form" aria-labelledby="settings-heading" @submit.prevent="save">
                <div class="psd-panel__head">
                    <div>
                        <h2 id="settings-heading" class="psd-panel__title">Configuration</h2>
                        <p class="psd-panel__subtitle">{{ settings.length }} {{ settings.length === 1 ? 'setting' : 'settings' }}</p>
                    </div>
                </div>

                <ul v-if="visibleTabs.length > 1" class="nav nav-tabs psd-settings-tabs" role="tablist" aria-label="Setting groups">
                    <li v-for="tab in visibleTabs" :key="tab.id" class="nav-item" role="presentation">
                        <button
                            :id="`settings-tab-${tab.id}`"
                            type="button"
                            role="tab"
                            class="nav-link"
                            :class="{ active: activeTab === tab.id }"
                            :aria-selected="activeTab === tab.id ? 'true' : 'false'"
                            :aria-controls="`settings-panel-${tab.id}`"
                            :tabindex="activeTab === tab.id ? 0 : -1"
                            @click="activeTab = tab.id"
                        >{{ tab.label }}</button>
                    </li>
                </ul>

                <div
                    v-if="!isBrandingTab"
                    :id="`settings-panel-${activeTab}`"
                    :role="visibleTabs.length > 1 ? 'tabpanel' : null"
                    :aria-labelledby="visibleTabs.length > 1 ? `settings-tab-${activeTab}` : null"
                    class="psd-setting-list"
                >
                    <div v-for="setting in visibleSettings" :key="setting.key" class="psd-setting">
                        <PsdField
                            :id="fieldId(setting.key)"
                            :label="setting.rules.label ?? setting.key"
                            :help="setting.rules.help ?? null"
                            :error="errorFor(setting.key)"
                            :required="true"
                        >
                            <template #default="slotProps">
                                <PsdSelect
                                    v-if="setting.kind === 'choice'"
                                    v-bind="slotProps"
                                    v-model="form.settings[setting.key]"
                                    :options="optionsFor(setting)"
                                    :required="true"
                                    :disabled="!canManage || form.processing"
                                />
                                <PsdInput
                                    v-else
                                    v-bind="slotProps"
                                    v-model="form.settings[setting.key]"
                                    :required="true"
                                    :disabled="!canManage || form.processing"
                                />
                            </template>
                        </PsdField>
                    </div>
                </div>

                <div
                    v-else
                    id="settings-panel-branding"
                    role="tabpanel"
                    aria-labelledby="settings-tab-branding"
                    class="psd-branding"
                >
                    <section
                        v-for="item in BRANDING_ASSETS"
                        :key="item.asset"
                        class="psd-branding__item"
                        :aria-labelledby="`branding-${item.asset}-title`"
                    >
                        <h3 :id="`branding-${item.asset}-title`" class="psd-branding__title">{{ item.label }}</h3>
                        <p class="psd-branding__help" :id="`branding-${item.asset}-help`">
                            {{ brandingSetting(item.key)?.rules.help }}
                        </p>

                        <div class="psd-branding__current">
                            <img
                                v-if="currentBrandingUrl(item.urlProp)"
                                :src="currentBrandingUrl(item.urlProp)"
                                :alt="`Current ${item.label.toLowerCase()}`"
                                class="psd-branding__preview"
                                :class="{ 'psd-branding__preview--icon': item.asset === 'favicon' }"
                            >
                            <span v-else class="text-body-secondary">
                                No {{ item.label.toLowerCase() }} uploaded. The default is used.
                            </span>
                        </div>

                        <form v-if="canManage" novalidate class="psd-branding__form" @submit.prevent="uploadBranding(item.asset)">
                            <label :for="`branding-file-${item.asset}`" class="form-label">Choose a new {{ item.label.toLowerCase() }}</label>
                            <input
                                :id="`branding-file-${item.asset}`"
                                type="file"
                                class="form-control"
                                :accept="item.accept"
                                :aria-describedby="`branding-${item.asset}-help`"
                                :disabled="brandingForms[item.asset].processing"
                                @change="brandingForms[item.asset].file = $event.target.files[0] ?? null"
                            >
                            <p v-if="brandingForms[item.asset].errors.file" class="text-danger small mt-1 mb-0" role="alert">
                                {{ brandingForms[item.asset].errors.file }}
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <PsdButton
                                    type="submit"
                                    :disabled="!brandingForms[item.asset].file"
                                    :loading="brandingForms[item.asset].processing"
                                    loading-label="Uploading"
                                >Upload {{ item.label.toLowerCase() }}</PsdButton>
                                <PsdButton
                                    v-if="currentBrandingUrl(item.urlProp)"
                                    type="button"
                                    variant="outline-danger"
                                    @click="removeBranding(item.asset, item.label)"
                                >Remove</PsdButton>
                            </div>
                        </form>
                    </section>
                </div>

                <div v-if="canManage && !isBrandingTab" class="psd-settings-footer">
                    <PsdButton
                        type="submit"
                        :loading="form.processing"
                        loading-label="Saving"
                    >Save settings</PsdButton>
                </div>
            </form>
        </div>

        <aside class="col-lg-4" aria-labelledby="settings-aside-heading">
            <section class="psd-panel psd-aside">
                <h2 id="settings-aside-heading" class="psd-panel__title">About these settings</h2>
                <ul class="psd-aside__list">
                    <li>Settings apply to this whole installation.</li>
                    <li>Each value is validated on the server before it is saved.</li>
                    <li v-if="!canManage">
                        This view is read-only: your account can see these settings but cannot change them.
                    </li>
                </ul>
            </section>
        </aside>
    </div>
</template>
