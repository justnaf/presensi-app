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
    <AuthLayout title="Lupa Password" description="Masukkan alamat email Anda untuk menerima tautan reset password">
        <Head title="Lupa Password - SINTESA PDM" />

        <div
            v-if="status"
            class="rounded-[10px] border border-accent-green/20 bg-accent-green/10 p-3.5 text-center text-xs font-medium text-accent-green sm:text-sm dark:text-brand"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div class="space-y-1.5">
                <Label for="email" class="text-xs font-semibold text-body dark:text-foreground"> Alamat Email Terdaftar </Label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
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
                        class="h-11 rounded-[10px] pl-9.5 text-sm"
                    />
                </div>
                <InputError :message="form.errors.email" />
            </div>

            <Button
                type="submit"
                class="ui-transition ui-press h-11 w-full gap-2 rounded-[10px] bg-accent-green font-semibold text-white shadow-md shadow-brand/20 hover:bg-accent-green-hover"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Kirim Tautan Reset</span>
                <ArrowRight v-if="!form.processing" class="h-4 w-4" />
            </Button>

            <div class="border-t border-line pt-4 text-center text-xs text-muted-foreground sm:text-sm dark:border-line dark:text-muted-foreground">
                <TextLink
                    :href="route('login')"
                    class="inline-flex items-center gap-1.5 font-semibold text-institutional hover:underline dark:text-institutional"
                >
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Kembali ke Halaman Masuk</span>
                </TextLink>
            </div>
        </form>
    </AuthLayout>
</template>
