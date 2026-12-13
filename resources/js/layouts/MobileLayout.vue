<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import { useAppearance } from '@/composables/useAppearance';
import { Link, usePage } from '@inertiajs/vue3';
import { AlignRight, ClipboardList, House, Monitor, Moon, QrCode, Sun, Ticket, User } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const showHeaderNav = ref(false);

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

const page = usePage();
const navigation = computed(() => [
    { name: 'Beranda', href: route('dashboard'), icon: House, current: page.url.startsWith('/dashboard') },
    { name: 'Aktivitas', href: route('activities.index'), icon: ClipboardList, current: page.url.startsWith('/activities') },
    { name: 'Tiket', href: route('histories.my-tickets'), icon: Ticket, current: page.url.startsWith('/histories') },
    { name: 'Pindai', href: route('scanner'), icon: QrCode, current: page.url.startsWith('/scanner') },
    { name: 'Profil', href: route('profile.edit'), icon: User, current: page.url.startsWith('/settings') },
]);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-canvas font-sans text-body">
        <header class="sticky top-0 z-30 border-b border-line bg-surface/95 backdrop-blur-sm">
            <div class="flex h-[60px] items-center justify-between px-4">
                <Link :href="route('dashboard')" class="flex min-w-0 items-center gap-2">
                    <AppLogo />
                </Link>

                <div class="flex shrink-0 items-center gap-1.5">
                    <button
                        type="button"
                        class="ui-transition flex items-center gap-2 rounded-lg bg-canvas p-1.5 pr-2.5 text-xs font-medium text-body hover:bg-secondary focus-visible:ring-2 focus-visible:ring-institutional focus-visible:outline-none"
                        :aria-label="`Ganti tema, saat ini ${currentTheme.label}`"
                        @click="cycleTheme"
                    >
                        <span class="rounded-md bg-surface p-1 text-institutional shadow-2xs">
                            <component :is="currentTheme.Icon" class="size-4" />
                        </span>
                        <span class="hidden sm:inline">{{ currentTheme.label }}</span>
                    </button>
                    <button
                        type="button"
                        class="ui-transition rounded-lg p-2 text-muted-foreground hover:bg-canvas hover:text-brand focus-visible:ring-2 focus-visible:ring-institutional focus-visible:outline-none"
                        aria-label="Buka menu akun"
                        :aria-expanded="showHeaderNav"
                        @click="showHeaderNav = !showHeaderNav"
                    >
                        <AlignRight class="size-5" />
                    </button>
                </div>
            </div>

            <Transition
                enter-active-class="ui-enter"
                leave-active-class="transition-opacity duration-150 ease-out"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <nav v-if="showHeaderNav" class="border-t border-line px-2 py-2">
                    <Link
                        :href="route('profile.edit')"
                        class="ui-transition block rounded-lg px-3 py-2 text-sm text-body hover:bg-canvas hover:text-brand"
                        >Profil Saya</Link
                    >
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        type="button"
                        class="ui-transition block w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10"
                        >Keluar</Link
                    >
                </nav>
            </Transition>
        </header>

        <main class="flex-grow p-4 pb-24">
            <slot />
            <slot name="footer" />
        </main>

        <nav class="fixed right-0 bottom-0 left-0 z-20 border-t border-line bg-surface pb-[env(safe-area-inset-bottom)]" aria-label="Navigasi utama">
            <div class="grid grid-cols-5">
                <Link
                    v-for="item in navigation"
                    :key="item.name"
                    :href="item.href"
                    :aria-current="item.current ? 'page' : undefined"
                    class="ui-transition relative flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium"
                    :class="item.current ? 'text-brand' : 'text-muted-foreground hover:text-brand'"
                >
                    <span v-if="item.current" class="absolute top-0 h-0.5 w-8 rounded-full bg-accent-green" aria-hidden="true" />
                    <component :is="item.icon" class="size-5" aria-hidden="true" />
                    <span :class="{ 'font-semibold': item.current }">{{ item.name }}</span>
                </Link>
            </div>
        </nav>
    </div>
</template>
