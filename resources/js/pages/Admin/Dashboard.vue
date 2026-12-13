<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarDays,
    Calendar as CalendarIcon,
    ChevronLeft,
    ChevronRight,
    Plus,
    ScanLine,
    Shield,
    University,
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
        <div class="flex h-full flex-1 flex-col gap-6">
            <!-- Welcome Header Banner -->
            <div class="relative overflow-hidden rounded-[10px] bg-brand p-6 text-white shadow-xl sm:p-8">
                <!-- Ambient Glow Behind Header -->
                <div class="pointer-events-none absolute -top-16 -right-16 h-56 w-56 rounded-full bg-accent-green/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-56 w-56 rounded-full bg-institutional/20 blur-3xl"></div>

                <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div class="space-y-2">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white"
                        >
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent-green opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-accent-green"></span>
                            </span>
                            <span>Sistem SINTESA Aktif &amp; Siap</span>
                        </div>
                        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Panel Administrator PDM Kota Magelang</h1>
                        <p class="max-w-2xl text-xs leading-relaxed text-white/75 sm:text-sm">
                            Pantau metrik keikutsertaan, kelola seluruh agenda kegiatan, otorisasi institusi, dan jalankan scanner presensi cepat.
                        </p>
                    </div>

                    <!-- Header Quick Actions -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <Link
                            :href="route('admin.events.create')"
                            class="ui-transition ui-press inline-flex items-center gap-2 rounded-[10px] bg-accent-green px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-accent-green-hover"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Buat Kegiatan</span>
                        </Link>
                        <Link
                            :href="route('admin.events.scanner')"
                            class="ui-transition ui-press inline-flex items-center gap-2 rounded-[10px] border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white hover:bg-white/15"
                        >
                            <ScanLine class="h-4 w-4 text-gold" />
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
                    class="group ui-transition relative overflow-hidden rounded-[10px] border border-line/80 bg-surface p-5 shadow-2xs duration-300 hover:-translate-y-1 hover:border-institutional/40 hover:shadow-lg dark:border-line dark:bg-surface"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-muted-foreground dark:text-muted-foreground">Total Pengguna</span>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-tint text-institutional transition-colors group-hover:bg-accent-green group-hover:text-white dark:bg-tint dark:text-institutional"
                        >
                            <Users class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-brand dark:text-white">
                            {{ props.stats.usersCount }}
                        </div>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">Warga &amp; Peserta Terdata</p>
                    </div>
                </Link>

                <!-- Total Institusi -->
                <Link
                    :href="route('admin.institutions.index')"
                    class="group ui-transition relative overflow-hidden rounded-[10px] border border-line/80 bg-surface p-5 shadow-2xs duration-300 hover:-translate-y-1 hover:border-accent-green/40 hover:shadow-lg dark:border-line dark:bg-surface"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-muted-foreground dark:text-muted-foreground">Institusi &amp; AUM</span>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-tint text-accent-green transition-colors group-hover:bg-accent-green group-hover:text-white dark:bg-tint dark:text-brand"
                        >
                            <University class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-brand dark:text-white">
                            {{ props.stats.institutionsCount }}
                        </div>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">Cabang, Ranting &amp; Ortom</p>
                    </div>
                </Link>

                <!-- Total Roles -->
                <Link
                    :href="route('admin.roles.index')"
                    class="group ui-transition relative overflow-hidden rounded-[10px] border border-line/80 bg-surface p-5 shadow-2xs duration-300 hover:-translate-y-1 hover:border-institutional/30 hover:shadow-lg dark:border-line dark:bg-surface"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-muted-foreground dark:text-muted-foreground">Hak Akses (Roles)</span>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-institutional/10 text-institutional transition-colors group-hover:bg-institutional group-hover:text-white dark:bg-institutional/15 dark:text-institutional"
                        >
                            <Shield class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-brand dark:text-white">
                            {{ props.stats.rolesCount }}
                        </div>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">Level Otorisasi Sistem</p>
                    </div>
                </Link>

                <!-- Agenda Bulan Ini -->
                <div
                    class="group ui-transition relative overflow-hidden rounded-[10px] border border-line/80 bg-surface p-5 shadow-2xs duration-300 hover:-translate-y-1 hover:border-gold/40 hover:shadow-lg dark:border-line dark:bg-surface"
                >
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-muted-foreground dark:text-muted-foreground">Agenda Bulan Ini</span>
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-gold-surface text-gold-ink transition-colors group-hover:bg-gold group-hover:text-white dark:bg-gold-surface dark:text-gold-ink"
                        >
                            <CalendarDays class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-extrabold tracking-tight text-brand dark:text-white">
                            {{ eventsInCurrentMonth.length }}
                        </div>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">{{ monthYear }}</p>
                    </div>
                </div>
            </div>

            <!-- Kalender & Daftar Agenda Acara -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Kolom Kalender (8 Kolom) -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm lg:col-span-8 dark:border-line dark:bg-surface">
                    <!-- Header Kalender -->
                    <div class="flex items-center justify-between border-b border-line pb-4 dark:border-line">
                        <div>
                            <span class="text-xs font-bold tracking-wider text-institutional uppercase dark:text-institutional">Jadwal Kalender</span>
                            <h2 class="text-xl font-extrabold text-brand capitalize dark:text-white">{{ monthYear }}</h2>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button
                                @click="goToPreviousMonth"
                                class="rounded-[10px] border border-line p-2 text-body transition-colors hover:bg-secondary dark:border-line dark:text-muted-foreground dark:hover:bg-secondary"
                                aria-label="Bulan Sebelumnya"
                            >
                                <ChevronLeft class="h-4 w-4" />
                            </button>
                            <button
                                @click="goToNextMonth"
                                class="rounded-[10px] border border-line p-2 text-body transition-colors hover:bg-secondary dark:border-line dark:text-muted-foreground dark:hover:bg-secondary"
                                aria-label="Bulan Selanjutnya"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <!-- Grid Nama Hari -->
                    <div class="mt-4 grid grid-cols-7 gap-1 text-center text-xs font-semibold text-muted-foreground dark:text-muted-foreground">
                        <div v-for="day in ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']" :key="day" class="py-2">
                            {{ day }}
                        </div>
                    </div>

                    <!-- Grid Tanggal -->
                    <div class="grid grid-cols-7 gap-1.5 text-center text-sm">
                        <div v-for="(day, index) in calendarDays" :key="index" class="relative pt-[100%]">
                            <div
                                v-if="day.date"
                                class="ui-transition absolute inset-0 flex flex-col items-center justify-center rounded-[10px] duration-200 hover:bg-secondary dark:hover:bg-secondary/80"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-semibold transition-colors"
                                    :class="[
                                        isToday(day.date)
                                            ? 'bg-accent-green text-white shadow-sm ring-2 ring-institutional/30'
                                            : 'text-body dark:text-foreground',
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
                    <div
                        class="mt-6 flex items-center gap-4 border-t border-line pt-4 text-xs text-muted-foreground dark:border-line dark:text-muted-foreground"
                    >
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-accent-green"></span>
                            <span>Hari Ini</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                            <span>Ada Kegiatan</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Daftar Event Bulan Ini (4 Kolom) -->
                <div
                    class="flex flex-col justify-between rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm lg:col-span-4 dark:border-line dark:bg-surface"
                >
                    <div>
                        <div class="border-b border-line pb-4 dark:border-line">
                            <span class="text-xs font-bold tracking-wider text-institutional uppercase dark:text-institutional"
                                >Agenda Terjadwal</span
                            >
                            <h3 class="text-lg font-extrabold text-brand dark:text-white">Kegiatan {{ monthYear }}</h3>
                        </div>

                        <div class="mt-4 space-y-3">
                            <div v-if="eventsInCurrentMonth.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-[10px] bg-secondary text-muted-foreground dark:bg-secondary"
                                >
                                    <CalendarIcon class="h-6 w-6" />
                                </div>
                                <h4 class="mt-3 text-sm font-bold text-body dark:text-foreground">Tidak Ada Kegiatan</h4>
                                <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                                    Belum ada agenda terdaftar untuk bulan ini.
                                </p>
                            </div>

                            <div
                                v-else
                                v-for="event in eventsInCurrentMonth"
                                :key="event.id"
                                class="group ui-transition rounded-[10px] border border-line bg-canvas/70 p-3.5 duration-200 hover:border-line hover:bg-surface hover:shadow-xs dark:border-line dark:bg-secondary/50 dark:hover:bg-secondary"
                            >
                                <Link :href="route('admin.events.edit', event.id)" class="flex items-start justify-between gap-3">
                                    <div>
                                        <h4
                                            class="line-clamp-1 text-sm font-bold text-brand transition-colors group-hover:text-institutional dark:text-white dark:group-hover:text-institutional"
                                        >
                                            {{ event.name }}
                                        </h4>
                                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                                            {{ formatEventCardDate(event.date) }}
                                        </p>
                                    </div>
                                    <ArrowRight
                                        class="h-4 w-4 flex-shrink-0 text-muted-foreground transition-transform group-hover:translate-x-1 group-hover:text-institutional"
                                    />
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Cepat Kelola Semua Kegiatan -->
                    <div class="mt-6 border-t border-line pt-4 dark:border-line">
                        <Link
                            :href="route('admin.events.index')"
                            class="flex w-full items-center justify-center gap-2 rounded-[10px] border border-line bg-surface py-2.5 text-xs font-semibold text-body shadow-2xs transition-colors hover:bg-secondary dark:border-line dark:bg-secondary dark:text-foreground dark:hover:bg-secondary"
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
