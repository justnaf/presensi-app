<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { List, Plus, Printer, RefreshCw, Trash2 } from 'lucide-vue-next';
import QRCode from 'qrcode';
import { h, ref, watch } from 'vue';
import { renderToString } from 'vue/server-renderer';

//================================================================
// TIPE LOKAL
//================================================================
interface StaticQr {
    id: number;
    label: string;
    code: string;
    expires_at?: string | null;
}
interface EventInfo {
    id: number;
    name: string;
    static_qrs?: StaticQr[];
}
interface PageProps {
    events: EventInfo[];
    selectedEvent: EventInfo | null;
    filters: { event_id: string | null };
}

//----------------------------------------------------------------
// SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();
const { confirmDelete } = useSweetAlert();

const selectedEventId = ref(props.filters.event_id || '');

const form = useForm({ label: '', expires_at: '' });

const escapeHtml = (value: string): string =>
    value.replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char] as string);

// Build the check-in URL from the current origin instead of APP_URL so printed
// QR codes work when the app is opened through a LAN IP or another domain.
const checkInUrl = (qr: StaticQr): string => new URL(route('public.checkin.form', { code: qr.code }, false), window.location.origin).toString();

//----------------------------------------------------------------
// FUNGSI
//----------------------------------------------------------------
const submitNewQr = () => {
    if (!props.selectedEvent) return;
    form.post(route('admin.events.static-qrs.store', props.selectedEvent.id), {
        onSuccess: () => form.reset(),
        preserveScroll: true,
    });
};

const generateQr = (qr: StaticQr) => {
    const canvas = document.getElementById(`qr-canvas-${qr.id}`);
    const url = checkInUrl(qr);
    if (canvas) {
        QRCode.toCanvas(canvas, url, { width: 150, margin: 1, color: { dark: '#005A2B', light: '#FFFFFF' } });
    }
};

const deleteQr = (qr: StaticQr) => {
    confirmDelete(() => {
        router.delete(route('admin.events.static-qrs.destroy', { staticQr: qr.id }), {
            preserveScroll: true,
        });
    });
};

const regenerateQr = (qr: StaticQr) => {
    router.post(
        route('admin.events.static-qrs.regenerate', { staticQr: qr.id }),
        {},
        {
            preserveScroll: true,
        },
    );
};

const isExpired = (qr: StaticQr): boolean => {
    return !!qr.expires_at && new Date(qr.expires_at).getTime() < Date.now();
};

const formatExpiry = (qr: StaticQr): string => {
    if (!qr.expires_at) return 'Tanpa kedaluwarsa';
    return new Date(qr.expires_at).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    });
};

const printQrCode = async (qr: StaticQr, event: EventInfo) => {
    const qrCodeUrl = await QRCode.toDataURL(checkInUrl(qr), {
        width: 380,
        margin: 2,
        errorCorrectionLevel: 'H',
    });
    const appLogoHtml = await renderToString(h(AppLogoIcon));
    openPrintWindow(
        `
        <div class="ticket">
            <div class="header">
                <div class="logo">${appLogoHtml}</div>
                <h1>${escapeHtml(event.name)}</h1>
            </div>
            <div class="main-content">
                <img loading="lazy" decoding="async" src="${qrCodeUrl}" alt="QR Code" />
                <h2>${escapeHtml(qr.label)}</h2>
            </div>
        </div>
    `,
        `Cetak QR Code - ${qr.label}`,
    );
};

// --- START: Fungsi Cetak Semua ---
const printAllQrCodes = async (qrs: StaticQr[], event: EventInfo) => {
    if (!qrs || qrs.length === 0) return;

    const appLogoHtml = await renderToString(h(AppLogoIcon));

    // Generate all QR code data URLs in parallel for better performance
    const qrCodePromises = qrs.map((qr) =>
        QRCode.toDataURL(checkInUrl(qr), {
            width: 380,
            margin: 2,
            errorCorrectionLevel: 'H',
        }),
    );
    const qrCodeUrls = await Promise.all(qrCodePromises);

    // Build the HTML for all tickets
    const allTicketsHtml = qrs
        .map(
            (qr, index) => `
        <div class="ticket">
            <div class="header">
                <div class="logo">${appLogoHtml}</div>
                <h1>${escapeHtml(event.name)}</h1>
            </div>
            <div class="main-content">
                <img loading="lazy" decoding="async" src="${qrCodeUrls[index]}" alt="QR Code" />
                <h2>${escapeHtml(qr.label)}</h2>
            </div>
        </div>
    `,
        )
        .join('');

    openPrintWindow(allTicketsHtml, `Cetak Semua QR - ${event.name}`, true);
};
// --- END: Fungsi Cetak Semua ---

