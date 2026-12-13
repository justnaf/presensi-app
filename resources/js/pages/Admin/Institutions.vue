<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Building2, Edit, Plus, Search, Trash2, X } from 'lucide-vue-next';

//================================================================
// DEFINISI TIPE LOKAL UNTUK HALAMAN INI
//================================================================
interface Institution {
    id: number;
    name: string;
    type: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface InstitutionPageProps {
    institutions: {
        data: Institution[];
        links: PaginationLink[];
    };
    filters: {
        search: string;
    };
    flash?: {
        success?: string;
        error?: string;
    };
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<InstitutionPageProps>();
const page = usePage();
const { success, error, confirmDelete } = useSweetAlert();

//----------------------------------------------------------------
// WATCHERS
//----------------------------------------------------------------
watch(
    () => page.props as FlashProps,
    (flash) => {
        if (flash.flash?.success) success(flash.flash.success);
        if (flash.flash?.error) error(flash.flash.error);
    },
    { deep: true },
);

const search = ref(props.filters.search);
let searchTimer: ReturnType<typeof setTimeout>;

watch(search, (value: string) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(route('admin.institutions.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

//----------------------------------------------------------------
// FORM STATE (useForm dari Inertia)
//----------------------------------------------------------------
const form = useForm({
    id: null as number | null,
    name: '',
    type: '',
});

// State untuk mengontrol Modal
const isModalOpen = ref(false);
const isUpdating = ref(false);
const modalTitle = ref('');
const nameInput = ref<HTMLInputElement | null>(null);

const openCreateModal = () => {
    isUpdating.value = false;
    form.reset();
    modalTitle.value = 'Tambah Institusi Baru';
    isModalOpen.value = true;
    nextTick(() => nameInput.value?.focus());
};

const openEditModal = (institution: Institution) => {
    isUpdating.value = true;
    form.id = institution.id;
    form.name = institution.name;
    form.type = institution.type ?? '';
    modalTitle.value = 'Edit Data Institusi';
    isModalOpen.value = true;
    nextTick(() => nameInput.value?.focus());
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
};

const closeOnEscape = (e: KeyboardEvent) => {
    if (e.key === 'Escape' && isModalOpen.value) {
        closeModal();
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

//----------------------------------------------------------------
// Aksi CRUD
//----------------------------------------------------------------
const submit = () => {
    const options = {
        onSuccess: () => closeModal(),
        onError: () => nameInput.value?.focus(),
    };

    if (isUpdating.value) {
        form.put(route('admin.institutions.update', form.id!), options);
    } else {
        form.post(route('admin.institutions.store'), options);
    }
};

const handleDelete = (institution: Institution) => {
    confirmDelete(() => {
        router.delete(route('admin.institutions.destroy', institution.id), {
            preserveScroll: true,
        });
    });
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Institusi', href: route('admin.institutions.index') },
];
</script>

<template>
    <Head title="Manajemen Institusi - SINTESA PDM" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 sm:p-6 md:p-8">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <!-- Header -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Daftar Institusi &amp; AUM</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Kelola data Cabang, Ranting, Organisasi Otonom (Ortom), dan Amal Usaha Muhammadiyah (AUM).
                        </p>
                    </div>

                    <div class="flex w-full flex-col items-stretch gap-2.5 sm:w-auto sm:flex-row sm:items-center">
                        <div class="relative w-full sm:w-64">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <Search class="h-4 w-4" />
                            </div>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari nama institusi..."
                                class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs text-slate-800 shadow-2xs transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-900"
                            />
                        </div>

                        <button
                            @click="openCreateModal"
                            type="button"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition-all hover:from-indigo-500 hover:to-indigo-600 hover:shadow-md active:scale-95"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Institusi</span>
                        </button>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs dark:border-slate-800">
                    <table class="w-full text-left text-xs text-slate-600 dark:text-slate-400">
                        <thead class="bg-slate-50 text-[11px] font-bold tracking-wider text-slate-700 uppercase dark:bg-slate-800/80 dark:text-slate-300">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Nama Institusi</th>
                                <th scope="col" class="px-5 py-3.5">Tipe / Kategori</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white dark:divide-slate-800 dark:bg-slate-900">
                            <tr v-if="institutions.data.length === 0">
                                <td colspan="3" class="px-6 py-10 text-center text-slate-500">
                                    <Building2 class="mx-auto h-8 w-8 text-slate-300 dark:text-slate-600" />
                                    <p class="mt-2 font-medium">Tidak ada data institusi ditemukan.</p>
                                </td>
                            </tr>
                            <tr
                                v-for="institution in institutions.data"
                                :key="institution.id"
                                class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/50"
                            >
                                <td class="px-5 py-3.5 font-bold text-slate-900 dark:text-white">
                                    {{ institution.name }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        {{ institution.type || 'Umum' }}
                                    </span>
                                </td>
                                <td class="space-x-2 px-5 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        @click="openEditModal(institution)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 hover:text-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-indigo-400"
                                    >
                                        <Edit class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </button>
                                    <button
                                        @click="handleDelete(institution)"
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
                <div v-if="institutions.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in institutions.links" :key="key">
                        <div
                            v-if="link.url === null"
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

        <!-- Modal Dialog -->
        <teleport to="body">
            <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div @click="closeModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
                <div class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl transition-all dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ modalTitle }}</h3>
                        <button @click="closeModal" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800">
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <form @submit.prevent="submit" class="mt-5 space-y-4">
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama Institusi</label>
                            <input
                                id="name"
                                ref="nameInput"
                                v-model="form.name"
                                type="text"
                                placeholder="Contoh: PCM Magelang Tengah"
                                class="h-10.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-sm text-slate-800 shadow-2xs focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200"
                                required
                            />
                            <p v-if="form.errors.name" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.name }}</p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="type" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Tipe / Kategori</label>
                            <input
                                id="type"
                                v-model="form.type"
                                type="text"
                                placeholder="Contoh: PCM, PRM, Ortom, AUM"
                                class="h-10.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-sm text-slate-800 shadow-2xs focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200"
                            />
                            <p v-if="form.errors.type" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.type }}</p>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4">
                            <button
                                type="button"
                                @click="closeModal"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:from-indigo-500 hover:to-indigo-600 disabled:opacity-50"
                            >
                                {{ isUpdating ? 'Perbarui Data' : 'Simpan Institusi' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </teleport>
    </AppLayout>
</template>
