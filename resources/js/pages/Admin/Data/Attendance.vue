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
        <div class="flex flex-col gap-6 p-4 sm:p-6 md:p-8">
            <!-- Header Card -->
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400">
                            <Users class="h-3.5 w-3.5" />
                            Presensi Peserta
                        </div>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                            Riwayat Kehadiran Event
                        </h1>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Pantau riwayat check-in dan absensi peserta secara real-time berdasarkan event.
                        </p>
                    </div>

                    <div v-if="selectedEventId && attendance.data.length > 0">
                        <a
                            :href="exportUrl"
                            target="_blank"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:from-emerald-500 hover:to-teal-500 hover:shadow-md"
                        >
                            <FileSpreadsheet class="h-4 w-4" />
                            Export Excel
                        </a>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="mt-6 border-t border-slate-100 pt-6 dark:border-slate-800/80">
                    <div class="max-w-md">
                        <label for="event-select" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Pilih Event
                        </label>
                        <select
                            v-model="selectedEventId"
                            id="event-select"
                            class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-800 dark:text-white dark:focus:border-indigo-400"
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
                class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-slate-300 bg-slate-50/50 p-12 text-center dark:border-slate-800 dark:bg-slate-900/40"
            >
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400">
                    <Users class="h-8 w-8" />
                </div>
                <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">Pilih Event untuk Memulai</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Data riwayat kehadiran peserta akan dimuat setelah Anda memilih event di atas.
                </p>
            </div>

            <!-- Attendance Data Table -->
            <div v-else class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Kehadiran</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Menampilkan seluruh peserta yang telah melakukan presensi.
                        </p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        {{ attendance.data.length }} Data Terdata
                    </span>
                </div>

                <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs dark:border-slate-800">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50/90 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3.5">Nama Peserta</th>
                                <th scope="col" class="px-6 py-3.5">Asal Instansi</th>
                                <th scope="col" class="px-6 py-3.5">Waktu Kehadiran</th>
                                <th scope="col" class="px-6 py-3.5">Lokasi (Lat / Lng)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800">
                            <tr v-if="attendance.data.length === 0">
                                <td colspan="4" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <Users class="h-8 w-8 text-slate-300 dark:text-slate-600" />
                                        <p class="font-medium">Belum ada data kehadiran untuk event ini.</p>
                                    </div>
                                </td>
                            </tr>
                            <tr
                                v-for="record in attendance.data"
                                :key="record.id"
                                class="transition hover:bg-slate-50/60 dark:hover:bg-slate-800/40"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img
                                            v-if="record.user?.avatar"
                                            :src="`/storage/${record.user.avatar}`"
                                            class="h-9 w-9 rounded-full object-cover ring-1 ring-slate-200 dark:ring-slate-700"
                                        />
                                        <div
                                            v-else
                                            class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 font-semibold text-slate-600 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700"
                                        >
                                            <UserIcon class="h-4 w-4 text-slate-400" />
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-900 dark:text-white">{{ record.name }}</div>
                                            <div v-if="record.user?.email" class="text-xs text-slate-400">
                                                {{ record.user.email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300">
                                        {{ getInstitutionName(record) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-600 dark:text-slate-300">
                                    {{ formatDateTime(record.scanned_at) }}
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-500 dark:text-slate-400">
                                    <div v-if="record.latitude && record.longitude" class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-1 dark:bg-slate-800">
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
                            class="rounded-xl border border-slate-200/80 px-3.5 py-2 text-xs text-slate-400 dark:border-slate-800 dark:text-slate-600"
                            v-html="link.label"
                        />
                        <Link
                            v-else
                            class="rounded-xl border px-3.5 py-2 text-xs font-medium transition"
                            :class="
                                link.active
                                    ? 'border-indigo-600 bg-indigo-600 text-white shadow-xs'
                                    : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800'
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
