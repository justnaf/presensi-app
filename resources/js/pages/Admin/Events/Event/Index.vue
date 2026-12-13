<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Calendar, Edit, Image, Plus, Search, Trash2 } from 'lucide-vue-next';

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
type EventStatus = 'draft' | 'registration' | 'ongoing' | 'completed';

interface EventCategory {
    id: number;
    name: string;
}

interface Event {
    id: number;
    name: string;
    poster_image: string | null;
    start_date: string;
    end_date: string;
    type: string;
    status: EventStatus;
    category: EventCategory | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PageProps {
    events: {
        data: Event[];
        links: PaginationLink[];
    };
    filters: {
        search: string;
    };
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();
const { success, error, confirmDelete } = useSweetAlert();
const page = usePage();

//----------------------------------------------------------------
// WATCHERS
//----------------------------------------------------------------
setTimeout(() => {
    watch(
        () => page.props as FlashProps,
        (flash) => {
            if (flash.flash?.success) success(flash.flash.success);
            if (flash.flash?.error) error(flash.flash.error);
        },
        { deep: true },
    );
}, 0);

const search = ref(props.filters.search);
let searchTimer: ReturnType<typeof setTimeout>;

watch(search, (value: string) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(route('admin.events.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

//----------------------------------------------------------------
// ACTIONS
//----------------------------------------------------------------
const statusCycle: EventStatus[] = ['draft', 'registration', 'ongoing', 'completed'];

const cycleStatus = (event: Event) => {
    const currentIndex = statusCycle.indexOf(event.status);
    const nextIndex = (currentIndex + 1) % statusCycle.length;
    const newStatus = statusCycle[nextIndex];

    router.patch(
        route('admin.events.update.status', event.id),
        { status: newStatus },
        {
            preserveScroll: true,
        },
    );
};

const handleDelete = (event: Event) => {
    confirmDelete(() => {
        router.delete(route('admin.events.destroy', event.id), {
            preserveScroll: true,
        });
    });
};

//----------------------------------------------------------------
// FUNGSI FORMAT & DATA LAIN
//----------------------------------------------------------------
const statusBadgeClass = (status: EventStatus) => {
    return {
        draft: 'bg-slate-100 text-slate-700 border-slate-300/50 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        registration: 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800/60',
        ongoing: 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800/60',
        completed: 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-800/60',
    }[status];
};

const formatEventDate = (startDateStr: string, endDateStr: string): string => {
    const options: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'short', year: 'numeric' };
    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);
    if (startDate.getTime() === endDate.getTime()) return startDate.toLocaleDateString('id-ID', options);
    return `${startDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })} - ${endDate.toLocaleDateString('id-ID', options)}`;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Manajemen Event', href: route('admin.events.index') },
];
</script>

<template>
    <Head title="Manajemen Event - SINTESA PDM" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 sm:p-6 md:p-8">
            <!-- Header Card with Search and Add Button -->
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Daftar Kegiatan PDM</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Kelola jadwal, status pendaftaran, rundown, dan scanner tiket kegiatan.
                        </p>
                    </div>

                    <div class="flex w-full flex-col items-stretch gap-2.5 sm:w-auto sm:flex-row sm:items-center">
                        <!-- Search Box -->
                        <div class="relative w-full sm:w-64">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <Search class="h-4 w-4" />
                            </div>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari nama kegiatan..."
                                class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs text-slate-800 shadow-2xs transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-900"
                            />
                        </div>

                        <!-- Add Button -->
                        <Link
                            :href="route('admin.events.create')"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:from-indigo-500 hover:to-indigo-600 hover:shadow-md active:scale-95"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Event</span>
                        </Link>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs dark:border-slate-800">
                    <table class="w-full text-left text-xs text-slate-600 dark:text-slate-400">
                        <thead class="bg-slate-50 text-[11px] font-bold tracking-wider text-slate-700 uppercase dark:bg-slate-800/80 dark:text-slate-300">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Nama Kegiatan</th>
                                <th scope="col" class="px-5 py-3.5">Status (Klik ubah)</th>
                                <th scope="col" class="px-5 py-3.5">Jadwal Tanggal</th>
                                <th scope="col" class="px-5 py-3.5">Tipe Presensi</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white dark:divide-slate-800 dark:bg-slate-900">
                            <tr v-if="events.data.length === 0">
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    <Calendar class="mx-auto h-8 w-8 text-slate-300 dark:text-slate-600" />
                                    <p class="mt-2 font-medium">Tidak ada data kegiatan ditemukan.</p>
                                </td>
                            </tr>
                            <tr
                                v-for="event in events.data"
                                :key="event.id"
                                class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/50"
                            >
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img
                                            v-if="event.poster_image"
                                            :src="`/storage/${event.poster_image}`"
                                            class="h-10 w-10 rounded-xl object-cover shadow-2xs"
                                            alt="Poster"
                                        />
                                        <div
                                            v-else
                                            class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800"
                                        >
                                            <Image class="h-5 w-5 text-slate-400" />
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 dark:text-white">{{ event.name }}</div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400">
                                                {{ event.category?.name || 'Umum / Tanpa Kategori' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <!-- Interactive Cycling Status Badge -->
                                    <button
                                        @click="cycleStatus(event)"
                                        type="button"
                                        title="Klik untuk mengubah status"
                                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-semibold capitalize transition-transform hover:scale-105 active:scale-95"
                                        :class="statusBadgeClass(event.status)"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        <span>{{ event.status }}</span>
                                    </button>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-slate-700 dark:text-slate-300">
                                    {{ formatEventDate(event.start_date, event.end_date) }}
                                </td>
                                <td class="px-5 py-3.5 capitalize text-slate-700 dark:text-slate-300">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-medium dark:bg-slate-800">
                                        {{ event.type }}
                                    </span>
                                </td>
                                <td class="space-x-2 px-5 py-3.5 text-right whitespace-nowrap">
                                    <Link
                                        :href="route('admin.events.edit', event.id)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 hover:text-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-indigo-400"
                                    >
                                        <Edit class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </Link>
                                    <button
                                        @click="handleDelete(event)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50/50 px-2.5 py-1 text-xs font-semibold text-red-600 shadow-2xs hover:bg-red-100 dark:border-red-900/50 dark:bg-red-950/50 dark:text-red-400"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                        <span>Hapus</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="events.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in events.links" :key="key">
                        <div
                            v-if="!link.url"
                            class="rounded-xl border border-slate-200/60 px-3 py-1.5 text-xs text-slate-400 dark:border-slate-800 dark:text-slate-600"
                            v-html="link.label"
                        />
                        <Link
                            v-else
                            class="rounded-xl border px-3 py-1.5 text-xs font-medium transition-colors"
                            :class="[
                                link.active
                                    ? 'border-indigo-600 bg-indigo-600 text-white shadow-xs'
                                    : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700',
                            ]"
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
