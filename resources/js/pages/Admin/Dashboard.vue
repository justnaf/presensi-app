<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Calendar as CalendarIcon,
    CalendarDays,
    ChevronLeft,
    ChevronRight,
    Plus,
    QrCode,
    ScanLine,
    Shield,
    Sparkles,
    University,
    UserCheck,
    Users,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
interface CalendarEvent {
    id: number;
    name: string;
    date: string; // Format 'YYYY-MM-DD'
}

interface PageProps {
    stats: {
        rolesCount: number;
        institutionsCount: number;
        usersCount: number;
    };
    eventsForCalendar: CalendarEvent[];
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/admin/dashboard',
    },
];

//----------------------------------------------------------------
// LOGIKA KALENDER & EVENT
//----------------------------------------------------------------
const currentDate = ref(new Date());

const eventDatesSet = computed(() => new Set(props.eventsForCalendar.map((e) => e.date)));

const monthYear = computed(() => {
    return currentDate.value.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
});

const eventsInCurrentMonth = computed(() => {
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();

    return props.eventsForCalendar.filter((event) => {
        const eventDate = new Date(event.date);
        return eventDate.getFullYear() === year && eventDate.getMonth() === month;
    });
});

const calendarDays = computed(() => {
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    const firstDayOfMonth = new Date(year, month, 1);
    const lastDayOfMonth = new Date(year, month + 1, 0);
    const daysInMonth = lastDayOfMonth.getDate();
    const startDayOfWeek = firstDayOfMonth.getDay();

    const days = [];
    for (let i = 0; i < startDayOfWeek; i++) {
        days.push({ day: '', date: null, hasEvent: false });
    }
    for (let i = 1; i <= daysInMonth; i++) {
        const fullDate = new Date(year, month, i);
        const dateString = fullDate.toISOString().split('T')[0];
        days.push({
            day: i,
            date: fullDate,
            hasEvent: eventDatesSet.value.has(dateString),
        });
    }
    return days;
});

const goToPreviousMonth = () => {
    currentDate.value = new Date(currentDate.value.setMonth(currentDate.value.getMonth() - 1));
};

const goToNextMonth = () => {
    currentDate.value = new Date(currentDate.value.setMonth(currentDate.value.getMonth() + 1));
};

const isToday = (date: Date | null) => {
    if (!date) return false;
    const today = new Date();
    return date.getDate() === today.getDate() && date.getMonth() === today.getMonth() && date.getFullYear() === today.getFullYear();
};

const formatEventCardDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
};
</script>

