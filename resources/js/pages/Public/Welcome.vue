<script setup lang="ts">
import PublicLayout from '@/layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Calendar,
    CalendarDays,
    CheckCircle2,
    ChevronRight,
    Clock,
    Flame,
    QrCode,
    ShieldCheck,
    Sparkles,
    Ticket,
    Users,
    Zap,
} from 'lucide-vue-next';
import { computed } from 'vue';

//================================================================
// TYPE DEFINITIONS
//================================================================
type EventStatus = 'registration' | 'ongoing' | 'completed' | 'draft';

interface Event {
    id: number;
    name: string;
    poster_image: string | null;
    start_date: string;
    end_date: string;
    status: EventStatus;
}

interface PageProps {
    events: Event[];
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
defineProps<PageProps>();

const formatEventDate = (startDateStr: string, endDateStr: string): string => {
    const options: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'short', year: 'numeric' };
    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);
    if (startDate.toDateString() === endDate.toDateString()) {
        return startDate.toLocaleDateString('id-ID', options);
    }
    return `${startDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })} - ${endDate.toLocaleDateString('id-ID', options)}`;
};

const statusBadge = computed(() => (status: EventStatus) => {
    switch (status) {
        case 'ongoing':
            return {
                text: 'Sedang Berlangsung',
                class: 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30',
                dotClass: 'bg-emerald-500',
            };
        case 'registration':
        default:
            return {
                text: 'Pendaftaran Dibuka',
                class: 'bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 border-indigo-500/30',
                dotClass: 'bg-indigo-500',
            };
    }
});

const features = [
    {
        title: 'Pendaftaran Cepat & Praktis',
        desc: 'Daftar kegiatan hanya dalam hitungan detik. Dapatkan e-tiket instan dengan kode identifikasi unik.',
        icon: Ticket,
        gradient: 'from-blue-600 to-indigo-600',
        bgGlow: 'group-hover:shadow-indigo-500/20',
    },
    {
        title: 'Presensi QR Code Instan',
        desc: 'Absensi super cepat di lokasi acara tanpa antre panjang. Cukup tunjukkan atau scan kode QR langsung.',
        icon: QrCode,
        gradient: 'from-indigo-600 to-teal-500',
        bgGlow: 'group-hover:shadow-teal-500/20',
    },
    {
        title: 'Jadwal & Rundown Terpusat',
        desc: 'Pantau agenda kegiatan dakwah, kajian, dan musyawarah PDM Kota Magelang dalam satu tempat terpadu.',
        icon: CalendarDays,
        gradient: 'from-teal-500 to-emerald-600',
        bgGlow: 'group-hover:shadow-emerald-500/20',
    },
    {
        title: 'Riwayat Kehadiran Akurat',
        desc: 'Rekam jejak kehadiran tercatat rapi secara real-time untuk transparansi dan tertib administrasi.',
        icon: ShieldCheck,
        gradient: 'from-amber-500 to-orange-600',
        bgGlow: 'group-hover:shadow-amber-500/20',
    },
];

const stats = [
    { label: 'Proses Absensi', value: '< 2 Detik', icon: Zap },
    { label: 'Paperless', value: '100% Digital', icon: Sparkles },
    { label: 'Kemudahan Akses', value: 'Mobile Friendly', icon: Users },
    { label: 'Sistem Terverifikasi', value: 'Resmi PDM', icon: ShieldCheck },
];
</script>

