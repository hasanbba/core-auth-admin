import { defineConfig } from 'vite';

// Builds a plugin page as one ES module. Its output never goes into public/build (Core's
// build folder). vue and @inertiajs/vue3 are external, so the page uses Core's instances.
export default defineConfig({
    build: {
        outDir: 'poc/frontend-plugin-b/dist',
        emptyOutDir: true,
        lib: {
            entry: 'poc/frontend-plugin-b/src/page.js',
            formats: ['es'],
            fileName: () => 'page-b.js',
        },
        rollupOptions: {
            external: ['vue', '@inertiajs/vue3'],
        },
    },
});

