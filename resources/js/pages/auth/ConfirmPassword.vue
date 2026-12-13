<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, LoaderCircle, Lock } from 'lucide-vue-next';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <AuthLayout title="Konfirmasi Password" description="Ini adalah area aman aplikasi. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.">
        <Head title="Konfirmasi Password - SINTESA PDM" />

        <form @submit.prevent="submit" class="space-y-4">
            <div class="space-y-1.5">
                <Label for="password" class="text-xs font-semibold text-body dark:text-foreground"> Kata Sandi Anda </Label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                        <Lock class="h-4 w-4" />
                    </div>
                    <Input
                        id="password"
                        type="password"
                        class="h-10.5 rounded-[10px] pl-9.5 text-sm"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                        autofocus
                        placeholder="••••••••"
                    />
                </div>
                <InputError :message="form.errors.password" />
            </div>

            <Button
                type="submit"
                class="ui-transition ui-press mt-2 h-11 w-full gap-2 rounded-[10px] bg-accent-green font-semibold text-white shadow-md shadow-brand/20 hover:bg-accent-green-hover"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Konfirmasi Sekarang</span>
                <ArrowRight v-if="!form.processing" class="h-4 w-4" />
            </Button>
        </form>
    </AuthLayout>
</template>
