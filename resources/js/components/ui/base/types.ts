/**
 * Shared types for the `Base*` UI primitives.
 *
 * Every exported type is intentionally narrow (literal unions instead of
 * `string`) so editors surface autocompletion and catch invalid variants at
 * compile time.
 */

/** Visual emphasis of a {@link BaseButton}. */
export type ButtonVariant = 'primary' | 'secondary' | 'outline' | 'ghost' | 'danger';

/** Control height of a {@link BaseButton}. */
export type ButtonSize = 'sm' | 'md' | 'lg';

/** Semantic colour of a {@link BaseBadge}. */
export type BadgeVariant = 'primary' | 'institutional' | 'gold' | 'orange' | 'neutral' | 'warning' | 'danger';

/** Internal padding of a {@link BaseCard}. */
export type CardPadding = 'none' | 'sm' | 'md' | 'lg';

/** Height of a form control. */
export type ControlSize = 'sm' | 'md';

/** Layout placeholder produced by {@link BaseSkeleton}. */
export type SkeletonVariant = 'text' | 'card' | 'table-row' | 'avatar';

/** Horizontal alignment of a {@link TableColumn}. */
export type TableAlign = 'left' | 'center' | 'right';

/** Option rendered by {@link BaseSelect}. */
export interface SelectOption {
    /** Value submitted with the form. */
    value: string | number;
    /** Human readable label. */
    label: string;
    /** Prevents selection of this option. */
    disabled?: boolean;
}

/**
 * Column definition accepted by `BaseTable`.
 *
 * @typeParam T - Row type rendered by the table.
 */
export interface TableColumn<T = Record<string, unknown>> {
    /** Property path or slot key used to read the cell value. */
    key: (keyof T & string) | string;
    /** Header label. */
    label: string;
    /** Text alignment, numeric columns should use `right`. */
    align?: TableAlign;
    /** Enables the sort affordance on the header cell. */
    sortable?: boolean;
    /** Optional fixed width, e.g. `'8rem'`. */
    width?: string;
    /** Extra classes applied to body cells of this column. */
    class?: string;
    /** Renders the cell as text when no `cell-<key>` slot is provided. */
    format?: (row: T) => string | number;
}

/** Sort direction emitted by `BaseTable`. */
export type SortDirection = 'asc' | 'desc';

/**
 * A single entry in the application sidebar.
 *
 * `label` is used for display, `href` may be empty for parent items that only
 * group `children`.
 */
export interface SidebarNavItemType {
    /** Stable identifier, also used as the collapse key. */
    id: string;
    /** Visible text. */
    label: string;
    /** Inertia/Ziggy route URL. */
    href?: string;
    /** Lucide icon component. */
    icon?: unknown;
    /** Optional trailing count or short status. */
    badge?: string | number;
    /** Optional section grouping label. */
    section?: string;
    /** Nested navigation entries. */
    children?: SidebarNavItemType[];
    /** Force the active state (otherwise inferred from `page.url`). */
    isActive?: boolean;
    /** Opens the link in a new tab. */
    external?: boolean;
}
