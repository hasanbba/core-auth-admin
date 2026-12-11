<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import PsdButton from '../../../Components/Actions/PsdButton.vue';
import PsdField from '../../../Components/Forms/PsdField.vue';
import PsdInput from '../../../Components/Forms/PsdInput.vue';
import PsdSelect from '../../../Components/Forms/PsdSelect.vue';

const props = defineProps({
    title: { type: String, required: true },
    settings: { type: Array, required: true },
    canManage: { type: Boolean, default: false },
});

// One form holds every setting. The server validates each key against its stored definition.
const form = useForm({
    settings: Object.fromEntries(props.settings.map((s) => [s.key, s.value])),
});

// Laravel reports errors under the "__" field names used by SettingsController.
function errorFor(key) {
    return form.errors[key.replace(/\./g, '__')] ?? null;
}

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

    <form novalidate class="psd-panel col-lg-7 px-4 py-4 psd-form" @submit.prevent="save">
        <template v-for="setting in settings" :key="setting.key">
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
        </template>

        <PsdButton
            v-if="canManage"
            type="submit"
            :loading="form.processing"
            loading-label="Saving"
        >Save settings</PsdButton>
    </form>
</template>
