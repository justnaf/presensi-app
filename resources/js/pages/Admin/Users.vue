<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

// Impor Layout, Composable & Tipe
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';
import { Building2, Edit, Eye, Search, Shield, Trash2, User as UserIcon, Users, X } from 'lucide-vue-next';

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
        router.get(route('admin.users.index'), { search: value }, { preserveState: true, replace: true });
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
        <div class="flex flex-col gap-6 p-4 sm:p-6 md:p-8">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <!-- Header -->
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Daftar Pengguna Sistem</h2>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Kelola profil warga persyarikatan, penugasan institusi, dan hak akses otorisasi.
                        </p>
                    </div>

                    <div class="w-full sm:w-72">
                        <div class="relative w-full">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <Search class="h-4 w-4" />
                            </div>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Cari nama, email, username..."
                                class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs text-slate-800 shadow-2xs transition-colors focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200 dark:focus:bg-slate-900"
                            />
                        </div>
                    </div>
                </div>

                <!-- Tabel Pengguna -->
                <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs dark:border-slate-800">
                    <table class="w-full text-left text-xs text-slate-600 dark:text-slate-400">
                        <thead class="bg-slate-50 text-[11px] font-bold tracking-wider text-slate-700 uppercase dark:bg-slate-800/80 dark:text-slate-300">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Pengguna</th>
                                <th scope="col" class="px-5 py-3.5">Institusi Terdaftar</th>
                                <th scope="col" class="px-5 py-3.5">Peran (Roles)</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white dark:divide-slate-800 dark:bg-slate-900">
                            <tr v-if="users.data.length === 0">
                                <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                    <Users class="mx-auto h-8 w-8 text-slate-300 dark:text-slate-600" />
                                    <p class="mt-2 font-medium">Tidak ada pengguna ditemukan.</p>
                                </td>
                            </tr>
                            <tr
                                v-for="user in users.data"
                                :key="user.id"
                                class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/50"
                            >
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img
                                            v-if="user.avatar"
                                            :src="`/storage/${user.avatar}`"
                                            class="h-10 w-10 rounded-full object-cover shadow-2xs ring-1 ring-slate-200 dark:ring-slate-700"
                                            alt="Avatar"
                                        />
                                        <div
                                            v-else
                                            class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-indigo-50 text-indigo-600 dark:bg-slate-800 dark:text-slate-300"
                                        >
                                            <UserIcon class="h-5 w-5" />
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 dark:text-white">{{ user.name }}</div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400">
                                                <span>{{ user.email }}</span> &bull; <span class="text-indigo-600 dark:text-indigo-400">@{{ user.username }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="institution in user.institutions"
                                            :key="institution.name"
                                            class="rounded-lg bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300"
                                        >
                                            {{ institution.name }}
                                        </span>
                                        <span v-if="user.institutions.length === 0" class="text-slate-400">-</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="role in user.roles"
                                            :key="role.name"
                                            class="rounded-lg border border-indigo-200/60 bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-700 dark:border-indigo-800/60 dark:bg-indigo-950/60 dark:text-indigo-300"
                                        >
                                            {{ role.name }}
                                        </span>
                                        <span v-if="user.roles.length === 0" class="text-slate-400">Umum</span>
                                    </div>
                                </td>
                                <td class="space-x-1.5 px-5 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        @click="openShowModal(user)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 hover:text-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-indigo-400"
                                    >
                                        <Eye class="h-3.5 w-3.5" />
                                        <span>Lihat</span>
                                    </button>
                                    <button
                                        @click="openEditModal(user)"
                                        class="inline-flex items-center gap-1 rounded-lg border border-indigo-200 bg-indigo-50/50 px-2.5 py-1 text-xs font-semibold text-indigo-700 shadow-2xs hover:bg-indigo-100 dark:border-indigo-800/60 dark:bg-indigo-950/50 dark:text-indigo-300"
                                    >
                                        <Shield class="h-3.5 w-3.5" />
                                        <span>Edit Role</span>
                                    </button>
                                    <button
                                        @click="handleDelete(user)"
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
                <div v-if="users.links.length > 3" class="mt-6 flex flex-wrap items-center justify-end gap-1.5">
                    <template v-for="(link, key) in users.links" :key="key">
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

        <!-- Modal Lihat Profil Pengguna -->
        <teleport to="body">
            <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div @click="closeModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
                <div class="relative w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl transition-all dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Detail Profil Pengguna</h3>
                        <button @click="closeModal" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800">
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="mt-6 flex flex-col items-center text-center">
                        <img
                            v-if="selectedUser?.avatar"
                            :src="`/storage/${selectedUser.avatar}`"
                            class="h-24 w-24 rounded-full object-cover ring-4 ring-indigo-500/20 shadow-md"
                        />
                        <div
                            v-else
                            class="flex h-24 w-24 items-center justify-center rounded-full bg-indigo-50 text-indigo-600 shadow-sm dark:bg-slate-800 dark:text-slate-300"
                        >
                            <UserIcon class="h-10 w-10" />
                        </div>
                        <h4 class="mt-4 text-lg font-bold text-slate-900 dark:text-white">{{ selectedUser?.name }}</h4>
                        <p class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">@{{ selectedUser?.username }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ selectedUser?.email }}</p>

                        <!-- Role & Institusi info -->
                        <div class="mt-6 w-full space-y-3 rounded-2xl bg-slate-50 p-4 text-left dark:bg-slate-800/60">
                            <div>
                                <span class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400">Institusi</span>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    <span
                                        v-for="inst in selectedUser?.institutions"
                                        :key="inst.name"
                                        class="rounded-md bg-white px-2 py-0.5 text-xs font-medium text-slate-700 shadow-2xs dark:bg-slate-700 dark:text-slate-200"
                                    >
                                        {{ inst.name }}
                                    </span>
                                    <span v-if="selectedUser?.institutions.length === 0" class="text-xs text-slate-400">Tidak ada</span>
                                </div>
                            </div>
                            <div>
                                <span class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400">Hak Akses (Roles)</span>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    <span
                                        v-for="role in selectedUser?.roles"
                                        :key="role.name"
                                        class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300"
                                    >
                                        {{ role.name }}
                                    </span>
                                    <span v-if="selectedUser?.roles.length === 0" class="text-xs text-slate-400">Umum</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button
                            type="button"
                            @click="closeModal"
                            class="w-full rounded-xl bg-slate-100 py-2.5 text-xs font-semibold text-slate-800 transition-colors hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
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
                <div @click="closeModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>
                <div class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl transition-all dark:border-slate-800 dark:bg-slate-900">
                    <form @submit.prevent="submitEdit" class="flex flex-col">
                        <div class="flex items-center justify-between border-b border-slate-100 p-6 dark:border-slate-800">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Role Pengguna</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ selectedUser?.name }} (@{{ selectedUser?.username }})</p>
                            </div>
                            <button @click="closeModal" type="button" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800">
                                <X class="h-5 w-5" />
                            </button>
                        </div>

                        <div class="space-y-4 p-6">
                            <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-900/50">
                                <div class="border-b border-slate-200/80 bg-slate-100/70 px-4 py-2.5 dark:border-slate-800 dark:bg-slate-800/60">
                                    <label class="flex cursor-pointer items-center space-x-2 text-xs font-bold text-slate-700 dark:text-slate-200">
                                        <input
                                            type="checkbox"
                                            v-model="checkAll"
                                            class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                        />
                                        <span>Pilih Semua Role</span>
                                    </label>
                                </div>
                                <div class="grid grid-cols-1 gap-2 p-4 sm:grid-cols-2">
                                    <label
                                        v-for="role in props.roles"
                                        :key="role"
                                        class="flex cursor-pointer items-center space-x-2 rounded-lg p-1.5 text-xs text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                                    >
                                        <input
                                            type="checkbox"
                                            :value="role"
                                            v-model="form.roles"
                                            class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                        />
                                        <span>{{ role }}</span>
                                    </label>
                                </div>
                            </div>
                            <p v-if="form.errors.roles" class="text-xs text-red-600 dark:text-red-400">{{ form.errors.roles }}</p>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-900">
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
                                Perbarui Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </teleport>
    </AppLayout>
</template>
