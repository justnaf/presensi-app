<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { useAppearance } from '@/composables/useAppearance';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, Monitor, Moon, Sun } from 'lucide-vue-next';
import { computed } from 'vue';

const props = withDefaults(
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
    <div class="mesh-gradient-hero relative flex min-h-screen flex-col justify-between overflow-x-hidden bg-slate-50 p-4 sm:p-6 lg:p-8 dark:bg-slate-950">
        <!-- Floating Ambient Glow Orbs (contained within viewport, no negative bottom overflow) -->
        <div class="pointer-events-none absolute -top-16 left-1/2 -z-10 h-72 w-72 -translate-x-1/2 rounded-full bg-indigo-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-0 -z-10 h-64 w-64 rounded-full bg-teal-500/15 blur-3xl"></div>

        <!-- Top Navigation Bar for Auth Screen -->
        <header class="mx-auto flex w-full max-w-7xl items-center justify-between pb-2 sm:pb-4">
            <Link
                :href="route('home')"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs backdrop-blur-md transition-all hover:bg-slate-100 hover:text-indigo-600 dark:border-slate-800 dark:bg-slate-900/80 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-indigo-400"
            >
                <ArrowLeft class="h-3.5 w-3.5" />
                <span>Ke Beranda</span>
            </Link>

            <button
                @click="cycleTheme"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/80 px-3 py-1.5 text-xs font-medium text-slate-700 shadow-2xs backdrop-blur-md transition-all hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-900/80 dark:text-slate-300 dark:hover:bg-slate-800"
                :title="`Mode: ${currentTheme.label}`"
            >
                <component :is="currentTheme.Icon" class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" />
                <span>{{ currentTheme.label }}</span>
            </button>
        </header>

        <!-- Main Card Container -->
        <main class="flex flex-1 items-center justify-center py-6 sm:py-8">
            <div
                class="glass-card w-full rounded-3xl border border-slate-200/80 p-6 shadow-2xl transition-all duration-300 sm:p-10 dark:border-slate-800 dark:bg-slate-900/90"
                :class="maxWidth"
            >
                <div class="flex flex-col gap-6">
                    <!-- Brand Icon & Header -->
                    <div class="flex flex-col items-center gap-3 text-center">
                        <Link :href="route('home')" class="group flex flex-col items-center gap-2 transition-transform hover:scale-105">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-600/10 p-2 text-indigo-600 shadow-2xs ring-1 ring-indigo-500/20 dark:bg-indigo-950/60 dark:text-indigo-400">
                                <AppLogoIcon class="size-9 fill-current text-indigo-600 dark:text-indigo-400" />
                            </div>
                            <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">SINTESA PDM</span>
                        </Link>

                        <div class="space-y-1.5">
                            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                                {{ title }}
                            </h1>
                            <p v-if="description" class="text-xs text-slate-500 sm:text-sm dark:text-slate-400">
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
        <footer class="w-full pb-2 pt-4 text-center">
            <p class="text-xs text-slate-400 dark:text-slate-500">
                &copy; {{ new Date().getFullYear() }} SINTESA &bull; PDM Kota Magelang
            </p>
        </footer>
    </div>
</template>
