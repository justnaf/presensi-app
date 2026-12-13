<script setup lang="ts">
import { cn } from '@/lib/utils';
import { useId } from 'vue';
import type { ControlSize, SelectOption } from './types';

/**
 * Native select styled with the design tokens.
 *
 * A native `<select>` is used on purpose: it keeps the mobile picker UX,
 * requires no JavaScript and costs nothing on the main thread (INP).
 */
interface Props {
    /** Visible label. */
    label?: string;
    /** Options rendered in the menu. */
    options?: SelectOption[];
    /** Validation message; also switches the field to its error style. */
    error?: string;
    /** Helper text shown when there is no error. */
    hint?: string;
    /** Marks the label and control as required. @default false */
    required?: boolean;
    /** Control height. @default 'md' */
    size?: ControlSize;
    /** Placeholder option rendered with an empty value. */
    placeholder?: string;
    /** Bound value. */
    modelValue?: string | number | null;
    /** Disables the control. @default false */
    disabled?: boolean;
    /** Extra utility classes for the select element. */
    class?: string;
}

withDefaults(defineProps<Props>(), {
    options: () => [],
    required: false,
    size: 'md',
    disabled: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const uid = useId();
const controlId = `select-${uid}`;
const describedBy = `select-${uid}-desc`;

const sizes: Record<ControlSize, string> = {
    sm: 'h-9 text-sm',
    md: 'h-10 text-sm',
};
</script>

<template>
    <div class="w-full">
        <label v-if="label" :for="controlId" class="mb-1.5 block text-sm font-medium text-body">
            {{ label }}
            <span v-if="required" class="text-red-600" aria-hidden="true">*</span>
        </label>

        <select
            :id="controlId"
            :value="modelValue ?? ''"
            :disabled="disabled"
            :required="required"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error || hint ? describedBy : undefined"
            :class="
                cn(
                    'w-full rounded-[10px] border bg-surface px-3 text-body shadow-[0_1px_2px_rgb(15_23_42/0.03)]',
                    'ui-transition focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none',
                    'disabled:cursor-not-allowed disabled:bg-canvas disabled:opacity-60',
                    sizes[size],
                    error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-line',
                    $props.class,
                )
            "
            @change="emit('update:modelValue', ($event.target as HTMLSelectElement).value)"
        >
            <option v-if="placeholder" value="">{{ placeholder }}</option>
            <option
                v-for="option in options"
                :key="option.value"
                :value="option.value"
                :disabled="option.disabled"
            >
                {{ option.label }}
            </option>
            <slot />
        </select>

        <p
            v-if="error || hint"
            :id="describedBy"
            class="mt-1.5 min-h-4 text-xs"
            :class="error ? 'text-red-600 dark:text-red-400' : 'text-muted-foreground'"
        >
            {{ error || hint }}
        </p>
    </div>
</template>