// Helper function to create and manage the print window
const openPrintWindow = (content: string, title: string, isBulk: boolean = false) => {
    const printContent = `
        <html>
            <head>
                <title>${escapeHtml(title)}</title>
                <style>
                    @page {
                        size: A6;
                        margin: 0;
                    }
                    * {
                        box-sizing: border-box;
                    }
                    body {
                        margin: 0;
                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                        ${isBulk ? '' : 'display: flex; align-items: center; justify-content: center; width: 10.5cm; height: 14.8cm;'}
                    }
                    .ticket {
                        padding: 0.5cm;
                        width: 10.5cm;
                        height: 14.8cm;
                        display: flex;
                        flex-direction: column;
                        justify-content: space-between;
                        border: 1px solid #ddd;
                        page-break-after: always;
                    }
                    .ticket:last-child {
                        page-break-after: auto;
                    }
                    .header {
                        display: flex; align-items: center; gap: 12px;
                        border-bottom: 1px solid #ddd; padding-bottom: 12px; flex-shrink: 0;
                    }
                    .header .logo { width: 40px; height: 40px; flex-shrink: 0; }
                    .header h1 { font-size: 14px; margin: 0; color: #333; text-align: left; line-height: 1.3; }
                    .main-content {
                        flex-grow: 1; display: flex; flex-direction: column;
                        align-items: center; justify-content: center; padding: 12px 0;
                    }
                    .main-content img { max-width: 90%; height: auto; }
                    .main-content h2 { font-size: 22px; font-weight: bold; margin: 12px 0 0 0; color: #000; }
                </style>
            </head>
            <body>
                ${content}
            </body>
        </html>
    `;

    const printWindow = window.open('', '_blank');
    if (printWindow) {
        printWindow.document.write(printContent);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 250);
    }
};

//----------------------------------------------------------------
// WATCHER & DATA
//----------------------------------------------------------------
watch(selectedEventId, (newEventId) => {
    router.get(
        route('admin.events.static-qrs.index'),
        { event_id: newEventId },
        {
            preserveState: true,
            replace: true,
        },
    );
});

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Manajemen Event', href: route('admin.events.index') },
    { title: 'QR Code Statis', href: route('admin.events.static-qrs.index') },
];
</script>

