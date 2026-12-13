<script setup lang="ts">
import { cn } from '@/lib/utils';
import { useId } from 'vue';
import type { ControlSize } from './types';

/**
 * Multi-line text control with label, hint and error states.
 */
interface Props {
    /** Visible label. */
    label?: string;
    /** Validation message; also switches the field to its error style. */
    error?: string;
    /** Helper text shown when there is no error. */
    hint?: string;
    /** Marks the label and control as required. @default false */
    required?: boolean;
    /** Minimum control height. @default 'md' */
    size?: ControlSize;
    /** Placeholder text. */
    placeholder?: string;
    /** Bound value. */
    modelValue?: string | null;
    /** Visible rows. @default 4 */
    rows?: number;
    /** Disables the control. @default false */
    disabled?: boolean;
    /** Extra utility classes for the textarea element. */
    class?: string;
}

withDefaults(defineProps<Props>(), {
    required: false,
    size: 'md',
    rows: 4,
    disabled: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const uid = useId();
const controlId = `textarea-${uid}`;
const describedBy = `textarea-${uid}-desc`;

const sizes: Record<ControlSize, string> = {
    sm: 'min-h-20 text-sm',
    md: 'min-h-28 text-sm',
};
</script>

<template>
    <div class="w-full">
        <label v-if="label" :for="controlId" class="mb-1.5 block text-sm font-medium text-body">
            {{ label }}
            <span v-if="required" class="text-red-600" aria-hidden="true">*</span>
        </label>

        <textarea
            :id="controlId"
            :value="modelValue ?? ''"
            :rows="rows"
            :placeholder="placeholder"
            :disabled="disabled"
            :required="required"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error || hint ? describedBy : undefined"
            :class="
                cn(
                    'w-full resize-y rounded-[10px] border bg-surface px-3 py-2 text-body shadow-[0_1px_2px_rgb(15_23_42/0.03)]',
                    'ui-transition placeholder:text-muted-foreground/70',
                    'focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none',
                    'disabled:cursor-not-allowed disabled:bg-canvas disabled:opacity-60',
                    sizes[size],
                    error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-line',
                    $props.class,
                )
            "
            @input="emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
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
