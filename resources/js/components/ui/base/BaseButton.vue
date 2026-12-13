<script setup lang="ts">
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/vue3';
import { Loader2 } from 'lucide-vue-next';
import { computed, useAttrs } from 'vue';
import type { ButtonSize, ButtonVariant } from './types';

/**
 * Primary action primitive.
 *
 * Maps brand semantics to colours: `primary` uses the Muhammadiyah accent
 * green, `secondary` the institutional blue, `outline` a hairline border with
 * dark-green text. While `loading` is true the button is disabled, keeps its
 * width, and announces `aria-busy` so the UI acknowledges the tap instantly.
 */
interface Props {
    /** Visual emphasis. @default 'primary' */
    variant?: ButtonVariant;
    /** Control height. @default 'md' */
    size?: ButtonSize;
    /** Shows a spinner and blocks further clicks. @default false */
    loading?: boolean;
    /** Native disabled state. @default false */
    disabled?: boolean;
    /** Stretch to the container width. @default false */
    block?: boolean;
    /** Native button type. @default 'button' */
    type?: 'button' | 'submit' | 'reset';
    /** Renders an Inertia `Link` instead of a `<button>`. */
    href?: string;
    /** Extra utility classes merged last. */
    class?: string;
    /** Accessible label when the button only contains an icon. */
    ariaLabel?: string;
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'primary',
    size: 'md',
    loading: false,
    disabled: false,
    block: false,
    type: 'button',
});

const attrs = useAttrs();

const base =
    'inline-flex select-none items-center justify-center gap-2 whitespace-nowrap rounded-[10px] font-semibold ' +
    'ui-transition ui-press focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-institutional/40 ' +
    'focus-visible:ring-offset-2 focus-visible:ring-offset-surface disabled:pointer-events-none disabled:opacity-50 ' +
    'aria-busy:cursor-progress [&_svg]:size-4 [&_svg]:shrink-0';

const variants: Record<ButtonVariant, string> = {
    primary:
        'bg-accent-green text-white shadow-[0_1px_2px_rgb(2_44_24/0.18)] hover:bg-accent-green-hover',
    secondary: 'bg-institutional-solid text-white shadow-[0_1px_2px_rgb(15_23_42/0.18)] hover:brightness-110',
    outline: 'border border-line bg-surface text-brand hover:bg-canvas',
    ghost: 'text-body hover:bg-tint hover:text-brand',
    danger: 'bg-red-600 text-white hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600',
};

const sizes: Record<ButtonSize, string> = {
    sm: 'h-8 px-3 text-xs',
    md: 'h-10 px-4 text-sm',
    lg: 'h-11 px-5 text-sm',
};

const classes = computed(() => [
    base,
    variants[props.variant],
    sizes[props.size],
    props.block && 'w-full',
    props.class,
]);

const isDisabled = computed(() => props.disabled || props.loading);
</script>

<template>
    <Link
        v-if="href"
        :href="href"
        :class="classes"
        :aria-busy="loading || undefined"
        :aria-label="ariaLabel"
        v-bind="attrs"
    >
        <Loader2 v-if="loading" class="animate-spin" aria-hidden="true" />
        <slot name="icon" />
        <slot />
        <slot name="trailing" />
    </Link>

    <button
        v-else
        :type="type"
        :class="classes"
        :disabled="isDisabled"
        :aria-busy="loading || undefined"
        :aria-label="ariaLabel"
        v-bind="attrs"
    >
        <Loader2 v-if="loading" class="animate-spin" aria-hidden="true" />
        <slot name="icon" />
        <slot />
        <slot name="trailing" />
    </button>
</template>
