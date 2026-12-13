<script setup lang="ts">
import { cn } from '@/lib/utils';
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    /** Extra classes applied to the image. */
    className?: HTMLAttributes['class'];
    /** Intrinsic width to reserve space. @default 32 */
    width?: number;
    /** Intrinsic height to reserve space. @default 32 */
    height?: number;
    /** Load eagerly for above-the-fold brand marks. @default true */
    eager?: boolean;
}

withDefaults(defineProps<Props>(), {
    width: 32,
    height: 32,
    eager: true,
});
</script>

<template>
    <img
        :width="width"
        :height="height"
        :src="'/logo/LogoSintesaOnly.svg'"
        alt="SINTESA"
        :loading="eager ? 'eager' : 'lazy'"
        :fetchpriority="eager ? 'high' : 'auto'"
        decoding="async"
        :class="cn('h-full w-auto object-contain', className)"
    />
</template>
