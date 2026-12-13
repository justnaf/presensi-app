<script setup lang="ts">
// Impor dari Vue & Inertia
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import L, { LatLng, Map, Marker } from 'leaflet'; // Impor Leaflet
import { ArrowLeft, Clock, Image, Plus, Sparkles, Trash2, Upload } from 'lucide-vue-next';
import { computed, onMounted, ref, watch } from 'vue';

// Impor ikon Leaflet secara langsung untuk memperbaiki path
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

// Impor Layout, Composable & Tipe
import useSweetAlert from '@/composables/useSweetAlert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, FlashProps } from '@/types';

// Konfigurasi ulang path ikon default Leaflet
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

//================================================================
// DEFINISI TIPE LOKAL
//================================================================
interface EventCategory {
    id: number;
    name: string;
}

interface Rundown {
    title: string;
    start_time: string;
    end_time: string;
    description: string | null;
}

interface EventData {
    id: number;
    name: string;
    description: string | null;
    about: string | null;
    location_name: string | null;
    location_url: string | null;
    longitude: number | null;
    latitude: number | null;
    speaker: string | null;
    poster_image: string | null;
    max_attendees: number;
    start_date: string;
    end_date: string;
    category_id: number | null;
    type: string;
    attendance_mode: 'ticketing' | 'barcode';
    rundowns: Rundown[];
}

interface PageProps {
    event?: EventData; // event bersifat opsional (ada saat edit)
    categories: EventCategory[];
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();

// `isUpdating` secara cerdas memeriksa apakah data 'event' dikirim dari controller.
// Ini adalah kunci yang membedakan mode 'Edit' dan 'Create'.
const isUpdating = computed(() => !!props.event);

const { success, error } = useSweetAlert();
const page = usePage();

watch(
    () => page.props as FlashProps,
    (flash) => {
        if (flash.flash?.success) success(flash.flash.success);
        if (flash.flash?.error) error(flash.flash.error);
    },
    { deep: true },
);

//----------------------------------------------------------------
// FORM STATE
//----------------------------------------------------------------
const form = useForm({
    _method: isUpdating.value ? 'PUT' : 'POST',
    name: props.event?.name ?? '',
    description: props.event?.description ?? '',
    about: props.event?.about ?? '',
    location_name: props.event?.location_name ?? '',
    location_url: props.event?.location_url ?? '',
    longitude: props.event?.longitude ?? null,
    latitude: props.event?.latitude ?? null,
    speaker: props.event?.speaker ?? '',
    poster_image: null as File | null,
    max_attendees: props.event?.max_attendees ?? 0,
    start_date: props.event?.start_date ?? '',
    end_date: props.event?.end_date ?? '',
    category_id: props.event?.category_id ?? null,
    type: props.event?.type ?? '',
    attendance_mode: props.event?.attendance_mode ?? 'ticketing',
    // Inisialisasi rundown sebagai array kosong jika membuat baru
    rundowns: (props.event?.rundowns ?? []) as any[],
});

const posterPreview = ref<string | null>(props.event?.poster_image ? `/storage/${props.event.poster_image}` : null);

function handleImageUpload(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.poster_image = file;
        posterPreview.value = URL.createObjectURL(file);
    }
}

//----------------------------------------------------------------
// LOGIKA RUNDOWN
//----------------------------------------------------------------
const addRundown = () => {
    form.rundowns.push({
        title: '',
        start_time: '',
        end_time: '',
        description: '',
    });
};

const removeRundown = (index: number) => {
    form.rundowns.splice(index, 1);
};

//----------------------------------------------------------------
// LOGIKA PETA LEAFLET
//----------------------------------------------------------------
let map: Map | null = null;
let marker: Marker | null = null;
const defaultCoords: LatLng = new LatLng(-7.339665, 110.501534); // Titik default (Secang, Jateng)

