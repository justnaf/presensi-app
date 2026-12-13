<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, LoaderCircle, Lock, User } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthBase title="Masuk ke Akun Anda" description="Masukkan username dan password terdaftar Anda">
        <Head title="Masuk - SINTESA PDM" />

        <div
            v-if="status"
            class="rounded-[10px] border border-accent-green/20 bg-accent-green/10 p-3 text-center text-sm font-medium text-accent-green dark:text-brand"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-5">
            <div class="space-y-4">
                <!-- Username Input -->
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
                            autofocus
                            :tabindex="1"
                            autocomplete="username"
                            v-model="form.username"
                            placeholder="Masukkan username"
                            class="h-11 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.username" />
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <Label for="password" class="text-xs font-semibold text-body dark:text-foreground"> Password </Label>
                        <TextLink
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs text-institutional hover:underline dark:text-institutional"
                            :tabindex="5"
                        >
                            Lupa password?
                        </TextLink>
                    </div>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-muted-foreground">
                            <Lock class="h-4 w-4" />
                        </div>
                        <Input
                            id="password"
                            type="password"
                            required
                            :tabindex="2"
                            autocomplete="current-password"
                            v-model="form.password"
                            placeholder="••••••••"
                            class="h-11 rounded-[10px] pl-9.5 text-sm"
                        />
                    </div>
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between pt-1">
                    <Label for="remember" class="flex cursor-pointer items-center space-x-2.5 text-xs text-body dark:text-muted-foreground">
                        <Checkbox id="remember" v-model="form.remember" :tabindex="3" class="rounded" />
                        <span>Ingat saya di perangkat ini</span>
                    </Label>
                </div>

                <!-- Submit Button -->
                <Button
                    type="submit"
                    class="ui-transition ui-press mt-2 h-11 w-full gap-2 rounded-[10px] bg-accent-green font-semibold text-white shadow-md shadow-brand/20 hover:bg-accent-green-hover hover:shadow-lg hover:shadow-accent-green/25"
                    :tabindex="4"
                    :disabled="form.processing"
                >
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    <span>Masuk Sekarang</span>
                    <ArrowRight v-if="!form.processing" class="h-4 w-4" />
                </Button>
            </div>

            <!-- Footer Sign Up Link -->
            <div class="border-t border-line pt-4 text-center text-xs text-muted-foreground sm:text-sm dark:border-line dark:text-muted-foreground">
                Belum memiliki akun?
                <TextLink :href="route('register')" class="font-semibold text-institutional hover:underline dark:text-institutional" :tabindex="6">
                    Daftar Akun Baru
                </TextLink>
            </div>
        </form>
    </AuthBase>
</template>
