<script setup>
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

import PsdButton from '../../Components/Actions/PsdButton.vue';
import PsdButtonGroup from '../../Components/Actions/PsdButtonGroup.vue';
import PsdCard from '../../Components/Containers/PsdCard.vue';
import PsdSectionHeader from '../../Components/Containers/PsdSectionHeader.vue';
import PsdDataTable from '../../Components/Data/PsdDataTable.vue';
import PsdPagination from '../../Components/Data/PsdPagination.vue';
import PsdAlert from '../../Components/Feedback/PsdAlert.vue';
import PsdBadge from '../../Components/Feedback/PsdBadge.vue';
import PsdEmptyState from '../../Components/Feedback/PsdEmptyState.vue';
import PsdSkeleton from '../../Components/Feedback/PsdSkeleton.vue';
import PsdSpinner from '../../Components/Feedback/PsdSpinner.vue';
import PsdStatusIndicator from '../../Components/Feedback/PsdStatusIndicator.vue';
import PsdCheckbox from '../../Components/Forms/PsdCheckbox.vue';
import PsdField from '../../Components/Forms/PsdField.vue';
import PsdInput from '../../Components/Forms/PsdInput.vue';
import PsdRadio from '../../Components/Forms/PsdRadio.vue';
import PsdSelect from '../../Components/Forms/PsdSelect.vue';
import PsdSwitch from '../../Components/Forms/PsdSwitch.vue';
import PsdTextarea from '../../Components/Forms/PsdTextarea.vue';
import PsdValidationSummary from '../../Components/Forms/PsdValidationSummary.vue';
import PsdContainer from '../../Components/Layout/PsdContainer.vue';
import PsdConfirmDialog from '../../Components/Overlays/PsdConfirmDialog.vue';
import PsdDropdown from '../../Components/Overlays/PsdDropdown.vue';
import PsdModal from '../../Components/Overlays/PsdModal.vue';
import PsdTooltip from '../../Components/Overlays/PsdTooltip.vue';

defineProps({
    title: { type: String, required: true },
});

/* Action log: proves disabled/loading actions do not emit duplicate intent. */
const actionCount = ref(0);
const lastAction = ref('No action emitted yet.');

function recordAction(label) {
    actionCount.value += 1;
    lastAction.value = `${label} emitted (${actionCount.value} total).`;
}

/* Forms: synthetic draft state only; nothing is submitted. */
const name = ref('');
const role = ref('');
const notes = ref('');
const acknowledged = ref(false);
const notifications = ref(true);
const plan = ref('basic');
const showErrors = ref(false);

const roleOptions = [
    { value: 'editor', label: 'Editor (synthetic)' },
    { value: 'reviewer', label: 'Reviewer (synthetic)' },
    { value: 'viewer', label: 'Viewer (synthetic)' },
];

const plans = [
    { value: 'basic', label: 'Basic example' },
    { value: 'extended', label: 'Extended example' },
];

const formErrors = computed(() => {
    const errors = [];
    if (!name.value.trim()) errors.push({ id: 'showcase-name-error', message: 'Display name is required.' });
    if (!role.value) errors.push({ id: 'showcase-role-error', message: 'Select an example role.' });
    if (!acknowledged.value) errors.push({ id: 'showcase-terms', message: 'Acknowledge the synthetic notice.' });
    return errors;
});

/* Data presentation: deterministic synthetic rows. */
const columns = [
    { key: 'name', label: 'Example record', sortable: true },
    { key: 'status', label: 'Status', sortable: true },
    { key: 'updated', label: 'Updated', sortable: true, align: 'end' },
];

const rows = [
    { id: 1, name: 'Example record one', status: 'Active', updated: '2026-12-01' },
    { id: 2, name: 'Example record two', status: 'Pending', updated: '2026-12-03' },
    { id: 3, name: 'Example record three', status: 'Suspended', updated: '2026-12-05' },
];

