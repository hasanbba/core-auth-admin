import { reactive, watch } from 'vue';

const storageKey = 'psd.private-preview.shell';
const appearances = ['system', 'light', 'dark'];

export function useShellPreferences() {
    let saved;
    try {
        saved = JSON.parse(window.localStorage.getItem(storageKey));
    } catch {
        saved = null;
    }

    const preferences = reactive({
        appearance: appearances.includes(saved?.appearance) ? saved.appearance : 'system',
        compact: saved?.compact === true,
        foundationOpen: saved?.foundationOpen !== false,
    });

    watch(preferences, (value) => {
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(value));
        } catch {
            // Presentation controls remain usable when storage is unavailable.
        }
    });

    return preferences;
}
