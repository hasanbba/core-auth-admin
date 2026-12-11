import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';

import './plugin-runtime';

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
import PluginsIndex from './Pages/Admin/Plugins/Index.vue';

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
    ['Admin/Plugins/Index', PluginsIndex],
]);

// Pages that render without the administration shell (no sidebar).
const standalonePages = new Set(['Auth/Login']);

const DEFAULT_SITE_NAME = 'Core administration';

// Tab title suffix. Kept in step with the saved site name on every navigation.
let siteName = DEFAULT_SITE_NAME;

if (document.querySelector('script[data-page="app"]')) {
    createInertiaApp({
        title: (title) => (title ? `${title} | ${siteName}` : siteName),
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
            siteName = props.initialPage.props.site?.name ?? DEFAULT_SITE_NAME;
            document.addEventListener('inertia:navigate', (event) => {
                siteName = event.detail.page.props.site?.name ?? DEFAULT_SITE_NAME;
            });

            createApp({ render: () => h(App, props) }).use(plugin).mount(el);
        },
        progress: { color: '#25857a', showSpinner: false },
    });
}
