<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { StudeoAlert, StudeoBadge } from '@studeo/vue-ui';
import { computed } from 'vue';

import type { CmsShellProps } from '../types';

const props = defineProps<{
    shell: CmsShellProps;
}>();

const page = usePage<Record<string, unknown>>();
const cmsError = computed(() => {
    if (props.shell.flash.error) {
        return props.shell.flash.error;
    }

    const errors = (page.props.errors ?? {}) as Record<string, string>;

    return errors.cms ?? null;
});

function navClass(section: string): string {
    const base = 'rounded-(--studeo-radius-control) px-3 py-1.5 text-sm font-medium transition-colors';

    if (props.shell.activeSection === section) {
        return `${base} bg-(color:--studeo-color-accent) text-(color:--studeo-color-accent-foreground)`;
    }

    return `${base} text-(color:--studeo-color-text) hover:bg-(color:--studeo-color-accent-subtle)`;
}
</script>

<template>
    <div
        data-cms-admin-shell
        class="studeo-cms-shell min-h-screen"
    >
        <header class="border-b border-(color:--studeo-color-border) bg-(color:--studeo-color-surface)">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="text-base font-semibold text-(color:--studeo-color-text)">Studeo CMS Admin</span>
                    <nav
                        data-cms-admin-nav
                        class="flex flex-wrap items-center gap-2"
                        aria-label="CMS administration"
                    >
                        <Link
                            data-cms-nav="pages"
                            :href="shell.routes.pagesIndex"
                            :class="navClass('pages')"
                        >
                            Pages
                        </Link>
                        <Link
                            data-cms-nav="fragments"
                            :href="shell.routes.fragmentsIndex"
                            :class="navClass('fragments')"
                        >
                            Fragments
                        </Link>
                        <Link
                            data-cms-nav="redirects"
                            :href="shell.routes.redirectsIndex"
                            :class="navClass('redirects')"
                        >
                            Redirects
                        </Link>
                        <Link
                            v-if="shell.menusEnabled && shell.routes.menusIndex"
                            data-cms-nav="menus"
                            :href="shell.routes.menusIndex"
                            :class="navClass('menus')"
                        >
                            Menus
                        </Link>
                    </nav>
                </div>
                <div class="flex items-center gap-2">
                    <StudeoBadge
                        v-if="shell.structureFrozen"
                        variant="warning"
                        data-cms-shell-frozen-badge
                    >
                        Structure frozen
                    </StudeoBadge>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl space-y-6 px-4 py-6">
            <StudeoAlert
                v-if="shell.flash.status"
                variant="success"
                data-cms-status-message
            >
                {{ shell.flash.status }}
            </StudeoAlert>

            <StudeoAlert
                v-if="cmsError"
                variant="danger"
                data-cms-error-message
            >
                {{ cmsError }}
            </StudeoAlert>

            <slot />
        </main>
    </div>
</template>
