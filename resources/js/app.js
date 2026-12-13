import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';

import './plugin-runtime';

import AdminLayout from './Layouts/AdminLayout.vue';
import Details from './Pages/Foundation/Details.vue';
import DesignSystem from './Pages/Foundation/DesignSystem.vue';
import Overview from './Pages/Foundation/Overview.vue';
import Login from './Pages/Auth/Login.vue';
import ForgotPassword from './Pages/Auth/ForgotPassword.vue';
import ResetPassword from './Pages/Auth/ResetPassword.vue';
import Dashboard from './Pages/Admin/Dashboard.vue';
import UsersIndex from './Pages/Admin/Users/Index.vue';
import UsersCreate from './Pages/Admin/Users/Create.vue';
import UsersShow from './Pages/Admin/Users/Show.vue';
import AuditIndex from './Pages/Admin/Audit/Index.vue';
import AccountPassword from './Pages/Account/Password.vue';
import AccountProfile from './Pages/Account/Profile.vue';
import SettingsIndex from './Pages/Admin/Settings/Index.vue';
import HealthIndex from './Pages/Admin/Health/Index.vue';
import PluginsIndex from './Pages/Admin/Plugins/Index.vue';
import PluginHomeName from './Pages/Admin/Plugins/HomeName.vue';
import RolesIndex from './Pages/Admin/Roles/Index.vue';
import RolesEdit from './Pages/Admin/Roles/Edit.vue';
import RolesCreate from './Pages/Admin/Roles/Create.vue';

const pages = new Map([
    ['Foundation/Overview', Overview],
    ['Foundation/Details', Details],
    ['Foundation/DesignSystem', DesignSystem],
    ['Auth/Login', Login],
    ['Auth/ForgotPassword', ForgotPassword],
    ['Auth/ResetPassword', ResetPassword],
    ['Admin/Dashboard', Dashboard],
    ['Admin/Users/Index', UsersIndex],
    ['Admin/Users/Create', UsersCreate],
    ['Admin/Users/Show', UsersShow],
    ['Admin/Audit/Index', AuditIndex],
    ['Account/Password', AccountPassword],
    ['Account/Profile', AccountProfile],
    ['Admin/Settings/Index', SettingsIndex],
    ['Admin/Health/Index', HealthIndex],
    ['Admin/Plugins/Index', PluginsIndex],
    ['Admin/Plugins/HomeName', PluginHomeName],
    ['Admin/Roles/Index', RolesIndex],
    ['Admin/Roles/Edit', RolesEdit],
    ['Admin/Roles/Create', RolesCreate],
]);

// Pages that render without the administration shell (no sidebar).
const standalonePages = new Set(['Auth/Login', 'Auth/ForgotPassword', 'Auth/ResetPassword']);

const DEFAULT_SITE_NAME = 'Core administration';

const pluginPagePattern = /^Plugin\/([a-z][a-z0-9-]{2,63})\/(\d+\.\d+\.\d+)\/([A-Za-z0-9][A-Za-z0-9._-]{0,80})$/;

// Tab title suffix. Kept in step with the saved site name on every navigation.
let siteName = DEFAULT_SITE_NAME;

if (document.querySelector('script[data-page="app"]')) {
    createInertiaApp({
        title: (title) => (title ? `${title} | ${siteName}` : siteName),
        resolve(name) {
            // Plugin pages (PoC): the name carries the owner, version and published file. The URL is built only
            // from this strict pattern, and the asset route decides whether the file may be served.
            const pluginPage = pluginPagePattern.exec(name);
            if (pluginPage) {
                const [, key, version, stem] = pluginPage;

                return import(/* @vite-ignore */ `/plugin-assets/${key}/${version}/${stem}.js`).then((module) => {
                    module.default.layout = AdminLayout;

                    return module.default;
                });
            }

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
        // Short delay so the top bar appears at once on quick navigations, as on video sites.
        progress: { color: '#25857a', showSpinner: false, delay: 80 },
    });
}
