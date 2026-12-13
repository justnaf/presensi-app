<script setup lang="ts">
import PublicLayout from '@/layouts/PublicLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { Splide, SplideSlide, SplideTrack } from '@splidejs/vue-splide';
import '@splidejs/vue-splide/css';
import { ArrowRight, Calendar, Clock, Compass, QrCode, Ticket } from 'lucide-vue-next';

//================================================================
// TIPE LOKAL
//================================================================
type EventStatus = 'registration' | 'ongoing';
type AttendanceMode = 'ticketing' | 'barcode';
interface Event {
    id: number;
    name: string;
    poster_image: string | null;
    start_date: string;
    end_date: string;
    status: EventStatus;
    attendance_mode: AttendanceMode;
}
interface PageProps {
    ongoingEvents: Event[];
    upcomingBarcodeEvents: Event[];
    upcomingTicketingEvents: Event[];
}

//----------------------------------------------------------------
// SETUP
//----------------------------------------------------------------
defineProps<PageProps>();

const splideOptions = {
    rewind: false,
    gap: '1.5rem',
    perPage: 3,
    perMove: 1,
    pagination: false,
    arrows: true,
    breakpoints: {
        1024: { perPage: 2, gap: '1rem' },
        640: { perPage: 1 },
    },
};

const formatEventDate = (startDateStr: string, endDateStr: string): string => {
    const options: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'long', year: 'numeric' };
    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);
    if (startDate.toDateString() === endDate.toDateString()) {
        return startDate.toLocaleDateString('id-ID', options);
    }
    return `${startDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })} - ${endDate.toLocaleDateString('id-ID', options)}`;
};
</script>

