<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed, useSlots } from 'vue';
import type { CardPadding } from './types';

/**
 * Neutral surface container used for every content block.
 *
 * White background, 1px hairline border and 10px radius keep the 60% surface
 * share of the palette. Set `hoverable` for clickable cards to get a 1px lift.
 */
interface Props {
    /** Card title rendered in the header. */
    title?: string;
    /** Secondary line under the title. */
    subtitle?: string;
    /** Inner padding. @default 'md' */
    padding?: CardPadding;
    /** Adds hover elevation for interactive cards. @default false */
    hoverable?: boolean;
    /** Extra utility classes merged last. */
    class?: string;
    /** Removes the bottom border of the header. @default false */
    borderlessHeader?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    padding: 'md',
    hoverable: false,
    borderlessHeader: false,
});

const paddings: Record<CardPadding, string> = {
    none: '',
    sm: 'p-3',
    md: 'p-5',
    lg: 'p-6',
};

const classes = computed(() => [
    'rounded-[10px] border border-line bg-surface text-body shadow-[0_1px_2px_rgb(15_23_42/0.04)]',
    props.hoverable && 'ui-elevate cursor-pointer',
    props.class,
]);

const hasHeader = computed(() => Boolean(props.title || props.subtitle) || Boolean(useSlots().header));
const hasFooter = computed(() => Boolean(useSlots().footer));
</script>

<template>
    <section :class="classes">
        <header
            v-if="hasHeader"
            class="flex flex-wrap items-start justify-between gap-3 px-5 pt-5"
            :class="[{ 'border-b border-line pb-4': !borderlessHeader && !title }, { 'pb-3': borderlessHeader }]"
        >
            <slot name="header">
                <div class="min-w-0">
                    <h2 v-if="title" class="truncate text-base font-semibold text-brand">{{ title }}</h2>
                    <p v-if="subtitle" class="mt-0.5 text-sm text-muted-foreground">{{ subtitle }}</p>
                </div>
            </slot>
            <div v-if="$slots.actions" class="flex shrink-0 items-center gap-2">
                <slot name="actions" />
            </div>
        </header>

        <div :class="[paddings[padding], hasHeader && padding !== 'none' && 'pt-4']">
            <slot />
        </div>

        <footer v-if="hasFooter" class="border-t border-line px-5 py-3">
            <slot name="footer" />
        </footer>
    </section>
</template>
