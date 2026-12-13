<script setup lang="ts">
// Vue & Inertia Imports
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

// Layout & Composables
import PublicLayout from '@/layouts/PublicLayout.vue';
import Swal from 'sweetalert2'; // Import Swal untuk dialog kustom

// Leaflet Imports
import L, { LatLng } from 'leaflet';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';
import 'leaflet/dist/leaflet.css';

// Icon Imports
import { Calendar, CheckCircle, ExternalLink, MapPin, Ticket, User, XCircle } from 'lucide-vue-next';

//================================================================
// TYPE DEFINITIONS
//================================================================
type EventStatus = 'registration' | 'ongoing' | 'completed' | 'draft';
type AttendanceMode = 'ticketing' | 'barcode';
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
    type: string | null;
    about: string | null;
    location_name: string | null;
    location_url: string | null;
    latitude: number | null;
    longitude: number | null;
    speaker: string | null;
    poster_image: string | null;
    start_date: string;
    end_date: string;
    category: EventCategory | null;
    rundowns: Rundown[];
    status: EventStatus;
    attendance_mode: AttendanceMode;
}
// Tambahkan 'auth' ke PageProps
interface UserInfo {
    id: number;
    name: string;
}
interface PageProps {
    event: EventData;
    isRegistered: boolean;
    auth: {
        user: UserInfo | null;
    };
}

//----------------------------------------------------------------
// PROPS & SETUP
//----------------------------------------------------------------
const props = defineProps<PageProps>();
const page = usePage();
const pageUrl = computed(() => window.location.href);
const posterImageUrl = computed(() => {
    if (props.event.poster_image) {
        return `${page.props.ziggy.url}/storage/${props.event.poster_image}`;
    }
    return null;
});

const activeTab = ref('about'); // State for the active tab

// Dapatkan data user dari page props
const user = computed(() => usePage().props.auth.user);

// Leaflet Icon Configuration
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

