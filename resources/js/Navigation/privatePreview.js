export const overview = { id: 'overview', label: 'Overview', href: '/foundation', icon: 'overview' };

const foundationGroup = {
    id: 'foundation',
    label: 'Foundation',
    children: [
        { id: 'details', label: 'Details', href: '/foundation/details', icon: 'details' },
        { id: 'design-system', label: 'Design system', href: '/foundation/design-system', icon: 'design' },
    ],
};

// The shell renderer consumes presentation metadata. The private preview routes
// remain guarded on the server independently of this model.
export function privatePreviewNavigation(discovery) {
    const destinations = new Set(Array.isArray(discovery) ? discovery.map((item) => item?.href) : []);

    return {
        home: overview,
        groups: [{
            ...foundationGroup,
            children: foundationGroup.children.filter(({ href }) => destinations.has(href)),
        }].filter(({ children }) => children.length),
    };
}
