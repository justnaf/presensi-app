<script setup lang="ts" generic="T">
import BaseSkeleton from './BaseSkeleton.vue';
import { cn } from '@/lib/utils';
import { ArrowDown, ArrowUp, ChevronsUpDown } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import type { SortDirection, TableColumn } from './types';

/**
 * Typed data table.
 *
 * Columns are declared with `TableColumn<T>`; render a cell with the dynamic
 * `#cell-<key>` slot or let the default formatter print the value. Numeric
 * columns should use `align: 'right'` which also enables `tabular-nums`.
 */
interface Props {
    /** Column definitions. */
    columns: TableColumn<T>[];
    /** Row data. */
    rows: T[];
    /** Stable row identity, falls back to the index. */
    rowKey?: (row: T) => string | number;
    /** Shows skeleton rows while data is loading. @default false */
    loading?: boolean;
    /** Number of skeleton rows. @default 5 */
    loadingRows?: number;
    /** Message shown when `rows` is empty. @default 'Belum ada data.' */
    emptyText?: string;
    /** Row hover highlight. @default true */
    hoverable?: boolean;
    /** Zebra striping. @default false */
    striped?: boolean;
    /** Extra utility classes on the wrapper. */
    class?: string;
}

const props = withDefaults(defineProps<Props>(), {
    loading: false,
    loadingRows: 5,
    emptyText: 'Belum ada data.',
    hoverable: true,
    striped: false,
});

const emit = defineEmits<{
    'sort-change': [payload: { key: string; direction: SortDirection }];
}>();

const sortKey = ref<string | null>(null);
const sortDirection = ref<SortDirection>('asc');

function valueOf(row: T, key: string): unknown {
    return (row as Record<string, unknown>)[key];
}

function display(row: T, column: TableColumn<T>): string {
    const value = valueOf(row, column.key);
    return String(value ?? '—');
}

function toggleSort(column: TableColumn<T>) {
    if (!column.sortable) return;
    if (sortKey.value === column.key) {
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortKey.value = column.key;
        sortDirection.value = 'asc';
    }
    emit('sort-change', { key: column.key, direction: sortDirection.value });
}

const sortedRows = computed(() => {
    if (!sortKey.value) return props.rows;
    const key = sortKey.value;
    const factor = sortDirection.value === 'asc' ? 1 : -1;
    return [...props.rows].sort((a, b) => {
        const av = valueOf(a, key) as string | number;
        const bv = valueOf(b, key) as string | number;
        if (av == null) return 1;
        if (bv == null) return -1;
        if (typeof av === 'number' && typeof bv === 'number') return (av - bv) * factor;
        return String(av).localeCompare(String(bv)) * factor;
    });
});

const alignment: Record<string, string> = {
    left: 'text-left',
    center: 'text-center',
    right: 'text-right tabular',
};
</script>

<template>
    <div :class="cn('w-full overflow-x-auto rounded-[10px] border border-line bg-surface', props.class)">
        <table class="w-full min-w-[40rem] border-collapse text-sm">
            <thead>
                <tr class="border-b border-line bg-canvas/70">
                    <th
                        v-for="column in columns"
                        :key="column.key"
                        scope="col"
                        class="px-4 py-3 text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                        :class="alignment[column.align ?? 'left']"
                        :style="column.width ? { width: column.width } : undefined"
                        :aria-sort="
                            sortKey === column.key
                                ? sortDirection === 'asc'
                                    ? 'ascending'
                                    : 'descending'
                                : column.sortable
                                  ? 'none'
                                  : undefined
                        "
                    >
                        <button
                            v-if="column.sortable"
                            type="button"
                            class="ui-transition inline-flex items-center gap-1 rounded-sm hover:text-body focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-institutional/40"
                            @click="toggleSort(column)"
                        >
                            {{ column.label }}
                            <ArrowUp v-if="sortKey === column.key && sortDirection === 'asc'" class="size-3.5" />
                            <ArrowDown v-else-if="sortKey === column.key && sortDirection === 'desc'" class="size-3.5" />
                            <ChevronsUpDown v-else class="size-3.5 opacity-50" />
                        </button>
                        <span v-else>{{ column.label }}</span>
                    </th>
                </tr>
            </thead>

            <tbody v-if="loading">
                <tr v-for="index in loadingRows" :key="`skeleton-${index}`">
                    <td :colspan="columns.length" class="p-0">
                        <BaseSkeleton variant="table-row" class="m-1" />
                    </td>
                </tr>
            </tbody>

            <tbody v-else-if="sortedRows.length > 0">
                <tr
                    v-for="(row, index) in sortedRows"
                    :key="rowKey ? rowKey(row) : index"
                    class="border-b border-line/70 last:border-0"
                    :class="[
                        hoverable && 'ui-transition hover:bg-canvas',
                        striped && index % 2 === 1 && 'bg-canvas/40',
                    ]"
                >
                    <td
                        v-for="column in columns"
                        :key="column.key"
                        class="px-4 py-3 text-body"
                        :class="[alignment[column.align ?? 'left'], column.class]"
                    >
                        <slot
                            :name="`cell-${column.key}`"
                            :row="row"
                            :column="column"
                            :value="valueOf(row, column.key)"
                            :index="index"
                        >
                            {{ column.format ? column.format(row) : display(row, column) }}
                        </slot>
                    </td>
                </tr>
            </tbody>

            <tbody v-else>
                <tr>
                    <td :colspan="columns.length" class="px-4 py-10 text-center text-sm text-muted-foreground">
                        <slot name="empty">{{ emptyText }}</slot>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
