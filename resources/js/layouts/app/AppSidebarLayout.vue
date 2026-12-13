<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import type { BreadcrumbItemType } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Master shell for every authenticated screen.
 *
 * Desktop: 250px sidebar (72px when collapsed) + 60px top bar on a canvas
 * background. Mobile: the same navigation becomes a GPU-accelerated slide-over
 * drawer. Page content fades in once per navigation (150ms, transform/opacity
 * only) and never blocks interaction.
 */
interface Props {
    /** Breadcrumb trail shown in the top bar. */
    breadcrumbs?: BreadcrumbItemType[];
    /** Optional page title used by screen readers when no breadcrumbs exist. */
    title?: string;
    /** Constrains the content width. @default 'xl' */
    maxWidth?: 'md' | 'lg' | 'xl' | 'full';
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
    maxWidth: 'xl',
});

const page = usePage();
const routeKey = computed(() => page.url);

const widths: Record<string, string> = {
    md: 'max-w-4xl',
    lg: 'max-w-6xl',
    xl: 'max-w-7xl',
    full: 'max-w-none',
};
</script>

<template>
    <AppShell variant="sidebar">
        <a
            href="#main-content"
            class="sr-only rounded-lg bg-brand-solid px-4 py-2 text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50"
        >
            Lewati ke konten utama
        </a>
        <AppSidebar />
        <AppContent variant="sidebar" class="min-h-screen bg-canvas">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />

            <main id="main-content" :class="['page-shell flex-1', widths[props.maxWidth]]">
                <h1 v-if="title && breadcrumbs.length === 0" class="sr-only">{{ title }}</h1>
                <Transition appear enter-active-class="ui-enter" leave-active-class="hidden" mode="out-in">
                    <div :key="routeKey">
                        <slot />
                    </div>
                </Transition>
            </main>
        </AppContent>
    </AppShell>
</template>
