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
                class: 'bg-accent-green/15 text-brand dark:text-brand border-accent-green/30',
                dotClass: 'bg-accent-green',
            };
        case 'registration':
        default:
            return {
                text: 'Pendaftaran Dibuka',
                class: 'bg-institutional/15 text-institutional dark:text-brand border-institutional/30',
                dotClass: 'bg-institutional',
            };
    }
});

const features = [
    {
        title: 'Pendaftaran Cepat & Praktis',
        desc: 'Daftar kegiatan hanya dalam hitungan detik. Dapatkan e-tiket instan dengan kode identifikasi unik.',
        icon: Ticket,
        gradient: 'from-institutional to-brand',
        bgGlow: 'group-hover:shadow-brand/20',
    },
    {
        title: 'Presensi QR Code Instan',
        desc: 'Absensi super cepat di lokasi acara tanpa antre panjang. Cukup tunjukkan atau scan kode QR langsung.',
        icon: QrCode,
        gradient: 'from-brand to-accent-green',
        bgGlow: 'group-hover:shadow-accent-green/20',
    },
    {
        title: 'Jadwal & Rundown Terpusat',
        desc: 'Pantau agenda kegiatan dakwah, kajian, dan musyawarah PDM Kota Magelang dalam satu tempat terpadu.',
        icon: CalendarDays,
        gradient: 'from-institutional to-accent-green',
        bgGlow: 'group-hover:shadow-accent-green/20',
    },
    {
        title: 'Riwayat Kehadiran Akurat',
        desc: 'Rekam jejak kehadiran tercatat rapi secara real-time untuk transparansi dan tertib administrasi.',
        icon: ShieldCheck,
        gradient: 'from-gold to-gold-ink',
        bgGlow: 'group-hover:shadow-gold/20',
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
                    class="h-full w-full bg-gradient-to-tr from-brand/30 via-accent-green/20 to-brand/30 [clip-path:polygon(74.1%_44.1%,100%_61.6%,97.5%_26.9%,85.5%_0.1%,80.7%_2%,72.5%_32.5%,60.2%_62.4%,52.4%_68.1%,47.5%_58.3%,45.2%_34.5%,27.5%_76.7%,0.1%_64.9%,17.9%_100%,27.6%_76.8%,76.1%_97.7%,74.1%_44.1%)]"
                ></div>
            </div>

            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                    <!-- Left Column: Copy & CTAs -->
                    <div class="text-center lg:col-span-7 lg:text-left">
                        <!-- Pill Badge -->
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-line/80 bg-surface/80 px-3.5 py-1.5 text-xs font-semibold text-institutional shadow-xs backdrop-blur-md dark:border-institutional/30 dark:bg-tint dark:text-brand"
                        >
                            <Sparkles class="h-3.5 w-3.5 text-institutional dark:text-institutional" />
                            <span>Digitalisasi Kegiatan PDM Kota Magelang</span>
                        </div>

                        <!-- Main Headline -->
                        <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-brand sm:text-5xl lg:text-6xl dark:text-white">
                            Satu Akses untuk
                            <span
                                class="bg-gradient-to-r from-brand via-institutional to-accent-green bg-clip-text text-transparent dark:from-institutional dark:via-accent-green dark:to-accent-green"
                            >
                                Kegiatan & Presensi
                            </span>
                            Digital.
                        </h1>

                        <!-- Subtitle -->
                        <p class="mt-6 text-base leading-relaxed text-body sm:text-lg dark:text-muted-foreground">
                            Nikmati kemudahan pendaftaran acara, e-tiket otomatis, dan presensi cepat berbasis kode QR. Dirancang untuk mewujudkan
                            pengelolaan kegiatan yang rapi, transparan, dan terorganisir.
                        </p>

                        <!-- Action Buttons -->
                        <div class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                            <Link
                                :href="route('kegiatan')"
                                class="ui-transition ui-press inline-flex items-center justify-center gap-2 rounded-[10px] bg-accent-green px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-accent-green/25 duration-200 hover:bg-accent-green-hover hover:shadow-xl hover:shadow-accent-green/35"
                            >
                                <span>Jelajahi Kegiatan</span>
                                <ArrowRight class="h-4 w-4" />
                            </Link>

                            <Link
                                :href="route('public.checkin.form')"
                                class="ui-transition ui-press inline-flex items-center justify-center gap-2 rounded-[10px] border border-line bg-surface/90 px-6 py-3.5 text-sm font-semibold text-body shadow-xs backdrop-blur-sm duration-200 hover:border-line hover:bg-canvas dark:border-line dark:bg-surface/80 dark:text-foreground dark:hover:bg-secondary"
                            >
                                <QrCode class="h-4 w-4 text-institutional dark:text-institutional" />
                                <span>Check-in Mandiri</span>
                            </Link>
                        </div>

                        <!-- Trust Signal -->
                        <div
                            class="mt-10 flex items-center justify-center gap-6 text-xs text-muted-foreground sm:gap-8 lg:justify-start dark:text-muted-foreground"
                        >
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-accent-green" />
                                <span>E-Tiket Langsung Terbit</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-accent-green" />
                                <span>Scan Barcode / QR Cepat</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: High-Tech Interactive Preview Card -->
                    <div class="relative mx-auto w-full max-w-lg lg:col-span-5">
                        <!-- Card Glow Backdrop -->
                        <div
                            class="ui-transition absolute -inset-1.5 rounded-[10px] bg-gradient-to-r from-brand to-accent-green opacity-30 blur-xl group-hover:opacity-60"
                        ></div>

                        <!-- Main Mockup Pass -->
                        <div class="ui-transition relative overflow-hidden rounded-[10px] border border-line bg-surface p-6 shadow-2xl sm:p-8">
                            <!-- Card Header -->
                            <div class="flex items-center justify-between border-b border-line/60 pb-5 dark:border-line/80">
                                <div>
                                    <span class="text-xs font-semibold tracking-wider text-institutional uppercase dark:text-institutional"
                                        >E-Pass Kegiatan</span
                                    >
                                    <h3 class="text-lg font-bold text-brand dark:text-white">SINTESA Digital</h3>
                                </div>
                                <div
                                    class="inline-flex items-center gap-1.5 rounded-full border border-accent-green/30 bg-accent-green/10 px-3 py-1 text-xs font-semibold text-accent-green dark:text-brand"
                                >
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-accent-green"></span>
                                    <span>Aktif</span>
                                </div>
                            </div>

                            <!-- Interactive Ticket Preview Visual -->
                            <div
                                class="mt-6 flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line/80 bg-canvas/70 p-6 text-center dark:border-line/80 dark:bg-surface/50"
                            >
                                <div
                                    class="relative mb-3 flex h-32 w-32 items-center justify-center rounded-[10px] bg-surface p-3 shadow-md dark:bg-secondary"
                                >
                                    <QrCode class="h-full w-full text-brand dark:text-foreground" />
                                    <!-- Animated Scan Laser Beam -->
                                    <div
                                        class="absolute inset-x-2 top-0 h-1 animate-pulse rounded-full bg-gradient-to-r from-transparent via-institutional to-transparent shadow-xs"
                                    ></div>
                                </div>
                                <p class="text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground">
                                    ID Tiket: #PDM-2026-LIVE
                                </p>
                                <p class="mt-1 text-sm font-medium text-body dark:text-foreground">Kajian &amp; Musyawarah PDM Kota Magelang</p>
                            </div>

                            <!-- Info Grid Inside Ticket -->
                            <div class="mt-6 grid grid-cols-2 gap-3 text-left">
                                <div class="rounded-[10px] bg-surface/60 p-3 shadow-2xs dark:bg-secondary/50">
                                    <span class="block text-[11px] text-muted-foreground dark:text-muted-foreground">Waktu Pelaksanaan</span>
                                    <span class="text-xs font-semibold text-body dark:text-foreground">08:00 - Selesai WIB</span>
                                </div>
                                <div class="rounded-[10px] bg-surface/60 p-3 shadow-2xs dark:bg-secondary/50">
                                    <span class="block text-[11px] text-muted-foreground dark:text-muted-foreground">Lokasi Acara</span>
                                    <span class="text-xs font-semibold text-body dark:text-foreground">Gedung PDM Magelang</span>
                                </div>
                            </div>

                            <!-- Floating Badge Pill -->
                            <div
                                class="mt-5 flex items-center justify-between rounded-[10px] bg-gradient-to-r from-tint to-tint px-4 py-2.5 text-xs font-medium text-body dark:text-muted-foreground"
                            >
                                <span class="flex items-center gap-1.5">
                                    <CheckCircle2 class="h-4 w-4 text-accent-green dark:text-brand" />
                                    Presensi tervalidasi otomatis
                                </span>
                                <span class="font-bold text-institutional dark:text-institutional">100% Valid</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: HERO SECTION -->

        <!-- START: STATS / METRICS STRIP -->
        <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="grid grid-cols-2 gap-4 rounded-[10px] border border-line/80 bg-surface/90 p-4 shadow-xl backdrop-blur-md sm:grid-cols-4 sm:p-6 dark:border-line dark:bg-surface/90"
            >
                <div v-for="stat in stats" :key="stat.label" class="flex items-center gap-3.5 p-2 sm:p-3">
                    <div
                        class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-[10px] bg-tint text-institutional dark:bg-tint dark:text-institutional"
                    >
                        <component :is="stat.icon" class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-base font-bold text-brand sm:text-lg dark:text-white">{{ stat.value }}</div>
                        <div class="text-xs text-muted-foreground dark:text-muted-foreground">{{ stat.label }}</div>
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
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-tint px-3 py-1 text-xs font-semibold text-institutional dark:bg-tint dark:text-institutional"
                    >
                        <Flame class="h-3.5 w-3.5" />
                        Semua Jadi Lebih Mudah
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-brand sm:text-4xl dark:text-white">Keunggulan Sistem SINTESA</h2>
                    <p class="mt-3 text-base text-body dark:text-muted-foreground">
                        Dibuat khusus untuk menyederhanakan siklus kegiatan organisasi dari sebelum, saat acara, hingga pelaporan kehadiran.
                    </p>
                </div>

                <!-- Feature Grid -->
                <div class="mt-14 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="group ui-transition relative rounded-[10px] border border-line bg-surface p-7 duration-300 hover:-translate-y-1.5 hover:shadow-xl"
                    >
                        <!-- Top Icon Box -->
                        <div
                            class="mb-6 inline-flex h-13 w-13 items-center justify-center rounded-[10px] bg-gradient-to-tr text-white shadow-md transition-transform duration-300 group-hover:scale-110"
                            :class="feature.gradient"
                        >
                            <component :is="feature.icon" class="h-6 w-6" />
                        </div>

                        <h3 class="text-lg font-bold text-brand dark:text-white">
                            {{ feature.title }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-body dark:text-muted-foreground">
                            {{ feature.desc }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: KEUNGGULAN APLIKASI -->

        <!-- START: KEGIATAN TERBARU SECTION -->
        <section class="border-t border-line/60 bg-secondary/60 py-20 sm:py-28 dark:border-line/80 dark:bg-surface/40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Section Header with Link to All -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span class="text-xs font-bold tracking-wider text-institutional uppercase dark:text-institutional">Agenda Terkini</span>
                        <h2 class="mt-1 text-3xl font-extrabold tracking-tight text-brand sm:text-4xl dark:text-white">Kegiatan PDM Terbaru</h2>
                        <p class="mt-2 text-sm text-body dark:text-muted-foreground">
                            Temukan kegiatan dakwah, pelatihan, dan musyawarah yang sedang atau akan segera dibuka.
                        </p>
                    </div>

                    <Link
                        :href="route('kegiatan')"
                        class="group inline-flex items-center gap-1.5 text-sm font-semibold text-institutional transition-colors hover:text-institutional dark:text-institutional dark:hover:text-brand"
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
                        class="group ui-transition overflow-hidden rounded-[10px] border border-line/80 bg-surface shadow-sm duration-300 hover:-translate-y-1.5 hover:shadow-xl dark:border-line dark:bg-surface"
                    >
                        <Link :href="route('kegiatan.show', { kegiatan: event.id })" class="flex h-full flex-col">
                            <!-- Poster / Image Container -->
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-secondary dark:bg-secondary">
                                <img
                                    loading="lazy"
                                    decoding="async"
                                    v-if="event.poster_image"
                                    :src="`/storage/${event.poster_image}`"
                                    :alt="event.name"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                                <div
                                    v-else
                                    class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-tr from-canvas to-canvas p-6 text-muted-foreground dark:from-brand dark:to-brand"
                                >
                                    <Calendar class="h-12 w-12 text-muted-foreground" />
                                    <span class="mt-2 text-xs font-medium">Poster Kegiatan</span>
                                </div>

                                <!-- Floating Status Badge -->
                                <div class="absolute top-3.5 right-3.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold shadow-xs backdrop-blur-md"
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
                                    <div class="flex items-center gap-2 text-xs font-medium text-muted-foreground dark:text-muted-foreground">
                                        <Clock class="h-3.5 w-3.5 text-institutional" />
                                        <time :datetime="event.start_date">
                                            {{ formatEventDate(event.start_date, event.end_date) }}
                                        </time>
                                    </div>

                                    <!-- Event Title -->
                                    <h3
                                        class="mt-3 text-lg leading-snug font-bold text-brand transition-colors group-hover:text-institutional dark:text-white dark:group-hover:text-institutional"
                                    >
                                        {{ event.name }}
                                    </h3>
                                </div>

                                <!-- Card Footer Action -->
                                <div class="mt-6 flex items-center justify-between border-t border-line pt-4 dark:border-line">
                                    <span class="text-xs font-semibold text-institutional group-hover:underline dark:text-institutional">
                                        Detail &amp; Pendaftaran
                                    </span>
                                    <div
                                        class="flex h-7 w-7 items-center justify-center rounded-full bg-secondary text-body transition-colors group-hover:bg-accent-green group-hover:text-white dark:bg-secondary dark:text-muted-foreground"
                                    >
                                        <ArrowRight class="h-3.5 w-3.5" />
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </article>
                </div>

                <!-- Empty State if no events -->
                <div
                    v-else
                    class="mt-12 rounded-[10px] border border-dashed border-line bg-surface p-12 text-center dark:border-line dark:bg-surface"
                >
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-[10px] bg-tint text-institutional dark:bg-tint dark:text-institutional"
                    >
                        <Calendar class="h-7 w-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-brand dark:text-white">Belum Ada Kegiatan Aktif</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm text-muted-foreground dark:text-muted-foreground">
                        Saat ini belum ada kegiatan yang sedang membuka pendaftaran. Silakan periksa kembali nanti.
                    </p>
                </div>
            </div>
        </section>
        <!-- END: KEGIATAN TERBARU SECTION -->

        <!-- START: CALL TO ACTION BANNER -->
        <section class="relative overflow-hidden py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="relative overflow-hidden rounded-[10px] bg-gradient-to-r from-brand via-brand to-brand px-6 py-12 shadow-2xl sm:px-12 sm:py-16 lg:flex lg:items-center lg:justify-between"
                >
                    <!-- Subtle Glow -->
                    <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-accent-green/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-institutional/30 blur-3xl"></div>

                    <div class="relative z-10 max-w-xl">
                        <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl lg:text-4xl">Siap Ikuti Kegiatan Dakwah PDM?</h2>
                        <p class="mt-4 text-sm leading-relaxed text-white/80 sm:text-base">
                            Buat akun sekarang untuk mendapatkan kemudahan mendaftar kajian, mengunduh tiket elektronik, dan melakukan presensi kilat
                            via QR code.
                        </p>
                    </div>

                    <div class="relative z-10 mt-8 flex flex-wrap items-center gap-4 lg:mt-0 lg:flex-shrink-0">
                        <Link
                            :href="route('register')"
                            class="ui-transition ui-press inline-flex items-center gap-2 rounded-[10px] bg-surface px-6 py-3.5 text-sm font-bold text-brand shadow-md hover:bg-tint hover:shadow-lg"
                        >
                            <span>Daftar Akun Sekarang</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <Link
                            :href="route('tentang.kami')"
                            class="ui-transition inline-flex items-center gap-2 rounded-[10px] border border-institutional/40 px-6 py-3.5 text-sm font-semibold text-white hover:bg-surface/10"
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
