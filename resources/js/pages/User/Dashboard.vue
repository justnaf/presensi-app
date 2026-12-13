<script setup lang="ts">
import MobileLayout from '@/layouts/MobileLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, ChevronRight, QrCode, Sparkles, Ticket } from 'lucide-vue-next';
</script>

<template>
    <Head title="Beranda Pengguna - SINTESA" />
    <MobileLayout>
        <!-- Welcome Hero Card -->
        <div class="relative overflow-hidden rounded-[10px] bg-gradient-to-tr from-brand via-brand to-brand p-6 text-white shadow-xl">
            <div class="pointer-events-none absolute -top-12 -right-12 h-36 w-36 rounded-full bg-accent-green/20 blur-2xl"></div>
            <div class="relative z-10">
                <div
                    class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white"
                >
                    <Sparkles class="h-3 w-3 text-gold" />
                    <span>Portal Anggota</span>
                </div>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight">Selamat Datang, {{ $page.props.auth.user?.name || 'Warga PDM' }}!</h1>
                <p class="mt-1 text-xs leading-relaxed text-white/80 sm:text-sm">
                    Akses tiket kegiatan Anda, lakukan absensi dengan QR code, dan ikuti kegiatan menarik PDM Kota Magelang.
                </p>
            </div>
        </div>

        <!-- Quick Action Shortcuts -->
        <div class="mt-6">
            <h2 class="text-sm font-bold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground">Menu Utama</h2>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                <!-- Scan QR -->
                <Link
                    :href="route('scanner')"
                    class="group ui-transition flex flex-col items-center justify-center rounded-[10px] border border-line/80 bg-surface p-4 text-center shadow-2xs duration-200 hover:-translate-y-1 hover:border-accent-green hover:shadow-md dark:border-line dark:bg-surface"
                >
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-[10px] bg-gradient-to-tr from-institutional to-accent-green text-white shadow-sm transition-transform group-hover:scale-110"
                    >
                        <QrCode class="h-6 w-6" />
                    </div>
                    <span class="mt-3 text-xs font-bold text-body dark:text-foreground">Scan Presensi</span>
                    <span class="text-[11px] text-muted-foreground">Check-in Cepat</span>
                </Link>

                <!-- E-Tiket Saya -->
                <Link
                    :href="route('histories.my-tickets')"
                    class="group ui-transition flex flex-col items-center justify-center rounded-[10px] border border-line/80 bg-surface p-4 text-center shadow-2xs duration-200 hover:-translate-y-1 hover:border-institutional hover:shadow-md dark:border-line dark:bg-surface"
                >
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-[10px] bg-gradient-to-tr from-brand to-accent-green text-white shadow-sm transition-transform group-hover:scale-110"
                    >
                        <Ticket class="h-6 w-6" />
                    </div>
                    <span class="mt-3 text-xs font-bold text-body dark:text-foreground">Tiket Saya</span>
                    <span class="text-[11px] text-muted-foreground">Lihat E-Tiket</span>
                </Link>

                <!-- Cari Kegiatan -->
                <Link
                    :href="route('activities.index')"
                    class="group ui-transition col-span-2 flex flex-col items-center justify-center rounded-[10px] border border-line/80 bg-surface p-4 text-center shadow-2xs duration-200 hover:-translate-y-1 hover:border-accent-green/40 hover:shadow-md sm:col-span-1 dark:border-line dark:bg-surface"
                >
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-[10px] bg-gradient-to-tr from-institutional to-brand text-white shadow-sm transition-transform group-hover:scale-110"
                    >
                        <Calendar class="h-6 w-6" />
                    </div>
                    <span class="mt-3 text-xs font-bold text-body dark:text-foreground">Daftar Kegiatan</span>
                    <span class="text-[11px] text-muted-foreground">Temukan Acara</span>
                </Link>
            </div>
        </div>

        <!-- Banner Kegiatan & Tautan Cepat -->
        <div class="mt-8 rounded-[10px] border border-line/80 bg-surface p-5 shadow-xs dark:border-line dark:bg-surface">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-brand dark:text-white">Jelajahi Kegiatan PDM</h3>
                    <p class="mt-0.5 text-xs text-muted-foreground dark:text-muted-foreground">Daftarkan diri Anda pada kegiatan dakwah terkini.</p>
                </div>
                <Link
                    :href="route('activities.index')"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-institutional hover:underline dark:text-institutional"
                >
                    <span>Buka</span>
                    <ChevronRight class="h-3.5 w-3.5" />
                </Link>
            </div>
        </div>
    </MobileLayout>
</template>
