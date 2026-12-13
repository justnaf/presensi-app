<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';
import { Monitor, Moon, Sun } from 'lucide-vue-next';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'light', Icon: Sun, label: 'Terang' },
    { value: 'dark', Icon: Moon, label: 'Gelap' },
    { value: 'system', Icon: Monitor, label: 'Sistem' },
] as const;
</script>

<template>
    <div class="inline-flex gap-1 rounded-lg bg-secondary p-1 dark:bg-secondary">
        <button
            v-for="{ value, Icon, label } in tabs"
            :key="value"
            @click="updateAppearance(value)"
            :class="[
                'ui-transition flex items-center rounded-md px-3.5 py-1.5',
                appearance === value
                    ? 'bg-surface font-semibold text-brand shadow-xs'
                    : 'text-muted-foreground hover:bg-canvas hover:text-body dark:text-muted-foreground dark:hover:bg-secondary/60',
            ]"
        >
            <component :is="Icon" class="-ml-1 h-4 w-4" />
            <span class="ml-1.5 text-sm">{{ label }}</span>
        </button>
    </div>
</template>
