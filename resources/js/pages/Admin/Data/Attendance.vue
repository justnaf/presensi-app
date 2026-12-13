<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { FileSpreadsheet, User as UserIcon, Users } from 'lucide-vue-next'; // Ganti nama import agar tidak konflik
import { computed, ref, watch } from 'vue';

//================================================================
// TIPE LOKAL
//================================================================
interface EventInfo {
    id: number;
    name: string;
}
interface Institution {
    id: number;
    name: string;
}
interface UserInfo {
    id: number;
    name: string;
    email: string;
    avatar: string | null;
    institutions: Institution[]; // Tambahkan relasi institusi
}
interface AttendanceData {
    id: number;
    name: string;
    origin_institution: string | null;
    scanned_at: string;
    scanned_barcode_value: string | null;
    latitude: number | null;
    longitude: number | null;
    user: UserInfo | null;
}
interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}
interface PageProps {
    events: EventInfo[];
    attendance: { data: AttendanceData[]; links: PaginationLink[] };
    filters: { event_id: string | null };
}

//----------------------------------------------------------------
// SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();
const selectedEventId = ref(props.filters.event_id || '');

const exportUrl = computed(() => {
    if (!selectedEventId.value) return '#';
    return route('admin.data.attendances.export', { event_id: selectedEventId.value });
});

watch(selectedEventId, (newEventId) => {
    router.get(
        route('admin.data.attendances.index'),
        { event_id: newEventId },
        {
            preserveState: true,
            replace: true,
        },
    );
});

const formatDateTime = (dateTimeStr: string): string =>
    new Date(dateTimeStr).toLocaleString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });

const getInstitutionName = (record: AttendanceData): string => {
    return record.user?.institutions?.[0]?.name ?? record.origin_institution ?? '-';
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Manajemen Event', href: '#' },
    { title: 'Riwayat Kehadiran', href: route('admin.data.attendances.index') },
];
</script>