const initMap = () => {
    // Pengecekan `!= null` memastikan koordinat 0 tetap valid
    const initialCoords = form.latitude != null && form.longitude != null ? new LatLng(form.latitude, form.longitude) : defaultCoords;

    map = L.map('map-container').setView(initialCoords, 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    marker = L.marker(initialCoords, { draggable: true }).addTo(map);

    marker.on('dragend', (event) => {
        const position = event.target.getLatLng();
        form.latitude = position.lat;
        form.longitude = position.lng;
    });

    map.on('click', (event) => {
        const position = event.latlng;
        marker?.setLatLng(position);
        form.latitude = position.lat;
        form.longitude = position.lng;
    });
};

// Watcher untuk menyinkronkan input manual Lat/Lng ke peta
watch([() => form.latitude, () => form.longitude], ([newLat, newLng]) => {
    if (newLat != null && newLng != null && marker) {
        const newPos = new LatLng(newLat, newLng);
        if (!marker.getLatLng().equals(newPos)) {
            marker.setLatLng(newPos);
            map?.panTo(newPos);
        }
    }
});

onMounted(() => {
    initMap();
});

//----------------------------------------------------------------
// SUBMIT & DATA LAIN
//----------------------------------------------------------------
const submit = () => {
    const url = isUpdating.value ? route('admin.events.update', props.event!.id) : route('admin.events.store');
    form.post(url, {
        onError: () => {
            error('Terdapat kesalahan pada input Anda. Silakan periksa kembali.');
        },
    });
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Manajemen Event', href: route('admin.events.index') },
    { title: isUpdating.value ? 'Edit Event' : 'Tambah Event', href: '#' },
];
</script>

<template>
    <Head>
        <title>{{ isUpdating ? 'Edit Event' : 'Tambah Event' }}</title>
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
            crossorigin=""
        />
    </Head>

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6">
            <!-- Header Card -->
            <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm dark:border-line dark:bg-surface">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-tint px-3 py-1 text-xs font-semibold text-institutional dark:bg-tint dark:text-institutional"
                        >
                            <Sparkles class="h-3.5 w-3.5" />
                            {{ isUpdating ? 'Perbarui Data Acara' : 'Buat Acara Baru' }}
                        </div>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight text-brand dark:text-white">
                            {{ isUpdating ? 'Edit Event: ' + form.name : 'Tambah Event Baru' }}
                        </h1>
                        <p class="text-sm text-muted-foreground dark:text-muted-foreground">
                            {{
                                isUpdating
                                    ? 'Perbarui rincian, waktu pelaksanaan, lokasi, dan jadwal sesi acara.'
                                    : 'Lengkapi formulir berikut untuk mempublikasikan agenda kegiatan baru.'
                            }}
                        </p>
                    </div>

                    <Link
                        :href="route('admin.events.index')"
                        class="inline-flex items-center gap-2 rounded-[10px] border border-line bg-surface px-4 py-2.5 text-xs font-semibold text-body shadow-2xs transition hover:bg-canvas hover:text-brand dark:border-line dark:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Kembali ke Event
                    </Link>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Section 1: Detail Utama -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm sm:p-8 dark:border-line dark:bg-surface">
                    <div class="border-b border-line pb-4 dark:border-line">
                        <h2 class="text-lg font-bold text-brand dark:text-white">1. Informasi Utama Event</h2>
                        <p class="text-xs text-muted-foreground dark:text-muted-foreground">Judul, kategori, deskripsi, dan poster resmi kegiatan.</p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label
                                for="name"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Nama Event <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                id="name"
                                placeholder="Contoh: Seminar Nasional Transformasi Digital"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                required
                            />
                            <p v-if="form.errors.name" class="mt-1.5 text-xs text-red-500">{{ form.errors.name }}</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label
                                for="category_id"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Kategori
                            </label>
                            <select
                                v-model="form.category_id"
                                id="category_id"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            >
                                <option :value="null">-- Pilih Kategori --</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="mt-1.5 text-xs text-red-500">{{ form.errors.category_id }}</p>
                        </div>

                        <div class="sm:col-span-6">
                            <label
                                for="description"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Deskripsi Singkat
                            </label>
                            <textarea
                                v-model="form.description"
                                id="description"
                                rows="3"
                                placeholder="Ringkasan singkat mengenai acara..."
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-1.5 text-xs text-red-500">{{ form.errors.description }}</p>
                        </div>

                        <div class="sm:col-span-6">
                            <label
                                for="about"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Tentang Event (Detail Lengkap)
                            </label>
                            <textarea
                                v-model="form.about"
                                id="about"
                                rows="5"
                                placeholder="Penjelasan rinci mengenai agenda, latar belakang, dan materi yang dibawakan..."
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            ></textarea>
                            <p v-if="form.errors.about" class="mt-1.5 text-xs text-red-500">{{ form.errors.about }}</p>
                        </div>

                        <!-- Poster Event -->
                        <div class="sm:col-span-6">
                            <label class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground">
                                Poster Event
                            </label>
                            <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div
                                    class="relative flex h-32 w-32 shrink-0 items-center justify-center overflow-hidden rounded-[10px] border-2 border-dashed border-line bg-canvas dark:border-line dark:bg-secondary"
                                >
                                    <img
                                        loading="lazy"
                                        decoding="async"
                                        v-if="posterPreview"
                                        :src="posterPreview"
                                        class="h-full w-full object-cover"
                                    />
                                    <div v-else class="flex flex-col items-center justify-center text-muted-foreground">
                                        <Image class="h-8 w-8 text-muted-foreground dark:text-body" />
                                        <span class="mt-1 text-[10px]">Belum Ada</span>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label
                                        class="inline-flex cursor-pointer items-center gap-2 self-start rounded-[10px] border border-line bg-surface px-4 py-2 text-xs font-semibold text-body shadow-2xs transition hover:bg-canvas dark:border-line dark:bg-secondary dark:text-foreground dark:hover:bg-secondary"
                                    >
                                        <Upload class="h-4 w-4 text-institutional" />
                                        <span>Pilih File Gambar</span>
                                        <input @change="handleImageUpload" type="file" accept="image/*" class="hidden" />
                                    </label>
                                    <span class="text-xs text-muted-foreground">Format: JPG, PNG, WEBP (Maksimal 2MB)</span>
                                    <p v-if="form.errors.poster_image" class="text-xs text-red-500">{{ form.errors.poster_image }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Pelaksanaan & Tiket -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm sm:p-8 dark:border-line dark:bg-surface">
                    <div class="border-b border-line pb-4 dark:border-line">
                        <h2 class="text-lg font-bold text-brand dark:text-white">2. Detail Pelaksanaan & Mode Tiket</h2>
                        <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                            Waktu pelaksanaan, pembicara, kuota peserta, dan metode absensi.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label
                                for="start_date"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.start_date"
                                type="date"
                                id="start_date"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                required
                            />
                            <p v-if="form.errors.start_date" class="mt-1.5 text-xs text-red-500">{{ form.errors.start_date }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="end_date"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.end_date"
                                type="date"
                                id="end_date"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                required
                            />
                            <p v-if="form.errors.end_date" class="mt-1.5 text-xs text-red-500">{{ form.errors.end_date }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="type"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Tipe Event <span class="text-red-500">*</span>
                            </label>
                            <input
                                v-model="form.type"
                                type="text"
                                id="type"
                                placeholder="Contoh: Seminar, Pelatihan, Rapat Kerja"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                required
                            />
                            <p v-if="form.errors.type" class="mt-1.5 text-xs text-red-500">{{ form.errors.type }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="speaker"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Pembicara / Narasumber
                            </label>
                            <input
                                v-model="form.speaker"
                                type="text"
                                id="speaker"
                                placeholder="Contoh: Dr. Haedar Nashir, M.Si"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.speaker" class="mt-1.5 text-xs text-red-500">{{ form.errors.speaker }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="max_attendees"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Kapasitas Maksimal (0 = Tanpa Batas)
                            </label>
                            <input
                                v-model="form.max_attendees"
                                type="number"
                                id="max_attendees"
                                min="0"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.max_attendees" class="mt-1.5 text-xs text-red-500">{{ form.errors.max_attendees }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="attendance_mode"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Mode Kehadiran
                            </label>
                            <select
                                v-model="form.attendance_mode"
                                id="attendance_mode"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            >
                                <option value="ticketing">Ticketing (Tiket Unik per Partisipan)</option>
                                <option value="barcode">Barcode (Pindai Barcode / QR Code Statis)</option>
                            </select>
                            <p v-if="form.errors.attendance_mode" class="mt-1.5 text-xs text-red-500">{{ form.errors.attendance_mode }}</p>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Lokasi & Geotagging -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm sm:p-8 dark:border-line dark:bg-surface">
                    <div class="border-b border-line pb-4 dark:border-line">
                        <h2 class="text-lg font-bold text-brand dark:text-white">3. Lokasi Event & Peta Interaktif</h2>
                        <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                            Tentukan nama venue dan koordinat GPS untuk navigasi peserta.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-6">
                        <div class="sm:col-span-3">
                            <label
                                for="location_name"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Nama Tempat / Venue
                            </label>
                            <input
                                v-model="form.location_name"
                                type="text"
                                id="location_name"
                                placeholder="Contoh: Auditorium KH. Ahmad Dahlan"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.location_name" class="mt-1.5 text-xs text-red-500">{{ form.errors.location_name }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="location_url"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Tautan Peta / Google Maps (Opsional)
                            </label>
                            <input
                                v-model="form.location_url"
                                type="url"
                                id="location_url"
                                placeholder="https://maps.app.goo.gl/..."
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.location_url" class="mt-1.5 text-xs text-red-500">{{ form.errors.location_url }}</p>
                        </div>

                        <div class="sm:col-span-6">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground">
                                    Pilih Titik di Peta (Geser pin marker atau klik pada peta)
                                </label>
                                <span class="text-xs font-medium text-institutional dark:text-institutional">Pin dapat digeser secara bebas</span>
                            </div>
                            <div
                                id="map-container"
                                class="z-0 mt-2 h-80 w-full overflow-hidden rounded-[10px] border border-line shadow-inner dark:border-line"
                            ></div>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="latitude"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Latitude
                            </label>
                            <input
                                v-model="form.latitude"
                                type="number"
                                step="any"
                                id="latitude"
                                placeholder="-7.339665"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 font-mono text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.latitude" class="mt-1.5 text-xs text-red-500">{{ form.errors.latitude }}</p>
                        </div>

                        <div class="sm:col-span-3">
                            <label
                                for="longitude"
                                class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                            >
                                Longitude
                            </label>
                            <input
                                v-model="form.longitude"
                                type="number"
                                step="any"
                                id="longitude"
                                placeholder="110.501534"
                                class="mt-2 block w-full rounded-[10px] border border-line bg-canvas px-3.5 py-2.5 font-mono text-sm text-brand transition focus:border-institutional focus:bg-surface focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                            />
                            <p v-if="form.errors.longitude" class="mt-1.5 text-xs text-red-500">{{ form.errors.longitude }}</p>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Jadwal Acara (Rundown) -->
                <div class="rounded-[10px] border border-line/80 bg-surface p-6 shadow-sm sm:p-8 dark:border-line dark:bg-surface">
                    <div class="flex flex-col gap-3 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between dark:border-line">
                        <div>
                            <h2 class="text-lg font-bold text-brand dark:text-white">4. Susunan Acara (Rundown)</h2>
                            <p class="text-xs text-muted-foreground dark:text-muted-foreground">
                                Atur sesi kegiatan, waktu mulai, dan waktu berakhir.
                            </p>
                        </div>
                        <button
                            @click="addRundown"
                            type="button"
                            class="inline-flex items-center gap-2 self-start rounded-[10px] bg-accent-green px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-accent-green-hover"
                        >
                            <Plus class="h-4 w-4" />
                            Tambah Sesi
                        </button>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div
                            v-if="form.rundowns.length === 0"
                            class="flex flex-col items-center justify-center rounded-[10px] border border-dashed border-line p-8 text-center dark:border-line"
                        >
                            <Clock class="h-8 w-8 text-muted-foreground dark:text-body" />
                            <p class="mt-2 text-sm font-medium text-muted-foreground dark:text-muted-foreground">
                                Belum ada jadwal sesi yang ditambahkan.
                            </p>
                            <p class="text-xs text-muted-foreground">Klik tombol "Tambah Sesi" di atas untuk menambahkan jadwal acara.</p>
                        </div>

                        <div
                            v-for="(rundown, index) in form.rundowns"
                            :key="index"
                            class="rounded-[10px] border border-line/80 bg-canvas/50 p-5 transition hover:border-line dark:border-line dark:bg-secondary/40 dark:hover:border-line"
                        >
                            <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-12">
                                <div class="sm:col-span-5">
                                    <label
                                        :for="`rundown_title_${index}`"
                                        class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                                    >
                                        Judul Sesi <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="rundown.title"
                                        type="text"
                                        :id="`rundown_title_${index}`"
                                        placeholder="Contoh: Registrasi & Pembukaan Acara"
                                        class="mt-2 block w-full rounded-[10px] border border-line bg-surface px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                        required
                                    />
                                </div>
                                <div class="sm:col-span-3">
                                    <label
                                        :for="`rundown_start_${index}`"
                                        class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                                    >
                                        Waktu Mulai <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="rundown.start_time"
                                        type="datetime-local"
                                        :id="`rundown_start_${index}`"
                                        class="mt-2 block w-full rounded-[10px] border border-line bg-surface px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                        required
                                    />
                                </div>
                                <div class="sm:col-span-3">
                                    <label
                                        :for="`rundown_end_${index}`"
                                        class="block text-xs font-semibold tracking-wider text-muted-foreground uppercase dark:text-muted-foreground"
                                    >
                                        Waktu Selesai <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        v-model="rundown.end_time"
                                        type="datetime-local"
                                        :id="`rundown_end_${index}`"
                                        class="mt-2 block w-full rounded-[10px] border border-line bg-surface px-3.5 py-2.5 text-sm text-brand transition focus:border-institutional focus:ring-2 focus:ring-institutional/20 focus:outline-none dark:border-line dark:bg-secondary dark:text-white dark:focus:border-institutional"
                                        required
                                    />
                                </div>
                                <div class="flex items-center justify-end sm:col-span-1">
                                    <button
                                        @click="removeRundown(index)"
                                        type="button"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-[10px] bg-red-50 text-red-600 transition hover:bg-red-100 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/10"
                                        title="Hapus Sesi"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-2 pb-8">
                    <Link
                        :href="route('admin.events.index')"
                        class="rounded-[10px] border border-line bg-surface px-5 py-2.5 text-sm font-semibold text-body shadow-2xs transition hover:bg-canvas dark:border-line dark:bg-secondary dark:text-muted-foreground dark:hover:bg-secondary"
                    >
                        Batal
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-accent-green px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-green-hover hover:shadow-sm disabled:opacity-50"
                    >
                        {{ isUpdating ? 'Perbarui Event' : 'Simpan Event' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
