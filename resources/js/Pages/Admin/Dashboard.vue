<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Users,
    Activity,
    CheckCircle2,
    XCircle,
    Clock,
    Wrench,
    RefreshCw,
    ShieldCheck,
    Smartphone,
    ArrowUpRight,
    TrendingUp,
    ChevronRight,
    Leaf,
    AlertTriangle,
} from 'lucide-vue-next';

const props = defineProps({
    stats: {
        type: Object,
        required: true,
    },
    trends: {
        type: Array,
        default: () => [],
    },
    damage_distribution: {
        type: Array,
        default: () => [],
    },
    suspected_components: {
        type: Array,
        default: () => [],
    },
    recent_diagnoses: {
        type: Array,
        default: () => [],
    },
    recent_confirmations: {
        type: Array,
        default: () => [],
    },
});

const totalRecommendations = computed(() => {
    return (props.stats.recommendation_repair || 0) +
        (props.stats.recommendation_replace || 0) +
        (props.stats.recommendation_further || 0);
});

const repairPercent = computed(() => {
    if (!totalRecommendations.value) return 0;
    return Math.round((props.stats.recommendation_repair / totalRecommendations.value) * 100);
});

const replacePercent = computed(() => {
    if (!totalRecommendations.value) return 0;
    return Math.round((props.stats.recommendation_replace / totalRecommendations.value) * 100);
});

const furtherPercent = computed(() => {
    if (!totalRecommendations.value) return 0;
    return Math.round((props.stats.recommendation_further / totalRecommendations.value) * 100);
});