<template>
    <Head title="Admin Dashboard - SINTESA PDM" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-4 sm:p-6 md:p-8">
            <!-- Welcome Header Banner -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-6 text-white shadow-xl sm:p-8">
                <!-- Ambient Glow Behind Header -->
                <div class="pointer-events-none absolute -top-16 -right-16 h-56 w-56 rounded-full bg-teal-500/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-indigo-500/20 blur-3xl"></div>

                <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 rounded-full border border-indigo-400/30 bg-indigo-500/20 px-3 py-1 text-xs font-semibold text-indigo-300">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                            </span>
                            <span>Sistem SINTESA Aktif &amp; Siap</span>
                        </div>
                        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                            Panel Administrator PDM Kota Magelang
                        </h1>
                        <p class="max-w-2xl text-xs leading-relaxed text-slate-300 sm:text-sm">
                            Pantau metrik keikutsertaan, kelola seluruh agenda kegiatan, otorisasi institusi, dan jalankan scanner presensi cepat.
                        </p>
                    </div>

                    <!-- Header Quick Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <Link
                            :href="route('admin.events.create')"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-indigo-500 hover:shadow-md active:scale-95"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Buat Kegiatan</span>
                        </Link>
                        <Link
                            :href="route('admin.events.scanner')"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-slate-700 active:scale-95"
                        >
                            <ScanLine class="h-4 w-4 text-teal-400" />
                            <span>Buka Scanner</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Kartu Statistik (4 Metrik Utama) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Pengguna -->
                <Link
                    :href="route('admin.users.index')"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-300 hover:-translate-y-1 hover:border-indigo-400/40 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Pengguna</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition-colors group-hover:bg-indigo-600 group-hover:text-white dark:bg-indigo-950/70 dark:text-indigo-400">
                            <Users class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            {{ props.stats.usersCount }}
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Warga &amp; Peserta Terdata</p>
                    </div>
                </Link>

                <!-- Total Institusi -->
                <Link
                    :href="route('admin.institutions.index')"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-300 hover:-translate-y-1 hover:border-teal-400/40 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Institusi &amp; AUM</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-600 transition-colors group-hover:bg-teal-600 group-hover:text-white dark:bg-teal-950/70 dark:text-teal-400">
                            <University class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            {{ props.stats.institutionsCount }}
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Cabang, Ranting &amp; Ortom</p>
                    </div>
                </Link>

                <!-- Total Roles -->
                <Link
                    :href="route('admin.roles.index')"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-300 hover:-translate-y-1 hover:border-purple-400/40 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Hak Akses (Roles)</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600 transition-colors group-hover:bg-purple-600 group-hover:text-white dark:bg-purple-950/70 dark:text-purple-400">
                            <Shield class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            {{ props.stats.rolesCount }}
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Level Otorisasi Sistem</p>
                    </div>
                </Link>

                <!-- Agenda Bulan Ini -->
                <div class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-300 hover:-translate-y-1 hover:border-amber-400/40 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Agenda Bulan Ini</span>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 transition-colors group-hover:bg-amber-600 group-hover:text-white dark:bg-amber-950/70 dark:text-amber-400">
                            <CalendarDays class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                            {{ eventsInCurrentMonth.length }}
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ monthYear }}</p>
                    </div>
                </div>
            </div>

            <!-- Kalender & Daftar Agenda Acara -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Kolom Kalender (8 Kolom) -->
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-8 dark:border-slate-800 dark:bg-slate-900">
                    <!-- Header Kalender -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
                        <div>
                            <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Jadwal Kalender</span>
                            <h2 class="text-xl font-extrabold text-slate-900 capitalize dark:text-white">{{ monthYear }}</h2>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button
                                @click="goToPreviousMonth"
                                class="rounded-xl border border-slate-200 p-2 text-slate-600 transition-colors hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                aria-label="Bulan Sebelumnya"
                            >
                                <ChevronLeft class="h-4 w-4" />
                            </button>
                            <button
                                @click="goToNextMonth"
                                class="rounded-xl border border-slate-200 p-2 text-slate-600 transition-colors hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                                aria-label="Bulan Selanjutnya"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <!-- Grid Nama Hari -->
                    <div class="mt-4 grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">
                        <div v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']" :key="day" class="py-2">
                            {{ day }}
                        </div>
                    </div>

                    <!-- Grid Tanggal -->
                    <div class="grid grid-cols-7 gap-1.5 text-center text-sm">
                        <div v-for="(day, index) in calendarDays" :key="index" class="relative pt-[100%]">
                            <div
                                v-if="day.date"
                                class="absolute inset-0 flex flex-col items-center justify-center rounded-xl transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-800/80"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-semibold transition-colors"
                                    :class="[
                                        isToday(day.date)
                                            ? 'bg-indigo-600 text-white shadow-sm ring-2 ring-indigo-500/30'
                                            : 'text-slate-800 dark:text-slate-200',
                                    ]"
                                >
                                    {{ day.day }}
                                </span>
                                <!-- Titik Indikator Acara -->
                                <div v-if="day.hasEvent" class="mt-1 flex items-center gap-0.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500 shadow-2xs"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legenda Kalender -->
                    <div class="mt-6 flex items-center gap-4 border-t border-slate-100 pt-4 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-indigo-600"></span>
                            <span>Hari Ini</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                            <span>Ada Kegiatan</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Daftar Event Bulan Ini (4 Kolom) -->
                <div class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm lg:col-span-4 dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                            <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Agenda Terjadwal</span>
                            <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">
                                Kegiatan {{ monthYear }}
                            </h3>
                        </div>

                        <div class="mt-4 space-y-3">
                            <div v-if="eventsInCurrentMonth.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800">
                                    <CalendarIcon class="h-6 w-6" />
                                </div>
                                <h4 class="mt-3 text-sm font-bold text-slate-800 dark:text-slate-200">Tidak Ada Kegiatan</h4>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    Belum ada agenda terdaftar untuk bulan ini.
                                </p>
                            </div>

                            <div
                                v-else
                                v-for="event in eventsInCurrentMonth"
                                :key="event.id"
                                class="group rounded-2xl border border-slate-100 bg-slate-50/70 p-3.5 transition-all duration-200 hover:border-indigo-200 hover:bg-white hover:shadow-xs dark:border-slate-800 dark:bg-slate-800/50 dark:hover:bg-slate-800"
                            >
                                <Link :href="route('admin.events.edit', event.id)" class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-900 transition-colors group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400 line-clamp-1">
                                            {{ event.name }}
                                        </h4>
                                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                            {{ formatEventCardDate(event.date) }}
                                        </p>
                                    </div>
                                    <ArrowRight class="h-4 w-4 flex-shrink-0 text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-indigo-600" />
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Cepat Kelola Semua Kegiatan -->
                    <div class="mt-6 border-t border-slate-100 pt-4 dark:border-slate-800">
                        <Link
                            :href="route('admin.events.index')"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white py-2.5 text-xs font-semibold text-slate-800 shadow-2xs transition-colors hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        >
                            <span>Kelola Seluruh Kegiatan</span>
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
