<script setup lang="ts">
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, CheckCircle2, LoaderCircle, LogOut, MailCheck } from 'lucide-vue-next';

defineProps<{
    status?: string;
}>();

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};
</script>

<template>
    <AuthLayout
        title="Verifikasi Email"
        description="Silakan periksa kotak masuk email Anda dan klik tautan verifikasi yang telah kami kirimkan."
    >
        <Head title="Verifikasi Email - SINTESA PDM" />

        <div
            v-if="status === 'verification-link-sent'"
            class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-3.5 text-center text-xs font-medium text-emerald-600 sm:text-sm dark:text-emerald-400"
        >
            Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda daftarkan.
        </div>

        <form @submit.prevent="submit" class="space-y-5 text-center">
            <Button
                type="submit"
                class="h-11 w-full gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 font-semibold text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-indigo-600 active:scale-[0.99]"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Kirim Ulang Email Verifikasi</span>
                <MailCheck v-if="!form.processing" class="h-4 w-4" />
            </Button>

            <div class="border-t border-slate-100 pt-4 text-center dark:border-slate-800">
                <TextLink
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-red-500 dark:text-slate-400 dark:hover:text-red-400"
                >
                    <LogOut class="h-3.5 w-3.5" />
                    <span>Keluar dari Akun</span>
                </TextLink>
            </div>
        </form>
    </AuthLayout>
</template>