const sortKey = ref('name');
const sortDirection = ref('asc');
const tableLoading = ref(false);
const tableEmpty = ref(false);

const sortedRows = computed(() => {
    if (tableEmpty.value) return [];
    const factor = sortDirection.value === 'desc' ? -1 : 1;
    return [...rows].sort((left, right) => String(left[sortKey.value]).localeCompare(String(right[sortKey.value])) * factor);
});

function onSort(key) {
    if (sortKey.value === key) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortKey.value = key;
        sortDirection.value = 'asc';
    }
}

const page = ref(2);
const pageCount = 5;

/* Overlays */
const modalOpen = ref(false);
const modalMounted = ref(false);
const modalSize = ref('md');
const outerTheme = ref('dark');
const innerTheme = ref('light');
const confirmOpen = ref(false);
const confirmBusy = ref(false);
const confirmAttempts = ref(0);
const confirmResult = ref('No confirmation yet.');
const dropdownChoice = ref('No menu selection yet.');

function requestConfirmation() {
    confirmAttempts.value += 1;
    confirmBusy.value = true;
}

function settleConfirmation(succeeded) {
    confirmBusy.value = false;
    if (succeeded) confirmOpen.value = false;
    confirmResult.value = succeeded ? 'Synthetic confirmation completed.' : 'Synthetic confirmation failed. Retry or cancel.';
}

function mountOpenDialog() {
    modalOpen.value = true;
    modalMounted.value = true;
}

function unmountDialog() {
    modalMounted.value = false;
    modalOpen.value = false;
}

function switchExampleTheme() {
    const previousOuter = outerTheme.value;
    outerTheme.value = innerTheme.value;
    innerTheme.value = previousOuter;
}
</script>

