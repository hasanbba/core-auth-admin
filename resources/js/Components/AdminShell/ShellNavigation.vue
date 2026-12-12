<script setup>
/**
 * Sidebar navigation.
 *
 * Only one link is the active one: the longest menu href that equals the
 * current path or is a parent of it. Sub-pages such as /admin/users/5 keep
 * their section highlighted, and /admin/plugins/home activates "Home page
 * name" rather than "Plugins". The group heading is marked as an ancestor
 * when the active link belongs to it.
 */
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ShellIcon from './ShellIcon.vue';

const props = defineProps({
    model: { type: Object, required: true },
    current: { type: String, required: true },
    compact: Boolean,
    idPrefix: { type: String, required: true },
    expanded: Boolean,
});

defineEmits(['toggle-group']);

const links = computed(() => [props.model.home, ...props.model.groups.flatMap((group) => group.children)]);

const activeHref = computed(() => {
    let best = null;
    for (const { href } of links.value) {
        const matches = props.current === href || props.current.startsWith(`${href}/`);
        if (matches && (best === null || href.length > best.length)) {
            best = href;
        }
    }
    return best;
});

function isActive(href) {
    return href === activeHref.value;
}
</script>

<template>
    <nav aria-label="Core navigation" class="shell-navigation">
        <Link :href="model.home.href" class="shell-nav-item"
            :aria-current="isActive(model.home.href) ? 'page' : undefined"
            :title="model.home.label">
            <ShellIcon :name="model.home.icon" />
            <span :class="{ 'visually-hidden': compact }">{{ model.home.label }}</span>
        </Link>

        <section v-for="group in model.groups" :key="group.id" class="shell-nav-group">
            <button v-if="!compact" type="button" class="shell-nav-heading"
                :class="{ 'shell-nav-ancestor': group.children.some(({ href }) => isActive(href)) }"
                :aria-expanded="expanded" :aria-controls="idPrefix + '-' + group.id"
                @click="$emit('toggle-group')">
                {{ group.label }}
                <ShellIcon name="chevron" :class="{ 'shell-chevron-open': expanded }" />
            </button>
            <ul v-show="compact || expanded" :id="idPrefix + '-' + group.id" class="list-unstyled mb-0">
                <li v-for="item in group.children" :key="item.id">
                    <Link :href="item.href" class="shell-nav-item"
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                        :title="item.label">
                        <ShellIcon :name="item.icon" />
                        <span :class="{ 'visually-hidden': compact }">{{ item.label }}</span>
                    </Link>
                </li>
            </ul>
        </section>
        <p v-if="!compact && !model.groups.length" class="shell-nav-note">
            Additional Core previews are unavailable.
        </p>
    </nav>
</template>
