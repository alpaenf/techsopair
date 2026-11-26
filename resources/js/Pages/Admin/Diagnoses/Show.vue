<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Activity,
    ArrowLeft,
    Smartphone,
    User,
    Calendar,
    Wrench,
    CheckCircle2,
    XCircle,
    Clock,
    AlertTriangle,
    ShieldAlert,
    Cpu,
    DollarSign,
    Leaf,
    Image,
    Layers,
    ExternalLink,
} from 'lucide-vue-next';

const props = defineProps({
    diagnosis: {
        type: Object,
        required: true,
    },
});

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <Head :title="`Diagnosis #${diagnosis.id} Audit | Admin TechSoePair`" />

    <AdminLayout :title="`Audit Teknis Diagnosis #${diagnosis.id}`" :breadcrumbs="[{ label: 'Diagnosis Monitoring', href: '/admin/diagnoses' }, { label: `#${diagnosis.id}` }]">
        <div class="space-y-6 max-w-6xl">
            <!-- Back & Topbar -->
            <div class="flex items-center justify-between">
                <Link
                    href="/admin/diagnoses"
                    class="inline-flex items-center gap-2 text-xs font-bold text-[#174EA6] hover:underline"
                >
                    <ArrowLeft class="h-4 w-4" />
                    <span>Kembali ke Daftar Diagnosis</span>
                </Link>

                <div class="flex items-center gap-2">
                    <span
                        v-if="diagnosis.status === 'completed'"
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800"
                    >
                        <CheckCircle2 class="h-4 w-4" /> Diagnosis Selesai
                    </span>
                    <span
                        v-else
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800"
                    >
                        <Clock class="h-4 w-4" /> Status: {{ diagnosis.status }}
                    </span>
                </div>
            </div>

            <!-- Overview Grid: User & Device -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- User Card -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-3">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="h-9 w-9 rounded-full bg-blue-100 text-[#174EA6] flex items-center justify-center font-bold">
                            <User class="h-4 w-4" />
                        </div>
                        <div>
                            <h3 class="font-extrabold text-xs uppercase tracking-wider text-slate-500">Informasi Pemilik Gawai</h3>
                            <p class="font-bold text-sm text-[#0F172A]">{{ diagnosis.user ? diagnosis.user.name : 'Tamu (Guest)' }}</p>
                        </div>
                    </div>
                    <div class="text-xs space-y-1.5 text-slate-600">
                        <p><span class="font-semibold text-slate-400">Email:</span> {{ diagnosis.user ? diagnosis.user.email : '-' }}</p>
                        <p><span class="font-semibold text-slate-400">Waktu Pengajuan:</span> {{ formatDate(diagnosis.created_at) }}</p>
                        <p><span class="font-semibold text-slate-400">Keluhan / Catatan:</span> {{ diagnosis.description || 'Tidak ada catatan tambahan.' }}</p>
                    </div>
                </div>

                <!-- Device Card -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-3">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3">
                        <div class="h-9 w-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold">
                            <Smartphone class="h-4 w-4" />
                        </div>
                        <div>
                            <h3 class="font-extrabold text-xs uppercase tracking-wider text-slate-500">Spesifikasi Gawai Terdaftar</h3>
                            <p class="font-bold text-sm text-[#0F172A]">
                                {{ diagnosis.device ? `${diagnosis.device.brand} ${diagnosis.device.model}` : 'Tidak diketahui' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-xs space-y-1.5 text-slate-600">
                        <p><span class="font-semibold text-slate-400">Nilai Pasar Acuan:</span> <strong class="text-[#0F172A]">{{ diagnosis.device ? formatRupiah(diagnosis.device.estimated_market_value) : '-' }}</strong></p>
                        <p><span class="font-semibold text-slate-400">Tahun Rilis:</span> {{ diagnosis.device ? diagnosis.device.release_year : '-' }}</p>
                        <p><span class="font-semibold text-slate-400">Kategori Keluhan:</span> <span class="font-bold text-[#174EA6]">{{ diagnosis.category ? diagnosis.category.name : '-' }}</span></p>
                    </div>
                </div>
            </div>

            <!-- Uploaded Photos & AI Vision Inspection -->
            <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-5">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-sm text-[#0F172A] flex items-center gap-2">
                            <Cpu class="h-4 w-4 text-[#174EA6]" />
                            <span>Hasil Inferensi AI Vision (YOLOv8) & Foto Pengguna</span>
                        </h3>
                        <p class="text-xs text-[#64748B]">Verifikasi visual foto gawai dan tingkat keyakinan (confidence score)</p>
                    </div>
                    <span v-if="diagnosis.result && diagnosis.result.confidence_score" class="px-3 py-1 rounded-full text-xs font-extrabold bg-blue-100 text-[#174EA6]">
                        Confidence: {{ diagnosis.result.confidence_score }}%
                    </span>
                </div>

                <!-- Photos Gallery -->
                <div>
                    <h4 class="text-xs font-bold text-slate-700 mb-2.5 flex items-center gap-1.5">
                        <Image class="h-3.5 w-3.5 text-slate-500" />
                        <span>Foto Kerusakan Fisik Gawai:</span>
                    </h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div
                            v-for="img in diagnosis.images"
                            :key="img.id"
                            class="group relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-square"
                        >
                            <img
                                :src="`/diagnosis/images/${img.id}`"
                                :alt="img.file_name"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                            />
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <a
                                    :href="`/diagnosis/images/${img.id}`"
                                    target="_blank"
                                    class="p-2 rounded-full bg-white text-slate-800 text-xs font-bold shadow-lg"
                                    title="Buka Ukuran Penuh"
                                >
                                    <ExternalLink class="h-4 w-4" />
                                </a>
                            </div>
                        </div>
                        <div v-if="!diagnosis.images || !diagnosis.images.length" class="col-span-4 p-4 text-center text-xs text-slate-400 bg-slate-50 rounded-xl">
                            Tidak ada foto visual yang diunggah pengguna pada sesi ini.
                        </div>
                    </div>
                </div>

                <!-- AI Detections & Suspected Components -->
                <div v-if="diagnosis.result" class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                        <p class="font-extrabold text-slate-700">Kategori Terdeteksi AI:</p>
                        <p class="font-black text-sm text-[#174EA6]">{{ diagnosis.result.detected_category }}</p>
                        <p class="text-[11px] text-slate-500">Versi Model: {{ diagnosis.result.model_version || 'TechSoePair-YOLOv8x' }}</p>

                        <div v-if="diagnosis.result.possible_causes && diagnosis.result.possible_causes.length" class="pt-2">
                            <p class="font-bold text-slate-700 mb-1">Dugaan Penyebab:</p>
                            <ul class="list-disc list-inside text-[11px] text-slate-600 space-y-0.5">
                                <li v-for="(cause, i) in diagnosis.result.possible_causes" :key="i">{{ cause }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                        <p class="font-extrabold text-slate-700">Komponen yang Dicurigai Bermasalah:</p>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            <span
                                v-for="(comp, i) in (diagnosis.result.suspected_components || ['LCD / Display Assembly'])"
                                :key="i"
                                class="px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-100 text-[#174EA6] border border-blue-200"
                            >
                                {{ comp }}
                            </span>
                        </div>

                        <!-- Technical Warning Note required by prompt -->
                        <div class="mt-3 p-3 rounded-lg bg-amber-50 border border-amber-200 text-[11px] text-amber-900 leading-relaxed">
                            <strong>Prinsip Verifikasi Teknis:</strong> Hasil inferensi computer vision bersifat estimasi visual luar dan bukan kepastian kerusakan modul motherboard, sirkuit IC daya, atau jalur internal. Diperlukan pemeriksaan teknisi secara langsung.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Repair Cost Calculation & Decision Recommendation -->
            <div v-if="diagnosis.repair_cost" class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-5">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-sm text-[#0F172A] flex items-center gap-2">
                            <DollarSign class="h-4 w-4 text-emerald-600" />
                            <span>Kalkulasi Biaya Servis & Rekomendasi Keputusan</span>
                        </h3>
                        <p class="text-xs text-[#64748B]">Formula: Total Biaya Servis = Harga Suku Cadang + Biaya Jasa Teknisi</p>
                    </div>

                    <div>
                        <span
                            v-if="diagnosis.repair_cost.recommendation_type === 'repair'"
                            class="px-3.5 py-1 rounded-full text-xs font-black bg-blue-100 text-[#174EA6]"
                        >
                            Recommended to Repair
                        </span>
                        <span
                            v-else-if="diagnosis.repair_cost.recommendation_type === 'replace'"
                            class="px-3.5 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800"
                        >
                            Consider Replacement
                        </span>
                        <span
                            v-else
                            class="px-3.5 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-800"
                        >
                            Further Inspection Required
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <p class="font-bold text-slate-500">Estimasi Suku Cadang</p>
                        <p class="font-black text-base text-[#0F172A]">
                            {{ formatRupiah(diagnosis.repair_cost.parts_cost_min) }} - {{ formatRupiah(diagnosis.repair_cost.parts_cost_max) }}
                        </p>
                        <p class="text-[11px] text-slate-500">Komponen: {{ diagnosis.repair_cost.component_name }}</p>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                        <p class="font-bold text-slate-500">Biaya Jasa Pasang Teknisi</p>
                        <p class="font-black text-base text-[#0F172A]">
                            {{ formatRupiah(diagnosis.repair_cost.labor_cost_min) }} - {{ formatRupiah(diagnosis.repair_cost.labor_cost_max) }}
                        </p>
                        <p class="text-[11px] text-slate-500">Benchmark Jasa Standar</p>
                    </div>

                    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 space-y-1">
                        <p class="font-bold text-[#174EA6]">Total Estimasi Biaya Servis</p>
                        <p class="font-black text-base text-[#174EA6]">
                            {{ formatRupiah(diagnosis.repair_cost.total_cost_min) }} - {{ formatRupiah(diagnosis.repair_cost.total_cost_max) }}
                        </p>
                        <p class="text-[11px] text-blue-700">Sumber: {{ diagnosis.repair_cost.price_source }}</p>
                    </div>
                </div>

                <!-- Reason Explanation -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                    <p class="font-bold text-slate-700">Dasar Alasan Rekomendasi Keputusan:</p>
                    <p class="text-slate-600 leading-relaxed">{{ diagnosis.repair_cost.recommendation_reason }}</p>
                </div>
            </div>

            <!-- Actual User Confirmation (if exists) -->
            <div v-if="diagnosis.repair_confirmation" class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-2xs space-y-3">
                <div class="flex items-center gap-2 border-b border-emerald-100 pb-3">
                    <Leaf class="h-4 w-4 text-emerald-600" />
                    <h3 class="font-extrabold text-sm text-emerald-950">Konfirmasi Hasil Aktual Pengguna (SDG 12 Impact)</h3>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs text-slate-700">
                    <div>
                        <span class="font-semibold text-slate-400 block">Status Perbaikan:</span>
                        <strong class="text-emerald-700">{{ diagnosis.repair_confirmation.is_repaired ? '✓ Berhasil Diperbaiki' : 'Tidak Jadi Diperbaiki' }}</strong>
                    </div>
                    <div>
                        <span class="font-semibold text-slate-400 block">Biaya Aktual Riil:</span>
                        <strong class="text-[#0F172A]">{{ formatRupiah(diagnosis.repair_confirmation.actual_cost) }}</strong>
                    </div>
                    <div>
                        <span class="font-semibold text-slate-400 block">Status Gawai Pasca Servis:</span>
                        <strong class="text-slate-800">{{ diagnosis.repair_confirmation.is_still_in_use ? 'Masih Digunakan Aktif' : 'Dipensiunkan / Daur Ulang' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
