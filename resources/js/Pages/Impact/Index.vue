<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import {
    Leaf,
    ShieldCheck,
    Smartphone,
    Scale,
    Wrench,
    TrendingDown,
    Award,
    CheckCircle2,
    Calendar,
    Info,
    ArrowRight,
    AlertCircle,
    Layers,
    Sparkles,
    Recycle,
    Flame,
    BarChart3,
} from 'lucide-vue-next';

const props = defineProps({
    metrics: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({
            include_demo: true,
            period: 'all',
        }),
    },
});

const currentPeriod = ref(props.filters.period || 'all');
const includeDemo = ref(props.filters.include_demo !== false);

const applyFilter = (newPeriod, newIncludeDemo) => {
    currentPeriod.value = newPeriod !== undefined ? newPeriod : currentPeriod.value;
    includeDemo.value = newIncludeDemo !== undefined ? newIncludeDemo : includeDemo.value;

    router.get(
        '/impact',
        {
            period: currentPeriod.value,
            include_demo: includeDemo.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return 'Rp 0';
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
};
</script>

<template>
    <PublicLayout>
        <Head title="SDGs Impact Tracker: Kontribusi Nyata Terhadap SDG 12 & SDG 9 - TechSoePair" />

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8 sm:space-y-12">
            <!-- ========================================================= -->
            <!-- HERO HEADER & SDGs ALIGNMENT                              -->
            <!-- ========================================================= -->
            <div class="relative overflow-hidden rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-10 shadow-xs space-y-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pt-2">
                    <div class="space-y-3 max-w-3xl">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-black text-[#174EA6] shadow-xs">
                                <Leaf class="h-3.5 w-3.5 text-[#174EA6]" />
                                <span>SDG 12: Konsumsi & Produksi Berkelanjutan</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-black text-[#174EA6] shadow-xs">
                                <Sparkles class="h-3.5 w-3.5 text-[#174EA6]" />
                                <span>SDG 9: Industri, Inovasi & Infrastruktur</span>
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-[#174EA6]">
                            SDGs Impact Tracker: Mengukur Dampak Pencegahan Limbah Elektronik
                        </h1>

                        <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">
                            TechSoePair tidak sekadar memberikan estimasi teknis, tetapi secara aktif mencatat kontribusi nyata terhadap <strong>SDG Target 12.5</strong> (pengurangan timbulan limbah melalui perbaikan dan penggunaan kembali) serta <strong>SDG Target 12.8</strong> (peningkatan literasi keputusan konsumsi gawai yang ramah lingkungan).
                        </p>
                    </div>

                    <!-- CTA to diagnose -->
                    <div class="shrink-0 flex flex-col gap-2">
                        <Link
                            href="/diagnosis"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-5 py-3 text-xs sm:text-sm font-bold text-white shadow-xs hover:from-[#1D4ED8] hover:to-[#1E40AF] transition-all"
                        >
                            <Wrench class="h-4 w-4 text-[#FACC15]" />
                            <span>Mulai Diagnosis & Dukung SDG</span>
                        </Link>
                    </div>
                </div>

                <!-- FILTER CONTROLS & DEMO DATA TOGGLE -->
                <div class="pt-4 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <!-- Period Filter -->
                    <div class="flex items-center gap-1.5 text-xs">
                        <span class="font-bold text-[#64748B] mr-1">Periode:</span>
                        <button
                            type="button"
                            @click="applyFilter('all', includeDemo)"
                            :class="[
                                currentPeriod === 'all'
                                    ? 'bg-[#174EA6] text-white font-extrabold shadow-xs'
                                    : 'bg-[#F1F5F9] text-[#334155] font-semibold hover:bg-slate-200',
                                'px-3 py-1.5 rounded-xl transition-colors cursor-pointer'
                            ]"
                        >
                            Semua Waktu
                        </button>
                        <button
                            type="button"
                            @click="applyFilter('year', includeDemo)"
                            :class="[
                                currentPeriod === 'year'
                                    ? 'bg-[#174EA6] text-white font-extrabold shadow-xs'
                                    : 'bg-[#F1F5F9] text-[#334155] font-semibold hover:bg-slate-200',
                                'px-3 py-1.5 rounded-xl transition-colors cursor-pointer'
                            ]"
                        >
                            1 Tahun Terakhir
                        </button>
                        <button
                            type="button"
                            @click="applyFilter('month', includeDemo)"
                            :class="[
                                currentPeriod === 'month'
                                    ? 'bg-[#174EA6] text-white font-extrabold shadow-xs'
                                    : 'bg-[#F1F5F9] text-[#334155] font-semibold hover:bg-slate-200',
                                'px-3 py-1.5 rounded-xl transition-colors cursor-pointer'
                            ]"
                        >
                            30 Hari Terakhir
                        </button>
                    </div>

                    <!-- Demo Data Toggle -->
                    <div class="flex items-center gap-2 text-xs">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-[#174EA6]">
                            <input
                                type="checkbox"
                                :checked="includeDemo"
                                @change="applyFilter(currentPeriod, $event.target.checked)"
                                class="rounded border-slate-300 text-[#174EA6] focus:ring-[#2563EB]"
                            />
                            <span>Sertakan Data Simulasi (DEMO DATA)</span>
                        </label>
                    </div>
                </div>

                <!-- DEMO DATA NOTICE BANNER -->
                <div v-if="includeDemo && metrics.has_demo_data" class="rounded-2xl border border-amber-300 bg-amber-50/90 p-4 text-xs text-amber-950 flex items-start gap-3">
                    <Info class="h-4 w-4 text-amber-700 shrink-0 mt-0.5" />
                    <div class="space-y-0.5">
                        <p class="font-extrabold text-amber-900">
                            Transparansi Data: Mode DEMO DATA Sedang Aktif
                        </p>
                        <p class="text-[11px] leading-relaxed text-amber-800">
                            Untuk keperluan pengujian sistem dan demonstrasi portofolio, dataset mencakup <strong>{{ metrics.demo_confirmations_count }}</strong> data simulasi perbaikan yang diberi label transparan <code>DEMO DATA</code> dan <strong>{{ metrics.real_confirmations_count }}</strong> data konfirmasi riil pengguna. Anda dapat menonaktifkan centang di atas untuk memfilter hanya data riil yang dilaporkan pengguna.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BIG IMPACT METRIC CARDS (4 TILES)                         -->
            <!-- ========================================================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <!-- Card 1: E-Waste Prevented -->
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50/70 p-6 shadow-xs relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-emerald-900 uppercase tracking-wider">Limbah E-Waste Dicegah</span>
                        <div class="h-10 w-10 rounded-2xl bg-emerald-200 text-emerald-900 flex items-center justify-center">
                            <Recycle class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl sm:text-4xl font-black text-emerald-950">
                            {{ metrics.summary.environmental_impact.ewaste_prevented_kg }} <span class="text-lg font-bold text-emerald-800">kg</span>
                        </p>
                        <p class="text-[11px] font-semibold text-emerald-800 mt-1">
                            Setara dengan <strong>{{ metrics.summary.environmental_impact.ewaste_prevented_grams }} gram</strong> komponen ponsel dicegah menumpuk di TPA
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-emerald-200/60 text-[10px] text-emerald-700 font-bold flex items-center gap-1">
                        <CheckCircle2 class="h-3 w-3" />
                        <span>Mendukung SDG 12.5 (Pencegahan Limbah)</span>
                    </div>
                </div>

                <!-- Card 2: CO2e Emissions Avoided -->
                <div class="rounded-3xl border border-blue-200 bg-blue-50/70 p-6 shadow-xs relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-blue-900 uppercase tracking-wider">Emisi Karbon Dihindari</span>
                        <div class="h-10 w-10 rounded-2xl bg-blue-200 text-blue-900 flex items-center justify-center">
                            <Flame class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl sm:text-4xl font-black text-[#174EA6]">
                            {{ metrics.summary.environmental_impact.co2e_avoided_kg }} <span class="text-lg font-bold text-[#2563EB]">kg CO₂e</span>
                        </p>
                        <p class="text-[11px] font-semibold text-blue-800 mt-1">
                            Emisi manufaktur baru yang dihindari karena pengguna memperpanjang masa pakai gawai
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-blue-200/60 text-[10px] text-blue-700 font-bold flex items-center gap-1">
                        <CheckCircle2 class="h-3 w-3" />
                        <span>Emisi siklus hidup manufaktur ponsel baru</span>
                    </div>
                </div>

                <!-- Card 3: Successfully Repaired & In Use -->
                <div class="rounded-3xl border border-amber-300 bg-[#FACC15]/20 p-6 shadow-xs relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-amber-950 uppercase tracking-wider">Perangkat Tetap Digunakan</span>
                        <div class="h-10 w-10 rounded-2xl bg-[#FACC15] text-[#174EA6] flex items-center justify-center">
                            <Smartphone class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-3xl sm:text-4xl font-black text-[#174EA6]">
                            {{ metrics.summary.confirmed_outcomes.repaired_successfully }} <span class="text-lg font-bold text-amber-900">unit</span>
                        </p>
                        <p class="text-[11px] font-semibold text-amber-900 mt-1">
                            Terkonfirmasi berhasil diservis & aktif digunakan (dari <strong>{{ metrics.summary.confirmed_outcomes.total_confirmed }}</strong> konfirmasi)
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-amber-300/60 text-[10px] text-amber-900 font-bold flex items-center gap-1">
                        <CheckCircle2 class="h-3 w-3" />
                        <span>Masa pakai gawai diperpanjang</span>
                    </div>
                </div>

                <!-- Card 4: Actual Financial Savings -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-[#64748B] uppercase tracking-wider">Penghematan Biaya Riil</span>
                        <div class="h-10 w-10 rounded-2xl bg-slate-100 text-[#174EA6] flex items-center justify-center">
                            <Scale class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl sm:text-3xl font-black text-[#174EA6]">
                            {{ formatCurrency(metrics.summary.financial_impact.total_actual_savings) }}
                        </p>
                        <p class="text-[11px] font-semibold text-[#64748B] mt-1">
                            Rata-rata biaya servis aktual: <strong>{{ formatCurrency(metrics.summary.financial_impact.average_repair_cost) }}</strong>
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-[10px] text-[#64748B] font-bold flex items-center gap-1">
                        <CheckCircle2 class="h-3 w-3 text-emerald-600" />
                        <span>Nilai pasar gawai dikurangi biaya servis</span>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- AI RECOMMENDATION VS USER CONFIRMATION COMPARISON         -->
            <!-- ========================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
                <!-- Left: AI Diagnosis Recommendations -->
                <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs space-y-5">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <BarChart3 class="h-5 w-5 text-[#2563EB]" />
                            <h2 class="text-lg font-bold text-[#174EA6]">
                                1. Hasil Rekomendasi AI (Total: {{ metrics.summary.total_diagnoses }} Diagnosis)
                            </h2>
                        </div>
                        <p class="text-xs text-[#64748B]">
                            Klasifikasi rekomendasi keputusan perbaikan yang dihitung sistem berdasarkan analisis YOLOv8, gejala, dan rasio biaya pasar:
                        </p>
                    </div>

                    <div class="space-y-4">
                        <!-- Rekomendasi Servis -->
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-emerald-800 flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                    Recommended to Repair (Ekonomis & Layak)
                                </span>
                                <span class="text-emerald-950">
                                    {{ metrics.summary.ai_recommendations.repair }} unit
                                    ({{ metrics.summary.total_diagnoses > 0 ? ((metrics.summary.ai_recommendations.repair / metrics.summary.total_diagnoses) * 100).toFixed(1) : 0 }}%)
                                </span>
                            </div>
                            <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                                    :style="{ width: `${metrics.summary.total_diagnoses > 0 ? (metrics.summary.ai_recommendations.repair / metrics.summary.total_diagnoses) * 100 : 0}%` }"
                                ></div>
                            </div>
                        </div>

                        <!-- Pemeriksaan Lanjutan -->
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-amber-800 flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                    Further Inspection Required (Perlu Cek Fisik Teknisi)
                                </span>
                                <span class="text-amber-950">
                                    {{ metrics.summary.ai_recommendations.further_inspection }} unit
                                    ({{ metrics.summary.total_diagnoses > 0 ? ((metrics.summary.ai_recommendations.further_inspection / metrics.summary.total_diagnoses) * 100).toFixed(1) : 0 }}%)
                                </span>
                            </div>
                            <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-amber-400 rounded-full transition-all duration-500"
                                    :style="{ width: `${metrics.summary.total_diagnoses > 0 ? (metrics.summary.ai_recommendations.further_inspection / metrics.summary.total_diagnoses) * 100 : 0}%` }"
                                ></div>
                            </div>
                        </div>

                        <!-- Pertimbangkan Ganti -->
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1">
                                <span class="text-blue-800 flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                                    Consider Replacement (Tidak Ekonomis / Kerusakan Parah)
                                </span>
                                <span class="text-blue-950">
                                    {{ metrics.summary.ai_recommendations.replace }} unit
                                    ({{ metrics.summary.total_diagnoses > 0 ? ((metrics.summary.ai_recommendations.replace / metrics.summary.total_diagnoses) * 100).toFixed(1) : 0 }}%)
                                </span>
                            </div>
                            <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-blue-500 rounded-full transition-all duration-500"
                                    :style="{ width: `${metrics.summary.total_diagnoses > 0 ? (metrics.summary.ai_recommendations.replace / metrics.summary.total_diagnoses) * 100 : 0}%` }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Verified User Confirmation Outcomes -->
                <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs space-y-5">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <ShieldCheck class="h-5 w-5 text-emerald-600" />
                            <h2 class="text-lg font-bold text-[#174EA6]">
                                2. Hasil Konfirmasi Riil Pengguna (SDGs Verified)
                            </h2>
                        </div>
                        <p class="text-xs text-[#64748B]">
                            Data nyata yang dilaporkan pengguna setelah melakukan tindakan servis secara mandiri:
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5 pt-1">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <span class="text-[11px] font-bold text-[#64748B] block">Berhasil Diperbaiki</span>
                            <span class="text-2xl font-black text-emerald-600 mt-1 block">
                                {{ metrics.summary.confirmed_outcomes.repaired_successfully }}
                            </span>
                            <span class="text-[10px] text-[#94A3B8]">Unit gawai kembali pulih</span>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <span class="text-[11px] font-bold text-[#64748B] block">Batal Beli HP Baru</span>
                            <span class="text-2xl font-black text-[#174EA6] mt-1 block">
                                {{ metrics.summary.confirmed_outcomes.replacement_cancelled }}
                            </span>
                            <span class="text-[10px] text-[#94A3B8]">Menolak konsumsi gawai baru</span>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <span class="text-[11px] font-bold text-[#64748B] block">Masih Digunakan Aktif</span>
                            <span class="text-2xl font-black text-[#2563EB] mt-1 block">
                                {{ metrics.summary.confirmed_outcomes.still_in_use }}
                            </span>
                            <span class="text-[10px] text-[#94A3B8]">Memperpanjang siklus gawai</span>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <span class="text-[11px] font-bold text-[#64748B] block">Diarahkan ke E-Waste</span>
                            <span class="text-2xl font-black text-amber-600 mt-1 block">
                                {{ metrics.summary.confirmed_outcomes.directed_to_ewaste }}
                            </span>
                            <span class="text-[10px] text-[#94A3B8]">Fasilitas daur ulang resmi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- RECENT CONFIRMED REPAIR OUTCOMES TABLE                    -->
            <!-- ========================================================= -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-bold text-[#174EA6]">
                            Riwayat Konfirmasi Hasil Servis Terkini
                        </h2>
                        <p class="text-xs text-[#64748B]">
                            Daftar gawai yang telah diverifikasi status perbaikannya oleh pengguna platform:
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#334155] border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-bold text-[#64748B] uppercase tracking-wider">
                                <th class="py-3 px-3.5">Perangkat</th>
                                <th class="py-3 px-3.5">Kerusakan</th>
                                <th class="py-3 px-3.5">Komponen Diganti</th>
                                <th class="py-3 px-3.5">Biaya Aktual</th>
                                <th class="py-3 px-3.5">Status Gawai</th>
                                <th class="py-3 px-3.5">Tanggal</th>
                                <th class="py-3 px-3.5 text-right">Tipe Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            <tr
                                v-for="outcome in metrics.recent_confirmations"
                                :key="outcome.id"
                                class="hover:bg-[#F8FAFC] transition-colors"
                            >
                                <td class="py-3 px-3.5 font-bold text-[#174EA6]">
                                    {{ outcome.device_name }}
                                </td>
                                <td class="py-3 px-3.5">
                                    <span class="inline-block rounded-md bg-slate-100 border border-slate-200 px-2 py-0.5 text-[10px] font-semibold text-slate-800">
                                        {{ outcome.category }}
                                    </span>
                                </td>
                                <td class="py-3 px-3.5 text-[#64748B]">
                                    <span v-if="outcome.replaced_components && outcome.replaced_components.length > 0">
                                        {{ outcome.replaced_components.join(', ') }}
                                    </span>
                                    <span v-else class="text-slate-400 italic">-</span>
                                </td>
                                <td class="py-3 px-3.5 font-black text-[#174EA6]">
                                    {{ formatCurrency(outcome.actual_cost) }}
                                </td>
                                <td class="py-3 px-3.5">
                                    <span
                                        :class="[
                                            outcome.is_repaired ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : 'bg-amber-100 text-amber-900 border-amber-300',
                                            'px-2 py-0.5 rounded text-[10px] font-bold border'
                                        ]"
                                    >
                                        {{ outcome.is_repaired ? 'Berhasil Diperbaiki' : 'Diarahkan Daur Ulang' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3.5 text-[#64748B]">
                                    {{ outcome.confirmed_at }}
                                </td>
                                <td class="py-3 px-3.5 text-right">
                                    <span
                                        v-if="outcome.is_demo"
                                        class="rounded bg-amber-100 text-amber-900 border border-amber-300 px-2 py-0.5 text-[9px] font-black uppercase tracking-wider"
                                    >
                                        DEMO DATA
                                    </span>
                                    <span
                                        v-else
                                        class="rounded bg-emerald-100 text-emerald-900 border border-emerald-300 px-2 py-0.5 text-[9px] font-black uppercase tracking-wider"
                                    >
                                        REAL USER
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- TRANSPARENCY & CALCULATION METHODOLOGY CARD               -->
            <!-- ========================================================= -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-[#F8FAFC] p-6 sm:p-8 space-y-3">
                <div class="flex items-center gap-2">
                    <Info class="h-5 w-5 text-[#2563EB]" />
                    <h3 class="text-sm font-extrabold text-[#174EA6]">
                        Metodologi Perhitungan Transparan (SDG 12 & LCA Standar)
                    </h3>
                </div>
                <p class="text-xs text-[#64748B] leading-relaxed">
                    {{ metrics.summary.environmental_impact.methodology_note }}
                    Data dampak ini dihitung berdasarkan konfirmasi pengguna yang secara faktual menyatakan bahwa perangkat berhasil diperbaiki dan tetap difungsikan, sehingga menggagalkan pembelian smartphone baru yang boros sumber daya alam mineral dan emisi manufaktur.
                </p>
            </div>
        </div>
    </PublicLayout>
</template>
