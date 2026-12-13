<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import AppearanceTabs from '@/components/AppearanceTabs.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import BaseCard from '@/components/ui/base/BaseCard.vue';
import { type BreadcrumbItem } from '@/types';

import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Pengaturan Tampilan',
        href: '/settings/appearance',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Pengaturan tampilan" />

        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall title="Pengaturan tampilan" description="Pilih tema terang, gelap, atau ikuti pengaturan sistem." />
                <BaseCard padding="lg">
                    <AppearanceTabs />
                </BaseCard>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
