<script setup>
/**
 * Global settings.
 *
 * One form holds every setting. The server validates each key against its
 * stored definition and reports errors under the "__" field names used by
 * SettingsController. Fields are disabled, and the save action hidden, when
 * the server reports the account cannot manage settings.
 */
import { Head, useForm } from '@inertiajs/vue3';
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

/*
 * Tab grouping is a presentation choice made here. A setting key missing from
 * every group falls back to General, so a new server-defined setting still appears.
 */
const TABS = [
    { id: 'general', label: 'General', keys: ['site.name'] },
    { id: 'regional', label: 'Regional', keys: ['site.timezone', 'site.date_format'] },
];

function tabFor(key) {
    return TABS.find((tab) => tab.keys.includes(key))?.id ?? 'general';
}

const form = useForm({
    settings: Object.fromEntries(props.settings.map((s) => [s.key, s.value])),
});

const activeTab = ref(TABS[0].id);

// Only tabs that hold at least one setting are shown.
const visibleTabs = computed(() => TABS.filter((tab) => props.settings.some((s) => tabFor(s.key) === tab.id)));

const visibleSettings = computed(() => props.settings.filter((s) => tabFor(s.key) === activeTab.value));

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
        const setting = props.settings.find((s) => s.key.replace(/\./g, '__') === first);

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

                <div v-if="canManage" class="psd-settings-footer">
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
