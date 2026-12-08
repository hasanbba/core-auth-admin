import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';

import AdminLayout from './Layouts/AdminLayout.vue';
import Details from './Pages/Foundation/Details.vue';
import DesignSystem from './Pages/Foundation/DesignSystem.vue';
import Overview from './Pages/Foundation/Overview.vue';

const pages = new Map([
    ['Foundation/Overview', Overview],
    ['Foundation/Details', Details],
    ['Foundation/DesignSystem', DesignSystem],
]);

if (document.querySelector('script[data-page="app"]')) {
    createInertiaApp({
        title: (title) => title ? `${title} | Core administration` : 'Core administration',
        resolve(name) {
            const page = pages.get(name);
            if (!page) {
                throw new Error(`Unknown Core page: ${name}`);
            }

            page.layout = AdminLayout;
            return page;
        },
        setup({ el, App, props, plugin }) {
            createApp({ render: () => h(App, props) }).use(plugin).mount(el);
        },
        progress: { color: '#25857a', showSpinner: false },
    });
}
