<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    LayoutDashboard,
    PlusCircle,
    History,
    CheckCircle2,
    Scale,
    ArrowRight,
    Smartphone,
    BookOpen,
    Clock,
    ChevronRight,
    Shield,
    Sparkles,
    Leaf,
    Recycle,
    AlertTriangle,
} from 'lucide-vue-next';

defineProps({
    stats: {
        type: Object,
        required: true,
    },
    recentDiagnoses: {
        type: Array,
        default: () => [],
    },
    featuredGuides: {
        type: Array,
        default: () => [],
    },
});

const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return 'N/A';
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
};

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Dashboard Pengguna - TechSoePair" />

        <div class="mx-auto max-w-5xl space-y-6 sm:space-y-8">
            <!-- Welcome Header Card (Full Brand Yellow, Blue & White Typography) -->
            <div class="relative overflow-hidden rounded-3xl border border-amber-400 bg-[#FACC15] p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-[#174EA6] px-3.5 py-1 text-xs font-black text-white shadow-xs">
                        <Sparkles class="h-3.5 w-3.5 text-[#FACC15]" />
                        <span>Workspace Pengguna</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-[#174EA6]">
                        Selamat Datang, {{ $page.props.auth.user.name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-[#174EA6] font-semibold max-w-xl leading-relaxed">
                        Pantau seluruh riwayat diagnosis smartphone, estimasi biaya acuan, dan rekomendasi repair vs replace Anda di satu tempat.
                    </p>
                </div>

                <div class="shrink-0">
                    <Link
                        href="/diagnosis"
                        class="inline-flex items-center gap-2 rounded-2xl bg-[#174EA6] px-5 py-3 text-sm font-extrabold text-white shadow-md hover:bg-[#153e85] focus:outline-none focus:ring-2 focus:ring-[#174EA6] focus:ring-offset-2 transition-all cursor-pointer"
                    >
                        <PlusCircle class="h-4 w-4 text-[#FACC15]" />
                        <span>Mulai Diagnosis Baru</span>
                    </Link>
                </div>
            </div>

            <!-- Summary Statistics Cards with Brand Colors & SDG 12 Personal Impact -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- Stat 1: Total Diagnosis -->
                <div class="rounded-3xl border border-[#E2E8F0] bg-white p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Total Diagnosis</span>
                        <div class="h-9 w-9 rounded-xl bg-blue-50 text-[#174EA6] flex items-center justify-center">
                            <Smartphone class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-3xl font-black text-[#174EA6] mt-3">
                        {{ stats.total_diagnoses }}
                    </p>
                    <p class="text-[11px] text-[#64748B] mt-1 font-medium">Sesi pengujian tersimpan</p>
                </div>

                <!-- Stat 2: Rekomendasi Servis (Golden-Yellow Brand Styling) -->
                <div class="rounded-3xl border border-amber-400 bg-[#FACC15] p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#174EA6] uppercase tracking-wider">Rekomendasi Servis</span>
                        <div class="h-9 w-9 rounded-xl bg-[#174EA6] text-[#FACC15] flex items-center justify-center font-bold shadow-xs">
                            <CheckCircle2 class="h-5 w-5" />
                        </div>
                    </div>
                    <p class="text-3xl font-black text-[#174EA6] mt-3">
                        {{ stats.recommended_repair }}
                    </p>
                    <p class="text-[11px] text-[#174EA6] mt-1 font-semibold">Biaya servis ekonomis &lt; 55%</p>
                </div>

                <!-- Stat 3: Pertimbangkan Ganti Unit / Lanjutan -->
                <div class="rounded-3xl border border-blue-200 bg-blue-50/40 p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#174EA6] uppercase tracking-wider">Ganti / Cek Lanjutan</span>
                        <div class="h-9 w-9 rounded-xl bg-blue-100 text-[#174EA6] flex items-center justify-center">
                            <Scale class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-3xl font-black text-[#174EA6] mt-3">
                        {{ stats.recommended_replace + (stats.further_inspection || 0) }}
                    </p>
                    <p class="text-[11px] text-[#64748B] mt-1 font-medium">
                        {{ stats.recommended_replace }} ganti &bull; {{ stats.further_inspection || 0 }} cek teknisi
                    </p>
                </div>

                <!-- Stat 4: Kontribusi Keberlanjutan Pengguna (SDG 12.5) -->
                <div class="rounded-3xl border border-emerald-300 bg-emerald-50/80 p-5 shadow-xs relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-emerald-900 uppercase tracking-wider">Dampak SDG 12.5 Anda</span>
                        <div class="h-9 w-9 rounded-xl bg-emerald-200 text-emerald-900 flex items-center justify-center">
                            <Leaf class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-black text-emerald-950 mt-3">
                        {{ stats.user_ewaste_avoided_grams }} <span class="text-sm font-bold text-emerald-800">gram</span>
                    </p>
                    <p class="text-[11px] text-emerald-800 mt-1 font-medium flex items-center justify-between">
                        <span><strong>{{ stats.user_repaired_count }}</strong> unit diperpanjang</span>
                        <Link href="/impact" class="underline font-bold text-emerald-900 hover:text-emerald-950">
                            Lihat Metrik
                        </Link>
                    </p>
                </div>
            </div>

            <!-- Follow-up Action Banner for Awaiting Confirmations -->
            <div
                v-if="stats.awaiting_confirmation_count > 0"
                class="rounded-3xl border border-amber-300 bg-amber-50/90 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs"
            >
                <div class="flex items-start gap-3">
                    <AlertTriangle class="h-5 w-5 text-amber-700 shrink-0 mt-0.5" />
                    <div>
                        <h3 class="text-sm font-extrabold text-amber-950">
                            Tindak Lanjut Servis: Anda memiliki {{ stats.awaiting_confirmation_count }} diagnosis yang belum dikonfirmasi
                        </h3>
                        <p class="text-xs text-amber-900 mt-0.5 leading-relaxed">
                            Bantu catat kontribusi pencegahan limbah elektronik (SDG 12.5) dengan mengonfirmasikan apakah gawai Anda telah berhasil diservis di bengkel.
                        </p>
                    </div>
                </div>

                <Link
                    href="/diagnosis/history"
                    class="rounded-xl bg-[#174EA6] text-white px-4 py-2 text-xs font-bold hover:bg-[#1D4ED8] transition-colors shrink-0 text-center"
                >
                    Konfirmasi Sekarang
                </Link>
            </div>

            <!-- Recent Diagnoses Section -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-[#174EA6]">Diagnosis Terbaru</h2>
                        <p class="text-xs text-[#64748B] mt-0.5">Sesi pemeriksaan kondisi gawai terkini Anda</p>
                    </div>
                    <Link
                        v-if="recentDiagnoses.length > 0"
                        href="/diagnosis/history"
                        class="inline-flex items-center gap-1 text-xs font-bold text-[#2563EB] hover:text-[#174EA6]"
                    >
                        <span>Lihat Semua Riwayat</span>
                        <ChevronRight class="h-3.5 w-3.5 text-[#F59E0B]" />
                    </Link>
                </div>

                <div v-if="recentDiagnoses.length > 0" class="divide-y divide-[#E2E8F0]">
                    <div
                        v-for="item in recentDiagnoses"
                        :key="item.id"
                        class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                    >
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2 text-xs flex-wrap">
                                <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 font-black text-[#174EA6] shadow-xs">
                                    #{{ item.id }}
                                </span>
                                <span class="font-bold text-[#334155]">
                                    {{ item.device?.brand }} {{ item.device?.model }}
                                </span>
                                <span class="text-[#64748B] text-[11px]">
                                    ({{ formatDate(item.created_at) }})
                                </span>

                                <!-- Recommendation Badge -->
                                <span
                                    v-if="item.repair_cost"
                                    :class="[
                                        item.repair_cost.recommendation_type === 'repair' ? 'bg-emerald-100 text-emerald-900 border-emerald-300' :
                                        item.repair_cost.recommendation_type === 'further_inspection' || item.repair_cost.recommendation_type === 'insufficient_data' ? 'bg-amber-100 text-amber-900 border-amber-300' :
                                        'bg-blue-100 text-blue-900 border-blue-300',
                                        'px-2 py-0.5 rounded text-[10px] font-bold border'
                                    ]"
                                >
                                    {{
                                        item.repair_cost.recommendation_type === 'repair' ? 'Recommended to Repair' :
                                        item.repair_cost.recommendation_type === 'further_inspection' || item.repair_cost.recommendation_type === 'insufficient_data' ? 'Further Inspection' :
                                        'Consider Replacement'
                                    }}
                                </span>

                                <!-- Confirmation Badge -->
                                <span
                                    v-if="item.repair_confirmation"
                                    class="rounded bg-emerald-50 text-emerald-800 border border-emerald-300 px-2 py-0.5 text-[9px] font-black uppercase flex items-center gap-1"
                                >
                                    <CheckCircle2 class="h-2.5 w-2.5 text-emerald-600" />
                                    <span>Terkonfirmasi Diperbaiki</span>
                                </span>
                                <span
                                    v-else-if="item.status === 'completed'"
                                    class="rounded bg-amber-50 text-amber-800 border border-amber-300 px-2 py-0.5 text-[9px] font-bold"
                                >
                                    Menunggu Konfirmasi Servis
                                </span>
                            </div>
                            <p class="text-xs text-[#64748B]">
                                Kategori: <span class="font-medium text-[#334155]">{{ item.category?.name }}</span>
                                <span v-if="item.result"> &bull; {{ item.result.detected_category }}</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div v-if="item.repair_cost" class="text-left sm:text-right">
                                <span class="text-[10px] text-[#64748B] block uppercase font-medium">Estimasi Servis</span>
                                <span class="text-xs font-extrabold text-[#174EA6]">
                                    {{ formatCurrency(item.repair_cost.total_cost_min) }} - {{ formatCurrency(item.repair_cost.total_cost_max) }}
                                </span>
                            </div>
                            <Link
                                :href="`/diagnosis/${item.id}`"
                                class="inline-flex items-center gap-1 rounded-xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-3.5 py-1.5 text-xs font-bold text-white hover:from-[#1D4ED8] hover:to-[#1E40AF]"
                            >
                                <span>{{ item.repair_confirmation ? 'Detail' : 'Detail & Konfirmasi' }}</span>
                                <ArrowRight class="h-3 w-3 text-[#FACC15]" />
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div v-else class="text-center py-10">
                    <p class="text-xs text-[#64748B] mb-3">Belum ada diagnosis yang tercatat.</p>
                    <Link
                        href="/diagnosis"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-4 py-2 text-xs font-bold text-white hover:bg-[#1D4ED8]"
                    >
                        <PlusCircle class="h-3.5 w-3.5 text-[#FACC15]" />
                        <span>Mulai Diagnosis Pertama</span>
                    </Link>
                </div>
            </div>

            <!-- Helpful Guides Shortcut -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <BookOpen class="h-5 w-5 text-[#2563EB]" />
                        <h2 class="text-lg font-bold text-[#174EA6]">Rekomendasi Panduan Perawatan</h2>
                    </div>
                    <Link href="/guides" class="text-xs font-bold text-[#2563EB] hover:text-[#174EA6]">
                        Semua Panduan
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="guide in featuredGuides"
                        :key="guide.id"
                        class="rounded-2xl border border-[#E2E8F0] p-4 hover:border-amber-300 transition-colors"
                    >
                        <span class="rounded-md bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-bold text-amber-900">
                            {{ guide.category }}
                        </span>
                        <h3 class="text-sm font-bold text-[#174EA6] mt-2 mb-1">
                            <Link :href="`/guides/${guide.slug}`" class="hover:underline">
                                {{ guide.title }}
                            </Link>
                        </h3>
                        <p class="text-xs text-[#64748B] line-clamp-2">
                            {{ guide.summary }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
