<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Activity,
    Search,
    Filter,
    CheckCircle2,
    XCircle,
    Clock,
    Wrench,
    RefreshCw,
    AlertTriangle,
    Eye,
    Smartphone,
    User,
    Calendar,
} from 'lucide-vue-next';

const props = defineProps({
    diagnoses: Object,
    filters: Object,
    categories: Array,
    summary: Object,
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const category = ref(props.filters.category || '');
const recommendation = ref(props.filters.recommendation || '');

const handleFilter = () => {
    router.get('/admin/diagnoses', {
        search: search.value || undefined,
        status: status.value || undefined,
        category: category.value || undefined,
        recommendation: recommendation.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const resetFilter = () => {
    search.value = '';
    status.value = '';
    category.value = '';
    recommendation.value = '';
    handleFilter();
};

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <Head title="Diagnosis Monitoring | Admin TechSoePair" />

    <AdminLayout title="Diagnosis Monitoring & AI Processing Audit" :breadcrumbs="[{ label: 'Diagnosis Monitoring' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Monitoring Sesi Diagnosis</h2>
                    <p class="text-xs text-[#64748B]">
                        Pantau seluruh pengajuan analisis kerusakan smartphone, status inferensi AI YOLOv8, dan estimasi biaya.
                    </p>
                </div>
            </div>

            <!-- Summary KPI Strip -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Total Diagnosis</p>
                    <p class="text-2xl font-black text-[#0F172A] mt-1">{{ summary.total }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Selesai Dianalisis</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">{{ summary.completed }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Sedang Diproses</p>
                    <p class="text-2xl font-black text-amber-600 mt-1">{{ summary.processing }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Gagal / Error</p>
                    <p class="text-2xl font-black text-slate-600 mt-1">{{ summary.failed }}</p>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs flex flex-col md:flex-row items-center gap-3">
                <div class="relative flex-1 w-full">
                    <Search class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        type="text"
                        v-model="search"
                        @keyup.enter="handleFilter"
                        placeholder="Cari ID, nama pengguna, email, atau model perangkat..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#2563EB]"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <select
                        v-model="status"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Status</option>
                        <option value="completed">Selesai</option>
                        <option value="processing">Sedang Diproses</option>
                        <option value="pending">Menunggu</option>
                        <option value="failed">Gagal</option>
                    </select>

                    <select
                        v-model="category"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Kategori</option>
                        <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                    </select>

                    <select
                        v-model="recommendation"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Keputusan</option>
                        <option value="repair">Recommended to Repair</option>
                        <option value="further_inspection">Further Inspection</option>
                        <option value="replace">Consider Replacement</option>
                    </select>

                    <button
                        type="button"
                        @click="handleFilter"
                        class="px-4 py-2 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100"
                    >
                        Filter
                    </button>
                    <button
                        v-if="search || status || category || recommendation"
                        type="button"
                        @click="resetFilter"
                        class="px-3 py-2 rounded-xl text-slate-500 font-medium text-xs hover:bg-slate-100"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Diagnoses Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">ID & Tanggal</th>
                                <th class="py-3 px-4">Pengguna</th>
                                <th class="py-3 px-4">Smartphone</th>
                                <th class="py-3 px-3">Kerusakan</th>
                                <th class="py-3 px-3">Status AI</th>
                                <th class="py-3 px-3">Rekomendasi</th>
                                <th class="py-3 px-3">Hasil Aktual User</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="diag in diagnoses.data" :key="diag.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4">
                                    <p class="font-extrabold text-[#0F172A]">#{{ diag.id }}</p>
                                    <p class="text-[11px] text-[#64748B]">{{ formatDate(diag.created_at) }}</p>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-[#0F172A]">{{ diag.user ? diag.user.name : 'Pengguna Tamu' }}</p>
                                    <p class="text-[11px] text-[#64748B]">{{ diag.user ? diag.user.email : '-' }}</p>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-bold text-[#0F172A]">{{ diag.device ? `${diag.device.brand} ${diag.device.model}` : '-' }}</p>
                                    <p class="text-[11px] text-[#64748B]">{{ diag.device ? formatRupiah(diag.device.estimated_market_value) : '-' }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                        {{ diag.category ? diag.category.name : '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span
                                        v-if="diag.status === 'completed'"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                    >
                                        <CheckCircle2 class="h-3 w-3" /> Selesai
                                    </span>
                                    <span
                                        v-else-if="diag.status === 'failed'"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800"
                                    >
                                        <XCircle class="h-3 w-3" /> Gagal
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800"
                                    >
                                        <Clock class="h-3 w-3" /> {{ diag.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span
                                        v-if="diag.repair_cost && diag.repair_cost.recommendation_type === 'repair'"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-[#174EA6]"
                                    >
                                        Layak Diperbaiki
                                    </span>
                                    <span
                                        v-else-if="diag.repair_cost && diag.repair_cost.recommendation_type === 'replace'"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800"
                                    >
                                        Ganti Unit
                                    </span>
                                    <span
                                        v-else-if="diag.repair_cost"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800"
                                    >
                                        Inspeksi Lanjut
                                    </span>
                                    <span v-else class="text-slate-400">-</span>
                                </td>
                                <td class="py-3 px-3">
                                    <span
                                        v-if="diag.repair_confirmation && diag.repair_confirmation.is_repaired"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"
                                    >
                                        ✓ Diperbaiki
                                    </span>
                                    <span v-else-if="diag.repair_confirmation" class="text-[10px] text-slate-500">
                                        Tidak diperbaiki
                                    </span>
                                    <span v-else class="text-[10px] text-slate-400">
                                        Belum konfirmasi
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <Link
                                        :href="`/admin/diagnoses/${diag.id}`"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-[#174EA6] font-bold hover:bg-blue-100 transition-colors"
                                    >
                                        <Eye class="h-3.5 w-3.5" />
                                        <span>Detail</span>
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="!diagnoses.data.length">
                                <td colspan="8" class="py-8 text-center text-slate-400">
                                    Tidak ada data diagnosis yang cocok.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="diagnoses.links && diagnoses.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan {{ diagnoses.from || 0 }} - {{ diagnoses.to || 0 }} dari {{ diagnoses.total }} diagnosis
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in diagnoses.links"
                            :key="i"
                            :href="link.url || '#'"
                            :class="[
                                link.active ? 'bg-[#174EA6] text-white font-bold' : 'text-slate-600 hover:bg-slate-100',
                                !link.url ? 'opacity-40 pointer-events-none' : '',
                                'px-3 py-1.5 rounded-lg text-xs'
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
