// Synthetic PoC plugin page A (DEC-014, build level). Not a product plugin.
// Vue comes from the Core runtime through the external 'vue' specifier; nothing here bundles Vue.
import { defineComponent, h } from 'vue';

export const pageIdentity = Object.freeze({ owner: 'poc-synthetic-b', page: 'overview' });

export default defineComponent({
    name: 'PocSyntheticBOverview',
    render() {
        return h('section', { class: 'psd-panel px-4 py-4', 'data-plugin-page': 'poc-synthetic-b/overview' }, [
            h('h1', { class: 'psd-page-header__title' }, 'Synthetic plugin B'),
        ]);
    },
});

