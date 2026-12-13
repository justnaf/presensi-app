<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

import DeleteUser from '@/components/DeleteUser.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import BaseButton from '@/components/ui/base/BaseButton.vue';
import BaseCard from '@/components/ui/base/BaseCard.vue';
import BaseInput from '@/components/ui/base/BaseInput.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem, type User } from '@/types';

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
}

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Profile settings',
        href: '/settings/profile',
    },
];

const page = usePage();
const user = page.props.auth.user as User;

const form = useForm({
    username: user.username,
    name: user.name,
    email: user.email,
});

const submit = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head title="Pengaturan Profil" />

        <SettingsLayout>
            <div class="flex flex-col gap-6">
                <HeadingSmall title="Informasi profil" description="Perbarui nama, username, dan email akun Anda." />

                <BaseCard padding="lg">
                    <form class="space-y-5" @submit.prevent="submit">
                        <BaseInput
                            v-model="form.name"
                            label="Nama lengkap"
                            autocomplete="name"
                            placeholder="Nama lengkap"
                            required
                            :error="form.errors.name"
                        />

                        <BaseInput
                            v-model="form.username"
                            label="Username"
                            autocomplete="username"
                            placeholder="Username"
                            required
                            :error="form.errors.username"
                        />

                        <BaseInput
                            v-model="form.email"
                            label="Email"
                            type="email"
                            autocomplete="email"
                            placeholder="Alamat email"
                            required
                            :error="form.errors.email"
                        />

                        <div v-if="mustVerifyEmail && !user.email_verified_at" class="space-y-2 text-sm text-muted-foreground">
                            <p>
                                Email Anda belum diverifikasi.
                                <Link
                                    :href="route('verification.send')"
                                    method="post"
                                    as="button"
                                    class="font-medium text-institutional underline underline-offset-4 hover:text-brand"
                                >
                                    Kirim ulang email verifikasi.
                                </Link>
                            </p>

                            <p v-if="status === 'verification-link-sent'" class="text-sm font-medium text-brand">
                                Tautan verifikasi baru telah dikirim ke email Anda.
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <BaseButton type="submit" :loading="form.processing">Simpan</BaseButton>

                            <Transition enter-active-class="ui-enter" leave-active-class="transition-opacity duration-150" leave-to-class="opacity-0">
                                <p v-if="form.recentlySuccessful" class="text-sm text-muted-foreground">Tersimpan.</p>
                            </Transition>
                        </div>
                    </form>
                </BaseCard>
            </div>

            <DeleteUser />
        </SettingsLayout>
    </AppLayout>
</template>
