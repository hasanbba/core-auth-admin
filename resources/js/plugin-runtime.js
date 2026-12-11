import * as vue from 'vue';
import * as inertiaVue from '@inertiajs/vue3';

// PoC (DEC-014, build level): exposes the single Core Vue and Inertia instances so that
// independently compiled plugin modules can use them instead of bundling their own copies.
// Plugins must mark vue and @inertiajs/vue3 as external and read them from here.
window.PsdRuntime = Object.freeze({ vue, inertia: inertiaVue });
