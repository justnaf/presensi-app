<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import BaseButton from '@/components/ui/base/BaseButton.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useAppearance } from '@/composables/useAppearance';
import type { BreadcrumbItemType } from '@/types';
import { Link } from '@inertiajs/vue3';
import { ExternalLink, Monitor, Moon, Sun } from 'lucide-vue-next';
import { computed } from 'vue';

withDefaults(
    defineProps<{
        /** Breadcrumb trail rendered next to the sidebar toggle. */
        breadcrumbs?: BreadcrumbItemType[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

type Appearance = 'light' | 'dark' | 'system';
const tabs = [
    { value: 'light', Icon: Sun, label: 'Terang' },
    { value: 'dark', Icon: Moon, label: 'Gelap' },
    { value: 'system', Icon: Monitor, label: 'Sistem' },
];
const { appearance, updateAppearance } = useAppearance();
const currentTheme = computed(() => tabs.find((tab) => tab.value === appearance.value) ?? tabs[2]);

function cycleTheme() {
    const currentIndex = tabs.findIndex((tab) => tab.value === appearance.value);
    const nextIndex = (currentIndex + 1) % tabs.length;
    updateAppearance(tabs[nextIndex].value as Appearance);
}
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-[60px] shrink-0 items-center justify-between gap-3 border-b border-line bg-surface/95 px-4 backdrop-blur-sm md:px-6"
    >
        <div class="flex min-w-0 items-center gap-2">
            <SidebarTrigger class="-ml-1 shrink-0 text-muted-foreground hover:text-brand" />
            <Breadcrumbs v-if="breadcrumbs.length > 0" :breadcrumbs="breadcrumbs" />
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <BaseButton
                href="/"
                target="_blank"
                rel="noopener"
                variant="ghost"
                size="sm"
                class="hidden text-muted-foreground sm:inline-flex"
                aria-label="Buka situs publik di tab baru"
            >
                <span>Lihat Web</span>
                <ExternalLink class="size-3.5" />
            </BaseButton>

            <BaseButton variant="outline" size="sm" :aria-label="`Ganti tema, saat ini ${currentTheme.label}`" @click="cycleTheme">
                <component :is="currentTheme.Icon" class="size-3.5 text-institutional" />
                <span class="hidden sm:inline">{{ currentTheme.label }}</span>
            </BaseButton>

            <Link
                :href="route('logout')"
                method="post"
                as="button"
                type="button"
                class="ui-transition hidden rounded-lg px-2.5 py-1.5 text-xs font-medium text-muted-foreground hover:bg-red-50 hover:text-red-600 sm:inline-flex dark:hover:bg-red-500/10"
            >
                Keluar
            </Link>
        </div>
    </header>
</template>
