<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import BaseBadge from '@/components/ui/base/BaseBadge.vue';
import BaseButton from '@/components/ui/base/BaseButton.vue';
import BaseTable from '@/components/ui/base/BaseTable.vue';
import type { TableColumn } from '@/components/ui/base/types';
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Eye, Search, Shield, Trash2, User as UserIcon, X } from 'lucide-vue-next';

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
interface Role {
    name: string;
}

interface Institution {
    name: string;
}

interface User {
    id: number;
    name: string;
    username: string;
    email: string;
    avatar: string | null;
    roles: Role[];
    institutions: Institution[];
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PageProps {
    users: {
        data: User[];
        links: PaginationLink[];
    };
    roles: string[];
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

/** Typed table schema for the user list. */
const columns: TableColumn<User>[] = [
    { key: 'name', label: 'Pengguna' },
    { key: 'institutions', label: 'Institusi Terdaftar' },
    { key: 'roles', label: 'Peran' },
    { key: 'id', label: 'Aksi', align: 'right', width: '18rem' },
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
            route('admin.users.index'),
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
// FORM UNTUK EDIT ROLE
//----------------------------------------------------------------
const form = useForm({
    roles: [] as string[],
});

//----------------------------------------------------------------
// MODAL STATE & LOGIC
//----------------------------------------------------------------
const isModalOpen = ref(false);
const isEditModalOpen = ref(false);
const selectedUser = ref<User | null>(null);

const openShowModal = (user: User) => {
    selectedUser.value = user;
    isModalOpen.value = true;
};

const openEditModal = (user: User) => {
    selectedUser.value = user;
    form.clearErrors();
    form.roles = user.roles.map((role) => role.name);
    isEditModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    isEditModalOpen.value = false;
    selectedUser.value = null;
    form.reset();
};

const closeOnEscape = (e: KeyboardEvent) => {
    if (e.key === 'Escape' && (isModalOpen.value || isEditModalOpen.value)) {
        closeModal();
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

//----------------------------------------------------------------
// CRUD ACTIONS
//----------------------------------------------------------------
const submitEdit = () => {
    if (!selectedUser.value) return;

    form.put(route('admin.users.update', selectedUser.value.id), {
        onSuccess: () => closeModal(),
        preserveScroll: true,
    });
};

const handleDelete = (user: User) => {
    confirmDelete(() => {
        router.delete(route('admin.users.destroy', user.id), {
            preserveScroll: true,
        });
    });
};

const checkAll = computed({
    get: () => form.roles.length === props.roles.length,
    set: (value: boolean) => {
        form.roles = value ? props.roles.slice() : [];
    },
});

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Manajemen Pengguna', href: route('admin.users.index') },
];
</script>

<template>
    <Head title="Manajemen Pengguna - SINTESA PDM" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <!-- Header -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-brand dark:text-white">Daftar Pengguna Sistem</h2>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                            Kelola profil warga persyarikatan, penugasan institusi, dan hak akses otorisasi.
                        </p>
                    </div>

                    <div class="w-full sm:w-72">
                        <div class="relative w-full">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                                <Search class="h-4 w-4" />
                            </div>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari nama, email, username..."
                                class="h-10 w-full rounded-[10px] border border-line bg-canvas pr-3 pl-9 text-xs text-body shadow-2xs transition-colors focus:border-institutional focus:bg-surface focus:outline-none dark:border-line dark:bg-secondary dark:text-foreground dark:focus:bg-surface"
                            />
                        </div>
                    </div>
                </div>

                <!-- Tabel Pengguna -->
                <div class="mt-6">
                    <BaseTable
                        :columns="columns"
                        :rows="users.data"
                        :loading="isSearching"
                        :row-key="(row) => row.id"
                        empty-text="Tidak ada pengguna ditemukan."
                    >
                        <template #cell-name="{ row }">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="row.avatar"
                                    loading="lazy"
                                    decoding="async"
                                    :src="`/storage/${row.avatar}`"
                                    class="size-10 shrink-0 rounded-full object-cover ring-1 ring-line"
                                    alt=""
                                    width="40"
                                    height="40"
                                />
                                <div v-else class="flex size-10 shrink-0 items-center justify-center rounded-full bg-tint text-institutional">
                                    <UserIcon class="size-5" aria-hidden="true" />
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate font-semibold text-brand">{{ row.name }}</div>
                                    <div class="truncate text-[11px] text-muted-foreground">
                                        {{ row.email }} &bull;
                                        <span class="text-institutional">&#64;{{ row.username }}</span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template #cell-institutions="{ row }">
                            <div class="flex flex-wrap gap-1">
                                <BaseBadge v-for="institution in row.institutions" :key="institution.name" variant="neutral">
                                    {{ institution.name }}
                                </BaseBadge>
                                <span v-if="row.institutions.length === 0" class="text-muted-foreground">—</span>
                            </div>
                        </template>

                        <template #cell-roles="{ row }">
                            <div class="flex flex-wrap gap-1">
                                <BaseBadge v-for="role in row.roles" :key="role.name" variant="primary">
                                    {{ role.name }}
                                </BaseBadge>
                                <span v-if="row.roles.length === 0" class="text-muted-foreground">Umum</span>
                            </div>
                        </template>

                        <template #cell-id="{ row }">
                            <div class="flex items-center justify-end gap-1.5">
                                <BaseButton variant="outline" size="sm" @click="openShowModal(row)">
                                    <template #icon><Eye class="size-3.5" /></template>
                                    Lihat
                                </BaseButton>
                                <BaseButton variant="ghost" size="sm" @click="openEditModal(row)">
                                    <template #icon><Shield class="size-3.5" /></template>
                                    Peran
                                </BaseButton>
                                <BaseButton variant="danger" size="sm" @click="handleDelete(row)">
                                    <template #icon><Trash2 class="size-3.5" /></template>
                                    Hapus
                                </BaseButton>
                            </div>
                        </template>
                    </BaseTable>
                </div>

                <!-- Pagination -->
                <div v-if="users.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in users.links" :key="key">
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

        <!-- Modal Lihat Profil Pengguna -->
        <teleport to="body">
            <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div @click="closeModal" class="fixed inset-0 bg-surface/60 backdrop-blur-xs transition-opacity"></div>
                <div
                    class="ui-transition relative w-full max-w-md overflow-hidden rounded-[10px] border border-line bg-surface p-6 shadow-2xl dark:border-line dark:bg-surface"
                >
                    <div class="flex items-center justify-between border-b border-line pb-4 dark:border-line">
                        <h3 class="text-base font-bold text-brand dark:text-white">Detail Profil Pengguna</h3>
                        <button
                            @click="closeModal"
                            class="rounded-lg p-1.5 text-muted-foreground hover:bg-secondary hover:text-body dark:hover:bg-secondary"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="mt-6 flex flex-col items-center text-center">
                        <img
                            loading="lazy"
                            decoding="async"
                            v-if="selectedUser?.avatar"
                            :src="`/storage/${selectedUser.avatar}`"
                            class="h-24 w-24 rounded-full object-cover shadow-md ring-4 ring-institutional/20"
                        />
                        <div
                            v-else
                            class="flex h-24 w-24 items-center justify-center rounded-full bg-tint text-institutional shadow-sm dark:bg-secondary dark:text-muted-foreground"
                        >
                            <UserIcon class="h-10 w-10" />
                        </div>
                        <h4 class="mt-4 text-lg font-bold text-brand dark:text-white">{{ selectedUser?.name }}</h4>
                        <p class="text-xs font-semibold text-institutional dark:text-institutional">@{{ selectedUser?.username }}</p>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">{{ selectedUser?.email }}</p>

                        <!-- Role & Institusi info -->
                        <div class="mt-6 w-full space-y-3 rounded-[10px] bg-canvas p-4 text-left dark:bg-secondary/60">
                            <div>
                                <span class="block text-[11px] font-semibold text-muted-foreground dark:text-muted-foreground">Institusi</span>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    <span
                                        v-for="inst in selectedUser?.institutions"
                                        :key="inst.name"
                                        class="rounded-md bg-surface px-2 py-0.5 text-xs font-medium text-body shadow-2xs dark:bg-secondary dark:text-foreground"
                                    >
                                        {{ inst.name }}
                                    </span>
                                    <span v-if="selectedUser?.institutions.length === 0" class="text-xs text-muted-foreground">Tidak ada</span>
                                </div>
                            </div>
                            <div>
                                <span class="block text-[11px] font-semibold text-muted-foreground dark:text-muted-foreground"
                                    >Hak Akses (Roles)</span
                                >
                                <div class="mt-1 flex flex-wrap gap-1">
                                    <span
                                        v-for="role in selectedUser?.roles"
                                        :key="role.name"
                                        class="rounded-md bg-tint px-2 py-0.5 text-xs font-semibold text-institutional dark:bg-tint dark:text-brand"
                                    >
                                        {{ role.name }}
                                    </span>
                                    <span v-if="selectedUser?.roles.length === 0" class="text-xs text-muted-foreground">Umum</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button
                            type="button"
                            @click="closeModal"
                            class="w-full rounded-[10px] bg-secondary py-2.5 text-xs font-semibold text-body transition-colors hover:bg-line dark:bg-secondary dark:text-foreground dark:hover:bg-secondary"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </teleport>

        <!-- Modal Edit Role Pengguna -->
        <teleport to="body">
            <div v-if="isEditModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div @click="closeModal" class="fixed inset-0 bg-surface/60 backdrop-blur-xs transition-opacity"></div>
                <div
                    class="ui-transition relative w-full max-w-lg overflow-hidden rounded-[10px] border border-line bg-surface shadow-2xl dark:border-line dark:bg-surface"
                >
                    <form @submit.prevent="submitEdit" class="flex flex-col">
                        <div class="flex items-center justify-between border-b border-line p-6 dark:border-line">
                            <div>
                                <h3 class="text-lg font-bold text-brand dark:text-white">Edit Role Pengguna</h3>
                                <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                                    {{ selectedUser?.name }} (@{{ selectedUser?.username }})
                                </p>
                            </div>
                            <button
                                @click="closeModal"
                                type="button"
                                class="rounded-lg p-1.5 text-muted-foreground hover:bg-secondary hover:text-body dark:hover:bg-secondary"
                            >
                                <X class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="space-y-4 p-6">
                            <div class="overflow-hidden rounded-[10px] border border-line/80 bg-canvas/50 dark:border-line dark:bg-surface/50">
                                <div class="border-b border-line/80 bg-secondary/70 px-4 py-2.5 dark:border-line dark:bg-secondary/60">
                                    <label class="flex cursor-pointer items-center space-x-2 text-xs font-bold text-body dark:text-foreground">
                                        <input
                                            type="checkbox"
                                            v-model="checkAll"
                                            class="rounded border-line text-institutional focus:ring-institutional"
                                        />
                                        <span>Pilih Semua Role</span>
                                    </label>
                                </div>
                                <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-2">
                                    <label
                                        v-for="role in props.roles"
                                        :key="role"
                                        class="flex cursor-pointer items-center space-x-2 rounded-lg p-1.5 text-xs text-body hover:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary"
                                    >
                                        <input
                                            type="checkbox"
                                            :value="role"
                                            v-model="form.roles"
                                            class="rounded border-line text-institutional focus:ring-institutional"
                                        />
                                        <span>{{ role }}</span>
                                    </label>
                                </div>
                            </div>
                            <p v-if="form.errors.roles" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.roles }}</p>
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
                                Perbarui Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </teleport>
    </AppLayout>
</template>
