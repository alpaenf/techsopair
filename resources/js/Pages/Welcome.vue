<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import {
    Smartphone,
    Layers,
    SearchCheck,
    Calculator,
    Scale,
    ArrowRight,
    CheckCircle,
    ChevronRight,
    Clock,
    BookOpen,
    Shield,
    Camera,
    BatteryCharging,
    Cable,
    AlertCircle,
    Sparkles,
    Leaf,
    Recycle,
    MapPin,
    BarChart3,
} from 'lucide-vue-next';

defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
    deviceBrands: {
        type: Array,
        default: () => [],
    },
    featuredGuides: {
        type: Array,
        default: () => [],
    },
    deviceCount: {
        type: Number,
        default: 0,
    },
});

const getCategoryIcon = (slug) => {
    switch (slug) {
        case 'layar':
            return Smartphone;
        case 'baterai':
            return BatteryCharging;
        case 'kamera':
            return Camera;
        case 'port-charger':
            return Cable;
        default:
            return Layers;
    }
};
</script>

<template>
    <PublicLayout>
        <Head title="TechSoePair - AI Smartphone Repair Intelligence" />

        <!-- HERO SECTION -->
        <section class="relative overflow-hidden bg-gradient-to-b from-white via-white to-[#F1F5F9] pt-8 pb-16 sm:pt-14 sm:pb-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <!-- Left Hero Content -->
                    <div class="lg:col-span-7 space-y-6 text-left">
                        <!-- Yellow Brand Accent Badge with SDG 12 & AI tag -->
                        <div class="flex items-center gap-2 flex-wrap">
                            <div class="inline-flex items-center gap-2 rounded-full border border-amber-400 bg-[#FACC15] px-3.5 py-1 text-xs font-black text-[#174EA6] shadow-xs">
                                <Leaf class="h-3.5 w-3.5 text-[#174EA6]" />
                                <span>AI-Powered Sustainable Smartphone Repair Platform</span>
                            </div>
                            <span class="rounded-full bg-emerald-600 border border-emerald-700 px-3 py-1 text-xs font-black text-white shadow-xs">
                                SDG 12 & SDG 9
                            </span>
                        </div>

                        <!-- Core Message Headline -->
                        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-[#174EA6] leading-[1.12]">
                            Repair Smarter. <span class="text-[#2563EB]">Extend Device Life.</span> <span class="relative inline-block text-emerald-700">Reduce E-Waste.<span class="absolute left-0 -bottom-1 h-2.5 w-full bg-[#FACC15]/60 -z-10 rounded"></span></span>
                        </h1>

                        <p class="text-sm sm:text-base text-[#64748B] leading-relaxed max-w-2xl font-medium">
                            Platform kecerdasan buatan untuk mengidentifikasi kerusakan smartphone secara visual, memeriksa komponen yang perlu diganti, memperhitungkan estimasi biaya transparan, dan membantu keputusan <strong>Repair vs. Replace</strong> demi memperpanjang usia gawai serta mengurangi timbulan limbah elektronik.
                        </p>

                        <!-- Hero CTAs -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                            <Link
                                href="/diagnosis"
                                class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] px-6 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/10 focus:outline-none focus:ring-2 focus:ring-[#174EA6] focus:ring-offset-2 transition-all cursor-pointer"
                            >
                                <span>Mulai Diagnosis Sekarang</span>
                                <ArrowRight class="h-4 w-4 text-[#FACC15]" aria-hidden="true" />
                            </Link>

                            <Link
                                href="/impact"
                                class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50/80 px-6 py-3 text-sm font-bold text-emerald-950 shadow-xs hover:bg-emerald-100 hover:text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-colors cursor-pointer"
                            >
                                <Recycle class="h-4 w-4 text-emerald-700" aria-hidden="true" />
                                <span>Pantau Dampak SDGs</span>
                            </Link>
                        </div>

                        <!-- Highlights list styled as Brand Yellow Badges -->
                        <div class="flex flex-wrap items-center gap-2.5 pt-4 border-t border-[#E2E8F0]">
                            <div class="inline-flex items-center gap-1.5 rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-black text-[#174EA6] shadow-xs whitespace-nowrap">
                                <CheckCircle class="h-3.5 w-3.5 text-[#174EA6] shrink-0" aria-hidden="true" />
                                <span>YOLOv8 & Komponen Cerdas</span>
                            </div>
                            <div class="inline-flex items-center gap-1.5 rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-black text-[#174EA6] shadow-xs whitespace-nowrap">
                                <CheckCircle class="h-3.5 w-3.5 text-[#174EA6] shrink-0" aria-hidden="true" />
                                <span>Biaya Suku Cadang & Jasa</span>
                            </div>
                            <div class="inline-flex items-center gap-1.5 rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-black text-[#174EA6] shadow-xs whitespace-nowrap">
                                <CheckCircle class="h-3.5 w-3.5 text-[#174EA6] shrink-0" aria-hidden="true" />
                                <span>Cegah Limbah Elektronik (SDG 12)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Hero Visual Interactive Card (Clean White Dominant with Brand Yellow & Blue Accents) -->
                    <div class="lg:col-span-5">
                        <div class="relative mx-auto max-w-md rounded-3xl border border-[#E2E8F0] bg-white p-6 shadow-xl shadow-slate-200/60 overflow-hidden">
                            <!-- Card Header -->
                            <div class="flex items-center justify-between pb-4 border-b border-[#E2E8F0] mt-1">
                                <div class="flex items-center gap-2.5">
                                    <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-[#174EA6] shadow-2xs">
                                        <Smartphone class="h-5 w-5 text-[#174EA6]" />
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-[#174EA6]">Simulasi Diagnosis Awal</p>
                                        <p class="text-[11px] text-[#64748B]">Apple iPhone 12 / Layar</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-[10px] font-black text-[#174EA6] shadow-xs">
                                    Selesai Dianalisis
                                </span>
                            </div>

                            <!-- Card Body Visual Preview -->
                            <div class="my-5 space-y-4">
                                <div class="rounded-2xl bg-[#F8FAFC] p-3.5 text-xs border border-[#E2E8F0]">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-[#64748B] font-semibold">Indikasi Kerusakan</span>
                                        <span class="font-extrabold text-[#174EA6] bg-blue-50 border border-blue-100 px-2 py-0.5 rounded-md">Tingkat Keyakinan 88%</span>
                                    </div>
                                    <p class="font-extrabold text-[#174EA6] text-sm">Kerusakan Panel Display / Kaca Layar</p>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-xs">
                                    <div class="rounded-2xl border border-[#E2E8F0] p-3.5 bg-white shadow-2xs">
                                        <p class="text-[11px] text-[#64748B] mb-0.5 font-semibold">Estimasi Biaya Servis</p>
                                        <p class="font-black text-[#174EA6] text-sm">Rp 1.000.000 - 1.600.000</p>
                                        <p class="text-[10px] text-[#64748B] mt-0.5 font-medium">Data Acuan Q4 2026</p>
                                    </div>
                                    <div class="rounded-2xl border border-amber-400 bg-[#FACC15] p-3.5 shadow-2xs">
                                        <p class="text-[11px] text-[#174EA6] font-black mb-0.5">Rekomendasi</p>
                                        <p class="font-black text-[#174EA6] text-sm flex items-center gap-1.5">
                                            <span class="inline-block h-2 w-2 rounded-full bg-[#174EA6]"></span>
                                            Layak Diperbaiki
                                        </p>
                                        <p class="text-[10px] text-[#174EA6] mt-0.5 font-bold">Hanya 23.6% nilai unit</p>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-3.5 text-xs text-[#174EA6] flex items-start gap-2.5 shadow-2xs">
                                    <Shield class="h-4 w-4 shrink-0 text-[#174EA6] mt-0.5" />
                                    <span class="text-[11px] font-medium leading-relaxed text-[#174EA6]">
                                        Data referensi disajikan secara transparan guna membantu Anda berdiskusi secara objektif dengan teknisi.
                                    </span>
                                </div>
                            </div>

                            <!-- Card Footer CTA (Solid Blue with Yellow Arrow, No Gradient) -->
                            <Link
                                href="/diagnosis"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] py-3 text-xs font-black text-white transition-all shadow-md active:scale-[0.99] cursor-pointer"
                            >
                                <span>Coba Diagnosis untuk Smartphone Anda</span>
                                <ArrowRight class="h-3.5 w-3.5 text-[#FACC15]" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- VALUE PROPOSITION / EMPAT KEMAMPUAN UTAMA -->
        <section class="py-16 bg-white border-y border-[#E2E8F0]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <span class="inline-block rounded-full bg-[#FACC15] border border-amber-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#174EA6] shadow-xs">
                        Nilai Manfaat TechSoePair
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#174EA6] mt-3">
                        Empat Fondasi Keputusan Servis yang Terukur
                    </h2>
                    <p class="mt-3 text-sm text-[#64748B] leading-relaxed">
                        Kami menyatukan deteksi visual komputer, korelasi gejala pengguna, dan indeks referensi biaya untuk menghilangkan ketidakpastian saat smartphone Anda bermasalah.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Feature 1 -->
                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 hover:shadow-md hover:border-blue-300 transition-all group">
                        <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 text-[#174EA6] flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                            <SearchCheck class="h-6 w-6 text-[#174EA6]" />
                        </div>
                        <h3 class="text-base font-bold text-[#174EA6] mb-2">Deteksi Kerusakan Visual</h3>
                        <p class="text-xs leading-relaxed text-[#64748B]">
                            Menganalisis foto layar dan fisik smartphone untuk mengidentifikasi indikasi retak kaca, stress line, atau cacat struktur panel awal.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 hover:shadow-md hover:border-blue-300 transition-all group">
                        <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 text-[#174EA6] flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                            <Layers class="h-6 w-6 text-[#174EA6]" />
                        </div>
                        <h3 class="text-base font-bold text-[#174EA6] mb-2">Analisis Gejala Terstruktur</h3>
                        <p class="text-xs leading-relaxed text-[#64748B]">
                            Menghubungkan keluhan spesifik (baterai cepat habis, layar blank, port kendor) ke kemungkinan kerusakan hardware yang tepat.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 hover:shadow-md hover:border-blue-300 transition-all group">
                        <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 text-[#174EA6] flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                            <Calculator class="h-6 w-6 text-[#174EA6]" />
                        </div>
                        <h3 class="text-base font-bold text-[#174EA6] mb-2">Estimasi Biaya Acuan</h3>
                        <p class="text-xs leading-relaxed text-[#64748B]">
                            Menampilkan rentang harga suku cadang dan jasa berdasarkan benchmark pasar nyata tanpa spekulasi angka yang menyesatkan.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 hover:shadow-md hover:border-blue-300 transition-all group">
                        <div class="h-12 w-12 rounded-2xl bg-blue-50 border border-blue-200 text-[#174EA6] flex items-center justify-center mb-5 group-hover:scale-105 transition-transform">
                            <Scale class="h-6 w-6 text-[#174EA6]" />
                        </div>
                        <h3 class="text-base font-bold text-[#174EA6] mb-2">Rekomendasi Repair vs Replace</h3>
                        <p class="text-xs leading-relaxed text-[#64748B]">
                            Menghitung rasio biaya servis terhadap nilai pasar smartphone bekas saat ini untuk memberikan rekomendasi finansial yang logis.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ALUR PRODUK TERPADU TECHSOEPAIR -->
        <section class="py-16 bg-[#F1F5F9]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <span class="inline-block rounded-full bg-[#FACC15] border border-amber-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#174EA6] shadow-xs">
                        Alur Produk Terintegrasi
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#174EA6] mt-3">
                        Dari Diagnosis Visual Hingga Pelacakan Dampak SDGs
                    </h2>
                    <p class="mt-3 text-sm text-[#64748B] leading-relaxed">
                        Enam tahapan sistematis untuk memberikan kejelasan teknis, transparansi finansial, dan keberlanjutan gawai Anda.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 relative shadow-xs hover:border-blue-300 transition-all">
                        <span class="text-2xl font-black text-[#174EA6] bg-blue-50 px-2.5 py-1 rounded-xl">01</span>
                        <h4 class="text-sm font-bold text-[#174EA6] mt-4 mb-1.5">Diagnosis Smartphone (AI + Gejala)</h4>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Analisis visual YOLOv8 dipadukan dengan keluhan gejala fungsional untuk mendeteksi indikasi anomali fisik gawai.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 relative shadow-xs hover:border-amber-300 transition-all">
                        <span class="text-2xl font-black text-[#174EA6] bg-amber-50 px-2.5 py-1 rounded-xl">02</span>
                        <h4 class="text-sm font-bold text-[#174EA6] mt-4 mb-1.5">Identifikasi Komponen Hardware</h4>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Memetakan komponen spesifik yang dicurigai (kaca layar, modul baterai, atau port charger) lengkap dengan panduan cek teknisi.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 relative shadow-xs hover:border-blue-300 transition-all">
                        <span class="text-2xl font-black text-[#174EA6] bg-blue-50 px-2.5 py-1 rounded-xl">03</span>
                        <h4 class="text-sm font-bold text-[#174EA6] mt-4 mb-1.5">Estimasi Biaya Transparan</h4>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Memisahkan harga suku cadang berdasarkan tingkatan kualitas (Original, OEM, Aftermarket) dari ongkos jasa pasang teknisi.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 relative shadow-xs hover:border-amber-300 transition-all">
                        <span class="text-2xl font-black text-[#174EA6] bg-amber-50 px-2.5 py-1 rounded-xl">04</span>
                        <h4 class="text-sm font-bold text-[#174EA6] mt-4 mb-1.5">Keputusan Repair vs. Replace</h4>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Mengevaluasi kelayakan finansial dan faktor keamanan (usia unit, risiko motherboard) untuk rekomendasi objektif.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 relative shadow-xs hover:border-blue-300 transition-all">
                        <span class="text-2xl font-black text-[#174EA6] bg-blue-50 px-2.5 py-1 rounded-xl">05</span>
                        <h4 class="text-sm font-bold text-[#174EA6] mt-4 mb-1.5">Rekomendasi Tempat Servis Terdekat</h4>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Menemukan bengkel servis terdekat sesuai merek perangkat via integrasi Google Places dan direktori acuan lokal.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-emerald-300 bg-emerald-50/50 p-6 relative shadow-xs hover:border-emerald-400 transition-all">
                        <span class="text-2xl font-black text-emerald-900 bg-emerald-100 px-2.5 py-1 rounded-xl">06</span>
                        <h4 class="text-sm font-bold text-emerald-950 mt-4 mb-1.5">SDGs Impact Tracking</h4>
                        <p class="text-xs text-emerald-800 leading-relaxed">
                            Mencatat konfirmasi riil pasca-servis untuk mengukur gram limbah elektronik dan emisi karbon yang berhasil dicegah (SDG 12.5).
                        </p>
                    </div>
                </div>

                <div class="mt-10 text-center flex items-center justify-center gap-3 flex-wrap">
                    <Link
                        href="/diagnosis"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] px-6 py-3 text-sm font-bold text-white shadow-sm transition-colors"
                    >
                        <span>Mulai Form Diagnosis</span>
                        <ArrowRight class="h-4 w-4 text-[#FACC15]" />
                    </Link>
                    <Link
                        href="/impact"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-white px-6 py-3 text-sm font-bold text-emerald-950 shadow-xs hover:bg-emerald-50 transition-colors"
                    >
                        <Leaf class="h-4 w-4 text-emerald-600" />
                        <span>Lihat Statistik SDGs</span>
                    </Link>
                </div>
            </div>
        </section>

        <!-- REPAIR VS REPLACE EXPLANATION SECTION -->
        <section class="py-16 bg-white border-t border-[#E2E8F0]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-blue-900 bg-[#174EA6] text-white p-8 sm:p-12 shadow-xl relative overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <span class="inline-flex rounded-full bg-amber-400/20 border border-[#FACC15]/40 px-3 py-1 text-xs font-bold tracking-wider uppercase text-[#FACC15]">
                                Transparansi Pengambilan Keputusan
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                                Kapan Sebaiknya Memperbaiki vs Mengganti Smartphone?
                            </h2>
                            <p class="text-sm sm:text-base text-blue-100 leading-relaxed">
                                TechSoePair menggunakan rasio biaya servis terhadap estimasi nilai pasar perangkat Anda saat ini. Kami tidak memberikan rekomendasi tanpa dasar hitungan yang jelas.
                            </p>

                            <div class="space-y-2.5 pt-2 text-xs sm:text-sm text-blue-100">
                                <div class="flex items-center gap-2">
                                    <div class="h-2.5 w-2.5 rounded-full bg-[#FACC15]"></div>
                                    <span><strong>Biaya &lt; 35% Nilai Unit:</strong> Sangat layak diperbaiki (efisiensi ekonomis maksimal).</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="h-2.5 w-2.5 rounded-full bg-amber-300"></div>
                                    <span><strong>Biaya 35% - 55% Nilai Unit:</strong> Masih layak jika performa dan update OS masih sesuai.</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="h-2.5 w-2.5 rounded-full bg-blue-300"></div>
                                    <span><strong>Biaya &gt; 55% Nilai Unit:</strong> Pertimbangkan penggantian ke unit baru demi efisiensi jangka panjang.</span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-5 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6 text-center space-y-4">
                            <Scale class="h-12 w-12 text-[#FACC15] mx-auto" />
                            <h3 class="text-lg font-bold">Uji Rasio Smartphone Anda</h3>
                            <p class="text-xs text-blue-100 leading-relaxed">
                                Masukkan model smartphone Anda dan cari tahu apakah perbaikan layar atau baterai masih bernilai ekonomis.
                            </p>
                            <Link
                                href="/diagnosis"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#FACC15] text-[#174EA6] py-3 text-sm font-extrabold shadow-md hover:bg-amber-300 transition-colors"
                            >
                                <span>Cek Rekomendasi Sekarang</span>
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURED CARE GUIDES -->
        <section class="py-16 bg-[#F1F5F9] border-t border-[#E2E8F0]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="inline-block rounded-full bg-[#FACC15] border border-amber-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#174EA6] shadow-xs">
                            Edukasi & Pencegahan
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#174EA6] mt-2">
                            Panduan Perawatan Smartphone Pilihan
                        </h2>
                    </div>
                    <Link
                        href="/guides"
                        class="inline-flex items-center gap-1 text-sm font-bold text-[#2563EB] hover:text-[#174EA6]"
                    >
                        <span>Lihat Semua Panduan</span>
                        <ChevronRight class="h-4 w-4 text-[#F59E0B]" />
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        v-for="guide in featuredGuides"
                        :key="guide.id"
                        class="flex flex-col justify-between rounded-3xl border border-[#E2E8F0] bg-white p-6 shadow-xs hover:shadow-md hover:border-amber-300 transition-all"
                    >
                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 text-xs font-black text-[#174EA6] shadow-xs">
                                    {{ guide.category }}
                                </span>
                                <span class="flex items-center gap-1 text-[#64748B]">
                                    <Clock class="h-3.5 w-3.5 text-[#F59E0B]" />
                                    {{ guide.reading_time }} menit baca
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-[#174EA6] line-clamp-2">
                                <Link :href="`/guides/${guide.slug}`" class="hover:underline">
                                    {{ guide.title }}
                                </Link>
                            </h3>

                            <p class="text-xs text-[#64748B] line-clamp-3 leading-relaxed">
                                {{ guide.summary }}
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#E2E8F0]">
                            <Link
                                :href="`/guides/${guide.slug}`"
                                class="inline-flex items-center gap-1 text-xs font-bold text-[#2563EB] hover:text-[#174EA6]"
                            >
                                <span>Baca Selengkapnya</span>
                                <ArrowRight class="h-3.5 w-3.5 text-[#F59E0B]" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRANSPARENCY & DISCLAIMER NOTICE SECTION -->
        <section class="py-12 bg-white border-t border-[#E2E8F0]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-amber-400 bg-[#FACC15] p-6 flex flex-col sm:flex-row items-start gap-4 shadow-sm">
                    <AlertCircle class="h-6 w-6 text-[#174EA6] shrink-0 mt-0.5" />
                    <div class="space-y-1">
                        <h4 class="text-sm font-extrabold text-[#174EA6]">Batasan Layanan & Transparansi Hasil Diagnosis</h4>
                        <p class="text-xs text-[#174EA6] font-medium leading-relaxed">
                            TechSoePair berfokus pada diagnosis awal sebagai referensi informatif sebelum pengguna mengunjungi pusat servis atau teknisi. Seluruh rentang biaya yang ditampilkan bersumber dari data acuan benchmark suku cadang dan ongkos jasa pasar. Hasil deteksi foto dan analisis gejala bukan merupakan garansi keputusan teknis final, melainkan panduan awal agar pengguna memiliki pemahaman yang setara dan terlindungi dari informasi harga yang bias.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
