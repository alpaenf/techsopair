<script setup>
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Settings,
    Cpu,
    MapPin,
    Server,
    ShieldCheck,
    CheckCircle2,
    AlertCircle,
    Clock,
    Lock,
    ExternalLink,
} from 'lucide-vue-next';

defineProps({
    ai_service: Object,
    google_maps: Object,
    system_info: Object,
});
</script>

<template>
    <Head title="System Settings & Integration Status | Admin TechSoePair" />

    <AdminLayout title="System Settings & External Service Integrations" :breadcrumbs="[{ label: 'System Settings' }]">
        <div class="space-y-6 max-w-5xl">
            <!-- Header -->
            <div>
                <h2 class="text-lg font-extrabold text-[#0F172A]">Konfigurasi Sistem & Integrasi Layanan</h2>
                <p class="text-xs text-[#64748B]">
                    Status pemantauan modul AI FastAPI, Google Maps Places API proxy, dan lingkungan server produksi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- 1. AI Vision Service (FastAPI / YOLOv8) -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <div class="h-9 w-9 rounded-xl bg-blue-100 text-[#174EA6] flex items-center justify-center font-bold">
                                <Cpu class="h-5 w-5" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm text-[#0F172A]">AI FastAPI Computer Vision</h3>
                                <p class="text-[11px] text-[#64748B]">Model YOLOv8 Deteksi Retak Fisik</p>
                            </div>
                        </div>
                        <span
                            v-if="ai_service.status === 'connected'"
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                        >
                            Terhubung ({{ ai_service.latency_ms }}ms)
                        </span>
                        <span
                            v-else
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800"
                        >
                            Fallback Simulation Aktif
                        </span>
                    </div>

                    <div class="space-y-2 text-xs text-slate-600">
                        <p><span class="font-bold text-slate-400">Model Engine:</span> {{ ai_service.model_name }}</p>
                        <p><span class="font-bold text-slate-400">Endpoint URL:</span> <code class="font-mono text-[11px] bg-slate-100 px-1.5 py-0.5 rounded">{{ ai_service.endpoint }}</code></p>
                        <p><span class="font-bold text-slate-400">Mode Operasi:</span> {{ ai_service.mode }}</p>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-500 leading-relaxed">
                        Jika service Python FastAPI offline, TechSoePair secara otomatis beralih ke rule-based knowledge engine berbobot agar pengguna tetap dapat menyelesaikan diagnosis.
                    </div>
                </div>

                <!-- 2. Google Maps Places API Integration Status -->
                <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <div class="h-9 w-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                                <MapPin class="h-5 w-5" />
                            </div>
                            <div>
                                <h3 class="font-extrabold text-sm text-[#0F172A]">Google Maps Places API</h3>
                                <p class="text-[11px] text-[#64748B]">Pencarian Bengkel Servis Dinamis</p>
                            </div>
                        </div>
                        <span
                            v-if="google_maps.configured"
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                        >
                            Terkonfigurasi
                        </span>
                        <span
                            v-else
                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700"
                        >
                            Gunakan Mock / Kuota Habis
                        </span>
                    </div>

                    <div class="space-y-2 text-xs text-slate-600">
                        <p><span class="font-bold text-slate-400">Penyedia:</span> {{ google_maps.provider }}</p>
                        <p><span class="font-bold text-slate-400">Mekanisme:</span> {{ google_maps.mode }}</p>
                        <p><span class="font-bold text-slate-400">Kunci API:</span> <span class="font-mono text-emerald-700 font-bold">Tersimpan Aman di Server (Tanpa Eksposur Frontend)</span></p>
                    </div>

                    <div class="p-3 rounded-xl bg-blue-50 border border-blue-100 text-[11px] text-blue-900 leading-relaxed">
                        <strong>Catatan Desain:</strong> Sesuai ketetapan arsitektur, TechSoePair tidak mewajibkan admin menginput toko servis manual. Tempat servis dicari real-time melalui Google Maps berdasarkan GPS perangkat pengguna.
                    </div>
                </div>
            </div>

            <!-- 3. Server & Environment Card -->
            <div class="bg-white rounded-2xl p-5 border border-[#E2E8F0] shadow-2xs space-y-4">
                <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
                    <Server class="h-5 w-5 text-slate-600" />
                    <div>
                        <h3 class="font-extrabold text-sm text-[#0F172A]">Informasi Lingkungan Sistem (Runtime Environment)</h3>
                        <p class="text-[11px] text-[#64748B]">Detail framework, database, dan waktu server</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <p class="text-slate-400 font-bold uppercase text-[10px]">Framework</p>
                        <p class="font-extrabold text-slate-800 mt-0.5">Laravel v{{ system_info.laravel_version }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <p class="text-slate-400 font-bold uppercase text-[10px]">PHP Runtime</p>
                        <p class="font-extrabold text-slate-800 mt-0.5">PHP {{ system_info.php_version }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <p class="text-slate-400 font-bold uppercase text-[10px]">Database</p>
                        <p class="font-extrabold text-slate-800 mt-0.5 uppercase">{{ system_info.database_driver }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <p class="text-slate-400 font-bold uppercase text-[10px]">Timezone</p>
                        <p class="font-extrabold text-slate-800 mt-0.5">{{ system_info.timezone }}</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