//----------------------------------------------------------------
// FUNCTIONS
//----------------------------------------------------------------
const joinEvent = () => {
    // Cek jika pengguna belum login
    if (!user.value) {
        Swal.fire({
            title: 'Anda Belum Login',
            text: 'Untuk mendaftar, silakan masuk ke akun Anda atau buat akun baru terlebih dahulu.',
            icon: 'info',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Login',
            denyButtonText: `Buat Akun`,
            cancelButtonText: 'Batal',
            confirmButtonColor: '#04A54F',
            denyButtonColor: '#2C368B',
        }).then((result) => {
            if (result.isConfirmed) {
                router.visit(route('login'));
            } else if (result.isDenied) {
                router.visit(route('register'));
            }
        });
        return;
    }

    // FIX: Use Swal.fire directly for registration confirmation
    Swal.fire({
        title: 'Konfirmasi Pendaftaran',
        text: `Anda akan mendaftar untuk event "${props.event.name}". Lanjutkan?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#04A54F',
        cancelButtonColor: '#64748B',
        confirmButtonText: 'Ya, Daftar!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('user.events.join', props.event.id), {}, { preserveScroll: true });
        }
    });
};

const formatDateRange = (start: string, end: string) =>
    new Date(start).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) +
    (start !== end ? ' - ' + new Date(end).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '');
const formatTime = (dateTimeStr: string) => new Date(dateTimeStr).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

const initMap = () => {
    if (props.event.latitude != null && props.event.longitude != null) {
        const coords = new LatLng(props.event.latitude, props.event.longitude);
        const map = L.map('map-container', { scrollWheelZoom: false }).setView(coords, 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker(coords).addTo(map).bindPopup(`<b>${props.event.name}</b>`).openPopup();
    }
};

onMounted(() => initMap());
</script>

<template>
    <Head :title="event.name">
        <meta property="og:title" :content="event.name" />
        <meta property="og:description" :content="event.description ?? undefined" />
        <meta v-if="posterImageUrl" property="og:image" :content="posterImageUrl" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="630" />
        <meta property="og:url" :content="pageUrl" />
        <meta name="twitter:card" content="summary_large_image" />
    </Head>
    <PublicLayout>
        <!-- START: Jumbotron Section -->
        <div class="bg-canvas0 relative isolate overflow-hidden px-6 py-14 text-center shadow-2xl sm:px-16 sm:py-12 dark:bg-surface"></div>
        <!-- END: Jumbotron Section -->
        <div class="bg-canvas dark:bg-canvas">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-3">
                    <div class="lg:col-span-1">
                        <div class="sticky top-24">
                            <img
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                                v-if="event.poster_image"
                                :src="`/storage/${event.poster_image}`"
                                :alt="event.name"
                                class="aspect-[3/4] w-full rounded-[10px] object-cover shadow-lg"
                            />
                            <div v-else class="flex aspect-[3/4] w-full items-center justify-center rounded-[10px] bg-canvas text-muted-foreground">
                                <Calendar class="size-12" aria-hidden="true" />
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="space-y-6">
                            <span
                                v-if="event.category"
                                class="rounded-full bg-tint px-3 py-1 text-xs font-semibold text-institutional dark:bg-tint dark:text-brand"
                                >{{ event.category.name }}</span
                            >
                            <h1 class="text-3xl font-bold tracking-tight text-brand sm:text-4xl dark:text-white">
                                {{ event.name }}
                            </h1>
                            <p class="text-lg text-body dark:text-muted-foreground">
                                {{ event.description }}
                            </p>
                        </div>

                        <div class="mt-8 space-y-4 rounded-lg border border-line bg-surface p-6 dark:border-line dark:bg-secondary">
                            <div class="flex items-center gap-4">
                                <Ticket class="h-6 w-6 flex-shrink-0 text-institutional" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground dark:text-muted-foreground">Tipe Event</p>
                                    <p class="font-semibold text-body dark:text-foreground">
                                        {{ event.type }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <Calendar class="h-6 w-6 flex-shrink-0 text-institutional" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground dark:text-muted-foreground">Tanggal</p>
                                    <p class="font-semibold text-body dark:text-foreground">
                                        {{ formatDateRange(event.start_date, event.end_date) }}
                                    </p>
                                </div>
                            </div>
                            <div v-if="event.location_name" class="flex items-center gap-4">
                                <MapPin class="h-6 w-6 flex-shrink-0 text-institutional" />
                                <div>
                                    <p class="text-sm font-medium text-muted-foreground dark:text-muted-foreground">Lokasi</p>
                                    <a
                                        v-if="event.location_url"
                                        :href="event.location_url"
                                        target="_blank"
                                        class="group font-semibold text-body hover:text-institutional dark:text-foreground dark:hover:text-institutional"
                                    >
                                        {{ event.location_name }}
                                        <ExternalLink class="inline-block h-4 w-4 opacity-50 transition group-hover:opacity-100" />
                                    </a>
                                    <p v-else class="font-semibold text-body dark:text-foreground">
                                        {{ event.location_name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div v-if="event.latitude && event.longitude" class="mt-8">
                            <h2 class="text-lg font-bold text-brand dark:text-foreground">Lokasi di Peta</h2>
                            <div id="map-container" class="z-0 mt-4 h-80 w-full rounded-lg shadow-md"></div>
                        </div>
                        <div class="mt-12">
                            <div class="border-b border-line dark:border-line">
                                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                    <button
                                        @click="activeTab = 'about'"
                                        :class="[
                                            activeTab === 'about'
                                                ? 'border-institutional text-institutional'
                                                : 'border-transparent text-muted-foreground hover:border-line hover:text-body dark:hover:text-muted-foreground',
                                            'border-b-2 px-1 py-4 text-sm font-medium whitespace-nowrap',
                                        ]"
                                    >
                                        Tentang Event
                                    </button>
                                    <button
                                        @click="activeTab = 'rundown'"
                                        v-if="event.rundowns.length > 0"
                                        :class="[
                                            activeTab === 'rundown'
                                                ? 'border-institutional text-institutional'
                                                : 'border-transparent text-muted-foreground hover:border-line hover:text-body dark:hover:text-muted-foreground',
                                            'border-b-2 px-1 py-4 text-sm font-medium whitespace-nowrap',
                                        ]"
                                    >
                                        Jadwal Acara
                                    </button>
                                    <button
                                        @click="activeTab = 'speaker'"
                                        v-if="event.speaker"
                                        :class="[
                                            activeTab === 'speaker'
                                                ? 'border-institutional text-institutional'
                                                : 'border-transparent text-muted-foreground hover:border-line hover:text-body dark:hover:text-muted-foreground',
                                            'border-b-2 px-1 py-4 text-sm font-medium whitespace-nowrap',
                                        ]"
                                    >
                                        Pembicara
                                    </button>
                                </nav>
                            </div>
                            <div class="py-6">
                                <div
                                    v-if="activeTab === 'about'"
                                    class="prose prose-sm dark:prose-invert max-w-none"
                                    v-html="event.about || '<p>Informasi lebih lanjut mengenai event ini akan segera tersedia.</p>'"
                                ></div>

                                <div v-if="activeTab === 'rundown' && event.rundowns.length > 0">
                                    <ul role="list" class="space-y-4">
                                        <li v-for="(item, index) in event.rundowns" :key="index" class="flex gap-x-4">
                                            <div
                                                class="w-24 flex-none text-right text-sm leading-6 font-semibold text-institutional dark:text-institutional"
                                            >
                                                {{ formatTime(item.start_time) }} - {{ formatTime(item.end_time) }}
                                            </div>
                                            <div class="flex-auto rounded-md bg-surface p-4 ring-1 ring-line dark:bg-secondary dark:ring-line">
                                                <div class="font-semibold">
                                                    {{ item.title }}
                                                </div>
                                                <div v-if="item.description" class="mt-1 text-sm text-body dark:text-muted-foreground">
                                                    {{ item.description }}
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div v-if="activeTab === 'speaker'">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-line dark:bg-secondary">
                                            <User class="h-8 w-8 text-muted-foreground" />
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold">
                                                {{ event.speaker }}
                                            </h3>
                                            <p class="text-sm text-muted-foreground">Pembicara Utama</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="sticky bottom-0 z-10 border-t border-line bg-surface/80 p-4 backdrop-blur-sm dark:border-line dark:bg-secondary/80">
            <div class="mx-auto flex max-w-7xl items-center justify-end">
                <div
                    v-if="isRegistered"
                    class="flex items-center gap-2 rounded-lg bg-green-100 px-4 py-2.5 text-sm font-semibold text-green-800 dark:bg-green-900 dark:text-green-300"
                >
                    <CheckCircle class="h-5 w-5" />
                    Anda Sudah Terdaftar
                </div>
                <button
                    v-else-if="event.status === 'registration' && event.attendance_mode === 'ticketing'"
                    @click="joinEvent"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-accent-green px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-green-hover"
                >
                    <Ticket class="h-5 w-5" />
                    Daftar Sekarang
                </button>
                <div
                    v-else
                    class="flex items-center justify-center gap-2 rounded-lg bg-secondary px-4 py-3 text-sm font-semibold text-muted-foreground dark:bg-secondary dark:text-muted-foreground"
                >
                    <XCircle class="h-5 w-5" />
                    Pendaftaran Ditutup
                </div>
            </div>
        </footer>
    </PublicLayout>
</template>
