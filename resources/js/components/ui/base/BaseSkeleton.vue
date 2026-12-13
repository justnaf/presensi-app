<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed } from 'vue';
import type { SkeletonVariant } from './types';

/**
 * Dimension-locked loading placeholder.
 *
 * Every variant reserves the same box as the real content so asynchronous data
 * never causes layout shift (`CLS`). The element is always `aria-hidden`.
 */
interface Props {
    /** Shape to reserve. @default 'text' */
    variant?: SkeletonVariant;
    /** Number of repeated rows (text/table-row). @default 1 */
    count?: number;
    /** Width override, e.g. `'40%'` or `'12rem'`. */
    width?: string;
    /** Height override, e.g. `'2.5rem'`. */
    height?: string;
    /** Avatar diameter in pixels. @default 40 */
    size?: number;
    /** Extra utility classes merged last. */
    class?: string;
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'text',
    count: 1,
    size: 40,
});

const shape: Record<SkeletonVariant, string> = {
    text: 'h-4 rounded-md',
    card: 'h-32 w-full rounded-[10px]',
    'table-row': 'h-14 w-full rounded-md',
    avatar: 'rounded-full',
};

const items = computed(() => Array.from({ length: Math.max(1, props.count) }));
const lockedStyle = computed(() => ({
    width: props.variant === 'avatar' ? `${props.size}px` : props.width,
    height:
        props.variant === 'avatar' ? `${props.size}px` : props.height ?? (props.variant === 'text' ? '1rem' : undefined),
}));
</script>

<template>
    <div v-if="variant === 'text'" :class="cn('space-y-2', props.class)" aria-hidden="true">
        <div
            v-for="(_, index) in items"
            :key="index"
            class="animate-pulse bg-line/70"
            :class="shape.text"
            :style="{ ...lockedStyle, width: width ?? (index === items.length - 1 ? '60%' : '100%') }"
        />
    </div>

    <div
        v-else-if="variant === 'card'"
        :class="cn('animate-pulse bg-line/60', shape.card, props.class)"
        :style="lockedStyle"
        aria-hidden="true"
    />

    <div v-else-if="variant === 'table-row'" :class="cn('space-y-2', props.class)" aria-hidden="true">
        <div
            v-for="(_, index) in items"
            :key="index"
            class="flex animate-pulse items-center gap-4 rounded-md bg-canvas px-3 dark:bg-white/[0.03]"
            :class="shape['table-row']"
        >
            <div class="h-3 w-1/4 rounded bg-line/80" />
            <div class="h-3 w-1/3 rounded bg-line/70" />
            <div class="ml-auto h-3 w-16 rounded bg-line/60" />
        </div>
    </div>

    <div
        v-else
        :class="cn('animate-pulse bg-line/70', shape.avatar, props.class)"
        :style="lockedStyle"
        aria-hidden="true"
    />
</template>
