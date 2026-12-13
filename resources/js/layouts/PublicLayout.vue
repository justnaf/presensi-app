<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import { useAppearance } from '@/composables/useAppearance';
import useSweetAlert from '@/composables/useSweetAlert';
import { type FlashProps } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Compass, Info, Mail, MapPin, Menu, Monitor, Moon, Phone, QrCode, Sparkles, Sun, X } from 'lucide-vue-next';
import { computed, ref, watchEffect } from 'vue';

// State for mobile menu
const isMobileMenuOpen = ref(false);

// --- START: Theme Cycling Logic ---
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

// --- START: Logika Navigasi ---
const page = usePage();

// Watcher untuk SweetAlert Flash Message
const { success, error } = useSweetAlert();
watchEffect(() => {
    const flash = page.props as FlashProps;
    if (flash?.flash?.success) {
        success(flash.flash.success);
        page.props.success = null;
    }
    if (flash?.flash?.error) {
        error(flash.flash.error);
        page.props.error = null;
    }
});

const navigationItems = computed(() => [
    {
        title: 'Beranda',
        href: route('home'),
        current: page.url === '/',
    },
    {
        title: 'Kegiatan',
        href: route('kegiatan'),
        current: page.url === '/kegiatan' || page.url.startsWith('/kegiatan/'),
    },
    {
        title: 'Tentang Kami',
        href: route('tentang.kami'),
        current: page.url === '/tentang-kami',
    },
]);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-canvas font-sans text-brand transition-colors duration-200 dark:bg-canvas dark:text-foreground">
        <!-- Sticky Glass Header & Navbar -->
        <header class="glass-header sticky top-0 z-40 border-b border-line/70 shadow-xs transition-colors dark:border-line/80">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8" aria-label="Global">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3 lg:flex-1">
                    <Link href="/" class="group -m-1.5 flex items-center p-1.5 transition-transform duration-200 hover:scale-[1.02]">
                        <AppLogo />
                    </Link>
                </div>

                <!-- Mobile Action Buttons -->
                <div class="flex items-center gap-2 lg:hidden">
                    <button
                        @click="cycleTheme"
                        class="flex items-center gap-1.5 rounded-full border border-line bg-surface/80 p-2 text-xs font-medium text-body shadow-xs transition-colors hover:bg-secondary dark:border-line dark:bg-surface/80 dark:text-muted-foreground dark:hover:bg-secondary"
                        :title="`Mode saat ini: ${currentTheme.label}`"
                        aria-label="Ganti Tema"
                    >
                        <component :is="currentTheme.Icon" class="h-4 w-4" />
                    </button>
                    <button
                        type="button"
                        @click="isMobileMenuOpen = true"
                        class="inline-flex items-center justify-center rounded-[10px] border border-line bg-surface/80 p-2 text-body shadow-xs hover:bg-secondary dark:border-line dark:bg-surface/80 dark:text-muted-foreground dark:hover:bg-secondary"
                    >
                        <span class="sr-only">Buka menu navigasi</span>
                        <Menu class="h-5 w-5" />
                    </button>
                </div>

                <!-- Desktop Navigation Items -->
                <div class="hidden lg:flex lg:items-center lg:gap-x-1">
                    <template v-for="item in navigationItems" :key="item.title">
                        <Link
                            :href="item.href"
                            class="ui-transition relative rounded-full px-4 py-2 text-sm font-medium duration-200"
                            :class="[
                                item.current
                                    ? 'bg-tint font-semibold text-brand shadow-xs'
                                    : 'text-body hover:bg-secondary/80 hover:text-brand dark:text-muted-foreground dark:hover:bg-secondary/60 dark:hover:text-white',
                            ]"
                        >
                            {{ item.title }}
                            <span
                                v-if="item.current"
                                class="absolute bottom-1.5 left-1/2 h-1 w-4 -translate-x-1/2 rounded-full bg-accent-green"
                            ></span>
                        </Link>
                    </template>
                </div>

                <!-- Desktop Right Actions -->
                <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-end lg:gap-x-3">
                    <!-- Theme Selector Button -->
                    <button
                        @click="cycleTheme"
                        class="ui-transition flex items-center gap-2 rounded-full border border-line bg-surface/90 px-3 py-1.5 text-xs font-medium text-body shadow-xs hover:border-line hover:bg-secondary focus:outline-none dark:border-line dark:bg-surface/90 dark:text-muted-foreground dark:hover:border-line dark:hover:bg-secondary"
                    >
                        <component :is="currentTheme.Icon" class="h-4 w-4 text-institutional dark:text-institutional" />
                        <span>{{ currentTheme.label }}</span>
                    </button>

                    <!-- Auth State Button -->
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="ui-transition ui-press inline-flex items-center gap-1.5 rounded-full bg-accent-green px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-accent-green-hover hover:shadow-md hover:shadow-brand/20"
                        >
                            <span>Dashboard</span>
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-full px-4 py-2 text-xs font-semibold text-body transition-colors hover:bg-secondary hover:text-brand dark:text-muted-foreground dark:hover:bg-secondary dark:hover:text-white"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="route('register')"
                            class="ui-transition ui-press inline-flex items-center gap-1.5 rounded-full bg-accent-green px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-accent-green-hover hover:shadow-md hover:shadow-brand/20"
                        >
                            <span>Daftar Akun</span>
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </template>
                </div>
            </nav>

            <!-- Mobile Slide-Over Menu -->
            <div class="lg:hidden" v-if="isMobileMenuOpen">
                <div class="fixed inset-0 z-40 bg-surface/50 backdrop-blur-sm transition-opacity" @click="isMobileMenuOpen = false"></div>
                <div
                    class="ui-transition fixed inset-y-0 right-0 z-50 w-full max-w-xs overflow-y-auto border-l border-line bg-surface p-6 shadow-2xl dark:border-line dark:bg-canvas"
                >
                    <div class="flex items-center justify-between border-b border-line pb-4 dark:border-line">
                        <Link href="/" class="flex items-center" @click="isMobileMenuOpen = false">
                            <AppLogo />
                        </Link>
                        <button
                            type="button"
                            @click="isMobileMenuOpen = false"
                            class="rounded-lg p-2 text-muted-foreground hover:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary"
                        >
                            <span class="sr-only">Tutup menu</span>
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="mt-6 flex flex-col gap-2">
                        <Link
                            v-for="item in navigationItems"
                            :key="item.title"
                            :href="item.href"
                            @click="isMobileMenuOpen = false"
                            class="flex items-center justify-between rounded-[10px] px-4 py-3 text-sm font-semibold transition-colors"
                            :class="[
                                item.current ? 'bg-tint text-brand' : 'text-body hover:bg-secondary dark:text-muted-foreground dark:hover:bg-surface',
                            ]"
                        >
                            <span>{{ item.title }}</span>
                            <span v-if="item.current" class="h-2 w-2 rounded-full bg-accent-green"></span>
                        </Link>
                    </div>

                    <div class="mt-8 border-t border-line pt-6 dark:border-line">
                        <div class="mb-4 flex items-center justify-between px-2 text-xs text-muted-foreground">
                            <span>Tampilan</span>
                            <button
                                @click="cycleTheme"
                                class="flex items-center gap-2 rounded-full border border-line px-3 py-1 font-medium text-body dark:border-line dark:text-muted-foreground"
                            >
                                <component :is="currentTheme.Icon" class="h-3.5 w-3.5 text-institutional" />
                                <span>{{ currentTheme.label }}</span>
                            </button>
                        </div>

                        <div class="flex flex-col gap-2.5">
                            <template v-if="$page.props.auth.user">
                                <Link
                                    :href="route('dashboard')"
                                    @click="isMobileMenuOpen = false"
                                    class="flex w-full items-center justify-center gap-2 rounded-[10px] bg-accent-green py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-accent-green-hover"
                                >
                                    <span>Buka Dashboard</span>
                                    <ArrowRight class="h-4 w-4" />
                                </Link>
                            </template>
                            <template v-else>
                                <Link
                                    :href="route('login')"
                                    @click="isMobileMenuOpen = false"
                                    class="flex w-full items-center justify-center rounded-[10px] border border-line py-2.5 text-sm font-semibold text-body hover:bg-secondary dark:border-line dark:text-foreground dark:hover:bg-surface"
                                >
                                    Masuk
                                </Link>
                                <Link
                                    :href="route('register')"
                                    @click="isMobileMenuOpen = false"
                                    class="flex w-full items-center justify-center gap-2 rounded-[10px] bg-accent-green py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-accent-green-hover"
                                >
                                    <span>Daftar Akun Baru</span>
                                    <ArrowRight class="h-4 w-4" />
                                </Link>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-grow">
            <slot />
        </main>

        <!-- Comprehensive Modern Footer -->
        <footer class="relative mt-auto border-t border-line/80 bg-surface dark:border-line/80 dark:bg-canvas">
            <!-- Subtle gradient decorative line -->
            <div class="h-1 w-full bg-gradient-to-r from-brand via-institutional to-gold opacity-80"></div>

            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-5">
                    <!-- Brand Column -->
                    <div class="space-y-4 lg:col-span-2">
                        <div class="flex items-center gap-3">
                            <AppLogo />
                        </div>
                        <p class="max-w-sm text-sm leading-relaxed text-body dark:text-muted-foreground">
                            <strong>SINTESA</strong> adalah platform presensi dan manajemen kegiatan digital Pimpinan Daerah Muhammadiyah (PDM) Kota
                            Magelang yang praktis, akurat, dan terintegrasi kode QR.
                        </p>
                        <div class="flex items-center gap-2 pt-2 text-xs font-medium text-accent-green dark:text-brand">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent-green opacity-75"></span>
                                <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-accent-green"></span>
                            </span>
                            <span>Digitalisasi Dakwah Berkemajuan</span>
                        </div>
                    </div>

                    <!-- Navigasi Cepat -->
                    <div>
                        <h3 class="text-sm font-semibold tracking-wider text-brand uppercase dark:text-foreground">Navigasi</h3>
                        <ul class="mt-4 space-y-2.5 text-sm text-body dark:text-muted-foreground">
                            <li>
                                <Link :href="route('home')" class="transition-colors hover:text-institutional dark:hover:text-institutional"
                                    >Beranda</Link
                                >
                            </li>
                            <li>
                                <Link :href="route('kegiatan')" class="transition-colors hover:text-institutional dark:hover:text-institutional"
                                    >Jadwal Kegiatan</Link
                                >
                            </li>
                            <li>
                                <Link :href="route('tentang.kami')" class="transition-colors hover:text-institutional dark:hover:text-institutional"
                                    >Tentang Kami & Tim</Link
                                >
                            </li>
                            <li>
                                <Link
                                    :href="route('public.checkin.form')"
                                    class="transition-colors hover:text-institutional dark:hover:text-institutional"
                                    >Presensi Mandiri</Link
                                >
                            </li>
                        </ul>
                    </div>

                    <!-- Fitur Utama -->
                    <div>
                        <h3 class="text-sm font-semibold tracking-wider text-brand uppercase dark:text-foreground">Fitur Sistem</h3>
                        <ul class="mt-4 space-y-2.5 text-sm text-body dark:text-muted-foreground">
                            <li class="flex items-center gap-2">
                                <QrCode class="h-4 w-4 text-institutional" />
                                <span>Presensi QR Cepat</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Sparkles class="h-4 w-4 text-accent-green" />
                                <span>Tiket Elektronik</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Compass class="h-4 w-4 text-accent-green" />
                                <span>Rundown Interaktif</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Info class="h-4 w-4 text-institutional" />
                                <span>Riwayat Kehadiran</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Kontak & Lokasi -->
                    <div>
                        <h3 class="text-sm font-semibold tracking-wider text-brand uppercase dark:text-foreground">Kontak PDM</h3>
                        <ul class="mt-4 space-y-3 text-xs leading-relaxed text-body dark:text-muted-foreground">
                            <li class="flex items-start gap-2.5">
                                <MapPin class="mt-0.5 h-4 w-4 flex-shrink-0 text-institutional" />
                                <span>Gedung PDM Kota Magelang, Jl. Tidar No. 21, Magelang</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <Phone class="h-4 w-4 flex-shrink-0 text-institutional" />
                                <span>(0293) 362454 / CS PDM</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <Mail class="h-4 w-4 flex-shrink-0 text-institutional" />
                                <span>pdmkotamagelang@gmail.com</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Copyright Bar -->
                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-line pt-8 sm:flex-row dark:border-line">
                    <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                        &copy; {{ new Date().getFullYear() }} SINTESA & PDM Kota Magelang. Hak cipta dilindungi undang-undang.
                    </p>
                    <div class="flex items-center gap-6 text-xs text-muted-foreground dark:text-muted-foreground">
                        <span>Aman &amp; Terverifikasi</span>
                        <span>v1.2</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