const formatRupiah = (val) => {
    if (!val) return 'Rp 0';
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <Head title="Admin Dashboard | TechSoePair" />

    <AdminLayout title="Admin Overview & Operational Dashboard">
        <div class="space-y-6">
            <!-- Header Summary Banner -->
            <div class="bg-gradient-to-r from-[#174EA6] via-[#1E40AF] to-[#2563EB] rounded-2xl p-6 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-xs text-xs font-semibold text-blue-100 mb-2">
                        <ShieldCheck class="h-4 w-4 text-[#FACC15]" />
                        <span>Sistem Operasional TechSoePair Berjalan Normal</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight">Ringkasan Sistem & Pemantauan Diagnosis</h2>
                    <p class="text-xs sm:text-sm text-blue-100 mt-1 max-w-2xl">
                        Pantau metrik diagnosis pengguna, ketersediaan suku cadang gawai, aturan kelayakan reparasi, dan kontribusi nyata pada SDG 12.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <Link
                        href="/admin/diagnoses"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#174EA6] text-xs font-bold hover:bg-blue-50 transition-colors shadow-xs"
                    >
                        <span>Monitoring Diagnosis</span>
                        <ArrowUpRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>

            <!-- 1. Core Statistics Grid (8 Metrics) -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Total Users -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Total Pengguna</span>
                        <div class="h-8 w-8 rounded-xl bg-blue-50 text-[#174EA6] flex items-center justify-center">
                            <Users class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-[#0F172A]">{{ stats.total_users }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Akun terdaftar dalam sistem</p>
                </div>

                <!-- Total Diagnoses -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Total Diagnosis</span>
                        <div class="h-8 w-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <Activity class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-[#0F172A]">{{ stats.total_diagnoses }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Sesi diagnosis diajukan</p>
                </div>

                <!-- Diagnosis Berhasil -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Diagnosis Selesai</span>
                        <div class="h-8 w-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <CheckCircle2 class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-emerald-600">{{ stats.completed_diagnoses }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Estimasi & rekomendasi terbit</p>
                </div>

                <!-- Diagnosis Diproses -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Sedang Diproses</span>
                        <div class="h-8 w-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <Clock class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-amber-600">{{ stats.processing_diagnoses }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Menunggu/antrean analitik</p>
                </div>

                <!-- Rekomendasi Repair -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Rekomendasi Repair</span>
                        <div class="h-8 w-8 rounded-xl bg-blue-50 text-[#174EA6] flex items-center justify-center">
                            <Wrench class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-[#174EA6]">{{ stats.recommendation_repair }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">{{ repairPercent }}% dari total keputusan</p>
                </div>

                <!-- Rekomendasi Replace -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Saran Ganti Unit</span>
                        <div class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <RefreshCw class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-rose-600">{{ stats.recommendation_replace }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">{{ replacePercent }}% dari total keputusan</p>
                </div>

                <!-- Terkonfirmasi Berhasil Diperbaiki -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Terkonfirmasi Selesai</span>
                        <div class="h-8 w-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <Leaf class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-emerald-700">{{ stats.confirmed_repairs }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Konfirmasi aktual user (SDG 12)</p>
                </div>

                <!-- Diagnosis Gagal -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs hover:border-blue-200 transition-colors">
                    <div class="flex items-center justify-between text-[#64748B] mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider">Diagnosis Gagal</span>
                        <div class="h-8 w-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                            <XCircle class="h-4 w-4" />
                        </div>
                    </div>
                    <p class="text-2xl font-black text-slate-600">{{ stats.failed_diagnoses }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Kesalahan berkas / timeout</p>
                </div>
            </div>

            <!-- 2. Analytics & Visual Distribution Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Repair vs Replace Comparison -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-[#F1F5F9] pb-3">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#0F172A]">Rasio Rekomendasi Keputusan</h3>
                            <p class="text-xs text-[#64748B]">Perbandingan Repair vs Replace vs Inspeksi</p>
                        </div>
                        <Link href="/admin/repair-decisions" class="text-xs text-[#174EA6] font-bold hover:underline">Aturan</Link>
                    </div>

                    <!-- Visual Segmented Bar -->
                    <div class="h-4 w-full bg-slate-100 rounded-full overflow-hidden flex shadow-inner">
                        <div :style="{ width: `${repairPercent}%` }" class="bg-[#174EA6] transition-all" title="Layak Diperbaiki"></div>
                        <div :style="{ width: `${furtherPercent}%` }" class="bg-amber-400 transition-all" title="Pemeriksaan Lanjut"></div>
                        <div :style="{ width: `${replacePercent}%` }" class="bg-rose-500 transition-all" title="Pertimbangkan Penggantian"></div>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between p-2 rounded-xl bg-blue-50/60">
                            <span class="flex items-center gap-2 font-medium text-[#174EA6]">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#174EA6]"></span>
                                Recommended to Repair
                            </span>
                            <span class="font-bold text-[#0F172A]">{{ stats.recommendation_repair }} ({{ repairPercent }}%)</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-xl bg-amber-50/60">
                            <span class="flex items-center gap-2 font-medium text-amber-800">
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                Further Inspection Required
                            </span>
                            <span class="font-bold text-[#0F172A]">{{ stats.recommendation_further }} ({{ furtherPercent }}%)</span>
                        </div>
                        <div class="flex items-center justify-between p-2 rounded-xl bg-rose-50/60">
                            <span class="flex items-center gap-2 font-medium text-rose-800">
                                <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                                Consider Replacement
                            </span>
                            <span class="font-bold text-[#0F172A]">{{ stats.recommendation_replace }} ({{ replacePercent }}%)</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-[#64748B]">
                        Sistem tidak memaksakan reparasi jika rasio biaya servis melampaui 65% nilai pasar atau gawai berisiko tinggi.
                    </div>
                </div>

                <!-- Damage Category Distribution -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-[#F1F5F9] pb-3">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#0F172A]">Distribusi Jenis Kerusakan</h3>
                            <p class="text-xs text-[#64748B]">Berdasarkan keluhan & analisis visual</p>
                        </div>
                        <Link href="/admin/damages" class="text-xs text-[#174EA6] font-bold hover:underline">Kelola</Link>
                    </div>

                    <div class="space-y-3">
                        <div v-for="cat in damage_distribution" :key="cat.name" class="space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-[#334155]">{{ cat.name }}</span>
                                <span class="font-bold text-[#0F172A]">{{ cat.count }} Kasus</span>
                            </div>
                            <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div
                                    class="h-full bg-[#174EA6] rounded-full transition-all"
                                    :style="{ width: `${stats.total_diagnoses ? Math.round((cat.count / stats.total_diagnoses) * 100) : 0}%` }"
                                ></div>
                            </div>
                        </div>
                        <p v-if="!damage_distribution.length" class="text-xs text-slate-400 text-center py-4">
                            Belum ada data distribusi kerusakan.
                        </p>
                    </div>
                </div>

                <!-- Top Suspected Components -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-[#F1F5F9] pb-3">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#0F172A]">Komponen Paling Sering Dicurigai</h3>
                            <p class="text-xs text-[#64748B]">Identifikasi modul butuh pergantian</p>
                        </div>
                        <Link href="/admin/spare-parts" class="text-xs text-[#174EA6] font-bold hover:underline">Suku Cadang</Link>
                    </div>

                    <div class="space-y-2">
                        <div
                            v-for="(comp, idx) in suspected_components"
                            :key="comp.component_name"
                            class="flex items-center justify-between p-2.5 rounded-xl border border-slate-100 bg-[#F8FAFC]"
                        >
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="h-5 w-5 rounded-full bg-blue-100 text-[#174EA6] font-extrabold text-[11px] flex items-center justify-center shrink-0">
                                    {{ idx + 1 }}
                                </span>
                                <span class="text-xs font-semibold text-[#0F172A] truncate">{{ comp.component_name }}</span>
                            </div>
                            <span class="text-xs font-black text-[#174EA6] shrink-0 bg-white px-2 py-0.5 rounded-md border border-slate-200">
                                {{ comp.count }}x
                            </span>
                        </div>
                        <p v-if="!suspected_components.length" class="text-xs text-slate-400 text-center py-4">
                            Belum ada komponen tercatat.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 3. Recent Activity Stream Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Diagnoses -->
                <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#0F172A]">Diagnosis Terbaru</h3>
                            <p class="text-xs text-[#64748B]">Aktivitas analisis pengguna terkini</p>
                        </div>
                        <Link href="/admin/diagnoses" class="text-xs font-bold text-[#174EA6] hover:underline flex items-center gap-1">
                            <span>Lihat Semua</span>
                            <ChevronRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-100">
                                <tr>
                                    <th class="py-2.5 px-4">Pengguna & Perangkat</th>
                                    <th class="py-2.5 px-3">Kerusakan</th>
                                    <th class="py-2.5 px-3">Status</th>
                                    <th class="py-2.5 px-3">Rekomendasi</th>
                                    <th class="py-2.5 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="diag in recent_diagnoses" :key="diag.id" class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-[#0F172A]">{{ diag.user ? diag.user.name : 'Anonim' }}</p>
                                        <p class="text-[11px] text-[#64748B]">{{ diag.device ? `${diag.device.brand} ${diag.device.model}` : '-' }}</p>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                            {{ diag.category ? diag.category.name : '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span
                                            v-if="diag.status === 'completed'"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                        >
                                            <CheckCircle2 class="h-3 w-3" /> Selesai
                                        </span>
                                        <span
                                            v-else-if="diag.status === 'failed'"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800"
                                        >
                                            <XCircle class="h-3 w-3" /> Gagal
                                        </span>
                                        <span
                                            v-else
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800"
                                        >
                                            <Clock class="h-3 w-3" /> Proses
                                        </span>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span
                                            v-if="diag.repair_cost && diag.repair_cost.recommendation_type === 'repair'"
                                            class="text-[11px] font-bold text-blue-700"
                                        >
                                            Layak Diperbaiki
                                        </span>
                                        <span
                                            v-else-if="diag.repair_cost && diag.repair_cost.recommendation_type === 'replace'"
                                            class="text-[11px] font-bold text-rose-700"
                                        >
                                            Ganti Unit
                                        </span>
                                        <span
                                            v-else-if="diag.repair_cost"
                                            class="text-[11px] font-bold text-amber-700"
                                        >
                                            Inspeksi
                                        </span>
                                        <span v-else class="text-slate-400">-</span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <Link
                                            :href="`/admin/diagnoses/${diag.id}`"
                                            class="text-xs font-bold text-[#174EA6] hover:underline"
                                        >
                                            Detail
                                        </Link>
                                    </td>
                                </tr>
                                <tr v-if="!recent_diagnoses.length">
                                    <td colspan="5" class="py-6 text-center text-slate-400">Belum ada diagnosis tercatat.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent User Confirmations (SDG 12 Impact) -->
                <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                    <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#0F172A]">Konfirmasi Perbaikan Pengguna</h3>
                            <p class="text-xs text-[#64748B]">Data aktual pencegahan limbah elektronik (SDG 12)</p>
                        </div>
                        <Link href="/admin/impact" class="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1">
                            <span>Laporan SDGs</span>
                            <ChevronRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-100">
                                <tr>
                                    <th class="py-2.5 px-4">Pengguna</th>
                                    <th class="py-2.5 px-3">Hasil Aktual</th>
                                    <th class="py-2.5 px-3">Biaya Riil</th>
                                    <th class="py-2.5 px-4 text-right">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="conf in recent_confirmations" :key="conf.id" class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4">
                                        <p class="font-bold text-[#0F172A]">{{ conf.user ? conf.user.name : 'Pengguna' }}</p>
                                        <p class="text-[11px] text-[#64748B]">
                                            {{ conf.diagnosis && conf.diagnosis.device ? `${conf.diagnosis.device.brand} ${conf.diagnosis.device.model}` : '-' }}
                                        </p>
                                    </td>
                                    <td class="py-3 px-3">
                                        <span
                                            v-if="conf.is_repaired"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                        >
                                            <CheckCircle2 class="h-3 w-3" /> Berhasil Diperbaiki
                                        </span>
                                        <span
                                            v-else
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700"
                                        >
                                            Tidak Diperbaiki
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-[#0F172A]">
                                        {{ formatRupiah(conf.actual_cost) }}
                                    </td>
                                    <td class="py-3 px-4 text-right text-[11px] text-[#64748B]">
                                        {{ formatDate(conf.created_at) }}
                                    </td>
                                </tr>
                                <tr v-if="!recent_confirmations.length">
                                    <td colspan="4" class="py-6 text-center text-slate-400">Belum ada konfirmasi perbaikan dari pengguna.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
