<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { Html5QrcodeScanner } from 'html5-qrcode';
import { CameraOff, CheckCircle, Users, XCircle } from 'lucide-vue-next';
import { nextTick, onUnmounted, ref, watch } from 'vue'; // 1. Import nextTick

interface EventInfo {
    id: number;
    name: string;
}
interface PageProps {
    events: EventInfo[];
}

defineProps<PageProps>();

const selectedEvent = ref<EventInfo | null>(null);
const scannerInstance = ref<Html5QrcodeScanner | null>(null);
const scanResult = ref({
    success: false,
    error: false,
    message: '',
    name: '',
});
const isProcessing = ref(false);

const startScanner = () => {
    // Clear any previous scanner instance
    if (scannerInstance.value) {
        scannerInstance.value.clear().catch((err) => console.error('Error clearing scanner:', err));
    }

    const onScanSuccess = (decodedText: string) => {
        if (isProcessing.value || !selectedEvent.value) return;

        isProcessing.value = true;

        axios
            .post(route('admin.events.scan', selectedEvent.value.id), { ticket_code: decodedText })
            .then((response) => {
                scanResult.value = { success: true, error: false, message: response.data.message, name: response.data.attendee_name };
            })
            .catch((error) => {
                scanResult.value = {
                    success: false,
                    error: true,
                    message: error.response?.data?.message || 'Error',
                    name: error.response?.data?.attendee_name || '',
                };
            })
            .finally(() => {
                setTimeout(() => {
                    isProcessing.value = false;
                    scanResult.value = { success: false, error: false, message: '', name: '' };
                }, 3000); // Reset result after 3 seconds
            });
    };

    try {
        const scanner = new Html5QrcodeScanner('qr-reader', { fps: 10, qrbox: { width: 250, height: 250 } }, false);
        scanner.render(onScanSuccess, () => {});
        scannerInstance.value = scanner;
    } catch (e) {
        console.error('Failed to initialize scanner:', e);
    }
};

// 2. FIX: Use nextTick to ensure the DOM is ready before starting the scanner
watch(selectedEvent, (newEvent) => {
    if (newEvent) {
        // Wait for Vue to render the #qr-reader element
        nextTick(() => {
            startScanner();
        });
    } else if (scannerInstance.value) {
        scannerInstance.value.clear().catch((err) => console.error('Error clearing scanner on deselect:', err));
        scannerInstance.value = null;
    }
});

onUnmounted(() => {
    if (scannerInstance.value) {
        scannerInstance.value.clear().catch((error) => {
            console.error('Failed to clear scanner on unmount.', error);
        });
    }
});

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Manajemen Event', href: route('admin.events.index') },
    { title: 'Scanner Kehadiran', href: '#' },
];
</script>

<template>
    <Head title="Scanner Kehadiran" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <div class="mx-auto w-full max-w-2xl">
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 text-center shadow-sm sm:p-8 dark:border-line dark:bg-surface">
                    <!-- Badge & Heading -->
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-tint px-3.5 py-1 text-xs font-semibold text-institutional dark:bg-tint dark:text-institutional"
                    >
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-institutional opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-institutional"></span>
                        </span>
                        Scanner Aktif
                    </div>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-brand dark:text-white">Scanner Kehadiran Event</h1>
                    <p class="mx-auto mt-1 max-w-md text-sm text-muted-foreground dark:text-muted-foreground">
                        Pindai barcode atau QR Code tiket peserta secara langsung menggunakan kamera perangkat Anda.
                    </p>

                    <!-- Event Selector -->
                    <div class="mx-auto mt-6 max-w-md text-left">
                        <label
                            for="event-select"
                            class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                        >
                            Pilih Event untuk Dipindai
                        </label>
                        <select
                            v-model="selectedEvent"
                            id="event-select"
                            class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                        >
                            <option :value="null">-- Silakan Pilih Event --</option>
                            <option v-for="event in events" :key="event.id" :value="event">{{ event.name }}</option>
                        </select>
                    </div>

                    <!-- Scanner Viewport -->
                    <div v-if="selectedEvent" class="mt-8">
                        <div
                            class="relative mx-auto max-w-md overflow-hidden rounded-[10px] border-2 border-line/80 bg-canvas p-2 shadow-inner dark:border-line dark:bg-secondary/50"
                        >
                            <div id="qr-reader" class="w-full overflow-hidden rounded-[10px]"></div>
                        </div>

                        <!-- Feedback Alerts -->
                        <div class="mt-6 min-h-[90px]">
                            <transition
                                enter-active-class="transition ease-out duration-200"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                            >
                                <div
                                    v-if="scanResult.success"
                                    class="border-accent-green/30/80 flex flex-col items-center justify-center rounded-[10px] border bg-tint/80 p-4 text-brand dark:border-accent-green/20 dark:bg-tint dark:text-brand"
                                >
                                    <CheckCircle class="h-10 w-10 text-accent-green dark:text-brand" />
                                    <p class="mt-2 text-sm font-semibold">{{ scanResult.message }}</p>
                                    <p class="text-base font-bold text-brand dark:text-white">{{ scanResult.name }}</p>
                                </div>
                                <div
                                    v-else-if="scanResult.error"
                                    class="flex flex-col items-center justify-center rounded-[10px] border border-red-200/80 bg-red-50/80 p-4 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300"
                                >
                                    <XCircle class="h-10 w-10 text-red-600 dark:text-red-400" />
                                    <p class="mt-2 text-sm font-semibold">{{ scanResult.message }}</p>
                                    <p v-if="scanResult.name" class="text-base font-bold text-brand dark:text-white">{{ scanResult.name }}</p>
                                </div>
                                <div
                                    v-else
                                    class="flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line bg-canvas/50 p-4 text-muted-foreground dark:border-line dark:bg-secondary/30"
                                >
                                    <CameraOff class="h-8 w-8 text-muted-foreground" />
                                    <p class="mt-2 text-xs font-medium text-muted-foreground dark:text-muted-foreground">
                                        Arahkan kamera ke barcode atau QR Code tiket peserta
                                    </p>
                                </div>
                            </transition>
                        </div>
                    </div>

                    <!-- Placeholder when no event is selected -->
                    <div
                        v-else
                        class="mt-8 flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line bg-canvas/50 p-10 text-center dark:border-line dark:bg-surface/40"
                    >
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-[10px] bg-tint text-institutional dark:bg-tint dark:text-institutional"
                        >
                            <Users class="h-7 w-7" />
                        </div>
                        <h3 class="mt-3 text-base font-semibold text-brand dark:text-white">Pilih Event untuk Memulai</h3>
                        <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                            Kamera scanner akan otomatis aktif setelah Anda memilih salah satu event di atas.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
