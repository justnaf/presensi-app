<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed } from 'vue';
import type { BadgeVariant } from './types';

/**
 * Compact status/label chip.
 *
 * `primary` is the soft green tint, `institutional` the blue equivalent,
 * `gold` the solar accent — reserved for featured/status tags, never for large
 * surfaces or body copy.
 */
interface Props {
    /** Semantic colour. @default 'neutral' */
    variant?: BadgeVariant;
    /** Renders a leading status dot. @default false */
    dot?: boolean;
    /** Uppercase tracking style for table/status use. @default false */
    uppercase?: boolean;
    /** Extra utility classes merged last. */
    class?: string;
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'neutral',
    dot: false,
    uppercase: false,
});

const variants: Record<BadgeVariant, string> = {
    primary: 'bg-tint text-brand',
    institutional: 'bg-institutional/10 text-institutional dark:bg-institutional/20',
    gold: 'bg-gold-surface text-gold-ink',
    orange: 'bg-orange-surface text-orange-ink',
    neutral: 'bg-canvas text-muted-foreground dark:bg-white/5',
    warning: 'bg-amber-100 text-amber-900 dark:bg-amber-400/15 dark:text-amber-200',
    danger: 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300',
};

const dotColors: Record<BadgeVariant, string> = {
    primary: 'bg-accent-green',
    institutional: 'bg-institutional',
    gold: 'bg-gold',
    orange: 'bg-orange',
    neutral: 'bg-muted-foreground',
    warning: 'bg-amber-500',
    danger: 'bg-red-500',
};

const classes = computed(() => [
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium',
    variants[props.variant],
    props.uppercase && 'uppercase tracking-wide',
    props.class,
]);
</script>

<template>
    <span :class="classes">
        <span v-if="dot" class="size-1.5 shrink-0 rounded-full" :class="dotColors[variant]" aria-hidden="true" />
        <slot />
    </span>
</template>
