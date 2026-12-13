<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import type { SidebarNavItemType } from '@/components/ui/base/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const sidebarNavItems: SidebarNavItemType[] = [
    { id: 'profile', label: 'Profil', href: route('profile.edit') },
    { id: 'password', label: 'Kata Sandi', href: route('password.edit') },
    { id: 'appearance', label: 'Tampilan', href: route('appearance') },
];

const page = usePage();
const currentPath = computed(() => page.url.split('?')[0]);
</script>

<template>
    <div class="flex flex-col gap-6">
        <Heading title="Pengaturan" description="Kelola profil dan preferensi akun Anda." />

        <div class="flex flex-col gap-8 lg:flex-row lg:gap-10">
            <aside class="w-full lg:w-48">
                <nav class="flex gap-1 overflow-x-auto lg:flex-col" aria-label="Pengaturan akun">
                    <Link
                        v-for="item in sidebarNavItems"
                        :key="item.id"
                        :href="item.href ?? '#'"
                        :aria-current="currentPath === item.href ? 'page' : undefined"
                        class="ui-transition shrink-0 rounded-lg px-3 py-2 text-sm"
                        :class="
                            currentPath === item.href ? 'bg-tint font-semibold text-brand' : 'text-muted-foreground hover:bg-canvas hover:text-brand'
                        "
                    >
                        {{ item.label }}
                    </Link>
                </nav>
            </aside>

            <div class="min-w-0 flex-1">
                <section class="max-w-xl space-y-10">
                    <slot />
                </section>
            </div>
        </div>
    </div>
</template>
