<script setup>
import { Link } from '@inertiajs/vue3';
import ShellIcon from './ShellIcon.vue';

defineProps({
    model: { type: Object, required: true },
    current: { type: String, required: true },
    compact: Boolean,
    idPrefix: { type: String, required: true },
    expanded: Boolean,
});

defineEmits(['toggle-group']);
</script>

<template>
    <nav aria-label="Core navigation" class="shell-navigation">
        <Link :href="model.home.href" class="shell-nav-item"
            :aria-current="current === model.home.href ? 'page' : undefined"
            :title="compact ? model.home.label : undefined">
            <ShellIcon :name="model.home.icon" />
            <span :class="{ 'visually-hidden': compact }">{{ model.home.label }}</span>
        </Link>

        <section v-for="group in model.groups" :key="group.id" class="shell-nav-group">
            <button v-if="!compact" type="button" class="shell-nav-heading"
                :class="{ 'shell-nav-ancestor': group.children.some(({ href }) => href === current) }"
                :aria-expanded="expanded" :aria-controls="idPrefix + '-' + group.id"
                @click="$emit('toggle-group')">
                {{ group.label }}
                <ShellIcon name="chevron" :class="{ 'shell-chevron-open': expanded }" />
            </button>
            <ul v-show="compact || expanded" :id="idPrefix + '-' + group.id" class="list-unstyled mb-0">
                <li v-for="item in group.children" :key="item.id">
                    <Link :href="item.href" class="shell-nav-item"
                        :aria-current="current === item.href ? 'page' : undefined"
                        :title="compact ? item.label : undefined">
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
