<script setup lang="ts">
import MobileLayout from '@/layouts/MobileLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Calendar,
    ChevronRight,
    History,
    QrCode,
    Sparkles,
    Ticket,
} from 'lucide-vue-next';
</script>

<template>
    <Head title="Beranda Pengguna - SINTESA" />
    <MobileLayout>
        <!-- Welcome Hero Card -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-tr from-indigo-900 via-indigo-800 to-slate-900 p-6 text-white shadow-xl">
            <div class="pointer-events-none absolute -top-12 -right-12 h-36 w-36 rounded-full bg-teal-400/20 blur-2xl"></div>
            <div class="relative z-10">
                <div class="inline-flex items-center gap-1.5 rounded-full border border-indigo-400/30 bg-indigo-500/20 px-3 py-1 text-xs font-semibold text-indigo-200">
                    <Sparkles class="h-3 w-3 text-teal-300" />
                    <span>Portal Anggota</span>
                </div>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight">
                    Selamat Datang, {{ $page.props.auth.user?.name || 'Warga PDM' }}!
                </h1>
                <p class="mt-1 text-xs leading-relaxed text-indigo-100 sm:text-sm">
                    Akses tiket kegiatan Anda, lakukan absensi dengan QR code, dan ikuti kegiatan menarik PDM Kota Magelang.
                </p>
            </div>
        </div>

        <!-- Quick Action Shortcuts -->
        <div class="mt-6">
            <h2 class="text-sm font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400">Menu Utama</h2>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                <!-- Scan QR -->
                <Link
                    :href="route('scanner')"
                    class="group flex flex-col items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-teal-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-teal-500 to-emerald-600 text-white shadow-sm transition-transform group-hover:scale-110">
                        <QrCode class="h-6 w-6" />
                    </div>
                    <span class="mt-3 text-xs font-bold text-slate-800 dark:text-slate-200">Scan Presensi</span>
                    <span class="text-[11px] text-slate-400">Check-in Cepat</span>
                </Link>

                <!-- E-Tiket Saya -->
                <Link
                    :href="route('histories.my-tickets')"
                    class="group flex flex-col items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-indigo-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-indigo-600 to-indigo-700 text-white shadow-sm transition-transform group-hover:scale-110">
                        <Ticket class="h-6 w-6" />
                    </div>
                    <span class="mt-3 text-xs font-bold text-slate-800 dark:text-slate-200">Tiket Saya</span>
                    <span class="text-[11px] text-slate-400">Lihat E-Tiket</span>
                </Link>

                <!-- Cari Kegiatan -->
                <Link
                    :href="route('activities.index')"
                    class="group col-span-2 sm:col-span-1 flex flex-col items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-2xs transition-all duration-200 hover:-translate-y-1 hover:border-blue-400 hover:shadow-md dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-sm transition-transform group-hover:scale-110">
                        <Calendar class="h-6 w-6" />
                    </div>
                    <span class="mt-3 text-xs font-bold text-slate-800 dark:text-slate-200">Daftar Kegiatan</span>
                    <span class="text-[11px] text-slate-400">Temukan Acara</span>
                </Link>
            </div>
        </div>

        <!-- Banner Kegiatan & Tautan Cepat -->
        <div class="mt-8 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Jelajahi Kegiatan PDM</h3>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Daftarkan diri Anda pada kegiatan dakwah terkini.</p>
                </div>
                <Link
                    :href="route('activities.index')"
                    class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400"
                >
                    <span>Buka</span>
                    <ChevronRight class="h-3.5 w-3.5" />
                </Link>
            </div>
        </div>
    </MobileLayout>
</template>
