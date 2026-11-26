<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Leaf,
    Download,
    CheckCircle2,
    Calendar,
    Smartphone,
    RefreshCw,
    ShieldCheck,
    Wrench,
    Award,
    Filter,
} from 'lucide-vue-next';

const props = defineProps({
    period: String,
    metrics: Object,
    trends: Array,
    technician_distribution: Array,
    confirmations: Object,
});

const currentPeriod = ref(props.period || 'all');

const changePeriod = (p) => {
    currentPeriod.value = p;
    router.get('/admin/impact', { period: p }, { preserveState: true, replace: true });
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
    <Head title="SDGs Impact Monitoring | Admin TechSoePair" />

    <AdminLayout title="SDGs Impact Monitoring (SDG 12: Responsible Consumption)" :breadcrumbs="[{ label: 'SDGs Impact Monitoring' }]">
        <div class="space-y-6">
            <!-- Header & Period Filter -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                            United Nations SDG 12 & 9
                        </span>
                    </div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Pemantauan Dampak Keberlanjutan & E-Waste</h2>
                    <p class="text-xs text-[#64748B]">
                        Mengukur kontribusi riil TechSoePair dalam memperpanjang siklus gawai dan mencegah limbah elektronik.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <div class="bg-white p-1 rounded-xl border border-slate-200 flex items-center gap-1 text-xs font-bold">
                        <button
                            type="button"
                            @click="changePeriod('all')"
                            :class="currentPeriod === 'all' ? 'bg-[#174EA6] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors"
                        >
                            Semua Waktu
                        </button>
                        <button
                            type="button"
                            @click="changePeriod('30_days')"
                            :class="currentPeriod === '30_days' ? 'bg-[#174EA6] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors"
                        >
                            30 Hari Terakhir
                        </button>
                        <button
                            type="button"
                            @click="changePeriod('year')"
                            :class="currentPeriod === 'year' ? 'bg-[#174EA6] text-white shadow-2xs' : 'text-slate-600 hover:bg-slate-100'"
                            class="px-3 py-1.5 rounded-lg transition-colors"
                        >
                            Tahun Ini
                        </button>
                    </div>

                    <a
                        href="/admin/impact/export"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors"
                    >
                        <Download class="h-4 w-4" />
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            <!-- Transparency Banner on Methodology -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-900 to-teal-900 text-white shadow-xs space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-emerald-300 uppercase tracking-wider">
                    <ShieldCheck class="h-4 w-4 text-[#FACC15]" />
                    <span>Metodologi Akuntabilitas Pengukuran Dampak SDG 12</span>
                </div>
                <p class="text-xs text-emerald-100 leading-relaxed max-w-4xl">
                    Sesuai panduan etika riset, TechSoePair memisahkan secara tegas antara angka simulasi rekomendasi AI dengan hasil aktual yang dikonfirmasi oleh pengguna. Pencegahan timbulan e-waste hanya dihitung berdasarkan gawai yang terkonfirmasi berhasil diperbaiki dan tetap dipakai aktif (bobot rata-rata 185 gram per unit ponsel cerdas).
                </p>
            </div>

            <!-- Metrics Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Total Analyzed -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Perangkat Dianalisis</p>
                    <p class="text-2xl font-black text-[#0F172A] mt-1">{{ metrics.total_analyzed }}</p>
                    <p class="text-[11px] text-blue-600 font-semibold mt-1">Sesi diagnosis</p>
                </div>

                <!-- Confirmed Repaired -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Terkonfirmasi Diperbaiki</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">{{ metrics.confirmed_repaired }}</p>
                    <p class="text-[11px] text-emerald-700 font-semibold mt-1">Gawai berhasil diservis</p>
                </div>

                <!-- Still in Use -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Masih Dipakai Aktif</p>
                    <p class="text-2xl font-black text-teal-600 mt-1">{{ metrics.still_in_use }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Memperpanjang siklus gawai</p>
                </div>

                <!-- Cancelled Replacement -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Batal Beli Baru</p>
                    <p class="text-2xl font-black text-[#174EA6] mt-1">{{ metrics.replacement_cancelled }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Penghematan konsumsi</p>
                </div>

                <!-- E-Waste Prevented in KG -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Limbah E-Waste Dicegah</p>
                    <p class="text-2xl font-black text-emerald-700 mt-1">{{ metrics.ewaste_prevented_kg }} kg</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Estimasi bobot perangkat</p>
                </div>

                <!-- Recycled to E-Waste facility -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Daur Ulang Terarah</p>
                    <p class="text-2xl font-black text-slate-700 mt-1">{{ metrics.recycled_ewaste }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Fasilitas daur ulang e-waste</p>
                </div>

                <!-- Recommendation Repair -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Rekomendasi Servis AI</p>
                    <p class="text-2xl font-black text-[#174EA6] mt-1">{{ metrics.recommendation_repair }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Saran layak reparasi</p>
                </div>

                <!-- Recommendation Replace -->
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Saran Penggantian AI</p>
                    <p class="text-2xl font-black text-rose-600 mt-1">{{ metrics.recommendation_replace }}</p>
                    <p class="text-[11px] text-[#64748B] mt-1">Rasio servis tidak ekonomis</p>
                </div>
            </div>

            <!-- User Confirmations Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-sm text-[#0F172A]">Daftar Konfirmasi Aktual Pengguna</h3>
                        <p class="text-xs text-[#64748B]">Data primer verifikasi setelah pengguna mengunjungi teknisi</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Pengguna</th>
                                <th class="py-3 px-4">Perangkat</th>
                                <th class="py-3 px-3">Status Reparasi</th>
                                <th class="py-3 px-3">Biaya Riil</th>
                                <th class="py-3 px-3">Siklus Gawai</th>
                                <th class="py-3 px-3">Tipe Bengkel Servis</th>
                                <th class="py-3 px-4 text-right">Tanggal Konfirmasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="c in confirmations.data" :key="c.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4">
                                    <p class="font-extrabold text-[#0F172A]">{{ c.user ? c.user.name : 'Pengguna' }}</p>
                                    <p class="text-[11px] text-[#64748B]">{{ c.user ? c.user.email : '-' }}</p>
                                </td>
                                <td class="py-3 px-4 font-bold text-slate-700">
                                    {{ c.diagnosis && c.diagnosis.device ? `${c.diagnosis.device.brand} ${c.diagnosis.device.model}` : '-' }}
                                </td>
                                <td class="py-3 px-3">
                                    <span
                                        v-if="c.is_repaired"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                    >
                                        <CheckCircle2 class="h-3 w-3" /> Berhasil Diperbaiki
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700"
                                    >
                                        Tidak Diperbaiki
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-extrabold text-[#0F172A]">
                                    {{ formatRupiah(c.actual_cost) }}
                                </td>
                                <td class="py-3 px-3">
                                    <span v-if="c.is_still_in_use" class="text-emerald-700 font-bold text-[11px]">
                                        Masih dipakai aktif
                                    </span>
                                    <span v-else class="text-slate-500 text-[11px]">
                                        Dipensiunkan
                                    </span>
                                    <p v-if="c.replacement_cancelled" class="text-[10px] text-blue-600 font-semibold">
                                        (Batal ganti unit baru)
                                    </p>
                                </td>
                                <td class="py-3 px-3 text-slate-600 font-medium">
                                    {{ c.technician_type === 'independent_repair_shop' ? 'Bengkel Independen' : (c.technician_type === 'brand_service_center' ? 'Pusat Resmi' : 'Mandiri') }}
                                </td>
                                <td class="py-3 px-4 text-right text-[11px] text-[#64748B]">
                                    {{ formatDate(c.created_at) }}
                                </td>
                            </tr>
                            <tr v-if="!confirmations.data.length">
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Belum ada catatan konfirmasi pengguna pada periode ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="confirmations.links && confirmations.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan {{ confirmations.from || 0 }} - {{ confirmations.to || 0 }} dari {{ confirmations.total }} data
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in confirmations.links"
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
