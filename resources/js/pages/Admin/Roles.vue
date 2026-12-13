<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Edit, Plus, Search, Shield, Trash2, X } from 'lucide-vue-next';

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
interface Permission {
    name: string;
}

interface Role {
    id: number;
    name: string;
    permissions: Permission[];
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PageProps {
    roles: {
        data: Role[];
        links: PaginationLink[];
    };
    permissions: string[];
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
        router.get(route('admin.roles.index'), { search: value }, { preserveState: true, replace: true });
    }, 300);
});

//----------------------------------------------------------------
// FORM STATE
//----------------------------------------------------------------
const form = useForm({
    id: null as number | null,
    name: '',
    permissions: [] as string[],
});

//----------------------------------------------------------------
// MODAL STATE & LOGIC
//----------------------------------------------------------------
const isModalOpen = ref(false);
const isUpdating = ref(false);
const modalTitle = ref('');
const nameInput = ref<HTMLInputElement | null>(null);

const checkAll = computed({
    get: () => form.permissions.length === props.permissions.length,
    set: (val: boolean) => {
        form.permissions = val ? [...props.permissions] : [];
    },
});

const openCreateModal = () => {
    isUpdating.value = false;
    form.reset();
    form.clearErrors();
    modalTitle.value = 'Tambah Role Baru';
    isModalOpen.value = true;
    nextTick(() => nameInput.value?.focus());
};

const openEditModal = (role: Role) => {
    isUpdating.value = true;
    form.clearErrors();
    form.id = role.id;
    form.name = role.name;
    form.permissions = role.permissions.map((p) => p.name);
    modalTitle.value = 'Edit Hak Akses Role';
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
        form.put(route('admin.roles.update', form.id!), options);
    } else {
        form.post(route('admin.roles.store'), options);
    }
};

const handleDelete = (role: Role) => {
    confirmDelete(() => {
        router.delete(route('admin.roles.destroy', role.id), {
            preserveScroll: true,
        });
    });
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Manajemen Roles', href: route('admin.roles.index') },
];
</script>

<template>
    <Head title="Manajemen Roles - SINTESA PDM" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <!-- Header -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-brand dark:text-white">Daftar Hak Akses (Roles)</h2>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                            Kelola level peran sistem dan konfigurasi izin akses per pengguna.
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
                                placeholder="Cari nama role..."
                                class="h-10 w-full rounded-[10px] border border-line bg-canvas pr-3 pl-9 text-xs text-body shadow-2xs transition-colors focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground dark:focus:bg-surface"
                            />
                        </div>

                        <button
                            @click="openCreateModal"
                            type="button"
                            class="ui-transition ui-press inline-flex items-center justify-center gap-1.5 rounded-[10px] bg-accent-green px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-accent-green-hover hover:shadow-md"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Role</span>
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
                                <th scope="col" class="px-5 py-3.5">Nama Role</th>
                                <th scope="col" class="px-5 py-3.5">Permissions Terpasang</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line bg-surface dark:divide-line dark:bg-surface">
                            <tr v-if="roles.data.length === 0">
                                <td colspan="3" class="px-6 py-10 text-center text-muted-foreground">
                                    <Shield class="mx-auto h-8 w-8 text-muted-foreground dark:text-body" />
                                    <p class="mt-2 font-medium">Tidak ada data role ditemukan.</p>
                                </td>
                            </tr>
                            <tr v-for="role in roles.data" :key="role.id" class="transition-colors hover:bg-canvas/80 dark:hover:bg-secondary/50">
                                <td class="px-5 py-3.5 font-bold text-brand dark:text-white">
                                    {{ role.name }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="permission in role.permissions"
                                            :key="permission.name"
                                            class="rounded-lg border border-line/60 bg-tint px-2 py-0.5 text-[11px] font-medium text-institutional dark:border-institutional/30 dark:bg-tint dark:text-brand"
                                        >
                                            {{ permission.name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="space-x-2 px-5 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        @click="openEditModal(role)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-semibold text-body shadow-2xs hover:bg-canvas hover:text-institutional dark:border-line dark:bg-secondary dark:text-muted-foreground dark:hover:text-institutional"
                                    >
                                        <Edit class="h-3.5 w-3.5" />
                                        <span>Edit</span>
                                    </button>
                                    <button
                                        @click="handleDelete(role)"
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
                <div v-if="roles.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in roles.links" :key="key">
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

        <!-- Modal Form Roles -->
        <teleport to="body">
            <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div @click="closeModal" class="fixed inset-0 bg-surface/60 backdrop-blur-xs transition-opacity"></div>
                <div
                    class="ui-transition relative max-h-[90vh] w-full max-w-xl overflow-hidden rounded-[10px] border border-line bg-surface shadow-2xl dark:border-line dark:bg-surface"
                >
                    <form @submit.prevent="submit" class="flex max-h-[90vh] flex-col">
                        <div class="flex items-center justify-between border-b border-line p-6 dark:border-line">
                            <h3 class="text-lg font-bold text-brand dark:text-white">{{ modalTitle }}</h3>
                            <button
                                @click="closeModal"
                                type="button"
                                class="rounded-lg p-1.5 text-muted-foreground hover:bg-secondary hover:text-body dark:hover:bg-secondary"
                            >
                                <X class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="flex-1 space-y-5 overflow-y-auto p-6">
                            <div class="space-y-1.5">
                                <label for="name" class="block text-xs font-semibold text-body dark:text-muted-foreground">Nama Role</label>
                                <input
                                    id="name"
                                    ref="nameInput"
                                    v-model="form.name"
                                    type="text"
                                    placeholder="Contoh: Panitia Event"
                                    class="h-10.5 w-full rounded-[10px] border border-line bg-canvas px-3.5 text-sm text-body shadow-2xs focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground"
                                    required
                                />
                                <p v-if="form.errors.name" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.name }}</p>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-semibold text-body dark:text-muted-foreground">Izin Akses (Permissions)</label>
                                <div class="overflow-hidden rounded-[10px] border border-line/80 bg-canvas/50 dark:border-line dark:bg-surface/50">
                                    <div class="border-b border-line/80 bg-secondary/70 px-4 py-2.5 dark:border-line dark:bg-secondary/60">
                                        <label class="flex cursor-pointer items-center space-x-2 text-xs font-bold text-body dark:text-foreground">
                                            <input
                                                type="checkbox"
                                                v-model="checkAll"
                                                class="rounded border-line text-institutional focus:ring-institutional"
                                            />
                                            <span>Pilih Semua Izin</span>
                                        </label>
                                    </div>
                                    <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-2">
                                        <label
                                            v-for="permission in permissions"
                                            :key="permission"
                                            class="flex cursor-pointer items-center space-x-2 rounded-lg p-1.5 text-xs text-body hover:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary"
                                        >
                                            <input
                                                type="checkbox"
                                                :value="permission"
                                                v-model="form.permissions"
                                                class="rounded border-line text-institutional focus:ring-institutional"
                                            />
                                            <span>{{ permission }}</span>
                                        </label>
                                    </div>
                                </div>
                                <p v-if="form.errors.permissions" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.permissions }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t border-line bg-canvas/70 p-4 dark:border-line dark:bg-surface">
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
                                {{ isUpdating ? 'Perbarui Role' : 'Simpan Role' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </teleport>
    </AppLayout>
</template>