<template>
    <Head title="Semua Kegiatan - SINTESA PDM Kota Magelang" />

    <PublicLayout>
        <!-- START: HERO / HEADER SECTION -->
        <section class="mesh-gradient-hero relative isolate overflow-hidden py-16 text-center sm:py-24">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <!-- Pill Badge -->
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-line/80 bg-surface/80 px-3.5 py-1.5 text-xs font-semibold text-institutional shadow-xs backdrop-blur-md dark:border-institutional/30 dark:bg-tint dark:text-brand"
                >
                    <Compass class="h-3.5 w-3.5 text-institutional dark:text-institutional" />
                    <span>Jadwal &amp; Agenda Kegiatan PDM</span>
                </div>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-brand sm:text-5xl dark:text-white">
                    Eksplorasi Seluruh
                    <span
                        class="bg-gradient-to-r from-brand via-institutional to-accent-green bg-clip-text text-transparent dark:from-institutional dark:via-accent-green dark:to-accent-green"
                    >
                        Kegiatan Dakwah
                    </span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-body sm:text-lg dark:text-muted-foreground">
                    Temukan kajian akbar, pelatihan kepemimpinan, rapat kerja, dan musyawarah cabang maupun daerah. Daftarkan diri dan dapatkan
                    e-tiket resmi.
                </p>
            </div>
        </section>
        <!-- END: HERO SECTION -->

        <div class="bg-canvas/50 py-16 sm:py-24 dark:bg-canvas/50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- SECTION 1: Sedang Berlangsung -->
                <section class="mb-20">
                    <div class="flex items-center justify-between border-b border-line/80 pb-4 dark:border-line">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-3 w-3">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent-green opacity-75"></span>
                                    <span class="relative inline-flex h-3 w-3 rounded-full bg-accent-green"></span>
                                </span>
                                <h2 class="text-2xl font-bold tracking-tight text-brand sm:text-3xl dark:text-white">Sedang Berlangsung</h2>
                            </div>
                            <p class="mt-1 text-sm text-body dark:text-muted-foreground">
                                Kegiatan yang sedang aktif saat ini. Anda dapat langsung hadir dan melakukan presensi.
                            </p>
                        </div>
                    </div>

                    <div v-if="ongoingEvents.length > 0" class="mt-8">
                        <Splide :options="splideOptions" :has-track="false">
                            <SplideTrack>
                                <SplideSlide v-for="event in ongoingEvents" :key="event.id">
                                    <Link
                                        :href="route('kegiatan.show', { kegiatan: event.id })"
                                        class="group ui-transition block overflow-hidden rounded-[10px] border border-line/80 bg-surface shadow-xs duration-300 hover:-translate-y-1.5 hover:shadow-xl dark:border-line dark:bg-surface"
                                    >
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
                                                class="flex h-full w-full items-center justify-center bg-gradient-to-tr from-canvas to-canvas text-muted-foreground dark:from-brand dark:to-brand"
                                            >
                                                <Calendar class="h-10 w-10 text-muted-foreground" />
                                            </div>

                                            <!-- Mode Badge -->
                                            <div class="absolute top-3.5 right-3.5">
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-surface/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur-md"
                                                >
                                                    <Ticket v-if="event.attendance_mode === 'ticketing'" class="h-3.5 w-3.5 text-institutional" />
                                                    <QrCode v-else class="h-3.5 w-3.5 text-accent-green" />
                                                    <span class="capitalize">{{ event.attendance_mode }}</span>
                                                </span>
                                            </div>

                                            <!-- Live Pill -->
                                            <div class="absolute top-3.5 left-3.5">
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-accent-green/30 bg-accent-green/90 px-2.5 py-0.5 text-[11px] font-bold text-white shadow-xs"
                                                >
                                                    LIVE
                                                </span>
                                            </div>
                                        </div>

                                        <div class="p-5">
                                            <div class="flex items-center gap-1.5 text-xs text-muted-foreground dark:text-muted-foreground">
                                                <Clock class="h-3.5 w-3.5 text-institutional" />
                                                <span>{{ formatEventDate(event.start_date, event.end_date) }}</span>
                                            </div>
                                            <h3
                                                class="mt-2 line-clamp-1 text-base font-bold text-brand transition-colors group-hover:text-institutional dark:text-white dark:group-hover:text-institutional"
                                            >
                                                {{ event.name }}
                                            </h3>
                                            <div
                                                class="mt-4 flex items-center justify-between border-t border-line pt-3 text-xs font-semibold text-institutional dark:border-line dark:text-institutional"
                                            >
                                                <span>Lihat Detail</span>
                                                <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                                            </div>
                                        </div>
                                    </Link>
                                </SplideSlide>
                            </SplideTrack>
                        </Splide>
                    </div>
                    <div
                        v-else
                        class="mt-8 rounded-[10px] border border-dashed border-line p-8 text-center text-sm text-muted-foreground dark:border-line dark:text-muted-foreground"
                    >
                        Tidak ada kegiatan yang sedang berlangsung saat ini.
                    </div>
                </section>

                <!-- SECTION 2: Kegiatan Terdekat (Barcode/QR) -->
                <section class="mb-20">
                    <div class="flex items-center justify-between border-b border-line/80 pb-4 dark:border-line">
                        <div>
                            <div class="flex items-center gap-2">
                                <QrCode class="h-6 w-6 text-accent-green dark:text-brand" />
                                <h2 class="text-2xl font-bold tracking-tight text-brand sm:text-3xl dark:text-white">
                                    Kegiatan Terdekat (Presensi QR Lokasi)
                                </h2>
                            </div>
                            <p class="mt-1 text-sm text-body dark:text-muted-foreground">
                                Absensi langsung di lokasi acara tanpa perlu registrasi tiket terlebih dahulu.
                            </p>
                        </div>
                    </div>

                    <div v-if="upcomingBarcodeEvents.length > 0" class="mt-8">
                        <Splide :options="splideOptions">
                            <SplideSlide v-for="event in upcomingBarcodeEvents" :key="event.id">
                                <Link
                                    :href="route('kegiatan.show', { kegiatan: event.id })"
                                    class="group ui-transition block overflow-hidden rounded-[10px] border border-line/80 bg-surface shadow-xs duration-300 hover:-translate-y-1.5 hover:shadow-xl dark:border-line dark:bg-surface"
                                >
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
                                            class="flex h-full w-full items-center justify-center bg-gradient-to-tr from-canvas to-canvas text-muted-foreground dark:from-brand dark:to-brand"
                                        >
                                            <Calendar class="h-10 w-10 text-muted-foreground" />
                                        </div>

                                        <div class="absolute top-3.5 right-3.5">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border border-accent-green/30 bg-accent-green/90 px-3 py-1 text-xs font-semibold text-white shadow-xs backdrop-blur-md"
                                            >
                                                <QrCode class="h-3.5 w-3.5" />
                                                <span>Scan Lokasi</span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="p-5">
                                        <div class="flex items-center gap-1.5 text-xs text-muted-foreground dark:text-muted-foreground">
                                            <Clock class="h-3.5 w-3.5 text-institutional" />
                                            <span>{{ formatEventDate(event.start_date, event.end_date) }}</span>
                                        </div>
                                        <h3
                                            class="mt-2 line-clamp-1 text-base font-bold text-brand transition-colors group-hover:text-institutional dark:text-white dark:group-hover:text-institutional"
                                        >
                                            {{ event.name }}
                                        </h3>
                                        <div
                                            class="mt-4 flex items-center justify-between border-t border-line pt-3 text-xs font-semibold text-institutional dark:border-line dark:text-institutional"
                                        >
                                            <span>Lihat Jadwal</span>
                                            <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                                        </div>
                                    </div>
                                </Link>
                            </SplideSlide>
                        </Splide>
                    </div>
                    <div
                        v-else
                        class="mt-8 rounded-[10px] border border-dashed border-line p-8 text-center text-sm text-muted-foreground dark:border-line dark:text-muted-foreground"
                    >
                        Tidak ada agenda scan QR lokasi terdekat saat ini.
                    </div>
                </section>

                <!-- SECTION 3: Pendaftaran E-Tiket -->
                <section>
                    <div class="flex items-center justify-between border-b border-line/80 pb-4 dark:border-line">
                        <div>
                            <div class="flex items-center gap-2">
                                <Ticket class="h-6 w-6 text-institutional dark:text-institutional" />
                                <h2 class="text-2xl font-bold tracking-tight text-brand sm:text-3xl dark:text-white">
                                    Pendaftaran E-Tiket (Kuota Peserta)
                                </h2>
                            </div>
                            <p class="mt-1 text-sm text-body dark:text-muted-foreground">
                                Daftarkan nama Anda sekarang dan dapatkan bukti tiket elektronik untuk check-in.
                            </p>
                        </div>
                    </div>

                    <div v-if="upcomingTicketingEvents.length > 0" class="mt-8">
                        <Splide :options="splideOptions">
                            <SplideSlide v-for="event in upcomingTicketingEvents" :key="event.id">
                                <Link
                                    :href="route('kegiatan.show', { kegiatan: event.id })"
                                    class="group ui-transition block overflow-hidden rounded-[10px] border border-line/80 bg-surface shadow-xs duration-300 hover:-translate-y-1.5 hover:shadow-xl dark:border-line dark:bg-surface"
                                >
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
                                            class="flex h-full w-full items-center justify-center bg-gradient-to-tr from-canvas to-canvas text-muted-foreground dark:from-brand dark:to-brand"
                                        >
                                            <Calendar class="h-10 w-10 text-muted-foreground" />
                                        </div>

                                        <div class="absolute top-3.5 right-3.5">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full border border-institutional/30 bg-accent-green/90 px-3 py-1 text-xs font-semibold text-white shadow-xs backdrop-blur-md"
                                            >
                                                <Ticket class="h-3.5 w-3.5" />
                                                <span>E-Tiket</span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="p-5">
                                        <div class="flex items-center gap-1.5 text-xs text-muted-foreground dark:text-muted-foreground">
                                            <Clock class="h-3.5 w-3.5 text-institutional" />
                                            <span>{{ formatEventDate(event.start_date, event.end_date) }}</span>
                                        </div>
                                        <h3
                                            class="mt-2 line-clamp-1 text-base font-bold text-brand transition-colors group-hover:text-institutional dark:text-white dark:group-hover:text-institutional"
                                        >
                                            {{ event.name }}
                                        </h3>
                                        <div
                                            class="mt-4 flex items-center justify-between border-t border-line pt-3 text-xs font-semibold text-institutional dark:border-line dark:text-institutional"
                                        >
                                            <span>Daftar Sekarang</span>
                                            <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                                        </div>
                                    </div>
                                </Link>
                            </SplideSlide>
                        </Splide>
                    </div>
                    <div
                        v-else
                        class="mt-8 rounded-[10px] border border-dashed border-line p-8 text-center text-sm text-muted-foreground dark:border-line dark:text-muted-foreground"
                    >
                        Belum ada kegiatan ticketing yang membuka pendaftaran saat ini.
                    </div>
                </section>
            </div>
        </div>
    </PublicLayout>
</template>
