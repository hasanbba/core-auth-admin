<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import PsdButton from '../Components/Actions/PsdButton.vue';
import PsdAlert from '../Components/Feedback/PsdAlert.vue';
import PsdPageSkeleton from '../Components/Feedback/PsdPageSkeleton.vue';
import ShellIcon from '../Components/AdminShell/ShellIcon.vue';
import ShellNavigation from '../Components/AdminShell/ShellNavigation.vue';
import { useShellPreferences } from '../Composables/AdminShell/useShellPreferences';
import { privatePreviewNavigation } from '../Navigation/privatePreview';

const page = usePage();
const desktop = window.matchMedia('(min-width: 992px)');
const colorScheme = window.matchMedia('(prefers-color-scheme: dark)');
const preferences = useShellPreferences();
const isDesktop = ref(desktop.matches);
const systemDark = ref(colorScheme.matches);
const mobileOpen = ref(false);
const shell = ref(null);
const main = ref(null);
const drawer = ref(null);
const menu = ref(null);
const theme = computed(() => preferences.appearance === 'system'
    ? (systemDark.value ? 'dark' : 'light')
    : preferences.appearance);
const navigation = computed(() => privatePreviewNavigation(page.props.navigation));
const current = computed(() => page.url.split(/[?#]/, 1)[0].replace(/\/$/, '') || '/');
const title = computed(() => page.props.title || 'Core');
const flashStatus = computed(() => page.props.flash?.status ?? null);
const flashDismissed = ref(false);

/* True while an Inertia visit is in flight. The current page dims and a skeleton
   shows at the top, so the user sees the navigation has started. */
const loading = ref(false);

/* Shape of the skeleton for a full visit, matched by destination path. Routes not
   listed fall back to a generic panel. */
const SKELETON_ROUTES = [
    [/^\/dashboard$/, 'dashboard'],
    [/^\/admin\/(users|roles|plugins)$/, 'list'],
    [/^\/admin\/audit$/, 'table'],
    [/^\/admin\/(users|roles)\/(create|\d+)$|^\/admin\/settings$|^\/admin\/plugins\/home$|^\/account\/password$/, 'form'],
];

/* Visits that keep the current page (preserved state, such as a filter change) get no
   skeleton: the content only dims, so the page does not jump. */
const skeleton = ref(null);

function skeletonFor(visit) {
    if (visit?.preserveState || visit?.options?.preserveState) {
        return null;
    }

    const path = new URL(String(visit?.url ?? window.location.href), window.location.origin)
        .pathname.replace(/\/$/, '') || '/';

    return SKELETON_ROUTES.find(([pattern]) => pattern.test(path))?.[1] ?? 'panel';
}

// A new flash message should show again even if the previous one was dismissed.
watch(flashStatus, () => { flashDismissed.value = false; });
const overview = computed(() => navigation.value.home);
const currentUser = computed(() => page.props.auth?.user ?? null);

/* The account dropdown is a native <details>, which stays open until its summary is clicked.
   Close it on any click outside it, and on Escape. */
const userMenu = ref(null);

function closeUserMenu() {
    if (userMenu.value?.open) userMenu.value.open = false;
}

function onDocumentPointerDown(event) {
    if (userMenu.value?.open && !userMenu.value.contains(event.target)) closeUserMenu();
}

function onDocumentKeydown(event) {
    if (event.key === 'Escape') closeUserMenu();
}

function initials(name) {
    return name.split(' ').filter(Boolean).slice(0, 2).map((part) => part[0].toUpperCase()).join('');
}

function closeDrawer() {
    drawer.value?.close();
    mobileOpen.value = false;
}

function toggleMenu() {
    if (isDesktop.value) {
        preferences.compact = !preferences.compact;
    } else if (mobileOpen.value) {
        closeDrawer();
    } else {
        drawer.value.showModal();
        mobileOpen.value = true;
    }
}

function restoreMenuFocus() {
    // A successful visit moves focus to the new page instead.
    if (mobileOpen.value) {
        mobileOpen.value = false;
        menu.value?.$el.focus();
    }
}

function dismissDrawer() {
    closeDrawer();
    menu.value?.$el.focus();
}

async function updateViewport(event) {
    const focusInSidebar = shell.value?.querySelector('.shell-sidebar')?.contains(document.activeElement);
    isDesktop.value = event.matches;
    if (mobileOpen.value) {
        closeDrawer();
    }
    if (event.matches || focusInSidebar) {
        await nextTick();
        if (focusInSidebar || document.activeElement === document.body) {
            menu.value?.$el.focus();
        }
    }
}

function updateTheme(event) {
    systemDark.value = event.matches;
}

/*
 * Back-to-top: the page scrolls at window level, so the button tracks window
 * scroll. It appears after a short scroll and respects reduced-motion settings.
 */
const BACK_TO_TOP_THRESHOLD = 400;
const showBackToTop = ref(false);

function updateBackToTop() {
    showBackToTop.value = window.scrollY > BACK_TO_TOP_THRESHOLD;
}

function scrollToTop() {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
}

let stopVisitListener;
let stopStartListener;
let stopFinishListener;
onMounted(() => {
    desktop.addEventListener('change', updateViewport);
    colorScheme.addEventListener('change', updateTheme);
    document.addEventListener('pointerdown', onDocumentPointerDown);
    document.addEventListener('keydown', onDocumentKeydown);
    window.addEventListener('scroll', updateBackToTop, { passive: true });
    updateBackToTop();
    stopStartListener = router.on('start', (event) => {
        skeleton.value = skeletonFor(event.detail.visit);
        loading.value = true;
    });
    stopFinishListener = router.on('finish', () => {
        loading.value = false;
        skeleton.value = null;
    });
    stopVisitListener = router.on('navigate', async (event) => {
        if (event.detail.type === 'initial') {
            return;
        }

        closeDrawer();
        await nextTick();
        main.value?.focus({ preventScroll: true });
    });
});

onUnmounted(() => {
    desktop.removeEventListener('change', updateViewport);
    document.removeEventListener('pointerdown', onDocumentPointerDown);
    document.removeEventListener('keydown', onDocumentKeydown);
    window.removeEventListener('scroll', updateBackToTop);
    colorScheme.removeEventListener('change', updateTheme);
    stopVisitListener?.();
    stopStartListener?.();
    stopFinishListener?.();
});
</script>

<template>
    <div ref="shell" class="foundation-shell" :data-bs-theme="theme">
        <a class="visually-hidden-focusable shell-skip" href="#foundation-main">Skip to content</a>

        <header class="shell-header">
            <div class="shell-identity">
                <div class="shell-context">
                    <nav aria-label="Breadcrumb">
                        <ol class="breadcrumb shell-breadcrumb">
                            <li v-if="current !== overview.href" class="breadcrumb-item">
                                <Link :href="overview.href">{{ overview.label }}</Link>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="shell-header-actions">
                <PsdButton ref="menu" variant="outline-secondary" icon-only
                    :label="isDesktop ? (preferences.compact ? 'Expand sidebar' : 'Collapse sidebar') : 'Open navigation'"
                    :aria-controls="isDesktop ? 'foundation-sidebar' : 'foundation-drawer'"
                    :aria-expanded="isDesktop ? !preferences.compact : mobileOpen"
                    @click="toggleMenu">
                    <ShellIcon name="menu" />
                </PsdButton>
                <label class="shell-appearance">
                    <span>Appearance</span>
                    <select v-model="preferences.appearance" class="form-select form-select-sm">
                        <option value="system">System</option>
                        <option value="light">Light</option>
                        <option value="dark">Dark</option>
                    </select>
                </label>
                <details v-if="currentUser" ref="userMenu" class="shell-user">
                    <summary class="shell-user__summary">
                        <img v-if="currentUser.avatar_url" :src="currentUser.avatar_url" alt="" class="psd-avatar psd-avatar--photo">
                        <span v-else class="psd-avatar" aria-hidden="true">{{ initials(currentUser.display_name) }}</span>
                        <span class="shell-user__name">{{ currentUser.display_name }}</span>
                        <ShellIcon name="chevron" />
                    </summary>
                    <div class="shell-user__menu">
                        <Link href="/account/profile" class="shell-user__item">
                            <ShellIcon name="user" /> <span>Profile</span>
                        </Link>
                        <Link href="/account/password" class="shell-user__item">
                            <ShellIcon name="password" /> <span>Change password</span>
                        </Link>
                        <Link href="/logout" method="post" as="button" class="shell-user__item shell-user__item--button">
                            <ShellIcon name="close" /> <span>Sign out</span>
                        </Link>
                    </div>
                </details>
            </div>
        </header>

        <div class="shell-body" :class="{ 'shell-compact': preferences.compact }">
            <aside v-if="isDesktop" id="foundation-sidebar" class="shell-sidebar">
                <div class="shell-sidebar-brand">
                    <img v-if="page.props.branding?.logoUrl" :src="page.props.branding.logoUrl" alt="" class="shell-brand-logo">
                    <span class="shell-brand">{{ page.props.site?.name ?? 'Core administration' }}</span>
                </div>
                <ShellNavigation :model="navigation" :current="current" :compact="preferences.compact"
                    id-prefix="desktop-nav" :expanded="preferences.foundationOpen"
                    @toggle-group="preferences.foundationOpen = !preferences.foundationOpen" />
            </aside>

            <main id="foundation-main" ref="main" class="shell-main" :class="{ 'shell-main--loading': loading && !skeleton }"
                :aria-busy="loading ? 'true' : 'false'" tabindex="-1">
                <div class="foundation-content">
                    <PsdAlert
                        v-if="flashStatus && !flashDismissed"
                        variant="success"
                        dismissible
                        class="mb-3"
                        @dismissed="flashDismissed = true"
                    >
                        {{ flashStatus }}
                    </PsdAlert>
                    <PsdPageSkeleton v-if="skeleton" :variant="skeleton" />
                    <div v-show="!skeleton">
                        <slot />
                    </div>
                </div>
            </main>
        </div>

        <Head>
            <link v-if="page.props.branding?.faviconUrl" rel="icon" :href="page.props.branding.faviconUrl">
        </Head>

        <button
            v-if="showBackToTop"
            type="button"
            class="shell-back-to-top"
            aria-label="Back to top"
            title="Back to top"
            @click="scrollToTop"
        >
            <ShellIcon name="up" />
        </button>

        <dialog id="foundation-drawer" ref="drawer" class="shell-drawer" aria-labelledby="drawer-heading"
            @close="restoreMenuFocus" @cancel.prevent="dismissDrawer" @click.self="dismissDrawer">
            <div class="shell-drawer-content">
                <div class="shell-sidebar-brand">
                    <img v-if="page.props.branding?.logoUrl" :src="page.props.branding.logoUrl" alt="" class="shell-brand-logo">
                    <span class="shell-brand">{{ page.props.site?.name ?? 'Core administration' }}</span>
                </div>
                <div class="shell-drawer-header">
                    <h2 id="drawer-heading">Navigation</h2>
                    <PsdButton variant="outline-secondary" icon-only label="Close navigation" autofocus
                        @click="dismissDrawer">
                        <ShellIcon name="close" />
                    </PsdButton>
                </div>
                <ShellNavigation :model="navigation" :current="current" id-prefix="mobile-nav"
                    :expanded="preferences.foundationOpen"
                    @toggle-group="preferences.foundationOpen = !preferences.foundationOpen" />
            </div>
        </dialog>
    </div>
</template>
