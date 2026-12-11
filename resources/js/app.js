import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';

import AdminLayout from './Layouts/AdminLayout.vue';
import Details from './Pages/Foundation/Details.vue';
import DesignSystem from './Pages/Foundation/DesignSystem.vue';
import Overview from './Pages/Foundation/Overview.vue';
import Login from './Pages/Auth/Login.vue';
import Dashboard from './Pages/Admin/Dashboard.vue';
import UsersIndex from './Pages/Admin/Users/Index.vue';
import UsersCreate from './Pages/Admin/Users/Create.vue';
import UsersShow from './Pages/Admin/Users/Show.vue';
import AuditIndex from './Pages/Admin/Audit/Index.vue';
import AccountPassword from './Pages/Account/Password.vue';
import SettingsIndex from './Pages/Admin/Settings/Index.vue';

const pages = new Map([
    ['Foundation/Overview', Overview],
    ['Foundation/Details', Details],
    ['Foundation/DesignSystem', DesignSystem],
    ['Auth/Login', Login],
    ['Admin/Dashboard', Dashboard],
    ['Admin/Users/Index', UsersIndex],
    ['Admin/Users/Create', UsersCreate],
    ['Admin/Users/Show', UsersShow],
    ['Admin/Audit/Index', AuditIndex],
    ['Account/Password', AccountPassword],
    ['Admin/Settings/Index', SettingsIndex],
]);

// Pages that render without the administration shell (no sidebar).
const standalonePages = new Set(['Auth/Login']);

if (document.querySelector('script[data-page="app"]')) {
    createInertiaApp({
        title: (title) => title ? `${title} | Core administration` : 'Core administration',
        resolve(name) {
            const page = pages.get(name);
            if (!page) {
                throw new Error(`Unknown Core page: ${name}`);
            }

            if (!standalonePages.has(name)) {
                page.layout = AdminLayout;
            }
            return page;
        },
        setup({ el, App, props, plugin }) {
            createApp({ render: () => h(App, props) }).use(plugin).mount(el);
        },
        progress: { color: '#25857a', showSpinner: false },
    });
}
