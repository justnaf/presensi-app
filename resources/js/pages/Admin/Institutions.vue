<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import BaseBadge from '@/components/ui/base/BaseBadge.vue';
import BaseButton from '@/components/ui/base/BaseButton.vue';
import BaseTable from '@/components/ui/base/BaseTable.vue';
import type { TableColumn } from '@/components/ui/base/types';
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Edit, Plus, Search, Trash2, X } from 'lucide-vue-next';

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

/** Typed table schema for the institution list. */
const columns: TableColumn<Institution>[] = [
    { key: 'name', label: 'Nama Institusi', sortable: true },
    { key: 'type', label: 'Tipe / Kategori' },
    { key: 'id', label: 'Aksi', align: 'right', width: '11rem' },
];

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
const isSearching = ref(false);
let searchTimer: ReturnType<typeof setTimeout>;

watch(search, (value: string) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        isSearching.value = true;
        router.get(
            route('admin.institutions.index'),
            { search: value },
            {
                preserveState: true,
                replace: true,
                onFinish: () => {
                    isSearching.value = false;
                },
            },
        );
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
        <div class="flex flex-col gap-6">
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <!-- Header -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-brand dark:text-white">Daftar Institusi &amp; AUM</h2>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                            Kelola data Cabang, Ranting, Organisasi Otonom (Ortom), dan Amal Usaha Muhammadiyah (AUM).
                        </p>
                    </div>

                    <div class="flex w-full flex-col items-stretch gap-2.5 sm:w-auto sm:flex-row sm:items-center">
                        <div class="relative w-full sm:w-64">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <Search class="h-4 w-4" />
                            </div>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari nama institusi..."
                                class="h-10 w-full rounded-[10px] border border-line bg-canvas pr-3 pl-9 text-xs text-body shadow-2xs transition-colors focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground dark:focus:bg-surface"
                            />
                        </div>

                        <BaseButton type="button" @click="openCreateModal">
                            <template #icon><Plus class="h-4 w-4" /></template>
                            Tambah Institusi
                        </BaseButton>
                    </div>
                </div>

                <!-- Table -->
                <div class="mt-6">
                    <BaseTable
                        :columns="columns"
                        :rows="institutions.data"
                        :loading="isSearching"
                        :row-key="(row) => row.id"
                        empty-text="Tidak ada data institusi ditemukan."
                    >
                        <template #cell-name="{ row }">
                            <span class="font-semibold text-brand">{{ row.name }}</span>
                        </template>

                        <template #cell-type="{ row }">
                            <BaseBadge variant="neutral">{{ row.type || 'Umum' }}</BaseBadge>
                        </template>

                        <template #cell-id="{ row }">
                            <div class="flex items-center justify-end gap-2">
                                <BaseButton variant="outline" size="sm" @click="openEditModal(row)">
                                    <template #icon><Edit class="h-3.5 w-3.5" /></template>
                                    Ubah
                                </BaseButton>
                                <BaseButton variant="danger" size="sm" @click="handleDelete(row)">
                                    <template #icon><Trash2 class="h-3.5 w-3.5" /></template>
                                    Hapus
                                </BaseButton>
                            </div>
                        </template>
                    </BaseTable>
                </div>

                <!-- Pagination -->
                <div v-if="institutions.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in institutions.links" :key="key">
                        <div
                            v-if="link.url === null"
                            class="rounded-[10px] border border-line/60 px-3 py-1.5 text-xs text-muted-foreground dark:border-line dark:text-body"
                            v-html="link.label"
                        />
                        <Link
                            v-else
                            class="rounded-[10px] border px-3 py-1.5 text-xs font-medium transition-colors"
                            :class="[
                                link.active
                                    ? 'border-institutional bg-accent-green text-white shadow-xs'
                                    : 'border-line bg-surface text-body hover:bg-secondary dark:border-line dark:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary',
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
                <div @click="closeModal" class="fixed inset-0 bg-surface/60 backdrop-blur-xs transition-opacity"></div>
                <div
                    class="ui-transition relative w-full max-w-lg overflow-hidden rounded-[10px] border border-line bg-surface p-6 shadow-2xl dark:border-line dark:bg-surface"
                >
                    <div class="flex items-center justify-between border-b border-line pb-4 dark:border-line">
                        <h3 class="text-lg font-bold text-brand dark:text-white">{{ modalTitle }}</h3>
                        <button
                            @click="closeModal"
                            class="rounded-lg p-1.5 text-muted-foreground hover:bg-secondary hover:text-body dark:hover:bg-secondary"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <form @submit.prevent="submit" class="mt-5 space-y-4">
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold text-body dark:text-muted-foreground">Nama Institusi</label>
                            <input
                                id="name"
                                ref="nameInput"
                                v-model="form.name"
                                type="text"
                                placeholder="Contoh: PCM Magelang Tengah"
                                class="h-10.5 w-full rounded-[10px] border border-line bg-canvas px-3.5 text-sm text-body shadow-2xs focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground"
                                required
                            />
                            <p v-if="form.errors.name" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.name }}</p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="type" class="block text-xs font-semibold text-body dark:text-muted-foreground">Tipe / Kategori</label>
                            <input
                                id="type"
                                v-model="form.type"
                                type="text"
                                placeholder="Contoh: PCM, PRM, Ortom, AUM"
                                class="h-10.5 w-full rounded-[10px] border border-line bg-canvas px-3.5 text-sm text-body shadow-2xs focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground"
                            />
                            <p v-if="form.errors.type" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.type }}</p>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4">
                            <button
                                type="button"
                                @click="closeModal"
                                class="rounded-[10px] border border-line bg-surface px-4 py-2 text-xs font-semibold text-body shadow-2xs hover:bg-canvas dark:border-line dark:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-[10px] bg-accent-green px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-accent-green-hover disabled:opacity-50"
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
