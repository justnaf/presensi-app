<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    Building,
    Camera,
    CheckCircle2,
    KeyRound,
    LoaderCircle,
    Lock,
    Mail,
    User,
} from 'lucide-vue-next';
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
    <AuthBase
        title="Daftar Akun Baru"
        description="Lengkapi formulir di bawah ini untuk membuat akun SINTESA PDM"
        max-width="max-w-xl"
    >
        <Head title="Pendaftaran Akun - SINTESA PDM" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <!-- Bagian Input Avatar dengan Pratinjau -->
            <div class="flex flex-col items-center justify-center gap-2">
                <Label for="avatar-upload" class="group relative cursor-pointer">
                    <div class="relative h-24 w-24 overflow-hidden rounded-full ring-4 ring-indigo-500/20 transition-all duration-200 group-hover:ring-indigo-500">
                        <img v-if="avatarPreview" :src="avatarPreview" alt="Avatar Preview" class="h-full w-full object-cover" />
                        <div v-else class="flex h-full w-full items-center justify-center bg-indigo-50 text-indigo-500 dark:bg-slate-800 dark:text-slate-400">
                            <User class="h-10 w-10" />
                        </div>
                        <div
                            class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900/60 opacity-0 backdrop-blur-2xs transition-opacity duration-200 group-hover:opacity-100"
                        >
                            <Camera class="h-5 w-5 text-white" />
                            <span class="mt-1 text-[10px] font-semibold text-white">Unggah</span>
                        </div>
                    </div>
                </Label>
                <span class="text-xs text-slate-500 dark:text-slate-400">Foto Profil (Opsional)</span>
                <input id="avatar-upload" type="file" class="hidden" @change="handleAvatarChange" accept="image/*" />
                <InputError :message="form.errors.avatar" />
            </div>

            <!-- Responsive Grid Form Inputs (1 col on mobile, 2 col on tablet/desktop) -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <!-- Nama Lengkap -->
                <div class="space-y-1.5">
                    <Label for="name" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Nama Lengkap
                    </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <User class="h-4 w-4" />
                        </div>
                        <Input
                            id="name"
                            type="text"
                            required
                            autofocus
                            v-model="form.name"
                            placeholder="Contoh: Ahmad Dahlan"
                            class="h-10.5 rounded-xl pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.name" />
                </div>

                <!-- Username -->
                <div class="space-y-1.5">
                    <Label for="username" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Username
                    </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <User class="h-4 w-4" />
                        </div>
                        <Input
                            id="username"
                            type="text"
                            required
                            v-model="form.username"
                            placeholder="username_anda"
                            class="h-10.5 rounded-xl pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.username" />
                </div>

                <!-- Email -->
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
                            required
                            autocomplete="email"
                            v-model="form.email"
                            placeholder="nama@email.com"
                            class="h-10.5 rounded-xl pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.email" />
                </div>

                <!-- Dropdown Institusi / Ranting / Cabang -->
                <div class="space-y-1.5">
                    <Label for="institution_id" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Institusi / Ortom / AUM
                    </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <Building class="h-4 w-4" />
                        </div>
                        <select
                            id="institution_id"
                            v-model="form.institution_id"
                            required
                            class="flex h-10.5 w-full items-center justify-between rounded-xl border border-slate-200 bg-white pl-9.5 pr-3 text-sm text-slate-800 shadow-2xs transition-colors focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200"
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
                    <Label for="password" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Password
                    </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <Lock class="h-4 w-4" />
                        </div>
                        <Input
                            id="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            v-model="form.password"
                            placeholder="Minimal 8 karakter"
                            class="h-10.5 rounded-xl pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Password Confirmation -->
                <div class="space-y-1.5">
                    <Label for="password_confirmation" class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                        Konfirmasi Password
                    </Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <KeyRound class="h-4 w-4" />
                        </div>
                        <Input
                            id="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            v-model="form.password_confirmation"
                            placeholder="Ulangi password"
                            class="h-10.5 rounded-xl pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.password_confirmation" />
                </div>
            </div>

            <!-- Submit Button -->
            <Button
                type="submit"
                class="mt-2 h-11 w-full gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 font-semibold text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-indigo-600 hover:shadow-lg hover:shadow-indigo-500/30 active:scale-[0.99]"
                :disabled="form.processing"
            >
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                <span>Daftar Akun Sekarang</span>
                <ArrowRight v-if="!form.processing" class="h-4 w-4" />
            </Button>

            <!-- Login Link -->
            <div class="border-t border-slate-100 pt-4 text-center text-xs text-slate-500 sm:text-sm dark:border-slate-800 dark:text-slate-400">
                Sudah memiliki akun terdaftar?
                <TextLink :href="route('login')" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">
                    Masuk di sini
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>
