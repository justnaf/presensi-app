<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { useAppearance } from '@/composables/useAppearance';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Monitor, Moon, Sun } from 'lucide-vue-next';
import { computed } from 'vue';

withDefaults(
    defineProps<{
        title?: string;
        description?: string;
        maxWidth?: string;
    }>(),
    {
        maxWidth: 'max-w-md',
    },
);

type Appearance = 'light' | 'dark' | 'system';
const tabs = [
    { value: 'light', Icon: Sun, label: 'Light' },
    { value: 'dark', Icon: Moon, label: 'Dark' },
    { value: 'system', Icon: Monitor, label: 'System' },
];
const { appearance, updateAppearance } = useAppearance();
const currentTheme = computed(() => {
    return tabs.find((tab) => tab.value === appearance.value) ?? tabs[2];
});
function cycleTheme() {
    const currentIndex = tabs.findIndex((tab) => tab.value === appearance.value);
    const nextIndex = (currentIndex + 1) % tabs.length;
    updateAppearance(tabs[nextIndex].value as Appearance);
}
</script>

<template>
    <div class="mesh-gradient-hero relative flex min-h-screen flex-col justify-between overflow-x-hidden bg-canvas p-4 sm:p-6 lg:p-8 dark:bg-canvas">
        <!-- Floating Ambient Glow Orbs (contained within viewport, no negative bottom overflow) -->
        <div class="pointer-events-none absolute -top-16 left-1/2 -z-10 h-72 w-72 -translate-x-1/2 rounded-full bg-institutional/20 blur-3xl"></div>
        <div class="pointer-events-none absolute right-0 bottom-0 -z-10 h-64 w-64 rounded-full bg-accent-green/15 blur-3xl"></div>

        <!-- Top Navigation Bar for Auth Screen -->
        <header class="mx-auto flex w-full max-w-7xl items-center justify-between pb-2 sm:pb-4">
            <Link
                :href="route('home')"
                class="ui-transition inline-flex items-center gap-2 rounded-full border border-line/80 bg-surface/80 px-3.5 py-1.5 text-xs font-semibold text-body shadow-2xs backdrop-blur-md hover:bg-secondary hover:text-institutional dark:border-line dark:bg-surface/80 dark:text-muted-foreground dark:hover:bg-secondary dark:hover:text-institutional"
            >
                <ArrowLeft class="h-3.5 w-3.5" />
                <span>Ke Beranda</span>
            </Link>

            <button
                @click="cycleTheme"
                class="ui-transition inline-flex items-center gap-2 rounded-full border border-line/80 bg-surface/80 px-3 py-1.5 text-xs font-medium text-body shadow-2xs backdrop-blur-md hover:bg-secondary dark:border-line dark:bg-surface/80 dark:text-muted-foreground dark:hover:bg-secondary"
                :title="`Mode: ${currentTheme.label}`"
            >
                <component :is="currentTheme.Icon" class="h-3.5 w-3.5 text-institutional dark:text-institutional" />
                <span>{{ currentTheme.label }}</span>
            </button>
        </header>

        <!-- Main Card Container -->
        <main class="flex flex-1 items-center justify-center py-6 sm:py-8">
            <div
                class="ui-transition w-full rounded-[10px] border border-line border-line/80 bg-surface p-6 shadow-2xl duration-300 sm:p-10 dark:border-line dark:bg-surface/90"
                :class="maxWidth"
            >
                <div class="flex flex-col gap-6">
                    <!-- Brand Icon & Header -->
                    <div class="flex flex-col items-center gap-3 text-center">
                        <Link :href="route('home')" class="group ui-transition flex flex-col items-center gap-2 hover:scale-[1.02]">
                            <div class="flex size-14 items-center justify-center rounded-[10px] bg-brand shadow-[0_2px_8px_rgb(0_90_43/0.25)]">
                                <AppLogoIcon class="size-9 brightness-0 invert" />
                            </div>
                            <span class="text-[11px] font-semibold tracking-[0.08em] text-brand uppercase">SINTESA PDM</span>
                        </Link>

                        <div class="space-y-1.5">
                            <h1 class="text-2xl font-extrabold tracking-tight text-brand sm:text-3xl dark:text-white">
                                {{ title }}
                            </h1>
                            <p v-if="description" class="text-xs text-muted-foreground sm:text-sm dark:text-muted-foreground">
                                {{ description }}
                            </p>
                        </div>
                    </div>

                    <!-- Slot Content (The Auth Form) -->
                    <slot />
                </div>
            </div>
        </main>

        <!-- Minimal Footer for Auth Screen -->
        <footer class="w-full pt-4 pb-2 text-center">
            <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                &copy; {{ new Date().getFullYear() }} SINTESA &bull; PDM Kota Magelang
            </p>
        </footer>
    </div>
</template>
