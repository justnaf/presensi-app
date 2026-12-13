<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Edit, Plus, Search, Tag, Trash2, X } from 'lucide-vue-next';

//================================================================
// DEFINISI TIPE LOKAL UNTUK HALAMAN INI
//================================================================
interface EventCategory {
    id: number;
    name: string;
    description: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PageProps {
    categories: {
        data: EventCategory[];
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
        router.get(route('admin.event-categories.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

//----------------------------------------------------------------
// FORM STATE
//----------------------------------------------------------------
const form = useForm({
    id: null as number | null,
    name: '',
    description: '',
});

//----------------------------------------------------------------
// MODAL STATE & LOGIC
//----------------------------------------------------------------
const isModalOpen = ref(false);
const isUpdating = ref(false);
const modalTitle = ref('');
const nameInput = ref<HTMLInputElement | null>(null);

const openCreateModal = () => {
    isUpdating.value = false;
    form.reset();
    form.clearErrors();
    modalTitle.value = 'Tambah Kategori Baru';
    isModalOpen.value = true;
    nextTick(() => nameInput.value?.focus());
};

const openEditModal = (category: EventCategory) => {
    isUpdating.value = true;
    form.clearErrors();
    form.id = category.id;
    form.name = category.name;
    form.description = category.description || '';
    modalTitle.value = 'Edit Kategori Event';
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
// CRUD ACTIONS
//----------------------------------------------------------------
const submit = () => {
    const options = {
        onSuccess: () => closeModal(),
        onError: () => nameInput.value?.focus(),
    };

    if (isUpdating.value) {
        form.put(route('admin.event-categories.update', form.id!), options);
    } else {
        form.post(route('admin.event-categories.store'), options);
    }
};

const handleDelete = (category: EventCategory) => {
    confirmDelete(() => {
        router.delete(route('admin.event-categories.destroy', category.id), {
            preserveScroll: true,
        });
    });
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Kategori Event', href: route('admin.event-categories.index') },
];
</script>

<template>
    <Head title="Kategori Kegiatan - SINTESA PDM" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <!-- Header -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-brand dark:text-white">Kategori Kegiatan</h2>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                            Kelola klasifikasi kegiatan (Kajian, Musyawarah, Pelatihan, dsb).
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
                                placeholder="Cari kategori..."
                                class="h-10 w-full rounded-[10px] border border-line bg-canvas pr-3 pl-9 text-xs text-body shadow-2xs transition-colors focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground dark:focus:bg-surface"
                            />
                        </div>

                        <button
                            @click="openCreateModal"
                            type="button"
                            class="ui-transition ui-press inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent-green px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-accent-green-hover hover:shadow-md"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Kategori</span>
                        </button>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="mt-6 overflow-x-auto rounded-[10px] border border-line/80 shadow-2xs dark:border-line">
                    <table class="w-full text-left text-xs text-body dark:text-muted-foreground">
                        <thead
                            class="bg-canvas text-[11px] font-bold tracking-wider text-body uppercase dark:bg-secondary/80 dark:text-muted-foreground"
                        >
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Nama Kategori</th>
                                <th scope="col" class="px-5 py-3.5">Deskripsi</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line bg-surface dark:divide-line dark:bg-surface">
                            <tr v-if="categories.data.length === 0">
                                <td colspan="3" class="px-6 py-10 text-center text-muted-foreground">
                                    <Tag class="mx-auto h-8 w-8 text-muted-foreground dark:text-body" />
                                    <p class="mt-2 font-medium">Tidak ada kategori ditemukan.</p>
                                </td>
                            </tr>
                            <tr
                                v-for="category in categories.data"
                                :key="category.id"
                                class="transition-colors hover:bg-canvas/80 dark:hover:bg-secondary/50"
                            >
                                <td class="px-5 py-3.5 font-bold text-brand dark:text-white">
                                    {{ category.name }}
                                </td>
                                <td class="px-5 py-3.5 text-body dark:text-muted-foreground">
                                    {{ category.description || '-' }}
                                </td>
                                <td class="space-x-2 px-5 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        @click="openEditModal(category)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-body shadow-2xs hover:bg-canvas hover:text-institutional dark:border-line dark:bg-secondary dark:text-muted-foreground dark:hover:text-institutional"
                                    >
                                        <Edit class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </button>
                                    <button
                                        @click="handleDelete(category)"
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
                <div v-if="categories.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in categories.links" :key="key">
                        <div
                            v-if="!link.url"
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

        <!-- Modal Form Kategori -->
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
                            <label for="name" class="block text-xs font-semibold text-body dark:text-muted-foreground">Nama Kategori</label>
                            <input
                                id="name"
                                ref="nameInput"
                                v-model="form.name"
                                type="text"
                                placeholder="Contoh: Pengajian Akbar"
                                class="h-10.5 w-full rounded-[10px] border border-line bg-canvas px-3.5 text-sm text-body shadow-2xs focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground"
                                required
                            />
                            <p v-if="form.errors.name" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.name }}</p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="description" class="block text-xs font-semibold text-body dark:text-muted-foreground"
                                >Deskripsi (Opsional)</label
                            >
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                placeholder="Jelaskan jenis kegiatan dalam kategori ini..."
                                class="w-full rounded-[10px] border border-line bg-canvas p-3 text-sm text-body shadow-2xs focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground"
                            ></textarea>
                            <p v-if="form.errors.description" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.description }}</p>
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
                                {{ isUpdating ? 'Perbarui Kategori' : 'Simpan Kategori' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </teleport>
    </AppLayout>
</template>
