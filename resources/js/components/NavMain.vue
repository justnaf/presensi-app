<script setup lang="ts">
import SidebarNavItem from '@/components/SidebarNavItem.vue';
import type { SidebarNavItemType } from '@/components/ui/base/types';
import { SidebarGroup, SidebarGroupLabel, SidebarMenu } from '@/components/ui/sidebar';
import { computed } from 'vue';

/**
 * Renders a typed navigation schema, grouping entries by their optional
 * `section` field. Section headers use the compact 11px uppercase style.
 */
interface Props {
    /** Navigation entries. */
    items: SidebarNavItemType[];
    /** Optional label for an ungrouped list. */
    label?: string;
    /** Extra classes on the group wrapper. */
    customClass?: string;
}

const props = defineProps<Props>();

const groups = computed(() => {
    const map = new Map<string, SidebarNavItemType[]>();

    for (const item of props.items) {
        const section = item.section ?? '';
        const bucket = map.get(section);
        if (bucket) {
            bucket.push(item);
        } else {
            map.set(section, [item]);
        }
    }

    return Array.from(map, ([section, items]) => ({ section, items }));
});
</script>

<template>
    <SidebarGroup class="px-2 py-1" :class="customClass">
        <SidebarGroupLabel v-if="label" class="h-7 px-2 text-[11px] font-semibold tracking-[0.08em] text-muted-foreground uppercase">
            {{ label }}
        </SidebarGroupLabel>

        <template v-for="group in groups" :key="group.section || 'default'">
            <SidebarGroupLabel v-if="group.section" class="mt-3 h-6 px-2 text-[11px] font-semibold tracking-[0.08em] text-muted-foreground uppercase">
                {{ group.section }}
            </SidebarGroupLabel>

            <SidebarMenu class="gap-0.5">
                <SidebarNavItem v-for="item in group.items" :key="item.id" :item="item" />
            </SidebarMenu>
        </template>
    </SidebarGroup>
</template>