<template>
    <Head :title="title" />
    <div class="psd-ds">
        <h1 class="display-6 fw-semibold mb-2">{{ title }}</h1>
        <p class="psd-text-muted mb-4" style="max-width: 65ch">
            Private UI-01 showcase. Every example uses deterministic synthetic content and the shared
            design-system components. This page is available only through the existing private preview guard.
        </p>

        <!-- Design foundations -->
        <section class="mb-5" aria-labelledby="tokens-title">
            <h2 id="tokens-title" class="psd-section-header__title mb-1">Design foundations</h2>
            <p class="psd-text-muted">Semantic tokens resolve from the active Bootstrap appearance scope.</p>
            <PsdCard>
                <div class="row g-4">
                    <div class="col-12 col-lg-6">
                        <h3 class="h6">Semantic color</h3>
                        <ul class="list-unstyled d-flex flex-wrap gap-3 mb-0">
                            <li v-for="token in ['accent', 'surface', 'surface-raised', 'text', 'text-muted', 'success', 'warning', 'danger', 'info']" :key="token" class="d-flex align-items-center gap-2">
                                <span class="token-swatch" :style="{ background: `var(--psd-${token})` }" aria-hidden="true"></span>
                                <code>--psd-{{ token }}</code>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-6">
                        <h3 class="h6">Typography and spacing</h3>
                        <p class="mb-1" style="font-size: var(--psd-font-size-xl)">XL heading sample</p>
                        <p class="mb-1" style="font-size: var(--psd-font-size-md)">Body sample with the system font stack.</p>
                        <p class="mb-3 psd-text-xs psd-text-muted">Extra-small metadata sample</p>
                        <div class="d-flex align-items-end gap-2" aria-label="Spacing scale">
                            <span v-for="step in [1, 2, 3, 4, 5, 6]" :key="step" class="space-bar" :style="{ width: `var(--psd-space-${step})` }" :title="`--psd-space-${step}`"></span>
                        </div>
                    </div>
                </div>
            </PsdCard>
        </section>

        <!-- Actions -->
        <section class="mb-5">
            <PsdSectionHeader title="Actions" description="Buttons expose variants, sizes, disabled and pending states." />
            <PsdCard>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <PsdButton @click="recordAction('Primary')">Primary</PsdButton>
                    <PsdButton variant="secondary" @click="recordAction('Secondary')">Secondary</PsdButton>
                    <PsdButton variant="outline-secondary" @click="recordAction('Outline')">Outline</PsdButton>
                    <PsdButton variant="success" @click="recordAction('Success')">Success</PsdButton>
                    <PsdButton variant="danger" @click="recordAction('Danger')">Danger</PsdButton>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <PsdButton size="sm">Small</PsdButton>
                    <PsdButton>Medium</PsdButton>
                    <PsdButton size="lg">Large</PsdButton>
                    <PsdButton disabled>Disabled</PsdButton>
                    <PsdButton loading loading-label="Saving example">Loading</PsdButton>
                    <PsdButton icon-only label="Add example" variant="outline-secondary" @click="recordAction('Icon-only add')">
                        <span aria-hidden="true">+</span>
                    </PsdButton>
                </div>
                <PsdButtonGroup label="Example grouped actions">
                    <PsdButton variant="outline-secondary" size="sm" @click="recordAction('Group left')">Left</PsdButton>
                    <PsdButton variant="outline-secondary" size="sm" @click="recordAction('Group middle')">Middle</PsdButton>
                    <PsdButton variant="outline-secondary" size="sm" @click="recordAction('Group right')">Right</PsdButton>
                </PsdButtonGroup>
                <PsdAlert class="mt-3 mb-0" variant="info" title="Action log">{{ lastAction }}</PsdAlert>
            </PsdCard>
        </section>

        <!-- Forms -->
        <section class="mb-5">
            <PsdSectionHeader title="Forms" description="Field wrappers associate labels, help text and errors with their controls." />
            <PsdCard>
                <PsdValidationSummary :errors="showErrors ? formErrors : []" />
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <PsdField id="showcase-name" label="Display name" help="Synthetic help text; nothing is submitted." :error="showErrors && !name.trim() ? 'Display name is required.' : null" required>
                            <template #default="{ id, describedby, invalid, required }">
                                <PsdInput :id="id" v-model="name" :describedby="describedby" :invalid="invalid" :required="required" placeholder="Example name" />
                            </template>
                        </PsdField>
                    </div>
                    <div class="col-12 col-md-6">
                        <PsdField id="showcase-role" label="Example role" :error="showErrors && !role ? 'Select an example role.' : null" required>
                            <template #default="{ id, describedby, invalid, required }">
                                <PsdSelect :id="id" v-model="role" :options="roleOptions" :describedby="describedby" :invalid="invalid" :required="required" placeholder="Choose a synthetic role" />
                            </template>
                        </PsdField>
                    </div>
                    <div class="col-12">
                        <PsdField id="showcase-notes" label="Notes" help="Optional synthetic notes.">
                            <template #default="{ id, describedby }">
                                <PsdTextarea :id="id" v-model="notes" :describedby="describedby" placeholder="Example notes" />
                            </template>
                        </PsdField>
                    </div>
                    <div class="col-12 col-md-6">
                        <PsdCheckbox id="showcase-terms" v-model="acknowledged" label="I acknowledge the synthetic notice" />
                        <PsdSwitch id="showcase-notify" v-model="notifications" label="Enable example notifications" />
                    </div>
                    <div class="col-12 col-md-6">
                        <fieldset>
                            <legend class="form-label">Example plan</legend>
                            <PsdRadio
                                v-for="option in plans"
                                :id="`showcase-plan-${option.value}`"
                                :key="option.value"
                                v-model="plan"
                                name="showcase-plan"
                                :value="option.value"
                                :label="option.label"
                            />
                        </fieldset>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-2">
                    <PsdButton @click="showErrors = true">Validate example</PsdButton>
                    <PsdButton variant="outline-secondary" @click="showErrors = false; name = ''; role = ''; notes = ''; acknowledged = false; notifications = true; plan = 'basic'">Reset</PsdButton>
                </div>
            </PsdCard>
        </section>

        <!-- Data presentation -->
        <section class="mb-5">
            <PsdSectionHeader title="Data presentation" description="Tables and pagers are presentation-only; server querying belongs to later tasks." />
            <PsdCard>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <PsdButton size="sm" variant="outline-secondary" @click="tableLoading = !tableLoading">Toggle loading</PsdButton>
                    <PsdButton size="sm" variant="outline-secondary" @click="tableEmpty = !tableEmpty">Toggle empty</PsdButton>
                </div>
                <PsdDataTable
                    :columns="columns"
                    :rows="sortedRows"
                    :loading="tableLoading"
                    :sort-key="sortKey"
                    :sort-direction="sortDirection"
                    caption="Synthetic example records"
                    empty-message="No synthetic records match this example."
                    @sort="onSort"
                >
                    <template #cell-status="{ value }">
                        <PsdBadge :variant="value === 'Active' ? 'success' : value === 'Pending' ? 'warning' : 'secondary'">{{ value }}</PsdBadge>
                    </template>
                </PsdDataTable>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
                    <p class="psd-text-muted mb-0">Page {{ page }} of {{ pageCount }}</p>
                    <PsdPagination v-model:page="page" :page-count="pageCount" label="Example records pagination" />
                </div>
            </PsdCard>
        </section>

        <!-- Containers and feedback -->
        <section class="mb-5">
            <PsdSectionHeader title="Containers and feedback" description="Grouping primitives and non-color status feedback." />
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <PsdCard>
                        <template #header><h3 class="h6 mb-0">Container sizes</h3></template>
                        <PsdContainer size="narrow" class="border rounded p-2 mb-2">Narrow container</PsdContainer>
                        <PsdContainer size="default" class="border rounded p-2">Default container</PsdContainer>
                    </PsdCard>
                </div>
                <div class="col-12 col-lg-6">
                    <PsdCard>
                        <template #header><h3 class="h6 mb-0">Feedback states</h3></template>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <PsdBadge variant="success" label="Status">Active</PsdBadge>
                            <PsdBadge variant="warning" label="Status">Pending</PsdBadge>
                            <PsdBadge variant="secondary" label="Status">Inactive</PsdBadge>
                        </div>
                        <div class="d-flex flex-wrap gap-3 mb-3">
                            <PsdStatusIndicator status="success" label="Available" />
                            <PsdStatusIndicator status="warning" label="Needs review" />
                            <PsdStatusIndicator status="danger" label="Unavailable" />
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <PsdSpinner label="Loading example" />
                            <span class="psd-text-muted">Loading indicator</span>
                        </div>
                        <div aria-busy="true" aria-live="polite" class="mb-3">
                            <span class="visually-hidden">Loading example content</span>
                            <PsdSkeleton width="70%" class="mb-2" />
                            <PsdSkeleton width="45%" height="0.75rem" />
                        </div>
                        <PsdEmptyState title="No examples yet" message="Synthetic empty-state presentation.">
                            <template #action><PsdButton size="sm" variant="outline-secondary">Example action</PsdButton></template>
                        </PsdEmptyState>
                    </PsdCard>
                </div>
                <div class="col-12">
                    <PsdAlert variant="success" title="Saved">A synthetic success message.</PsdAlert>
                    <PsdAlert variant="warning" title="Check input">A synthetic warning message.</PsdAlert>
                    <PsdAlert variant="danger" title="Example error" urgent>A synthetic urgent error message.</PsdAlert>
                    <PsdAlert variant="info" title="Dismissible" dismissible @dismissed="recordAction('Alert dismissed')">A dismissible synthetic notice.</PsdAlert>
                </div>
            </div>
        </section>

        <!-- Overlays -->
        <section class="mb-5">
            <PsdSectionHeader title="Overlays" description="Dialogs, menus and tooltips manage focus and keyboard dismissal." />
            <PsdCard>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <PsdButton variant="outline-secondary" @click="modalOpen = true">Open modal</PsdButton>
                    <PsdButton v-if="!modalMounted" variant="outline-secondary" @click="mountOpenDialog">Mount open modal</PsdButton>
                    <PsdButton variant="danger" @click="confirmOpen = true">Request confirmation</PsdButton>
                    <PsdDropdown label="Example menu" :items="[{ key: 'edit', label: 'Edit example' }, { key: 'duplicate', label: 'Duplicate example' }, { key: 'archive', label: 'Archive example', disabled: true }]" @select="dropdownChoice = `Selected: ${$event}`" />
                    <PsdTooltip text="Synthetic tooltip text">
                        <template #default="{ describedby }">
                            <button type="button" class="btn btn-sm btn-outline-secondary" :aria-describedby="describedby">Hover or focus for tooltip</button>
                        </template>
                    </PsdTooltip>
                </div>
                <p class="psd-text-muted mb-1">Menu: {{ dropdownChoice }}</p>
                <p class="psd-text-muted mb-0">Confirmation: {{ confirmResult }}</p>
                <p class="psd-text-muted mb-0">Confirmation attempts: {{ confirmAttempts }}</p>
                <label class="d-block mt-3" for="showcase-modal-size">Example modal size</label>
                <select id="showcase-modal-size" v-model="modalSize" class="form-select w-auto">
                    <option v-for="size in ['sm', 'md', 'lg', 'xl']" :key="size" :value="size">{{ size }}</option>
                </select>
            </PsdCard>
        </section>

        <div :data-bs-theme="outerTheme">
            <div :data-bs-theme="innerTheme">
                <PsdModal v-if="!modalMounted" v-model="modalOpen" title="Example dialog" :size="modalSize">
                    <p class="mb-2">A synthetic dialog body. Tab and Shift+Tab stay inside, Escape closes it, and focus returns to the opener.</p>
                    <PsdButton variant="outline-secondary" @click="switchExampleTheme">Switch example theme</PsdButton>
                    <template #footer>
                        <PsdButton variant="outline-secondary" @click="modalOpen = false">Close</PsdButton>
                        <PsdButton @click="recordAction('Modal acknowledged'); modalOpen = false">Acknowledge</PsdButton>
                    </template>
                </PsdModal>
                <PsdModal v-else v-model="modalOpen" title="Initially open example" @closed="unmountDialog">
                    <PsdButton variant="outline-secondary" @click="unmountDialog">Unmount open modal</PsdButton>
                </PsdModal>
            </div>
        </div>

        <PsdConfirmDialog
            v-model="confirmOpen"
            title="Confirm synthetic action"
            message="This only demonstrates a pending confirmation; no business operation runs."
            :busy="confirmBusy"
            @confirm="requestConfirmation"
        >
            <div v-if="confirmBusy" class="d-flex flex-wrap gap-2 mt-3">
                <PsdButton @click="settleConfirmation(true)">Complete synthetic operation</PsdButton>
                <PsdButton variant="outline-secondary" @click="settleConfirmation(false)">Fail synthetic operation</PsdButton>
            </div>
        </PsdConfirmDialog>
    </div>
</template>

<style scoped>
.psd-ds :deep(.psd-pagination) {
    flex-wrap: wrap;
    row-gap: var(--psd-space-2);
}

.token-swatch {
    block-size: 1.25rem;
    border: 1px solid var(--psd-border);
    border-radius: var(--psd-radius-sm);
    display: inline-block;
    inline-size: 1.25rem;
}

.space-bar {
    background: var(--psd-accent);
    border-radius: var(--psd-radius-sm);
    display: inline-block;
    block-size: 1rem;
}
</style>
