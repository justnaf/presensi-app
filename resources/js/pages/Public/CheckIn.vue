<script setup lang="ts">
import BaseButton from '@/components/ui/base/BaseButton.vue';
import BaseInput from '@/components/ui/base/BaseInput.vue';
import BaseSelect from '@/components/ui/base/BaseSelect.vue';
import useSweetAlert from '@/composables/useSweetAlert'; // Import your composable
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { LocateFixed, LogIn } from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

//================================================================
// DEFINISI TIPE
//================================================================
interface EventInfo {
    id: number;
    name: string;
}
interface UserInfo {
    id: number;
    name: string;
}
interface Institution {
    id: number;
    name: string;
}
interface StaticQr {
    id: number;
    code: string;
    label: string;
}

interface PageProps {
    event: EventInfo;
    staticQr: StaticQr;
    institutions: Institution[];
    auth: { user: UserInfo | null };
    errors: Record<string, string>; // More generic error type
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();
const page = usePage(); // Use the PageProps type
const { error } = useSweetAlert(); // Get the error function from your composable
const user = computed(() => page.props.auth.user);
const isGuest = ref(!user.value);

const form = useForm({
    name: '',
    is_guest: isGuest.value,
    code: props.staticQr.code,
    event_id: props.event.id,
    institution_id: null as number | null,
    latitude: null as number | null,
    longitude: null as number | null,
});

const submit = () => {
    form.is_guest = isGuest.value;
    form.post(route('public.checkin.process'), {
        preserveScroll: true,
        onError: (errors) => {
            // If there's a general error not tied to a specific field, show a popup
            if (Object.keys(errors).length > 0) {
                const firstError = Object.values(errors)[0];
                error(firstError || 'Terdapat kesalahan pada input Anda. Silakan periksa kembali.');
            }
        },
    });
};

//----------------------------------------------------------------
// LOGIKA GEOLOCATION
//----------------------------------------------------------------
const isLocating = ref(true);
const locationError = ref<string | null>(null);

const getLocation = () => {
    if (!navigator.geolocation) {
        locationError.value = 'Geolocation tidak didukung oleh browser Anda.';
        isLocating.value = false;
        return;
    }

    isLocating.value = true;
    locationError.value = null;

    navigator.geolocation.getCurrentPosition(
        (position) => {
            form.latitude = position.coords.latitude;
            form.longitude = position.coords.longitude;
            isLocating.value = false;
        },
        () => {
            locationError.value = 'Izin lokasi ditolak. Aktifkan untuk melanjutkan.';
            isLocating.value = false;
        },
    );
};

onMounted(() => {
    getLocation();
});

const isSubmitDisabled = computed(() => {
    return form.processing || isLocating.value || !!locationError.value;
});
</script>

<template>
    <Head title="Konfirmasi Kehadiran" />
    <div class="flex min-h-screen items-center justify-center bg-secondary p-4 font-sans dark:bg-surface">
        <div class="w-full max-w-md">
            <div class="space-y-6 rounded-[10px] bg-surface p-8 shadow-2xl dark:bg-secondary">
                <!-- Header -->
                <div class="text-center">
                    <h1 class="text-2xl font-bold text-brand dark:text-foreground">Konfirmasi Kehadiran</h1>
                    <p class="mt-1 text-body dark:text-muted-foreground">
                        untuk event: <span class="font-semibold">{{ event.name }}</span>
                    </p>
                </div>

                <!-- Status Geolocation -->
                <div
                    class="rounded-lg p-3 text-center text-sm"
                    :class="{
                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300': isLocating,
                        'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300': locationError,
                    }"
                >
                    <p v-if="isLocating" class="flex items-center justify-center gap-2">
                        <LocateFixed class="h-4 w-4 animate-pulse" />
                        Mencari lokasi Anda...
                    </p>
                    <p v-if="locationError">{{ locationError }}</p>
                    <!-- Add error display for location fields -->
                    <p v-if="form.errors.latitude" class="mt-1">{{ form.errors.latitude }}</p>
                    <p v-if="form.errors.longitude" class="mt-1">{{ form.errors.longitude }}</p>
                </div>

                <!-- Tampilan jika pengguna sudah login -->
                <div v-if="user && !isGuest" class="rounded-lg bg-tint p-4 text-center dark:bg-tint">
                    <p class="text-sm text-institutional dark:text-brand">Anda akan check-in sebagai:</p>
                    <p class="text-lg font-semibold text-brand dark:text-brand">{{ user.name }}</p>
                    <p class="mt-1 text-xs text-institutional dark:text-institutional">Identitas mengikuti akun yang sedang login.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Form untuk tamu -->
                    <div v-if="isGuest" class="space-y-4">
                        <BaseInput v-model="form.name" label="Nama Lengkap" placeholder="Masukkan nama Anda" required :error="form.errors.name" />

                        <BaseSelect
                            :model-value="form.institution_id"
                            label="Asal Instansi/Lembaga"
                            placeholder="-- Pilih Instansi (Opsional) --"
                            :options="institutions.map((institution) => ({ value: institution.id, label: institution.name }))"
                            :error="form.errors.institution_id"
                            @update:model-value="form.institution_id = $event ? Number($event) : null"
                        />

                        <button
                            v-if="user"
                            type="button"
                            class="ui-transition mt-2 text-xs text-institutional hover:underline"
                            @click="isGuest = false"
                        >
                            Kembali untuk check-in sebagai {{ user.name }}.
                        </button>
                    </div>

                    <div>
                        <BaseButton type="submit" block size="lg" :loading="form.processing" :disabled="isSubmitDisabled">
                            <template #icon><LogIn class="size-5" /></template>
                            Konfirmasi Kehadiran
                        </BaseButton>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
