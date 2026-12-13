<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue'; // Ditambahkan 'computed'

// Impor Layout, Composable & Tipe
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { FileSpreadsheet, Search, User, Users } from 'lucide-vue-next'; // Ditambahkan 'FileSpreadsheet'

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
interface EventInfo {
    id: number;
    name: string;
}
interface UserInfo {
    id: number;
    name: string;
    email: string;
    avatar: string | null;
}
interface AttendeeData {
    id: number;
    ticket_code: string;
    registered_at: string;
    user: UserInfo;
}
interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}
interface PageProps {
    events: EventInfo[];
    attendees: { data: AttendeeData[]; links: PaginationLink[] };
    filters: { search: string; event_id: string | null };
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();

//----------------------------------------------------------------
// STATE & WATCHERS
//----------------------------------------------------------------
const selectedEventId = ref(props.filters.event_id || '');
const search = ref(props.filters.search);

// --- START: Kode yang ditambahkan ---
// Membuat URL untuk tombol export secara dinamis.
// URL akan diperbarui setiap kali 'selectedEventId' berubah.
const exportUrl = computed(() => {
    // Jika tidak ada event yang dipilih, kembalikan URL yang tidak valid
    if (!selectedEventId.value) {
        return '#';
    }
    // Jika ada event yang dipilih, buat route yang benar
    return route('admin.data.attendees.export', { event_id: selectedEventId.value });
});
// --- END: Kode yang ditambahkan ---

// Fungsi untuk memuat ulang data saat filter berubah
const reload = () => {
    router.get(
        route('admin.data.attendees'),
        {
            event_id: selectedEventId.value,
            search: search.value,
        },
        {
            preserveState: true,
            replace: true,
        },
    );
};

watch(selectedEventId, () => {
    search.value = ''; // Reset search saat ganti event
    reload();
});

let searchTimer: ReturnType<typeof setTimeout>;
watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(reload, 300);
});

//----------------------------------------------------------------
// FUNGSI FORMAT
//----------------------------------------------------------------
const formatDateTime = (dateTimeStr: string): string => {
    return new Date(dateTimeStr).toLocaleString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

//----------------------------------------------------------------
// DATA LAIN
//----------------------------------------------------------------
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Manajemen Event', href: '#' },
    { title: 'Daftar Peserta', href: route('admin.data.attendees') },
];
</script>

<template>
    <Head title="Daftar Peserta Event" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 sm:p-6 md:p-8">
            <!-- Header Card -->
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400">
                            <Users class="h-3.5 w-3.5" />
                            Data Partisipan
                        </div>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                            Daftar Peserta Event
                        </h1>
                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Kelola data pendaftaran peserta, unduh tiket, dan pantau status registrasi.
                        </p>
                    </div>

                    <div v-if="selectedEventId">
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

                <!-- Filters -->
                <div class="mt-6 grid grid-cols-1 gap-4 border-t border-slate-100 pt-6 md:grid-cols-2 dark:border-slate-800/80">
                    <div>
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
                    <div>
                        <label for="search-attendee" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Cari Peserta
                        </label>
                        <div class="relative mt-2">
                            <Search class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-slate-400" />
                            <input
                                v-model="search"
                                id="search-attendee"
                                type="text"
                                placeholder="Cari nama atau email..."
                                :disabled="!selectedEventId"
                                class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pr-3.5 pl-10 text-sm text-slate-900 transition focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-800 dark:bg-slate-800 dark:text-white dark:focus:border-indigo-400"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State when no event selected -->
            <div
                v-if="!selectedEventId"
                class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-slate-300 bg-slate-50/50 p-12 text-center dark:border-slate-800 dark:bg-slate-900/40"
            >
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400">
                    <Users class="h-8 w-8" />
                </div>
                <h3 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">Pilih Event untuk Memulai</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Daftar peserta event akan ditampilkan setelah Anda memilih event di atas.
                </p>
            </div>

            <!-- Attendees Table Card -->
            <div v-else class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Partisipan Terdaftar</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Daftar seluruh pengguna yang telah memiliki tiket untuk event ini.
                        </p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        {{ attendees.data.length }} Peserta
                    </span>
                </div>

                <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs dark:border-slate-800">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50/90 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                            <tr>
                                <th scope="col" class="px-6 py-3.5">Peserta</th>
                                <th scope="col" class="px-6 py-3.5">Kode Tiket</th>
                                <th scope="col" class="px-6 py-3.5">Tanggal Registrasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800">
                            <tr v-if="attendees.data.length === 0">
                                <td colspan="3" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <Search class="h-8 w-8 text-slate-300 dark:text-slate-600" />
                                        <p class="font-medium text-slate-900 dark:text-white">Tidak ada peserta ditemukan</p>
                                        <p class="text-xs text-slate-500">Coba kata kunci pencarian lain atau pilih event berbeda.</p>
                                    </div>
                                </td>
                            </tr>
                            <tr
                                v-for="attendee in attendees.data"
                                :key="attendee.id"
                                class="transition hover:bg-slate-50/60 dark:hover:bg-slate-800/40"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img
                                            v-if="attendee.user.avatar"
                                            :src="`/storage/${attendee.user.avatar}`"
                                            class="h-9 w-9 rounded-full object-cover ring-1 ring-slate-200 dark:ring-slate-700"
                                        />
                                        <div
                                            v-else
                                            class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 font-semibold text-slate-600 ring-1 ring-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700"
                                        >
                                            <User class="h-4 w-4 text-slate-400" />
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-900 dark:text-white">{{ attendee.user.name }}</div>
                                            <div class="text-xs text-slate-400">{{ attendee.user.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-lg border border-indigo-200/60 bg-indigo-50 px-2.5 py-1 font-mono text-xs font-semibold text-indigo-700 dark:border-indigo-800/60 dark:bg-indigo-950/40 dark:text-indigo-300">
                                        {{ attendee.ticket_code }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-600 dark:text-slate-300">
                                    {{ formatDateTime(attendee.registered_at) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="attendees.links.length > 3" class="mt-6 flex flex-wrap items-center justify-center gap-1 sm:justify-start">
                    <template v-for="(link, key) in attendees.links" :key="key">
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
