<script setup lang="ts">
import PublicLayout from '@/layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
import {
    Building2,
    HeartHandshake,
    Info,
    Mail,
    MapPin,
    Phone,
    ShieldCheck,
    Sparkles,
    Users,
} from 'lucide-vue-next';
import { onMounted } from 'vue';

// Leaflet Imports
import L, { LatLng } from 'leaflet';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';
import 'leaflet/dist/leaflet.css';

// Leaflet Icon Configuration
L.Icon.Default.mergeOptions({
    iconUrl: markerIcon,
    iconRetinaUrl: markerIcon2x,
    shadowUrl: markerShadow,
});

// Data tim pengembang
const teamMembers = [
    {
        name: 'Naufal (Snafcat)',
        role: 'Lead Developer',
        imageUrl: 'https://avatars.githubusercontent.com/u/33770553?v=4',
        tag: 'Tech & Architecture',
    },
    {
        name: 'Ahmad Arief Prasetyo',
        role: 'System & Infra Squad',
        imageUrl: 'https://kajian.snafcat.com/dev/ahmad-arief.jpeg',
        tag: 'SysAdmin & Operations',
    },
    {
        name: 'Novi',
        role: 'Support & HelpDesk',
        imageUrl: 'https://kajian.snafcat.com/dev/novi.jpeg',
        tag: 'User Experience & Help',
    },
];

const initMap = () => {
    // Koordinat untuk PDM Kota Magelang
    const coords = new LatLng(-7.48647205587111, 110.21859311884923);
    const map = L.map('contact-map', { scrollWheelZoom: false }).setView(coords, 18);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);
    L.marker(coords).addTo(map).bindPopup('<b>Kantor PDM Kota Magelang</b><br>Jl. Tidar No. 21, Kota Magelang').openPopup();
};

onMounted(() => {
    initMap();
});
</script>

