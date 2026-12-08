<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref } from 'vue';

const page = usePage();
const desktop = window.matchMedia('(min-width: 992px)');
const colorScheme = window.matchMedia('(prefers-color-scheme: dark)');
const isDesktop = ref(desktop.matches);
const dark = ref(colorScheme.matches);
const desktopOpen = ref(true);
const mobileOpen = ref(false);
const main = ref(null);
const menu = ref(null);
const open = computed(() => isDesktop.value ? desktopOpen.value : mobileOpen.value);

function toggleMenu() {
    if (isDesktop.value) {
        desktopOpen.value = !desktopOpen.value;
    } else {
        mobileOpen.value = !mobileOpen.value;
    }
}

function closeMobileMenu() {
    if (!isDesktop.value && mobileOpen.value) {
        mobileOpen.value = false;
        menu.value?.focus();
    }
}

function updateViewport(event) {
    isDesktop.value = event.matches;
}

function updateTheme(event) {
    dark.value = event.matches;
}

let stopVisitListener;

onMounted(() => {
    desktop.addEventListener('change', updateViewport);
    colorScheme.addEventListener('change', updateTheme);
    stopVisitListener = router.on('success', async () => {
        mobileOpen.value = false;
        await nextTick();
        main.value?.focus({ preventScroll: true });
    });
});

onUnmounted(() => {
    desktop.removeEventListener('change', updateViewport);
    colorScheme.removeEventListener('change', updateTheme);
    stopVisitListener?.();
});
</script>

<template>
    <div :data-bs-theme="dark ? 'dark' : 'light'">
        <div class="foundation-shell d-flex flex-column text-body">
            <a class="visually-hidden-focusable position-absolute z-3 bg-body p-2" href="#foundation-main">
                Skip to content
            </a>
            <header class="foundation-header d-flex align-items-center gap-3 px-3 px-lg-4 py-3 border-bottom">
                <button
                    ref="menu"
                    class="btn btn-outline-secondary btn-sm"
                    type="button"
                    :aria-expanded="open"
                    aria-controls="foundation-navigation"
                    @click="toggleMenu"
                >
                    Menu
                </button>
                <span class="fw-semibold">Core administration</span>
            </header>

            <div class="d-lg-flex flex-grow-1">
                <nav
                    v-show="open"
                    id="foundation-navigation"
                    class="foundation-nav p-3"
                    aria-label="Foundation"
                    @keydown.esc="closeMobileMenu"
                >
                    <ul class="nav nav-pills flex-column gap-1">
                        <li v-for="item in page.props.navigation" :key="item.href" class="nav-item">
                            <Link
                                class="nav-link"
                                :href="item.href"
                                :aria-current="page.url.split('?')[0] === item.href ? 'page' : undefined"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </nav>

                <main id="foundation-main" ref="main" class="flex-grow-1 p-3 p-lg-5" tabindex="-1">
                    <div class="foundation-content">
                        <nav aria-label="Breadcrumb">
                            <ol class="breadcrumb small mb-4">
                                <li class="breadcrumb-item">Foundation</li>
                                <li class="breadcrumb-item active" aria-current="page">{{ page.props.title }}</li>
                            </ol>
                        </nav>
                        <slot />
                    </div>
                </main>
            </div>
        </div>
    </div>
</template>
