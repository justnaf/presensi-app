<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, KeyRound, LoaderCircle, Lock, Mail } from 'lucide-vue-next';

interface Props {
    token: string;
    email: string;
}

const props = defineProps<Props>();

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <AuthLayout title="Atur Ulang Password" description="Silakan buat password baru untuk akun SINTESA Anda">
        <Head title="Reset Password - SINTESA PDM" />

        <form @submit.prevent="submit" class="space-y-4">
            <!-- Email (Readonly) -->
            <div class="space-y-1.5">
                <Label for="email" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Alamat Email
                </Label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <Mail class="h-4 w-4" />
                    </div>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="email"
                        v-model="form.email"
                        readonly
                        class="h-10.5 rounded-xl bg-slate-50 pl-9.5 text-sm dark:bg-slate-800"
                    />
                </div>
                <InputError :message="form.errors.email" />
            </div>

            <!-- Password Baru -->
            <div class="space-y-1.5">
                <Label for="password" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Password Baru
                </Label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <Lock class="h-4 w-4" />
                    </div>
                    <Input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        v-model="form.password"
                        autofocus
                        placeholder="Minimal 8 karakter"
                        class="h-10.5 rounded-xl pl-9.5 text-sm"
                    />
                </div>
                <InputError :message="form.errors.password" />
            </div>

            <!-- Konfirmasi Password Baru -->
            <div class="space-y-1.5">
                <Label for="password_confirmation" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                    Konfirmasi Password Baru
                </Label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <KeyRound class="h-4 w-4" />
                    </div>
                    <Input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        v-model="form.password_confirmation"
                        placeholder="Ulangi password baru"
                        class="h-10.5 rounded-xl pl-9.5 text-sm"
                    />
                </div>
                <InputError :message="form.errors.password_confirmation" />
            </div>

            <!-- Submit Button -->
            <Button
                type="submit"
                class="mt-2 h-11 w-full gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 font-semibold text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-indigo-600 active:scale-[0.99]"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Simpan Password Baru</span>
                <ArrowRight v-if="!form.processing" class="h-4 w-4" />
            </Button>
        </form>
    </AuthLayout>
</template>
