<script setup lang="ts">
import HeadingSmall from '@/components/HeadingSmall.vue';
import BaseButton from '@/components/ui/base/BaseButton.vue';
import BaseCard from '@/components/ui/base/BaseCard.vue';
import BaseInput from '@/components/ui/base/BaseInput.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Pengaturan Kata Sandi',
        href: '/settings/password',
    },
];

const passwordInput = ref<InstanceType<typeof BaseInput> | null>(null);
const currentPasswordInput = ref<InstanceType<typeof BaseInput> | null>(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: (errors: Record<string, string>) => {
            if (errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value?.focus();
            }

            if (errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Pengaturan Kata Sandi" />

        <SettingsLayout>
            <div class="flex flex-col gap-6">
                <HeadingSmall title="Perbarui kata sandi" description="Gunakan kata sandi panjang dan acak agar akun tetap aman." />

                <BaseCard padding="lg">
                    <form class="space-y-5" @submit.prevent="updatePassword">
                        <BaseInput
                            ref="currentPasswordInput"
                            v-model="form.current_password"
                            label="Kata sandi saat ini"
                            type="password"
                            autocomplete="current-password"
                            placeholder="Kata sandi saat ini"
                            :error="form.errors.current_password"
                        />

                        <BaseInput
                            ref="passwordInput"
                            v-model="form.password"
                            label="Kata sandi baru"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Kata sandi baru"
                            :error="form.errors.password"
                        />

                        <BaseInput
                            v-model="form.password_confirmation"
                            label="Konfirmasi kata sandi"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi baru"
                            :error="form.errors.password_confirmation"
                        />

                        <div class="flex items-center gap-4">
                            <BaseButton type="submit" :loading="form.processing">Simpan kata sandi</BaseButton>

                            <Transition enter-active-class="ui-enter" leave-active-class="transition-opacity duration-150" leave-to-class="opacity-0">
                                <p v-show="form.recentlySuccessful" class="text-sm text-muted-foreground">Tersimpan.</p>
                            </Transition>
                        </div>
                    </form>
                </BaseCard>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