<template>
    <Head title="Manajemen QR Code Statis" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <!-- Header Card & Event Selector -->
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <div class="flex flex-col gap-2">
                    <div
                        class="inline-flex items-center gap-1.5 self-start rounded-full bg-tint px-3 py-1 text-xs font-semibold text-institutional dark:bg-tint dark:text-institutional"
                    >
                        <List class="h-3.5 w-3.5" />
                        Check-in Pos / Pintu Masuk
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight text-brand dark:text-white">Manajemen QR Code Statis</h1>
                    <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                        Buat dan cetak QR Code statis untuk ditempel pada meja registrasi atau gerbang masuk acara.
                    </p>
                </div>

                <div class="mt-6 max-w-md border-t border-line pt-6 dark:border-line/80">
                    <label
                        for="event-select"
                        class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                    >
                        Pilih Event untuk Dikelola
                    </label>
                    <select
                        v-model="selectedEventId"
                        id="event-select"
                        class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                    >
                        <option value="">-- Silakan Pilih Event --</option>
                        <option v-for="event in events" :key="event.id" :value="event.id">{{ event.name }}</option>
                    </select>
                </div>
            </div>

            <!-- Content when event is selected -->
            <div v-if="selectedEvent" class="space-y-6">
                <!-- Create New QR Card -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                    <h2 class="text-base font-bold text-brand dark:text-white">
                        Buat QR Code Baru: <span class="text-institutional dark:text-institutional">{{ selectedEvent.name }}</span>
                    </h2>
                    <p class="mt-1 text-xs text-muted-foreground dark:text-muted-foreground">
                        Beri label identifikasi (misal: "Pintu Masuk Utama", "Meja Registrasi A").
                    </p>

                    <form @submit.prevent="submitNewQr" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                        <div class="flex-grow">
                            <label
                                for="label"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Label QR Code
                            </label>
                            <input
                                v-model="form.label"
                                id="label"
                                type="text"
                                placeholder="Contoh: Meja Registrasi Barat"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                required
                            />
                            <p v-if="form.errors.label" class="mt-1.5 text-xs text-red-500">
                                {{ form.errors.label }}
                            </p>
                        </div>
                        <div class="sm:w-64">
                            <label
                                for="expires_at"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Kedaluwarsa (opsional)
                            </label>
                            <input
                                v-model="form.expires_at"
                                id="expires_at"
                                type="datetime-local"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.expires_at" class="mt-1.5 text-xs text-red-500">
                                {{ form.errors.expires_at }}
                            </p>
                        </div>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-accent-green px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-accent-green-hover hover:shadow-md disabled:opacity-50"
                        >
                            <Plus class="h-4 w-4" />
                            Buat QR Code
                        </button>
                    </form>
                </div>

                <!-- QR Codes List Card -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-brand dark:text-white">Daftar QR Code Tersedia</h2>
                            <p class="text-xs text-muted-foreground dark:text-muted-foreground">Cetak kode untuk dipajang di lokasi kehadiran.</p>
                        </div>

                        <!-- Print All Button -->
                        <button
                            v-if="selectedEvent.static_qrs && selectedEvent.static_qrs.length > 0"
                            @click="printAllQrCodes(selectedEvent.static_qrs, selectedEvent)"
                            class="inline-flex items-center gap-2 rounded-[10px] bg-gradient-to-r from-institutional to-brand px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:shadow-md hover:brightness-110"
                        >
                            <Printer class="h-4 w-4" />
                            Cetak Semua ({{ selectedEvent.static_qrs.length }})
                        </button>
                    </div>

                    <div
                        v-if="!selectedEvent.static_qrs || selectedEvent.static_qrs.length === 0"
                        class="mt-8 flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line p-8 text-center dark:border-line"
                    >
                        <p class="text-sm font-medium text-muted-foreground dark:text-muted-foreground">
                            Belum ada QR Code yang dibuat untuk event ini.
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">Gunakan form di atas untuk membuat QR Code pertama.</p>
                    </div>

                    <div v-else class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="qr in selectedEvent.static_qrs"
                            :key="qr.id"
                            class="flex flex-col items-center rounded-[10px] border border-line/80 bg-canvas/50 p-5 transition hover:border-line hover:shadow-sm dark:border-line dark:bg-secondary/40 dark:hover:border-line"
                        >
                            <h3 class="text-base font-bold text-brand dark:text-white">
                                {{ qr.label }}
                            </h3>

                            <span
                                :class="[
                                    'mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-semibold tracking-wide uppercase',
                                    isExpired(qr)
                                        ? 'bg-red-100 text-red-600 dark:bg-red-500/10 dark:text-red-400'
                                        : 'bg-tint text-accent-green dark:bg-tint dark:text-brand',
                                ]"
                            >
                                {{ isExpired(qr) ? 'Kedaluwarsa' : 'Aktif' }}
                            </span>
                            <p class="mt-1 text-center text-[11px] text-muted-foreground dark:text-muted-foreground">
                                {{ formatExpiry(qr) }}
                            </p>

                            <!-- High-contrast white container for QR canvas -->
                            <div class="mt-3 flex items-center justify-center rounded-[10px] border border-line bg-surface p-3 shadow-2xs">
                                <canvas :id="`qr-canvas-${qr.id}`" @vue:mounted="() => generateQr(qr)" class="max-w-full"></canvas>
                            </div>

                            <p class="mt-3 text-center font-mono text-xs break-all text-muted-foreground dark:text-muted-foreground">
                                {{ qr.code }}
                            </p>

                            <div class="mt-4 flex w-full items-center justify-between border-t border-line/60 pt-3 dark:border-line/60">
                                <button
                                    @click="printQrCode(qr, selectedEvent)"
                                    class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-institutional transition hover:bg-institutional/10 dark:text-institutional dark:hover:bg-institutional/15"
                                >
                                    <Printer class="h-3.5 w-3.5" />
                                    Cetak Tiket
                                </button>
                                <button
                                    @click="regenerateQr(qr)"
                                    class="inline-flex items-center gap-1 rounded-lg px-2 py-1.5 text-xs font-semibold text-gold-ink transition hover:bg-gold-surface dark:text-gold-ink dark:hover:bg-gold-surface"
                                    title="Rotasi kode QR (membuat QR lama tidak berlaku)"
                                >
                                    <RefreshCw class="h-3.5 w-3.5" />
                                    Rotasi
                                </button>
                                <button
                                    @click="deleteQr(qr)"
                                    class="inline-flex items-center gap-1 rounded-lg p-1.5 text-red-500 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/10"
                                    title="Hapus QR Code"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State when no event is selected -->
            <div
                v-else
                class="flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line bg-canvas/50 p-12 text-center dark:border-line dark:bg-surface/40"
            >
                <div
                    class="flex h-16 w-16 items-center justify-center rounded-[10px] bg-tint text-institutional dark:bg-tint dark:text-institutional"
                >
                    <List class="h-8 w-8" />
                </div>
                <h3 class="mt-4 text-base font-semibold text-brand dark:text-white">Pilih Event untuk Memulai</h3>
                <p class="mt-1 text-sm text-muted-foreground dark:text-muted-foreground">
                    Pilih event dari dropdown di atas untuk mengelola daftar QR Code statisnya.
                </p>
            </div>
        </div>
    </AppLayout>
</template>