<template>
    <Head title="Selamat Datang - Presensi & Event Digital PDM Kota Magelang" />

    <PublicLayout>
        <!-- START: HERO SECTION WITH MODERN MESH GRADIENT -->
        <section class="mesh-gradient-hero relative isolate overflow-hidden pt-12 pb-20 sm:pt-20 sm:pb-28 lg:pb-32">
            <!-- Background Ambient Glow Orbs -->
            <div
                class="pointer-events-none absolute -top-24 left-1/2 -z-10 h-[38rem] w-[60rem] -translate-x-1/2 opacity-70 blur-3xl sm:h-[48rem]"
                aria-hidden="true"
            >
                <div
                    class="h-full w-full bg-gradient-to-tr from-indigo-500/30 via-teal-400/20 to-indigo-600/30 [clip-path:polygon(74.1%_44.1%,100%_61.6%,97.5%_26.9%,85.5%_0.1%,80.7%_2%,72.5%_32.5%,60.2%_62.4%,52.4%_68.1%,47.5%_58.3%,45.2%_34.5%,27.5%_76.7%,0.1%_64.9%,17.9%_100%,27.6%_76.8%,76.1%_97.7%,74.1%_44.1%)]"
                ></div>
            </div>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                    <!-- Left Column: Copy & CTAs -->
                    <div class="text-center lg:col-span-7 lg:text-left">
                        <!-- Pill Badge -->
                        <div class="inline-flex items-center gap-2 rounded-full border border-indigo-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-indigo-700 shadow-xs backdrop-blur-md dark:border-indigo-800/80 dark:bg-indigo-950/60 dark:text-indigo-300">
                            <Sparkles class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" />
                            <span>Digitalisasi Kegiatan PDM Kota Magelang</span>
                        </div>

                        <!-- Main Headline -->
                        <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                            Satu Akses untuk
                            <span class="bg-gradient-to-r from-indigo-600 via-indigo-500 to-teal-500 bg-clip-text text-transparent dark:from-indigo-400 dark:via-teal-300 dark:to-emerald-400">
                                Kegiatan & Presensi
                            </span>
                            Digital.
                        </h1>

                        <!-- Subtitle -->
                        <p class="mt-6 text-base leading-relaxed text-slate-600 sm:text-lg dark:text-slate-300">
                            Nikmati kemudahan pendaftaran acara, e-tiket otomatis, dan presensi cepat berbasis kode QR. Dirancang untuk mewujudkan
                            pengelolaan kegiatan yang rapi, transparan, dan terorganisir.
                        </p>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                            <Link
                                :href="route('kegiatan')"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 transition-all duration-200 hover:from-indigo-500 hover:to-indigo-600 hover:shadow-xl hover:shadow-indigo-500/35 active:scale-95"
                            >
                                <span>Jelajahi Kegiatan</span>
                                <ArrowRight class="h-4 w-4" />
                            </Link>

                            <Link
                                :href="route('public.checkin.form')"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white/90 px-6 py-3.5 text-sm font-semibold text-slate-800 shadow-xs backdrop-blur-sm transition-all duration-200 hover:border-slate-400 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-100 dark:hover:bg-slate-800 active:scale-95"
                            >
                                <QrCode class="h-4 w-4 text-indigo-600 dark:text-indigo-400" />
                                <span>Check-in Mandiri</span>
                            </Link>
                        </div>

                        <!-- Trust Signal -->
                        <div class="mt-10 flex items-center justify-center gap-6 text-xs text-slate-500 sm:gap-8 lg:justify-start dark:text-slate-400">
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-emerald-500" />
                                <span>E-Tiket Langsung Terbit</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-emerald-500" />
                                <span>Scan Barcode / QR Cepat</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: High-Tech Interactive Preview Card -->
                    <div class="relative mx-auto w-full max-w-lg lg:col-span-5">
                        <!-- Card Glow Backdrop -->
                        <div class="absolute -inset-1.5 rounded-3xl bg-gradient-to-r from-indigo-500 to-teal-500 opacity-30 blur-xl transition-all group-hover:opacity-60"></div>

                        <!-- Main Mockup Pass -->
                        <div class="glass-card relative overflow-hidden rounded-3xl p-6 shadow-2xl transition-all sm:p-8">
                            <!-- Card Header -->
                            <div class="flex items-center justify-between border-b border-slate-200/60 pb-5 dark:border-slate-800/80">
                                <div>
                                    <span class="text-xs font-semibold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">E-Pass Kegiatan</span>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">SINTESA Digital</h3>
                                </div>
                                <div class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                                    <span>Aktif</span>
                                </div>
                            </div>

                            <!-- Interactive Ticket Preview Visual -->
                            <div class="mt-6 flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300/80 bg-slate-50/70 p-6 text-center dark:border-slate-700/80 dark:bg-slate-900/50">
                                <div class="relative mb-3 flex h-32 w-32 items-center justify-center rounded-2xl bg-white p-3 shadow-md dark:bg-slate-800">
                                    <QrCode class="h-full w-full text-slate-900 dark:text-slate-100" />
                                    <!-- Animated Scan Laser Beam -->
                                    <div class="absolute inset-x-2 top-0 h-1 rounded-full bg-gradient-to-r from-transparent via-indigo-500 to-transparent shadow-xs animate-pulse"></div>
                                </div>
                                <p class="text-xs font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400">ID Tiket: #PDM-2026-LIVE</p>
                                <p class="mt-1 text-sm font-medium text-slate-800 dark:text-slate-200">Kajian &amp; Musyawarah PDM Kota Magelang</p>
                            </div>

                            <!-- Info Grid Inside Ticket -->
                            <div class="mt-6 grid grid-cols-2 gap-3 text-left">
                                <div class="rounded-xl bg-white/60 p-3 shadow-2xs dark:bg-slate-800/50">
                                    <span class="block text-[11px] text-slate-500 dark:text-slate-400">Waktu Pelaksanaan</span>
                                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-200">08:00 - Selesai WIB</span>
                                </div>
                                <div class="rounded-xl bg-white/60 p-3 shadow-2xs dark:bg-slate-800/50">
                                    <span class="block text-[11px] text-slate-500 dark:text-slate-400">Lokasi Acara</span>
                                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-200">Gedung PDM Magelang</span>
                                </div>
                            </div>

                            <!-- Floating Badge Pill -->
                            <div class="mt-5 flex items-center justify-between rounded-xl bg-gradient-to-r from-indigo-500/10 to-teal-500/10 px-4 py-2.5 text-xs font-medium text-slate-700 dark:text-slate-300">
                                <span class="flex items-center gap-1.5">
                                    <CheckCircle2 class="h-4 w-4 text-teal-600 dark:text-teal-400" />
                                    Presensi tervalidasi otomatis
                                </span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">100% Valid</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: HERO SECTION -->

        <!-- START: STATS / METRICS STRIP -->
        <section class="relative z-10 -mt-8 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 rounded-2xl border border-slate-200/80 bg-white/90 p-4 shadow-xl backdrop-blur-md sm:grid-cols-4 sm:p-6 dark:border-slate-800 dark:bg-slate-900/90">
                <div v-for="stat in stats" :key="stat.label" class="flex items-center gap-3.5 p-2 sm:p-3">
                    <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/70 dark:text-indigo-400">
                        <component :is="stat.icon" class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-base font-bold text-slate-900 sm:text-lg dark:text-white">{{ stat.value }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ stat.label }}</div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: STATS STRIP -->

        <!-- START: KEUNGGULAN APLIKASI (FEATURES) -->
        <section class="py-20 sm:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600 dark:bg-indigo-950/70 dark:text-indigo-400">
                        <Flame class="h-3.5 w-3.5" />
                        Semua Jadi Lebih Mudah
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                        Keunggulan Sistem SINTESA
                    </h2>
                    <p class="mt-3 text-base text-slate-600 dark:text-slate-400">
                        Dibuat khusus untuk menyederhanakan siklus kegiatan organisasi dari sebelum, saat acara, hingga pelaporan kehadiran.
                    </p>
                </div>

                <!-- Feature Grid -->
                <div class="mt-14 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="group glass-card relative rounded-2xl p-7 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl"
                    >
                        <!-- Top Icon Box -->
                        <div
                            class="mb-6 inline-flex h-13 w-13 items-center justify-center rounded-xl bg-gradient-to-tr text-white shadow-md transition-transform duration-300 group-hover:scale-110"
                            :class="feature.gradient"
                        >
                            <component :is="feature.icon" class="h-6 w-6" />
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                            {{ feature.title }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                            {{ feature.desc }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: KEUNGGULAN APLIKASI -->

        <!-- START: KEGIATAN TERBARU SECTION -->
        <section class="border-t border-slate-200/60 bg-slate-100/60 py-20 sm:py-28 dark:border-slate-800/80 dark:bg-slate-900/40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Section Header with Link to All -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Agenda Terkini</span>
                        <h2 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                            Kegiatan PDM Terbaru
                        </h2>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                            Temukan kegiatan dakwah, pelatihan, dan musyawarah yang sedang atau akan segera dibuka.
                        </p>
                    </div>

                    <Link
                        :href="route('kegiatan')"
                        class="group inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 transition-colors hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300"
                    >
                        <span>Lihat Semua Kegiatan</span>
                        <ChevronRight class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                    </Link>
                </div>

                <!-- Event Cards List -->
                <div v-if="events && events.length > 0" class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="event in events"
                        :key="event.id"
                        class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900"
                    >
                        <Link :href="route('kegiatan.show', { kegiatan: event.id })" class="flex h-full flex-col">
                            <!-- Poster / Image Container -->
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <img
                                    v-if="event.poster_image"
                                    :src="`/storage/${event.poster_image}`"
                                    :alt="event.name"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                                <div v-else class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-tr from-slate-200 to-indigo-100 p-6 text-slate-400 dark:from-slate-800 dark:to-slate-900">
                                    <Calendar class="h-12 w-12 text-slate-400" />
                                    <span class="mt-2 text-xs font-medium">Poster Kegiatan</span>
                                </div>

                                <!-- Floating Status Badge -->
                                <div class="absolute top-3.5 right-3.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold backdrop-blur-md shadow-xs"
                                        :class="statusBadge(event.status).class"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full" :class="statusBadge(event.status).dotClass"></span>
                                        {{ statusBadge(event.status).text }}
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <!-- Date Pill -->
                                    <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                                        <Clock class="h-3.5 w-3.5 text-indigo-500" />
                                        <time :datetime="event.start_date">
                                            {{ formatEventDate(event.start_date, event.end_date) }}
                                        </time>
                                    </div>

                                    <!-- Event Title -->
                                    <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900 transition-colors group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                                        {{ event.name }}
                                    </h3>
                                </div>

                                <!-- Card Footer Action -->
                                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 dark:border-slate-800">
                                    <span class="text-xs font-semibold text-indigo-600 group-hover:underline dark:text-indigo-400">
                                        Detail &amp; Pendaftaran
                                    </span>
                                    <div class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition-colors group-hover:bg-indigo-600 group-hover:text-white dark:bg-slate-800 dark:text-slate-300">
                                        <ArrowRight class="h-3.5 w-3.5" />
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </article>
                </div>

                <!-- Empty State if no events -->
                <div v-else class="mt-12 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-800 dark:bg-slate-900">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400">
                        <Calendar class="h-7 w-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-900 dark:text-white">Belum Ada Kegiatan Aktif</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                        Saat ini belum ada kegiatan yang sedang membuka pendaftaran. Silakan periksa kembali nanti.
                    </p>
                </div>
            </div>
        </section>
        <!-- END: KEGIATAN TERBARU SECTION -->

        <!-- START: CALL TO ACTION BANNER -->
        <section class="relative overflow-hidden py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 px-6 py-12 shadow-2xl sm:px-12 sm:py-16 lg:flex lg:items-center lg:justify-between">
                    <!-- Subtle Glow -->
                    <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-teal-500/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-indigo-500/30 blur-3xl"></div>

                    <div class="relative z-10 max-w-xl">
                        <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl lg:text-4xl">
                            Siap Ikuti Kegiatan Dakwah PDM?
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-indigo-100 sm:text-base">
                            Buat akun sekarang untuk mendapatkan kemudahan mendaftar kajian, mengunduh tiket elektronik, dan melakukan presensi kilat via QR code.
                        </p>
                    </div>

                    <div class="relative z-10 mt-8 flex flex-wrap items-center gap-4 lg:mt-0 lg:flex-shrink-0">
                        <Link
                            :href="route('register')"
                            class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-indigo-900 shadow-md transition-all hover:bg-indigo-50 hover:shadow-lg active:scale-95"
                        >
                            <span>Daftar Akun Sekarang</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <Link
                            :href="route('tentang.kami')"
                            class="inline-flex items-center gap-2 rounded-xl border border-indigo-400/40 px-6 py-3.5 text-sm font-semibold text-white transition-all hover:bg-white/10"
                        >
                            <span>Pelajari SINTESA</span>
                        </Link>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: CALL TO ACTION BANNER -->
    </PublicLayout>
</template>
