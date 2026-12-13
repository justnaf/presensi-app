<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import type { SidebarNavItemType } from '@/components/ui/base/types';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';
import { Link, usePage } from '@inertiajs/vue3';
import {
    CalendarDays,
    CalendarPlus,
    Database,
    LayoutGrid,
    QrCode,
    ScanLine,
    Shield,
    Tag,
    Ticket,
    University,
    User,
    UserCheck,
    UsersRound,
} from 'lucide-vue-next';
import { watch } from 'vue';

const page = usePage();
const { setOpenMobile } = useSidebar();

// Close the mobile drawer as soon as Inertia navigates.
watch(
    () => page.url,
    () => setOpenMobile(false),
);

/** Typed navigation schema for the admin shell. */
const mainNavItems: SidebarNavItemType[] = [
    {
        id: 'dashboard',
        label: 'Dashboard',
        href: '/admin/dashboard',
        icon: LayoutGrid,
        section: 'Ringkasan',
    },
    {
        id: 'institutions',
        label: 'Institusi',
        href: '/admin/institutions',
        icon: University,
        section: 'Organisasi',
    },
    {
        id: 'user-settings',
        label: 'Pengguna',
        icon: UsersRound,
        section: 'Organisasi',
        children: [
            { id: 'users', label: 'Daftar Pengguna', href: '/admin/users', icon: User },
            { id: 'roles', label: 'Peran & Akses', href: '/admin/roles', icon: Shield },
        ],
    },
    {
        id: 'events',
        label: 'Kegiatan',
        icon: CalendarDays,
        section: 'Kegiatan',
        children: [
            { id: 'categories', label: 'Kategori', href: '/admin/event-categories', icon: Tag },
            { id: 'manage-events', label: 'Kelola Kegiatan', href: '/admin/events', icon: CalendarPlus },
            { id: 'static-qrs', label: 'Data QR', href: '/admin/events/static-qrs', icon: QrCode },
            { id: 'scanner', label: 'Pemindai Tiket', href: '/admin/events/scanner', icon: ScanLine },
        ],
    },
    {
        id: 'data-center',
        label: 'Pusat Data',
        icon: Database,
        section: 'Kegiatan',
        children: [
            { id: 'attendees', label: 'Peserta Kegiatan', href: '/admin/data/attendees', icon: Ticket },
            { id: 'attendance', label: 'Kehadiran Kegiatan', href: '/admin/data/attendances', icon: UserCheck },
        ],
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="sidebar" class="border-r border-line">
        <SidebarHeader class="border-b border-line/70 px-3 py-4">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child class="hover:bg-canvas">
                        <Link :href="route('dashboard')" class="flex items-center gap-3">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="py-2">
            <NavMain :items="mainNavItems" label="Menu Utama" />
        </SidebarContent>

        <SidebarFooter class="border-t border-line/70 p-2">
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
