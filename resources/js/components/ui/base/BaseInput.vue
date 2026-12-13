<script setup lang="ts">
import { cn } from '@/lib/utils';
import { ref, useId } from 'vue';
import type { ControlSize } from './types';

/**
 * Text input with label, hint and validation state.
 *
 * Uses the institutional blue focus ring, reserves the hint/error line to keep
 * vertical rhythm stable, and wires `aria-describedby`/`aria-invalid` for
 * screen readers.
 */
interface Props {
    /** Visible label. */
    label?: string;
    /** Validation message; also switches the field to its error style. */
    error?: string;
    /** Helper text shown when there is no error. */
    hint?: string;
    /** Marks the label and input as required. @default false */
    required?: boolean;
    /** Control height. @default 'md' */
    size?: ControlSize;
    /** Native input type. @default 'text' */
    type?: string;
    /** Placeholder text. */
    placeholder?: string;
    /** Bound value. */
    modelValue?: string | number | null;
    /** Native autocomplete hint. */
    autocomplete?: string;
    /** Disables the control. @default false */
    disabled?: boolean;
    /** Extra utility classes for the input element. */
    class?: string;
}

withDefaults(defineProps<Props>(), {
    size: 'md',
    type: 'text',
    required: false,
    disabled: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const uid = useId();
const inputId = `input-${uid}`;
const describedBy = `input-${uid}-desc`;
const inputEl = ref<HTMLInputElement | null>(null);

/** Imperative focus helper so forms can move focus to an invalid field. */
defineExpose({
    focus: () => inputEl.value?.focus(),
    el: inputEl,
});

const sizes: Record<ControlSize, string> = {
    sm: 'h-9 text-sm',
    md: 'h-10 text-sm',
};
</script>

<template>
    <div class="w-full">
        <label
            v-if="label"
            :for="inputId"
            class="mb-1.5 block text-sm font-medium text-body"
        >
            {{ label }}
            <span v-if="required" class="text-red-600" aria-hidden="true">*</span>
        </label>

        <input
            :id="inputId"
            ref="inputEl"
            :type="type"
            :value="modelValue ?? ''"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            :disabled="disabled"
            :required="required"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error || hint ? describedBy : undefined"
            :class="
                cn(
                    'w-full rounded-[10px] border bg-surface px-3 text-body shadow-[0_1px_2px_rgb(15_23_42/0.03)]',
                    'ui-transition placeholder:text-muted-foreground/70',
                    'focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none',
                    'disabled:cursor-not-allowed disabled:bg-canvas disabled:opacity-60',
                    sizes[size],
                    error
                        ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20'
                        : 'border-line',
                    $props.class,
                )
            "
            @input="emit('update:modelValue', ($event.target as HTMLInputElement).value)"
        />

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