<template>
    <Head title="Riwayat Kehadiran" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <!-- Header Card -->
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-tint px-3 py-1 text-xs font-semibold text-institutional dark:bg-tint dark:text-institutional"
                        >
                            <Users class="h-3.5 w-3.5" />
                            Presensi Peserta
                        </div>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight text-brand dark:text-white">Riwayat Kehadiran Event</h1>
                        <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                            Pantau riwayat check-in dan absensi peserta secara real-time berdasarkan event.
                        </p>
                    </div>

                    <div v-if="selectedEventId && attendance.data.length > 0">
                        <a
                            :href="exportUrl"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-[10px] bg-gradient-to-r from-brand to-accent-green px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:from-institutional hover:to-accent-green hover:shadow-md"
                        >
                            <FileSpreadsheet class="h-4 w-4" />
                            Export Excel
                        </a>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="mt-6 border-t border-line pt-6 dark:border-line/80">
                    <div class="max-w-md">
                        <label
                            for="event-select"
                            class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                        >
                            Pilih Event
                        </label>
                        <select
                            v-model="selectedEventId"
                            id="event-select"
                            class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                        >
                            <option value="">-- Silakan Pilih Event --</option>
                            <option v-for="event in events" :key="event.id" :value="event.id">{{ event.name }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Empty State when no event is selected -->
            <div
                v-if="!selectedEventId"
                class="flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line bg-canvas/50 p-12 text-center dark:border-line dark:bg-surface/40"
            >
                <div
                    class="flex h-16 w-16 items-center justify-center rounded-[10px] bg-tint text-institutional dark:bg-tint dark:text-institutional"
                >
                    <Users class="h-8 w-8" />
                </div>
                <h3 class="mt-4 text-base font-semibold text-brand dark:text-white">Pilih Event untuk Memulai</h3>
                <p class="mt-1 text-sm text-muted-foreground dark:text-muted-foreground">
                    Data riwayat kehadiran peserta akan dimuat setelah Anda memilih event di atas.
                </p>
            </div>

            <!-- Attendance Data Table -->
            <div v-else class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-brand dark:text-white">Daftar Kehadiran</h2>
                        <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                            Menampilkan seluruh peserta yang telah melakukan presensi.
                        </p>
                    </div>
                    <span class="rounded-full bg-secondary px-3 py-1 text-xs font-semibold text-body dark:bg-secondary dark:text-muted-foreground">
                        {{ attendance.data.length }} Data Terdata
                    </span>
                </div>

                <div class="mt-6 overflow-x-auto rounded-[10px] border border-line/80 shadow-2xs dark:border-line">
                    <table class="w-full text-left text-sm text-body dark:text-muted-foreground">
                        <thead
                            class="bg-canvas/90 text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:bg-secondary/60 dark:text-muted-foreground"
                        >
                            <tr>
                                <th scope="col" class="px-6 py-3.5">Nama Peserta</th>
                                <th scope="col" class="px-6 py-3.5">Asal Instansi</th>
                                <th scope="col" class="px-6 py-3.5">Waktu Kehadiran</th>
                                <th scope="col" class="px-6 py-3.5">Lokasi (Lat / Lng)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/70 dark:divide-line">
                            <tr v-if="attendance.data.length === 0">
                                <td colspan="4" class="px-6 py-12 text-center text-muted-foreground dark:text-muted-foreground">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <Users class="h-8 w-8 text-muted-foreground dark:text-body" />
                                        <p class="font-medium">Belum ada data kehadiran untuk event ini.</p>
                                    </div>
                                </td>
                            </tr>
                            <tr v-for="record in attendance.data" :key="record.id" class="transition hover:bg-canvas/60 dark:hover:bg-secondary/40">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img
                                            loading="lazy"
                                            decoding="async"
                                            v-if="record.user?.avatar"
                                            :src="`/storage/${record.user.avatar}`"
                                            class="h-9 w-9 rounded-full object-cover ring-1 ring-line dark:ring-line"
                                        />
                                        <div
                                            v-else
                                            class="flex h-9 w-9 items-center justify-center rounded-full bg-secondary font-semibold text-body ring-1 ring-line dark:bg-secondary dark:text-muted-foreground dark:ring-line"
                                        >
                                            <UserIcon class="h-4 w-4 text-muted-foreground" />
                                        </div>
                                        <div>
                                            <div class="font-semibold text-brand dark:text-white">{{ record.name }}</div>
                                            <div v-if="record.user?.email" class="text-xs text-muted-foreground">
                                                {{ record.user.email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center rounded-lg bg-tint px-2.5 py-1 text-xs font-medium text-institutional dark:bg-tint dark:text-brand"
                                    >
                                        {{ getInstitutionName(record) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap text-body dark:text-muted-foreground">
                                    {{ formatDateTime(record.scanned_at) }}
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-muted-foreground dark:text-muted-foreground">
                                    <div
                                        v-if="record.latitude && record.longitude"
                                        class="inline-flex items-center gap-1 rounded-md bg-secondary px-2 py-1 dark:bg-secondary"
                                    >
                                        {{ record.latitude }}, {{ record.longitude }}
                                    </div>
                                    <span v-else>-</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="attendance.links.length > 3" class="mt-6 flex flex-wrap items-center justify-center gap-1 sm:justify-start">
                    <template v-for="(link, key) in attendance.links" :key="key">
                        <div
                            v-if="!link.url"
                            class="rounded-[10px] border border-line/80 px-3.5 py-2 text-xs text-muted-foreground dark:border-line dark:text-body"
                            v-html="link.label"
                        />
                        <Link
                            v-else
                            class="rounded-[10px] border px-3.5 py-2 text-xs font-medium transition"
                            :class="
                                link.active
                                    ? 'border-institutional bg-accent-green text-white shadow-xs'
                                    : 'border-line bg-surface text-body hover:bg-canvas dark:border-line dark:bg-surface dark:text-muted-foreground dark:hover:bg-secondary'
                            "
                            :href="link.url"
                        >
                            <span v-html="link.label" />
                        </Link>
                    </template>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
