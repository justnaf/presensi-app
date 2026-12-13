<script setup lang="ts">
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { cn } from '@/lib/utils';

/**
 * Accessible animated dialog.
 *
 * The overlay fades and the panel fades + lifts 4px, both compositor-only.
 * Focus is trapped while open, `Esc` closes it, and the title/description are
 * automatically announced.
 */
interface Props {
    /** Controls visibility (`v-model:open`). */
    open?: boolean;
    /** Dialog title, announced as the accessible name. */
    title?: string;
    /** Optional supporting sentence below the title. */
    description?: string;
    /** Panel width preset. @default 'md' */
    size?: 'sm' | 'md' | 'lg' | 'xl';
    /** Extra utility classes on the panel. */
    class?: string;
}

withDefaults(defineProps<Props>(), {
    open: false,
    size: 'md',
});

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const widths = {
    sm: 'sm:max-w-sm',
    md: 'sm:max-w-lg',
    lg: 'sm:max-w-2xl',
    xl: 'sm:max-w-4xl',
} as const;
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent
            :class="
                cn(
                    'gap-0 rounded-[10px] border-line bg-surface p-0 shadow-xl',
                    'data-[state=open]:animate-in data-[state=closed]:animate-out',
                    'data-[state=open]:fade-in-0 data-[state=closed]:fade-out-0',
                    'data-[state=open]:slide-in-from-top-1 data-[state=closed]:slide-out-to-top-1',
                    'duration-200 ease-[cubic-bezier(0.2,0,0,1)]',
                    widths[size],
                    $props.class,
                )
            "
        >
            <DialogHeader v-if="title || $slots.header" class="border-b border-line px-6 py-4 text-left">
                <slot name="header">
                    <DialogTitle class="text-base font-semibold text-brand">{{ title }}</DialogTitle>
                    <DialogDescription v-if="description" class="mt-1 text-sm text-muted-foreground">
                        {{ description }}
                    </DialogDescription>
                </slot>
            </DialogHeader>

            <div class="px-6 py-5">
                <slot />
            </div>

            <DialogFooter v-if="$slots.footer" class="border-t border-line px-6 py-4">
                <slot name="footer" />
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
