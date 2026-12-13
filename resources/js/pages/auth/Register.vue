<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, Building, Camera, KeyRound, LoaderCircle, Lock, Mail, User } from 'lucide-vue-next';
import { ref } from 'vue';

interface Institution {
    id: number;
    name: string;
}
interface PageProps {
    institutions: Institution[];
}

defineProps<PageProps>();

const form = useForm({
    name: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
    avatar: null as File | null,
    institution_id: null as number | null,
});

const avatarPreview = ref<string | null>(null);

function handleAvatarChange(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (!file) return;

    form.avatar = file;
    avatarPreview.value = URL.createObjectURL(file);
}

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AuthBase title="Daftar Akun Baru" description="Lengkapi formulir di bawah ini untuk membuat akun SINTESA PDM" max-width="max-w-xl">
        <Head title="Pendaftaran Akun - SINTESA PDM" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <!-- Bagian Input Avatar dengan Pratinjau -->
            <div class="flex flex-col items-center justify-center gap-2">
                <Label for="avatar-upload" class="group relative cursor-pointer">
                    <div
                        class="ui-transition relative h-24 w-24 overflow-hidden rounded-full ring-4 ring-institutional/20 duration-200 group-hover:ring-institutional"
                    >
                        <img
                            loading="lazy"
                            decoding="async"
                            v-if="avatarPreview"
                            :src="avatarPreview"
                            alt="Avatar Preview"
                            class="h-full w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-full w-full items-center justify-center bg-tint text-institutional dark:bg-secondary dark:text-muted-foreground"
                        >
                            <User class="h-10 w-10" />
                        </div>
                        <div
                            class="backdrop-blur-2xs absolute inset-0 flex flex-col items-center justify-center bg-surface/60 opacity-0 transition-opacity duration-200 group-hover:opacity-100"
                        >
                            <Camera class="h-5 w-5 text-white" />
                            <span class="mt-1 text-[10px] font-semibold text-white">Unggah</span>
                        </div>
                    </div>
                </Label>
                <span class="text-xs text-muted-foreground dark:text-muted-foreground">Foto Profil (Opsional)</span>
                <input id="avatar-upload" type="file" class="hidden" @change="handleAvatarChange" accept="image/*" />
                <InputError :message="form.errors.avatar" />
            </div>

            <!-- Responsive Grid Form Inputs (1 col on mobile, 2 col on tablet/desktop) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <!-- Nama Lengkap -->
                <div class="space-y-1.5">
                    <Label for="name" class="text-xs font-semibold text-body dark:text-foreground"> Nama Lengkap </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <User class="h-4 w-4" />
                        </div>
                        <Input
                            id="name"
                            type="text"
                            required
                            autofocus
                            v-model="form.name"
                            placeholder="Contoh: Ahmad Dahlan"
                            class="h-10.5 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.name" />
                </div>

                <!-- Username -->
                <div class="space-y-1.5">
                    <Label for="username" class="text-xs font-semibold text-body dark:text-foreground"> Username </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <User class="h-4 w-4" />
                        </div>
                        <Input
                            id="username"
                            type="text"
                            required
                            v-model="form.username"
                            placeholder="username_anda"
                            class="h-10.5 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.username" />
                </div>

                <!-- Email -->
                <div class="space-y-1.5">
                    <Label for="email" class="text-xs font-semibold text-body dark:text-foreground"> Alamat Email </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <Mail class="h-4 w-4" />
                        </div>
                        <Input
                            id="email"
                            type="email"
                            required
                            autocomplete="email"
                            v-model="form.email"
                            placeholder="nama@email.com"
                            class="h-10.5 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.email" />
                </div>

                <!-- Dropdown Institusi / Ranting / Cabang -->
                <div class="space-y-1.5">
                    <Label for="institution_id" class="text-xs font-semibold text-body dark:text-foreground"> Institusi / Ortom / AUM </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <Building class="h-4 w-4" />
                        </div>
                        <select
                            id="institution_id"
                            v-model="form.institution_id"
                            required
                            class="flex h-10.5 w-full items-center justify-between rounded-[10px] border border-line bg-surface pr-3 pl-9.5 text-sm text-body shadow-2xs transition-colors focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-surface dark:text-foreground"
                        >
                            <option :value="null" disabled>Pilih institusi Anda...</option>
                            <option v-for="institution in institutions" :key="institution.id" :value="institution.id">
                                {{ institution.name }}
                            </option>
                        </select>
                    </div>
                    <InputError :message="form.errors.institution_id" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <Label for="password" class="text-xs font-semibold text-body dark:text-foreground"> Password </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <Lock class="h-4 w-4" />
                        </div>
                        <Input
                            id="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            v-model="form.password"
                            placeholder="Minimal 8 karakter"
                            class="h-10.5 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Password Confirmation -->
                <div class="space-y-1.5">
                    <Label for="password_confirmation" class="text-xs font-semibold text-body dark:text-foreground"> Konfirmasi Password </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <KeyRound class="h-4 w-4" />
                        </div>
                        <Input
                            id="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            v-model="form.password_confirmation"
                            placeholder="Ulangi password"
                            class="h-10.5 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.password_confirmation" />
                </div>
            </div>

            <!-- Submit Button -->
            <Button
                type="submit"
                class="ui-transition ui-press mt-2 h-11 w-full gap-2 rounded-[10px] bg-accent-green font-semibold text-white shadow-md shadow-brand/20 hover:bg-accent-green-hover hover:shadow-lg hover:shadow-accent-green/25"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Daftar Akun Sekarang</span>
                <ArrowRight v-if="!form.processing" class="h-4 w-4" />
            </Button>

            <!-- Login Link -->
            <div class="border-t border-line pt-4 text-center text-xs text-muted-foreground sm:text-sm dark:border-line dark:text-muted-foreground">
                Sudah memiliki akun terdaftar?
                <TextLink :href="route('login')" class="font-semibold text-institutional hover:underline dark:text-institutional">
                    Masuk di sini
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>
