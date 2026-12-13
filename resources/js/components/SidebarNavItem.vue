<script setup lang="ts">
import type { SidebarNavItemType } from '@/components/ui/base/types';
import { SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { cn } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown } from 'lucide-vue-next';
import { computed, ref } from 'vue';

/**
 * One entry of the application sidebar.
 *
 * Renders a leaf link or a collapsible group. The active row gets the soft
 * green tint, dark-green semibold text and a 3px accent bar on the left edge;
 * inactive rows use muted labels that tint on hover.
 */
interface Props {
    /** Navigation entry definition. */
    item: SidebarNavItemType;
}

const props = defineProps<Props>();

const page = usePage();
const path = computed(() => page.url.split('?')[0]);

function isMatch(href?: string): boolean {
    if (!href) return false;
    if (href === '/') return path.value === '/';
    return path.value === href || path.value.startsWith(`${href}/`);
}

const childActive = computed(() => Boolean(props.item.children?.some((child) => isMatch(child.href))));
const active = computed(() => props.item.isActive ?? (isMatch(props.item.href) || childActive.value));

const expanded = ref(childActive.value);
</script>

<template>
    <SidebarMenuItem>
        <!-- Parent with children -->
        <template v-if="item.children?.length">
            <SidebarMenuButton
                :is-active="active"
                :tooltip="item.label"
                :class="
                    cn(
                        'group/nav ui-transition relative h-9 rounded-lg px-2.5 text-sm',
                        'text-body hover:bg-canvas hover:text-brand',
                        active && 'bg-tint font-semibold text-brand',
                    )
                "
                :aria-expanded="expanded"
                @click="expanded = !expanded"
            >
                <span v-if="active" class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-full bg-accent-green" aria-hidden="true" />
                <component :is="item.icon" v-if="item.icon" class="size-4 shrink-0" aria-hidden="true" />
                <span class="truncate">{{ item.label }}</span>
                <ChevronDown
                    class="ml-auto size-4 shrink-0 transition-transform duration-200 ease-[cubic-bezier(0.2,0,0,1)]"
                    :class="{ 'rotate-180': expanded }"
                    aria-hidden="true"
                />
            </SidebarMenuButton>

            <div
                class="grid transition-[grid-template-rows] duration-200 ease-[cubic-bezier(0.2,0,0,1)]"
                :class="expanded ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
            >
                <div class="overflow-hidden">
                    <ul class="mt-1 ml-3 space-y-0.5 border-l border-line pl-2">
                        <li v-for="child in item.children" :key="child.id">
                            <SidebarMenuButton
                                as-child
                                :is-active="isMatch(child.href)"
                                :class="
                                    cn(
                                        'ui-transition h-8 rounded-md px-2.5 text-sm',
                                        'text-muted-foreground hover:bg-canvas hover:text-brand',
                                        isMatch(child.href) && 'bg-tint font-medium text-brand',
                                    )
                                "
                            >
                                <Link :href="child.href ?? '#'" :target="child.external ? '_blank' : undefined">
                                    <component :is="child.icon" v-if="child.icon" class="size-3.5 shrink-0" />
                                    <span class="truncate">{{ child.label }}</span>
                                    <span
                                        v-if="child.badge !== undefined"
                                        class="ml-auto rounded-full bg-canvas px-1.5 text-[11px] text-muted-foreground"
                                    >
                                        {{ child.badge }}
                                    </span>
                                </Link>
                            </SidebarMenuButton>
                        </li>
                    </ul>
                </div>
            </div>
        </template>

        <!-- Leaf link -->
        <SidebarMenuButton
            v-else
            as-child
            :is-active="active"
            :tooltip="item.label"
            :class="
                cn(
                    'group/nav ui-transition relative h-9 rounded-lg px-2.5 text-sm',
                    'text-body hover:bg-canvas hover:text-brand',
                    active && 'bg-tint font-semibold text-brand',
                )
            "
        >
            <Link :href="item.href ?? '#'" :target="item.external ? '_blank' : undefined" :aria-current="active ? 'page' : undefined">
                <span v-if="active" class="absolute top-1.5 bottom-1.5 left-0 w-[3px] rounded-full bg-accent-green" aria-hidden="true" />
                <component :is="item.icon" v-if="item.icon" class="size-4 shrink-0" aria-hidden="true" />
                <span class="truncate">{{ item.label }}</span>
                <span v-if="item.badge !== undefined" class="ml-auto rounded-full bg-tint px-1.5 text-[11px] font-medium text-brand">
                    {{ item.badge }}
                </span>
            </Link>
        </SidebarMenuButton>
    </SidebarMenuItem>
</template>
