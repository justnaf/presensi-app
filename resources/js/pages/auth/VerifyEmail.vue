<script setup lang="ts">
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle, LogOut, MailCheck } from 'lucide-vue-next';

defineProps<{
    status?: string;
}>();

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};
</script>

<template>
    <AuthLayout title="Verifikasi Email" description="Silakan periksa kotak masuk email Anda dan klik tautan verifikasi yang telah kami kirimkan.">
        <Head title="Verifikasi Email - SINTESA PDM" />

        <div
            v-if="status === 'verification-link-sent'"
            class="rounded-[10px] border border-accent-green/20 bg-accent-green/10 p-3.5 text-center text-xs font-medium text-accent-green sm:text-sm dark:text-brand"
        >
            Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda daftarkan.
        </div>

        <form @submit.prevent="submit" class="space-y-5 text-center">
            <Button
                type="submit"
                class="ui-transition ui-press h-11 w-full gap-2 rounded-[10px] bg-accent-green font-semibold text-white shadow-md shadow-brand/20 hover:bg-accent-green-hover"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Kirim Ulang Email Verifikasi</span>
                <MailCheck v-if="!form.processing" class="h-4 w-4" />
            </Button>

            <div class="border-t border-line pt-4 text-center dark:border-line">
                <TextLink
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="inline-flex items-center gap-1.5 text-xs text-muted-foreground hover:text-red-500 dark:text-muted-foreground dark:hover:text-red-400"
                >
                    <LogOut class="h-3.5 w-3.5" />
                    <span>Keluar dari Akun</span>
                </TextLink>
            </div>
        </form>
    </AuthLayout>
</template>
