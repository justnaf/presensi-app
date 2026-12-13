<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, LoaderCircle, Mail } from 'lucide-vue-next';

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <AuthLayout
        title="Lupa Password"
        description="Masukkan alamat email Anda untuk menerima tautan reset password"
    >
        <Head title="Lupa Password - SINTESA PDM" />

        <div
            v-if="status"
            class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-3.5 text-center text-xs font-medium text-emerald-600 sm:text-sm dark:text-emerald-400"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div class="space-y-1.5">
                <Label for="email" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Alamat Email Terdaftar
                </Label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <Mail class="h-4 w-4" />
                    </div>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="off"
                        v-model="form.email"
                        autofocus
                        placeholder="nama@email.com"
                        class="h-11 rounded-xl pl-9.5 text-sm"
                    />
                </div>
                <InputError :message="form.errors.email" />
            </div>

            <Button
                type="submit"
                class="h-11 w-full gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 font-semibold text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-indigo-600 active:scale-[0.99]"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Kirim Tautan Reset</span>
                <ArrowRight v-if="!form.processing" class="h-4 w-4" />
            </Button>

            <div class="border-t border-slate-100 pt-4 text-center text-xs text-slate-500 sm:text-sm dark:border-slate-800 dark:text-slate-400">
                <TextLink :href="route('login')" class="inline-flex items-center gap-1.5 font-semibold text-indigo-600 hover:underline dark:text-indigo-400">
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali ke Halaman Masuk</span>
                </TextLink>
            </div>
        </form>
    </AuthLayout>
</template>
