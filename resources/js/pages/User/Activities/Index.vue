<script setup lang="ts">
import useSweetAlert from '@/composables/useSweetAlert';
import MobileLayout from '@/layouts/MobileLayout.vue';
import type { FlashProps } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Calendar, CheckCircle, Info, QrCode, Ticket } from 'lucide-vue-next';
import { watch } from 'vue';

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
type AttendanceMode = 'ticketing' | 'barcode';

interface EventCard {
    id: number;
    name: string;
    poster_image: string | null;
    start_date: string;
    end_date: string;
    attendance_mode: AttendanceMode;
    is_registered?: boolean; // Add the new optional property
    user_ticket_id?: number; // Add the optional user_ticket_id property
}

interface PageProps {
    ongoingEvents: EventCard[];
    upcomingEvents: EventCard[];
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const { success, error } = useSweetAlert();
const page = usePage();
watch(
    () => page.props as FlashProps,
    (flash) => {
        if (flash.flash?.success) success(flash.flash.success);
        if (flash.flash?.error) error(flash.flash.error);
    },
    { deep: true },
);
defineProps<PageProps>();

const formatEventDate = (startDateStr: string, endDateStr: string): string => {
    const options: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'long', year: 'numeric' };
    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);
    if (startDate.getTime() === endDate.getTime()) {
        return startDate.toLocaleDateString('id-ID', options);
    }
    return `${startDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })} - ${endDate.toLocaleDateString('id-ID', options)}`;
};
</script>

<template>
    <Head title="Aktivitas Saya" />
    <MobileLayout>
        <!-- Bagian Event Sedang Berlangsung -->
        <div class="mb-8">
            <h2 class="mb-4 text-lg font-bold text-brand dark:text-foreground">Sedang Berlangsung</h2>
            <div class="space-y-4">
                <div
                    v-if="ongoingEvents.length === 0"
                    class="rounded-lg border-2 border-dashed border-line bg-surface p-8 text-center dark:border-line dark:bg-secondary"
                >
                    <Info class="mx-auto h-12 w-12 text-muted-foreground" />
                    <h3 class="mt-2 text-sm font-semibold text-brand dark:text-white">Tidak Ada Event</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Tidak ada event yang sedang berlangsung saat ini.</p>
                </div>

                <div v-else v-for="event in ongoingEvents" :key="event.id" class="overflow-hidden rounded-lg bg-surface shadow dark:bg-secondary">
                    <Link :href="route('activities.show', event.id)">
                        <img
                            loading="lazy"
                            decoding="async"
                            v-if="event.poster_image"
                            :src="`/storage/${event.poster_image}`"
                            :alt="event.name"
                            class="h-40 w-full object-cover"
                        />
                        <div v-else class="flex h-40 w-full items-center justify-center bg-canvas text-muted-foreground">
                            <Calendar class="size-8" aria-hidden="true" />
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                                {{ formatEventDate(event.start_date, event.end_date) }}
                            </p>
                            <h3 class="mt-1 font-semibold text-body dark:text-foreground">{{ event.name }}</h3>
                        </div>
                    </Link>
                    <div class="border-t border-line p-4 dark:border-line">
                        <Link
                            v-if="event.is_registered && event.attendance_mode === 'ticketing' && event.user_ticket_id"
                            :href="route('histories.my-tickets.show', event.user_ticket_id)"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-500"
                        >
                            <Ticket class="h-4 w-4" />
                            Lihat Tiket
                        </Link>
                        <Link
                            v-else
                            :href="route('scanner')"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-institutional-solid px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:brightness-110"
                        >
                            <QrCode class="h-4 w-4" />
                            Absen Sekarang
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Event Akan Datang -->
        <div>
            <h2 class="mb-4 text-lg font-bold text-brand dark:text-foreground">Akan Datang</h2>
            <div class="space-y-4">
                <div
                    v-if="upcomingEvents.length === 0"
                    class="rounded-lg border-2 border-dashed border-line bg-surface p-8 text-center dark:border-line dark:bg-secondary"
                >
                    <Calendar class="mx-auto h-12 w-12 text-muted-foreground" />
                    <h3 class="mt-2 text-sm font-semibold text-brand dark:text-white">Tidak Ada Event</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Nantikan kegiatan menarik lainnya!</p>
                </div>

                <div v-else v-for="event in upcomingEvents" :key="event.id" class="overflow-hidden rounded-lg bg-surface shadow dark:bg-secondary">
                    <Link :href="route('activities.show', event.id)">
                        <img
                            loading="lazy"
                            decoding="async"
                            v-if="event.poster_image"
                            :src="`/storage/${event.poster_image}`"
                            :alt="event.name"
                            class="h-40 w-full object-cover"
                        />
                        <div v-else class="flex h-40 w-full items-center justify-center bg-canvas text-muted-foreground">
                            <Calendar class="size-8" aria-hidden="true" />
                        </div>
                        <div class="p-4">
                            <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                                {{ formatEventDate(event.start_date, event.end_date) }}
                            </p>
                            <h3 class="mt-1 font-semibold text-body dark:text-foreground">{{ event.name }}</h3>
                        </div>
                    </Link>
                    <div class="border-t border-line p-4 dark:border-line">
                        <!-- Conditional Action Button Block -->
                        <div
                            v-if="event.is_registered"
                            class="flex items-center justify-center gap-2 rounded-lg bg-green-100 px-4 py-2.5 text-sm font-semibold text-green-800 dark:bg-green-900 dark:text-green-300"
                        >
                            <CheckCircle class="h-4 w-4" />
                            Sudah Terdaftar
                        </div>
                        <template v-else>
                            <Link
                                v-if="event.attendance_mode === 'ticketing'"
                                :href="route('activities.join', event.id)"
                                method="post"
                                as="button"
                                preserve-scroll
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-accent-green px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-green-hover"
                            >
                                <Ticket class="h-4 w-4" />
                                Daftar Sekarang
                            </Link>
                            <div
                                v-else
                                class="inline-flex w-full items-center justify-center rounded-lg bg-secondary px-4 py-2.5 text-sm font-semibold text-body dark:bg-secondary dark:text-foreground"
                            >
                                Upcoming
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </MobileLayout>
</template>