<template>
    <Head title="Tentang Kami - SINTESA PDM Kota Magelang" />

    <PublicLayout>
        <!-- START: HERO SECTION -->
        <section class="mesh-gradient-hero relative isolate overflow-hidden py-16 text-center sm:py-24">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="inline-flex items-center gap-2 rounded-full border border-indigo-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-indigo-700 shadow-xs backdrop-blur-md dark:border-indigo-800/80 dark:bg-indigo-950/60 dark:text-indigo-300">
                    <Info class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-400" />
                    <span>Profil &amp; Kontak Resmi</span>
                </div>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl dark:text-white">
                    Mengenal Lebih Dekat
                    <span class="bg-gradient-to-r from-indigo-600 via-indigo-500 to-teal-500 bg-clip-text text-transparent dark:from-indigo-400 dark:via-teal-300 dark:to-emerald-400">
                        SINTESA PDM
                    </span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-slate-300">
                    Inovasi teknologi digital untuk mendukung tata kelola kegiatan, dakwah berkemajuan, serta kemudahan pelayanan warga persyarikatan di Kota Magelang.
                </p>
            </div>
        </section>
        <!-- END: HERO SECTION -->

        <div class="bg-slate-50/50 py-16 sm:py-24 dark:bg-slate-950/50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- STORY & ABOUT SECTION -->
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="flex items-center justify-center lg:col-span-5">
                        <div class="glass-card relative flex w-full max-w-md items-center justify-center rounded-3xl p-8 shadow-xl">
                            <img :src="'/logo/Logo_SintesaTeks.svg'" alt="SINTESA PDM" class="max-h-48 w-auto object-contain" />
                        </div>
                    </div>

                    <div class="space-y-6 lg:col-span-7">
                        <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Visi &amp; Komitmen</span>
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                            Platform Digital Terpadu PDM Kota Magelang
                        </h2>
                        <p class="text-base leading-relaxed text-slate-600 dark:text-slate-300">
                            <strong>SINTESA</strong> adalah platform resmi yang dibangun untuk mempercepat transformasi digital kegiatan di lingkungan
                            Pimpinan Daerah Muhammadiyah (PDM) Kota Magelang. Dengan mengintegrasikan sistem registrasi daring, e-tiket cerdas, dan absensi
                            berbasis QR code, acara dapat berlangsung lebih tertib, cepat, dan tanpa hambatan antrean manual.
                        </p>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                <ShieldCheck class="h-5 w-5 flex-shrink-0 text-indigo-600 dark:text-indigo-400" />
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Valid &amp; Akurat</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Verifikasi kehadiran peserta secara instan melalui sistem terenkripsi.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                <HeartHandshake class="h-5 w-5 flex-shrink-0 text-teal-600 dark:text-teal-400" />
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Pelayanan Warga</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Memberikan pengalaman pendaftaran acara yang ramah pengguna dan transparan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MAP & CONTACT SECTION -->
                <div class="mt-24 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xl sm:p-10 dark:border-slate-800 dark:bg-slate-900">
                    <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                        <!-- Left Info -->
                        <div class="space-y-6 lg:col-span-5">
                            <div>
                                <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Lokasi &amp; Kontak</span>
                                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                                    Hubungi &amp; Kunjungi Kami
                                </h2>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                    Sekretariat PDM Kota Magelang terbuka untuk koordinasi kegiatan persyarikatan dan informasi seputar aplikasi SINTESA.
                                </p>
                            </div>

                            <ul class="space-y-4 text-sm text-slate-700 dark:text-slate-300">
                                <li class="flex items-start gap-3 rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                                    <MapPin class="mt-1 h-5 w-5 flex-shrink-0 text-indigo-600 dark:text-indigo-400" />
                                    <div>
                                        <strong class="block font-semibold text-slate-900 dark:text-white">Alamat Kantor:</strong>
                                        <span>Jl. Tidar No. 21, Magersari, Kec. Magelang Selatan, Kota Magelang, Jawa Tengah 56126</span>
                                    </div>
                                </li>
                                <li class="flex items-center gap-3 rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                                    <Phone class="h-5 w-5 flex-shrink-0 text-indigo-600 dark:text-indigo-400" />
                                    <div>
                                        <strong class="block font-semibold text-slate-900 dark:text-white">Telepon / WhatsApp:</strong>
                                        <span>(0293) 3643-889 / Kontak PDM</span>
                                    </div>
                                </li>
                                <li class="flex items-center gap-3 rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                                    <Mail class="h-5 w-5 flex-shrink-0 text-indigo-600 dark:text-indigo-400" />
                                    <div>
                                        <strong class="block font-semibold text-slate-900 dark:text-white">Email Resmi:</strong>
                                        <a href="mailto:muhammadiyahkotamgl@gmail.com" class="text-indigo-600 hover:underline dark:text-indigo-400">
                                            muhammadiyahkotamgl@gmail.com
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!-- Right Leaflet Map -->
                        <div class="lg:col-span-7">
                            <div class="relative overflow-hidden rounded-2xl border border-slate-200 shadow-md dark:border-slate-800">
                                <div id="contact-map" class="z-0 h-96 w-full"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TEAM SECTION -->
                <div class="mt-24 text-center">
                    <div class="mx-auto max-w-2xl">
                        <span class="text-xs font-bold tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Tim di Balik Layar</span>
                        <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                            Pengembang &amp; Pengelola Sistem
                        </h2>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">
                            Berdedikasi untuk kelancaran teknologi, kehandalan server, dan kenyamanan pengguna SINTESA.
                        </p>
                    </div>

                    <div class="mt-14 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="person in teamMembers"
                            :key="person.name"
                            class="group glass-card relative rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl"
                        >
                            <div class="relative mx-auto h-36 w-36 overflow-hidden rounded-full ring-4 ring-indigo-500/20 transition-all duration-300 group-hover:ring-indigo-500">
                                <img :src="person.imageUrl" :alt="person.name" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
                            </div>
                            <h3 class="mt-6 text-lg font-bold text-slate-900 dark:text-white">
                                {{ person.name }}
                            </h3>
                            <p class="mt-1 text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ person.role }}
                            </p>
                            <span class="mt-3 inline-block rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ person.tag }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
