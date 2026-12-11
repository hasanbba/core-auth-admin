export const overview = { id: 'overview', label: 'Overview', href: '/foundation', icon: 'overview' };

const foundationGroup = {
    id: 'foundation',
    label: 'Foundation',
    children: [
        { id: 'details', label: 'Details', href: '/foundation/details', icon: 'details' },
        { id: 'design-system', label: 'Design system', href: '/foundation/design-system', icon: 'design' },
    ],
};

// Administration links appear only when the server lists them, which it does
// only for users who hold the matching capability. Server routes remain the
// real protection.
const administrationGroup = {
    id: 'administration',
    label: 'Administration',
    children: [
        { id: 'users', label: 'Users', href: '/admin/users', icon: 'users' },
        { id: 'audit', label: 'Audit log', href: '/admin/audit', icon: 'details' },
        { id: 'settings', label: 'Settings', href: '/admin/settings', icon: 'design' },
        { id: 'plugins', label: 'Plugins', href: '/admin/plugins', icon: 'design' },
    ],
};

const accountGroup = {
    id: 'account',
    label: 'Account',
    children: [
        { id: 'password', label: 'Change password', href: '/account/password', icon: 'details' },
    ],
};

// The shell renderer consumes presentation metadata. The private preview routes
// remain guarded on the server independently of this model.
export function privatePreviewNavigation(discovery) {
    const destinations = new Set(Array.isArray(discovery) ? discovery.map((item) => item?.href) : []);

    const groups = [foundationGroup, administrationGroup, accountGroup]
        .map((group) => ({
            ...group,
            children: group.children.filter(({ href }) => destinations.has(href)),
        }))
        .filter(({ children }) => children.length);

    // Home is the preview Overview only where the server lists it; otherwise the
    // real dashboard, so the sidebar never links to a page that answers 404.
    const home = destinations.has(overview.href)
        ? overview
        : { id: 'dashboard', label: 'Dashboard', href: '/dashboard', icon: 'overview' };

    return {
        home,
        groups,
    };
}
