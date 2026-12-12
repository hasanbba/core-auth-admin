export const dashboard = { id: 'dashboard', label: 'Dashboard', href: '/dashboard', icon: 'dashboard' };

// Administration links appear only when the server lists them, which it does
// only for users who hold the matching capability. Server routes remain the
// real protection.
const administrationGroup = {
    id: 'administration',
    label: 'Administration',
    children: [
        { id: 'users', label: 'Users', href: '/admin/users', icon: 'users' },
        { id: 'roles', label: 'Roles', href: '/admin/roles', icon: 'users' },
        { id: 'audit', label: 'Audit log', href: '/admin/audit', icon: 'audit' },
        { id: 'settings', label: 'Settings', href: '/admin/settings', icon: 'settings' },
        { id: 'plugins', label: 'Plugins', href: '/admin/plugins', icon: 'plugins' },
        { id: 'plugin-home-name', label: 'Home page name', href: '/admin/plugins/home', icon: 'plugins' },
    ],
};

const accountGroup = {
    id: 'account',
    label: 'Account',
    children: [
        { id: 'password', label: 'Change password', href: '/account/password', icon: 'password' },
    ],
};

// The shell renderer consumes presentation metadata. The private preview routes
// remain guarded on the server independently of this model.
export function privatePreviewNavigation(discovery) {
    const destinations = new Set(Array.isArray(discovery) ? discovery.map((item) => item?.href) : []);

    const groups = [administrationGroup, accountGroup]
        .map((group) => ({
            ...group,
            children: group.children.filter(({ href }) => destinations.has(href)),
        }))
        .filter(({ children }) => children.length);

    return {
        home: dashboard,
        groups,
    };
}
