import type { App } from 'vue';

export { default as BaseBadge } from './BaseBadge.vue';
export { default as BaseButton } from './BaseButton.vue';
export { default as BaseCard } from './BaseCard.vue';
export { default as BaseInput } from './BaseInput.vue';
export { default as BaseModal } from './BaseModal.vue';
export { default as BaseSelect } from './BaseSelect.vue';
export { default as BaseSkeleton } from './BaseSkeleton.vue';
export { default as BaseTable } from './BaseTable.vue';
export { default as BaseTextarea } from './BaseTextarea.vue';

export * from './types';

/**
 * Optional plugin installer so prototypes can import every primitive once:
 * `app.use(BaseUI)`.
 */
export const BaseUI = {
    install(app: App) {
        // Components are auto-imported by consumers; this hook exists for apps
        // that prefer global registration.
        void app;
    },
};
