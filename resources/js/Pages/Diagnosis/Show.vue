<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Smartphone,
    Layers,
    CheckCircle2,
    AlertCircle,
    Info,
    Calendar,
    Printer,
    FileDown,
    ArrowRight,
    ArrowLeft,
    Scale,
    Calculator,
    Shield,
    Camera,
    BatteryCharging,
    Cable,
    ExternalLink,
    Sparkles,
    MapPin,
    Navigation,
    Phone,
    Star,
    Search,
    Compass,
    Wrench,
    Clock,
    AlertTriangle,
    ShoppingBag,
    Leaf,
    Recycle,
    Check,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    diagnosis: {
        type: Object,
        required: true,
    },
    googleMapsConfig: {
        type: Object,
        default: () => ({ hasApiKey: false }),
    },
});

// Currency & Date formatting
const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return 'N/A';
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
};

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const printResult = () => {
    window.print();
};

// Selected Quality Tier Tab for Pricing Comparison (Original, OEM, Aftermarket)
const activeTier = ref('OEM');

const tierBreakdown = computed(() => {
    const breakdown = props.diagnosis.repair_cost?.tier_breakdown;
    if (Array.isArray(breakdown) && breakdown.length > 0) {
        return breakdown;
    }
    return [];
});

const currentTierData = computed(() => {
    if (!tierBreakdown.value.length) return null;
    return tierBreakdown.value.find(t => t.quality_tier === activeTier.value) || tierBreakdown.value[0];
});

// Suspected Components List
const suspectedComponents = computed(() => {
    return props.diagnosis.result?.suspected_components || [];
});

// Compatible Spare Parts List from Device
const compatibleSpareParts = computed(() => {
    const list = [];
    const compats = props.diagnosis.device?.compatible_components || [];
    compats.forEach(comp => {
        if (comp.prices && comp.prices.length > 0) {
            comp.prices.forEach(price => {
                list.push({
                    component_name: comp.repair_component?.name || 'Komponen Pengganti',
                    part_number: comp.part_number,
                    quality_tier: price.quality_tier,
                    price_min: price.price_min,
                    price_max: price.price_max,
                    product_title: price.product_title,
                    source_name: price.price_source?.name || 'Marketplace Terverifikasi',
                    platform: price.price_source?.platform || 'Marketplace',
                    reference_url: price.reference_url,
                    last_checked_at: price.last_checked_at,
                });
            });
        }
    });
    return list;
});

// Dynamic Search Query & URLs for Tokopedia & Shopee Fallback
const getMarketplaceSearchQuery = computed(() => {
    const categoryName = props.diagnosis.category?.name || 'Suku Cadang';
    let componentKeyword = 'Spare Part';
    const catLower = categoryName.toLowerCase();
    if (catLower.includes('layar')) componentKeyword = 'LCD Touchscreen';
    else if (catLower.includes('baterai')) componentKeyword = 'Baterai Battery';
    else if (catLower.includes('kamera')) componentKeyword = 'Modul Kamera';
    else if (catLower.includes('port') || catLower.includes('charger')) componentKeyword = 'Port Konektor Charger';

    return `${componentKeyword} ${props.diagnosis.device.brand} ${props.diagnosis.device.model}`;
});

const getMarketplaceSearchUrl = (platform) => {
    const q = getMarketplaceSearchQuery.value;
    if (platform === 'tokopedia') {
        return `https://www.tokopedia.com/search?q=${encodeURIComponent(q)}`;
    }
    if (platform === 'shopee') {
        return `https://shopee.co.id/search?keyword=${encodeURIComponent(q)}`;
    }
    return '#';
};

// =========================================================
// POST-REPAIR CONFIRMATION (SDGs IMPACT TRACKER) STATE
// =========================================================
const showConfirmModal = ref(false);
const confirmForm = ref({
    is_repaired: true,
    replaced_components: props.diagnosis.repair_cost?.component_name ? [props.diagnosis.repair_cost.component_name] : [],
    custom_component_input: '',
    actual_cost: props.diagnosis.repair_cost?.total_cost_min || 250000,
    is_still_in_use: true,
    replacement_cancelled: true,
    device_disposition: 'active_daily',
    technician_type: 'independent_repair_shop',
    rating: 5,
    feedback_notes: '',
});
const isSubmittingConfirmation = ref(false);
const confirmationSuccessMsg = ref(null);

const submitRepairConfirmation = () => {
    isSubmittingConfirmation.value = true;
    const comps = [...confirmForm.value.replaced_components];
    if (confirmForm.value.custom_component_input.trim()) {
        comps.push(confirmForm.value.custom_component_input.trim());
    }

    router.post(
        `/diagnosis/${props.diagnosis.id}/confirm-repair`,
        {
            is_repaired: confirmForm.value.is_repaired,
            replaced_components: comps,
            actual_cost: confirmForm.value.actual_cost,
            is_still_in_use: confirmForm.value.is_still_in_use,
            replacement_cancelled: confirmForm.value.replacement_cancelled,
            device_disposition: confirmForm.value.device_disposition,
            technician_type: confirmForm.value.technician_type,
            rating: confirmForm.value.rating,
            feedback_notes: confirmForm.value.feedback_notes,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                showConfirmModal.value = false;
                confirmationSuccessMsg.value = 'Konfirmasi hasil perbaikan berhasil dicatat ke SDGs Impact Tracker!';
            },
            onFinish: () => {
                isSubmittingConfirmation.value = false;
            },
        }
    );
};

// =========================================================
// NEARBY REPAIR SERVICES (GOOGLE MAPS & PLACES) STATE
// =========================================================
const userLocation = ref({ lat: null, lng: null });
const locationMode = ref('none'); // 'gps', 'manual', 'none'
const manualCityQuery = ref('');
const selectedRadius = ref(5000); // 5 km default
const isSearchingNearby = ref(false);
const nearbyResults = ref(null);
const locationErrorMessage = ref(null);

// Brand search keyword
const brandKeyword = computed(() => {
    const b = (props.diagnosis.device?.brand || '').toLowerCase();
    if (b.includes('apple') || b.includes('iphone')) return 'Service iPhone';
    if (b.includes('samsung')) return 'Service Samsung';
    if (b.includes('xiaomi') || b.includes('redmi') || b.includes('poco')) return 'Service Xiaomi';
    if (b.includes('oppo') || b.includes('realme')) return 'Service Oppo';
    if (b.includes('vivo') || b.includes('iqoo')) return 'Service Vivo';
    return 'Service HP';
});

// Request GPS Location via Browser Geolocation API
const requestGpsLocation = () => {
    locationErrorMessage.value = null;

    if (!('geolocation' in navigator)) {
        locationErrorMessage.value = 'Peramban Anda tidak mendukung sensor Geolocation GPS. Silakan gunakan opsi pencarian kota manual.';
        fetchNearbyServices();
        return;
    }

    isSearchingNearby.value = true;
    navigator.geolocation.getCurrentPosition(
        (position) => {
            userLocation.value = {
                lat: position.coords.latitude,
                lng: position.coords.longitude,
            };
            locationMode.value = 'gps';
            fetchNearbyServices();
        },
        (error) => {
            isSearchingNearby.value = false;
            if (error.code === error.PERMISSION_DENIED) {
                locationErrorMessage.value = 'Izin akses lokasi GPS ditolak oleh browser. Anda tetap dapat mencari tempat servis dengan mengetikkan nama kota di bawah.';
            } else {
                locationErrorMessage.value = 'Tidak dapat mendeteksi koordinat GPS secara otomatis. Silakan gunakan pencarian kota manual.';
            }
            // Fallback load default nearby catalog so the list is never empty
            fetchNearbyServices();
        },
        { timeout: 10000, enableHighAccuracy: true }
    );
};

// Search by Manual City / District Query
const searchByManualLocation = () => {
    if (!manualCityQuery.value.trim()) return;
    locationErrorMessage.value = null;
    locationMode.value = 'manual';
    userLocation.value = { lat: 0, lng: 0 };
    fetchNearbyServices();
};

const selectQuickCity = (city) => {
    manualCityQuery.value = city;
    searchByManualLocation();
};

// Fetch Nearby Repair Centers from Backend Proxy API
const fetchNearbyServices = async () => {
    isSearchingNearby.value = true;
    locationErrorMessage.value = null;

    try {
        const params = new URLSearchParams();
        if (userLocation.value.lat && userLocation.value.lng) {
            params.append('lat', userLocation.value.lat);
            params.append('lng', userLocation.value.lng);
        }
        params.append('radius', selectedRadius.value);
        params.append('brand', props.diagnosis.device?.brand || 'Smartphone');
        if (locationMode.value === 'manual' && manualCityQuery.value) {
            params.append('query', manualCityQuery.value);
        }

        const response = await fetch(`/api/nearby-services?${params.toString()}`);
        if (!response.ok) {
            throw new Error('Gagal mengambil data tempat servis dari server.');
        }

        const data = await response.json();
        nearbyResults.value = data;
    } catch (err) {
        locationErrorMessage.value = err.message || 'Terjadi kesalahan saat memuat tempat servis terdekat.';
    } finally {
        isSearchingNearby.value = false;
    }
};

// Auto-initialize: otomatis aktifkan penentuan lokasi GPS saat halaman diagnosis dibuka
onMounted(() => {
    requestGpsLocation();
});
</script>

<template>
    <AuthenticatedLayout>
        <Head :title="`Hasil Diagnosis #${diagnosis.id} - TechSoePair`" />

        <div class="mx-auto max-w-5xl space-y-6 sm:space-y-8 print:p-0">
            <!-- ========================================================= -->
            <!-- TOP ACTIONS & NAVIGATION BAR                              -->
            <!-- ========================================================= -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
                <Link
                    href="/diagnosis/history"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2563EB] hover:text-[#174EA6]"
                >
                    <ArrowLeft class="h-3.5 w-3.5 text-[#F59E0B]" />
                    <span>Kembali ke Riwayat Diagnosis</span>
                </Link>

                <div class="flex items-center gap-2">
                    <a
                        :href="`/diagnosis/${diagnosis.id}/pdf`"
                        target="_blank"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2 text-xs font-bold text-[#174EA6] hover:bg-blue-100 transition-colors shadow-2xs"
                        title="Buka Lembar Diagnosis Resmi untuk Cetak / Unduh PDF"
                    >
                        <FileDown class="h-3.5 w-3.5 text-[#174EA6]" />
                        <span>Unduh Lembar PDF</span>
                    </a>
                    <button
                        type="button"
                        @click="printResult"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-[#334155] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#2563EB] cursor-pointer"
                    >
                        <Printer class="h-3.5 w-3.5 text-[#64748B]" />
                        <span>Cetak</span>
                    </button>
                    <Link
                        href="/diagnosis"
                        class="inline-flex min-h-[40px] items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-4 py-2 text-xs font-bold text-white hover:from-[#1D4ED8] hover:to-[#1E40AF] transition-colors shadow-xs"
                    >
                        <span>Diagnosis Baru</span>
                        <ArrowRight class="h-3.5 w-3.5 text-[#FACC15]" />
                    </Link>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- HEADER SUMMARY CARD                                       -->
            <!-- ========================================================= -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#E2E8F0] pb-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-black text-[#174EA6] shadow-xs">
                                Diagnosis #{{ diagnosis.id }}
                            </span>
                            <span
                                v-if="diagnosis.is_simulation"
                                class="rounded-full bg-[#FACC15] border border-amber-400 px-3 py-0.5 text-[11px] font-black text-[#174EA6] shadow-xs"
                            >
                                Mode: Kalibrasi Diagnosis Awal
                            </span>
                            <span
                                v-else
                                class="rounded-full bg-[#FACC15] border border-amber-400 px-3 py-0.5 text-[11px] font-black text-[#174EA6] shadow-xs"
                            >
                                Mode: AI Vision Computer Inference
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#174EA6] tracking-tight mt-2.5">
                            Laporan Hasil Diagnosis & Rekomendasi Servis
                        </h1>
                        <p class="text-xs text-[#64748B] mt-1 flex items-center gap-1.5">
                            <Calendar class="h-3.5 w-3.5 text-[#F59E0B]" />
                            <span>Waktu pengujian: {{ formatDate(diagnosis.created_at) }}</span>
                        </p>
                    </div>

                    <!-- Device Summary Chip -->
                    <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-4 text-xs space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-amber-900 block text-[10px] uppercase font-bold tracking-wider">Perangkat Terdaftar</span>
                            <span v-if="diagnosis.device.is_custom" class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200/80 text-amber-900">
                                Model Kustom
                            </span>
                        </div>
                        <p class="text-sm font-extrabold text-[#174EA6]">
                            {{ diagnosis.device.brand }} {{ diagnosis.device.model }}
                        </p>
                        <p class="text-[11px] text-[#64748B]">
                            Estimasi Nilai Pasar:
                            <span class="font-bold text-amber-800">
                                {{ formatCurrency(diagnosis.device.estimated_market_value) }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Device Mismatch Warning Banner -->
                <div v-if="diagnosis.result?.notes?.includes('[Peringatan Kesesuaian]')" class="mt-4 rounded-2xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900 flex items-start gap-3">
                    <AlertTriangle class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" />
                    <div class="space-y-1">
                        <p class="font-bold text-amber-950">Peringatan: Terindikasi Potensi Ketidaksesuaian Model Smartphone</p>
                        <p class="text-[11px] text-amber-800 leading-relaxed">
                            Ciri keluhan atau foto yang diunggah menunjukkan karakteristik yang berbeda dari model pilihan Anda ({{ diagnosis.device.brand }} {{ diagnosis.device.model }}). Estimasi biaya di bawah dihitung berdasarkan katalog model yang dipilih. Jika smartphone Anda adalah model lain, silakan lakukan diagnosis ulang dengan memilih model yang tepat agar estimasi suku cadang akurat.
                        </p>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- BAGIAN A: HASIL ANALISIS KERUSAKAN                        -->
                <!-- ========================================================= -->
                <div v-if="diagnosis.result" class="pt-6 space-y-6">
                    <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#174EA6]">
                                Indikasi Utama Kerusakan Visual
                            </span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-[#64748B]">Tingkat Keyakinan Model:</span>
                                <span class="rounded-md bg-[#174EA6] px-2.5 py-0.5 text-xs font-extrabold text-white ring-1 ring-[#FACC15]">
                                    {{ (diagnosis.result.confidence_score * 100).toFixed(0) }}%
                                </span>
                            </div>
                        </div>
                        <h2 class="text-lg font-bold text-[#174EA6]">
                            {{ diagnosis.result.detected_category }}
                        </h2>
                        <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                            {{ diagnosis.result.notes }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Possible Causes -->
                        <div class="rounded-2xl border border-[#E2E8F0] p-5 bg-white shadow-xs">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#174EA6] mb-3 flex items-center gap-1.5">
                                <AlertCircle class="h-4 w-4 text-amber-600" />
                                <span>Kemungkinan Akar Masalah</span>
                            </h3>
                            <ul class="space-y-2 text-xs text-[#334155]">
                                <li
                                    v-for="(cause, cIdx) in diagnosis.result.possible_causes"
                                    :key="cIdx"
                                    class="flex items-start gap-2"
                                >
                                    <span class="h-2 w-2 rounded-full bg-[#F59E0B] mt-1 shrink-0"></span>
                                    <span class="leading-relaxed">{{ cause }}</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Action Recommendations -->
                        <div class="rounded-2xl border border-[#E2E8F0] p-5 bg-white shadow-xs">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-[#174EA6] mb-3 flex items-center gap-1.5">
                                <CheckCircle2 class="h-4 w-4 text-[#F59E0B]" />
                                <span>Rekomendasi Tindakan Awal</span>
                            </h3>
                            <ul class="space-y-2 text-xs text-[#334155]">
                                <li
                                    v-for="(rec, rIdx) in diagnosis.result.action_recommendations"
                                    :key="rIdx"
                                    class="flex items-start gap-2"
                                >
                                    <span class="h-2 w-2 rounded-full bg-[#174EA6] mt-1 shrink-0"></span>
                                    <span class="leading-relaxed">{{ rec }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN B: KOMPONEN YANG PERLU DIPERIKSA TEKNISI           -->
            <!-- ========================================================= -->
            <div v-if="suspectedComponents.length > 0" class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <div class="flex items-center gap-2 mb-2">
                    <Wrench class="h-5 w-5 text-[#2563EB]" />
                    <h2 class="text-lg font-bold text-[#174EA6]">
                        Komponen yang Perlu Dikonfirmasi Teknisi
                    </h2>
                </div>
                <p class="text-xs text-[#64748B] mb-5">
                    Hasil deteksi foto permukaan dipadukan dengan gejala yang Anda laporkan. Komponen berikut memerlukan konfirmasi fisik langsung:
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="(comp, idx) in suspectedComponents"
                        :key="idx"
                        class="rounded-2xl border border-[#E2E8F0] p-4 bg-[#F8FAFC] space-y-2.5"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-sm font-extrabold text-[#174EA6]">
                                {{ comp.name }}
                            </h3>
                            <span
                                :class="[
                                    comp.status.includes('Jelas')
                                        ? 'bg-amber-100 text-amber-900 border-amber-300'
                                        : 'bg-blue-50 text-[#174EA6] border-blue-200',
                                    'text-[10px] font-bold px-2 py-0.5 rounded-md border shrink-0'
                                ]"
                            >
                                {{ comp.status }}
                            </span>
                        </div>
                        <p class="text-xs text-[#334155] leading-relaxed">
                            <span class="font-bold text-[#64748B]">Indikasi:</span> {{ comp.reason }}
                        </p>
                        <div class="rounded-xl border border-dashed border-[#CBD5E1] bg-white p-2.5 text-[11px] text-[#475569]">
                            <strong class="text-[#174EA6]">Langkah Inspeksi Teknisi:</strong> {{ comp.inspection_needed }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN C: ESTIMASI BIAYA PERBAIKAN MULTI-KUALITAS         -->
            <!-- (Original, OEM, Aftermarket)                              -->
            <!-- ========================================================= -->
            <div v-if="diagnosis.repair_cost" class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
                    <div class="flex items-center gap-2">
                        <Calculator class="h-5 w-5 text-[#2563EB]" />
                        <div>
                            <h2 class="text-lg font-bold text-[#174EA6]">
                                Estimasi Biaya Perbaikan Berdasarkan Kualitas Suku Cadang
                            </h2>
                            <p class="text-xs text-[#64748B]">
                                Total estimasi = Harga Suku Cadang + Biaya Ongkos Pasang Teknisi
                            </p>
                        </div>
                    </div>

                    <!-- Quality Tier Selector Tabs -->
                    <div class="flex items-center gap-1.5 rounded-2xl bg-[#F1F5F9] p-1.5 border border-[#E2E8F0]">
                        <button
                            v-for="tier in ['Original', 'OEM', 'Aftermarket']"
                            :key="tier"
                            type="button"
                            @click="activeTier = tier"
                            :class="[
                                activeTier === tier
                                    ? 'bg-[#174EA6] text-white shadow-xs font-bold'
                                    : 'text-[#64748B] hover:text-[#174EA6] font-medium',
                                'rounded-xl px-3 py-1.5 text-xs transition-all cursor-pointer'
                            ]"
                        >
                            {{ tier }}
                        </button>
                    </div>
                </div>

                <!-- Active Tier Detailed Breakdown Card -->
                <div v-if="currentTierData" class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-extrabold text-[#174EA6] uppercase tracking-wide">
                                Kualitas Dipilih: {{ currentTierData.quality_tier }}
                            </span>
                            <p class="text-xs text-[#64748B] mt-0.5 max-w-xl">
                                {{ currentTierData.quality_description }}
                            </p>
                        </div>

                        <span
                            v-if="currentTierData.is_available"
                            class="rounded-full bg-[#FACC15] border border-amber-400 text-[#174EA6] text-[10px] font-black px-2.5 py-0.5 shadow-xs"
                        >
                            Data Tersedia
                        </span>
                        <span
                            v-else
                            class="rounded-full bg-[#FACC15] border border-amber-400 text-[#174EA6] text-[10px] font-black px-2.5 py-0.5 shadow-xs"
                        >
                            Harga Belum Tersedia
                        </span>
                    </div>

                    <div v-if="currentTierData.is_available" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <!-- 1. Parts Cost -->
                        <div class="rounded-2xl border border-[#E2E8F0] p-4 bg-[#F8FAFC]">
                            <p class="text-[#64748B] text-[11px] mb-1 font-semibold uppercase tracking-wider">1. Harga Suku Cadang</p>
                            <p class="text-base font-extrabold text-[#174EA6]">
                                {{ formatCurrency(currentTierData.parts_cost_min) }} - {{ formatCurrency(currentTierData.parts_cost_max) }}
                            </p>
                            <p class="text-[10px] text-[#64748B] mt-1 truncate">
                                Ref: {{ currentTierData.source_name }}
                            </p>
                        </div>

                        <!-- 2. Labor Fee -->
                        <div class="rounded-2xl border border-[#E2E8F0] p-4 bg-[#F8FAFC]">
                            <p class="text-[#64748B] text-[11px] mb-1 font-semibold uppercase tracking-wider">2. Biaya Jasa Pemasangan</p>
                            <p class="text-base font-extrabold text-[#174EA6]">
                                {{ formatCurrency(currentTierData.labor_cost_min) }} - {{ formatCurrency(currentTierData.labor_cost_max) }}
                            </p>
                            <p class="text-[10px] text-[#64748B] mt-1">
                                Garansi servis teknisi 14 - 30 hari
                            </p>
                        </div>

                        <!-- 3. Total Cost Highlighted in Brand Yellow -->
                        <div class="rounded-2xl border border-amber-400 bg-[#FACC15] p-4 shadow-xs">
                            <p class="text-[#174EA6] font-extrabold text-[11px] mb-1 uppercase tracking-wider">Total Estimasi Servis</p>
                            <p class="text-lg font-black text-[#174EA6]">
                                {{ formatCurrency(currentTierData.total_cost_min) }} - {{ formatCurrency(currentTierData.total_cost_max) }}
                            </p>
                            <p class="text-[10px] text-[#174EA6] font-bold mt-1">
                                Sudah termasuk suku cadang + ongkos jasa
                            </p>
                        </div>
                    </div>

                    <div v-else class="rounded-2xl border border-dashed border-[#CBD5E1] p-6 text-center text-xs text-[#64748B]">
                        Harga suku cadang resmi untuk tier kualitas <strong>{{ currentTierData.quality_tier }}</strong> model ini belum tersedia di katalog benchmark saat ini. Silakan periksa tier kualitas lainnya.
                    </div>
                </div>

                <!-- REPAIR VS REPLACE INTELLIGENCE CARD -->
                <div
                    :class="[
                        diagnosis.repair_cost.recommendation_type === 'optimal'
                            ? 'border-emerald-400 bg-emerald-50/95 text-emerald-950 ring-1 ring-emerald-300'
                            : diagnosis.repair_cost.recommendation_type === 'repair'
                            ? 'border-emerald-300 bg-emerald-50/80 text-emerald-950'
                            : diagnosis.repair_cost.recommendation_type === 'further_inspection' || diagnosis.repair_cost.recommendation_type === 'insufficient_data'
                            ? 'border-amber-300 bg-amber-50/90 text-amber-950'
                            : 'border-blue-200 bg-blue-50/70 text-blue-950',
                        'rounded-2xl border p-5'
                    ]"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-black/10">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <ShieldCheck v-if="diagnosis.repair_cost.recommendation_type === 'optimal'" class="h-5 w-5 text-emerald-600" />
                                <Scale v-else class="h-4 w-4 text-[#F59E0B]" />
                                <h3 class="text-sm font-extrabold text-[#174EA6]">
                                    {{ diagnosis.repair_cost.recommendation_type === 'optimal' ? 'Evaluasi Kondisi & Performa Gawai' : 'Keputusan Finansial & Keberlanjutan (Repair vs Replace)' }}
                                </h3>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    :class="[
                                        diagnosis.repair_cost.recommendation_type === 'optimal'
                                            ? 'bg-emerald-600 text-white'
                                            : diagnosis.repair_cost.recommendation_type === 'repair'
                                            ? 'bg-emerald-600 text-white'
                                            : diagnosis.repair_cost.recommendation_type === 'further_inspection' || diagnosis.repair_cost.recommendation_type === 'insufficient_data'
                                            ? 'bg-amber-500 text-white'
                                            : 'bg-blue-600 text-white',
                                        'px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase tracking-wider'
                                    ]"
                                >
                                    {{
                                        diagnosis.repair_cost.recommendation_type === 'optimal'
                                            ? 'Optimal - Bebas Kerusakan'
                                            : diagnosis.repair_cost.recommendation_type === 'repair'
                                            ? 'Recommended to Repair'
                                            : diagnosis.repair_cost.recommendation_type === 'further_inspection' || diagnosis.repair_cost.recommendation_type === 'insufficient_data'
                                            ? 'Further Inspection Required'
                                            : 'Consider Replacement'
                                    }}
                                </span>
                            </div>
                        </div>

                        <div class="text-left sm:text-right">
                            <span class="text-[10px] uppercase font-bold text-[#64748B] block">
                                {{ diagnosis.repair_cost.recommendation_type === 'optimal' ? 'Status Kebutuhan Servis' : 'Rasio Estimasi Biaya' }}
                            </span>
                            <span class="text-sm font-black" :class="diagnosis.repair_cost.recommendation_type === 'optimal' ? 'text-emerald-700' : 'text-[#174EA6]'">
                                {{
                                    diagnosis.repair_cost.recommendation_type === 'optimal'
                                        ? 'Rp 0 (Tidak Perlu Servis)'
                                        : diagnosis.device.estimated_market_value > 0
                                        ? (((diagnosis.repair_cost.total_cost_min + diagnosis.repair_cost.total_cost_max) / 2 / diagnosis.device.estimated_market_value) * 100).toFixed(1) + '%'
                                        : 'N/A'
                                }}
                            </span>
                        </div>
                    </div>
                    <p class="text-xs mt-3 leading-relaxed font-medium">
                        {{ diagnosis.repair_cost.recommendation_reason }}
                    </p>
                </div>

                <!-- POST-REPAIR SDGs IMPACT CONFIRMATION BANNER / STATUS -->
                <div
                    v-if="diagnosis.repair_confirmation"
                    class="rounded-2xl border border-emerald-300 bg-emerald-50/90 p-5 space-y-3"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <Leaf class="h-5 w-5 text-emerald-700" />
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-extrabold text-emerald-950">
                                        Hasil Servis Terkonfirmasi (SDG 12.5 Verified)
                                    </h4>
                                    <span class="rounded bg-emerald-200 text-emerald-900 border border-emerald-300 px-2 py-0.5 text-[9px] font-black uppercase">
                                        TERCATAT
                                    </span>
                                </div>
                                <p class="text-xs text-emerald-800">
                                    Terima kasih! Tindakan servis Anda telah dicatat dalam metrik pengurangan limbah elektronik platform.
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="showConfirmModal = true"
                            class="rounded-xl border border-emerald-300 bg-white px-3.5 py-1.5 text-xs font-bold text-emerald-900 hover:bg-emerald-100 transition-colors cursor-pointer shrink-0"
                        >
                            Perbarui Konfirmasi
                        </button>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2 border-t border-emerald-200/60 text-xs">
                        <div>
                            <span class="text-[10px] text-emerald-700 font-bold block uppercase">Status Servis</span>
                            <span class="font-extrabold text-emerald-950">
                                {{ diagnosis.repair_confirmation.is_repaired ? 'Berhasil Diperbaiki' : 'Tidak Diperbaiki' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] text-emerald-700 font-bold block uppercase">Biaya Aktual</span>
                            <span class="font-extrabold text-emerald-950">
                                {{ formatCurrency(diagnosis.repair_confirmation.actual_cost) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] text-emerald-700 font-bold block uppercase">Status Gawai</span>
                            <span class="font-extrabold text-emerald-950">
                                {{ diagnosis.repair_confirmation.is_still_in_use ? 'Masih Digunakan Aktif' : 'Disimpan/Daur Ulang' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10px] text-emerald-700 font-bold block uppercase">Batal Beli Baru</span>
                            <span class="font-extrabold text-emerald-950">
                                {{ diagnosis.repair_confirmation.replacement_cancelled ? 'Ya (Cegah E-Waste)' : 'Tidak' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    v-else
                    class="rounded-2xl border border-amber-400 bg-[#FACC15] p-5 space-y-3 shadow-xs"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <Leaf class="h-4 w-4 text-[#174EA6]" />
                                <h4 class="text-sm font-black text-[#174EA6]">
                                    Sudah Melakukan Servis? Konfirmasi Hasil Perbaikan Anda
                                </h4>
                            </div>
                            <p class="text-xs text-[#174EA6] font-semibold max-w-2xl leading-relaxed">
                                Bantu kami mengukur kontribusi nyata terhadap <strong>SDG 12.5 (Pencegahan Limbah Elektronik)</strong>. Apakah smartphone Anda berhasil diperbaiki dan tetap digunakan setelah diagnosis ini?
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="showConfirmModal = true"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#174EA6] px-4 py-2 text-xs font-extrabold text-white shadow-xs hover:bg-[#153e85] transition-all cursor-pointer shrink-0"
                        >
                            <Recycle class="h-3.5 w-3.5 text-[#FACC15]" />
                            <span>Konfirmasi Hasil Servis</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN D: REFERENSI HARGA MARKETPLACE (TOKOPEDIA / SHOPEE) -->
            <!-- ========================================================= -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2">
                        <ShoppingBag class="h-5 w-5 text-[#2563EB]" />
                        <h2 class="text-lg font-bold text-[#174EA6]">
                            Referensi Harga Pasar Suku Cadang (Tokopedia & Shopee)
                        </h2>
                    </div>
                    <span class="text-xs text-[#64748B]">
                        Model: <strong class="text-[#174EA6]">{{ diagnosis.device.brand }} {{ diagnosis.device.model }}</strong>
                    </span>
                </div>
                <p class="text-xs text-[#64748B] mb-5">
                    Rentang harga acuan komponen baru yang diperiksa secara berkala pada marketplace terpercaya. Tautan referensi disediakan untuk memudahkan perbandingan harga mandiri:
                </p>

                <div v-if="compatibleSpareParts.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#334155] border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] font-bold text-[#64748B] uppercase tracking-wider">
                                <th class="py-3 px-3.5">Nama Komponen</th>
                                <th class="py-3 px-3.5">Tingkat Kualitas</th>
                                <th class="py-3 px-3.5">Rentang Harga Suku Cadang</th>
                                <th class="py-3 px-3.5">Platform Sumber</th>
                                <th class="py-3 px-3.5">Terakhir Diperiksa</th>
                                <th class="py-3 px-3.5 text-right">Tautan Referensi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            <tr
                                v-for="(part, pIdx) in compatibleSpareParts"
                                :key="pIdx"
                                class="hover:bg-[#F1F5F9]/50 transition-colors"
                            >
                                <td class="py-3 px-3.5 font-bold text-[#174EA6]">
                                    {{ part.component_name }}
                                    <span v-if="part.part_number" class="block text-[10px] text-[#94A3B8] font-normal">
                                        Part ID: {{ part.part_number }}
                                    </span>
                                </td>
                                <td class="py-3 px-3.5">
                                    <span
                                        :class="[
                                            part.quality_tier === 'Original' ? 'bg-amber-100 text-amber-900 border-amber-300' :
                                            part.quality_tier === 'OEM' ? 'bg-blue-100 text-blue-900 border-blue-300' :
                                            'bg-slate-100 text-slate-800 border-slate-300',
                                            'px-2 py-0.5 rounded text-[10px] font-bold border'
                                        ]"
                                    >
                                        {{ part.quality_tier }}
                                    </span>
                                </td>
                                <td class="py-3 px-3.5 font-extrabold text-[#334155]">
                                    {{ formatCurrency(part.price_min) }} - {{ formatCurrency(part.price_max) }}
                                </td>
                                <td class="py-3 px-3.5 text-[#64748B]">
                                    {{ part.source_name }}
                                </td>
                                <td class="py-3 px-3.5 text-[#64748B]">
                                    {{ part.last_checked_at || 'Terbaru' }}
                                </td>
                                <td class="py-3 px-3.5 text-right">
                                    <a
                                        v-if="part.reference_url"
                                        :href="part.reference_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-[11px] font-bold text-[#2563EB] hover:bg-blue-50 transition-colors"
                                    >
                                        <span>Buka di {{ part.platform }}</span>
                                        <ExternalLink class="h-3 w-3" />
                                    </a>
                                    <span v-else class="text-[#94A3B8] text-[11px]">-</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="rounded-2xl border border-dashed border-[#CBD5E1] p-6 bg-[#F8FAFC]/50 text-center text-xs space-y-3">
                    <p class="text-[#475569]">
                        Katalog harga spesifik model ini belum terdaftar di database internal. Estimasi biaya dihitung menggunakan algoritma benchmark nilai pasar gawai TechSoePair.
                    </p>
                    <p class="text-[11px] font-medium text-[#64748B]">
                        Anda dapat memeriksa dan membandingkan harga suku cadang secara langsung di marketplace berikut dengan kata kunci:
                        <strong class="text-[#0F172A] font-bold">"{{ getMarketplaceSearchQuery }}"</strong>
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                        <a
                            :href="getMarketplaceSearchUrl('tokopedia')"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold hover:bg-emerald-100 transition-colors shadow-2xs text-xs"
                        >
                            <span>Cari di Tokopedia</span>
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                        <a
                            :href="getMarketplaceSearchUrl('shopee')"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-orange-50 text-orange-700 border border-orange-200 font-bold hover:bg-orange-100 transition-colors shadow-2xs text-xs"
                        >
                            <span>Cari di Shopee</span>
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN E: REKOMENDASI TEMPAT SERVIS TERDEKAT (GOOGLE MAPS)-->
            <!-- ========================================================= -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
                    <div class="flex items-center gap-2">
                        <MapPin class="h-5 w-5 text-[#2563EB]" />
                        <div>
                            <h2 class="text-lg font-bold text-[#174EA6]">
                                Tempat Servis Terdekat Rekomendasi (Google Maps)
                            </h2>
                            <p class="text-xs text-[#64748B]">
                                Menggunakan kata kunci spesialisasi: <strong class="text-[#174EA6]">"{{ brandKeyword }}"</strong>
                            </p>
                        </div>
                    </div>

                    <!-- Radius Selector -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-[#64748B] font-semibold">Radius:</span>
                        <select
                            v-model="selectedRadius"
                            @change="fetchNearbyServices"
                            class="rounded-xl border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-semibold text-[#174EA6] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                        >
                            <option :value="3000">3 km</option>
                            <option :value="5000">5 km</option>
                            <option :value="10000">10 km</option>
                            <option :value="25000">25 km</option>
                        </select>
                    </div>
                </div>

                <!-- LOCATION PERMISSION & MANUAL SEARCH CONTROL BAR -->
                <div class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4 sm:p-5 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <span class="text-xs font-extrabold text-[#174EA6] flex items-center gap-1.5">
                                <Compass class="h-4 w-4 text-[#FACC15]" />
                                <span>Pilihan Penentuan Lokasi Anda</span>
                            </span>
                            <p class="text-[11px] text-[#64748B]">
                                Aktifkan GPS otomatis untuk akurasi jarak presisi, atau ketik nama kota/kecamatan jika menolak izin GPS.
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="requestGpsLocation"
                            :disabled="isSearchingNearby"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-4 py-2 text-xs font-bold text-white shadow-xs hover:from-[#1D4ED8] hover:to-[#1E40AF] transition-all cursor-pointer disabled:opacity-50 shrink-0"
                        >
                            <Compass class="h-3.5 w-3.5 text-[#FACC15]" />
                            <span>{{ locationMode === 'gps' ? 'GPS Terhubung (Perbarui)' : 'Gunakan Lokasi GPS Saya' }}</span>
                        </button>
                    </div>

                    <!-- Manual Location Query Input -->
                    <div class="flex items-center gap-2 pt-2 border-t border-blue-200/50">
                        <div class="relative flex-1">
                            <Search class="absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-[#94A3B8]" />
                            <input
                                v-model="manualCityQuery"
                                @keyup.enter="searchByManualLocation"
                                type="text"
                                placeholder="Ketik kota atau kecamatan (misal: Purbalingga, Purwokerto, Jakarta, Semarang)..."
                                class="w-full rounded-xl border border-[#CBD5E1] bg-white pl-9 pr-3 py-1.5 text-xs text-[#334155] placeholder:text-[#94A3B8] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                            />
                        </div>
                        <button
                            type="button"
                            @click="searchByManualLocation"
                            :disabled="isSearchingNearby"
                            class="rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-1.5 text-xs font-bold text-[#174EA6] hover:bg-[#F8FAFC] transition-colors cursor-pointer shrink-0"
                        >
                            Cari
                        </button>
                    </div>

                    <!-- Quick City Recommendation Pills -->
                    <div class="flex items-center gap-1.5 flex-wrap pt-1">
                        <span class="text-[11px] font-semibold text-[#64748B]">Pilihan Cepat:</span>
                        <button
                            v-for="city in ['Purbalingga', 'Purwokerto', 'Cilacap', 'Semarang', 'Yogyakarta', 'Jakarta', 'Bandung', 'Surabaya']"
                            :key="city"
                            type="button"
                            @click="selectQuickCity(city)"
                            class="rounded-lg border border-blue-200 bg-white hover:bg-blue-50 px-2 py-0.5 text-[11px] font-bold text-[#174EA6] transition-colors cursor-pointer"
                        >
                            {{ city }}
                        </button>
                    </div>

                    <!-- GPS Desktop IP Detection Notice -->
                    <div v-if="locationMode === 'gps' && userLocation.lat" class="rounded-xl border border-blue-200 bg-white/90 p-3 text-xs text-[#174EA6] flex items-start gap-2.5">
                        <Info class="h-4 w-4 text-[#2563EB] shrink-0 mt-0.5" />
                        <div class="space-y-0.5">
                            <p class="font-bold">GPS Browser: Lat {{ userLocation.lat.toFixed(4) }}, Lng {{ userLocation.lng.toFixed(4) }}</p>
                            <p class="text-[11px] text-[#64748B] leading-relaxed">
                                Catatan: Browser di komputer/laptop mendeteksi lokasi lewat alamat IP provider internet (ISP) yang sering kali berpusat di Surabaya/Jakarta. Jika lokasi fisik Anda di daerah lain (seperti <strong>Purbalingga</strong> atau <strong>Purwokerto</strong>), gunakan <strong>Pilihan Cepat</strong> atau ketik nama kota Anda di kolom atas.
                            </p>
                        </div>
                    </div>

                    <!-- Notice or Error Alert -->
                    <div v-if="locationErrorMessage" class="rounded-xl border border-red-200 bg-red-50 p-2.5 text-xs text-red-800 flex items-start gap-2">
                        <AlertTriangle class="h-4 w-4 text-red-600 shrink-0 mt-0.5" />
                        <span>{{ locationErrorMessage }}</span>
                    </div>
                </div>

                <!-- NEARBY PLACES LIST & INTERACTIVE MAP VIEW -->
                <div v-if="isSearchingNearby" class="rounded-2xl border border-[#E2E8F0] p-12 text-center text-xs text-[#64748B]">
                    <div class="inline-block animate-spin h-6 w-6 border-2 border-[#174EA6] border-t-transparent rounded-full mb-2"></div>
                    <p class="font-bold text-[#174EA6]">Mencari tempat servis terdekat...</p>
                    <p class="text-[11px] text-[#94A3B8]">Menghubungkan titik koordinat dan menghitung estimasi jarak.</p>
                </div>

                <div v-else-if="nearbyResults && nearbyResults.places && nearbyResults.places.length > 0" class="space-y-4">
                    <div class="flex items-center justify-between text-xs text-[#64748B]">
                        <span>Ditemukan <strong>{{ nearbyResults.places.length }}</strong> tempat servis di sekitar area pencarian:</span>
                        <span v-if="nearbyResults.is_simulated" class="text-[10px] text-amber-900 bg-amber-50 border border-amber-300 rounded px-2 py-0.5 font-bold">
                            Mode Simulasi Lokasi (Data Direktori)
                        </span>
                        <span v-else class="text-[10px] text-emerald-800 bg-emerald-50 border border-emerald-300 rounded px-2 py-0.5 font-bold">
                            Live Google Places API
                        </span>
                    </div>

                    <!-- Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            v-for="place in nearbyResults.places"
                            :key="place.id"
                            class="rounded-2xl border border-[#E2E8F0] p-5 bg-white shadow-xs hover:border-blue-300 hover:shadow-md transition-all flex flex-col justify-between space-y-4"
                        >
                            <div class="space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-sm font-extrabold text-[#174EA6] leading-snug">
                                        {{ place.name }}
                                    </h3>
                                    <span v-if="place.distance_km !== null" class="shrink-0 rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 text-[10px] font-black text-[#174EA6] shadow-xs">
                                        ~{{ place.distance_km }} km
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 text-xs text-[#64748B]">
                                    <div v-if="place.rating" class="flex items-center gap-1 text-amber-700 font-extrabold">
                                        <Star class="h-3.5 w-3.5 fill-amber-400 text-amber-400" />
                                        <span>{{ place.rating }}</span>
                                        <span class="text-[10px] text-[#94A3B8]">({{ place.user_ratings_total }} ulasan)</span>
                                    </div>
                                    <span class="text-slate-300">|</span>
                                    <span class="text-[11px] text-[#64748B] font-medium">{{ place.brand_specialization }}</span>
                                </div>

                                <p class="text-xs text-[#475569] leading-relaxed flex items-start gap-1.5 pt-1">
                                    <MapPin class="h-3.5 w-3.5 text-[#94A3B8] shrink-0 mt-0.5" />
                                    <span>{{ place.address }}</span>
                                </p>
                            </div>

                            <!-- Action Buttons per Repair Place (Google Maps, Directions, Phone) -->
                            <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-[#F1F5F9]">
                                <a
                                    :href="place.google_maps_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-bold text-[#174EA6] hover:bg-blue-50 transition-colors"
                                >
                                    <ExternalLink class="h-3.5 w-3.5 text-[#2563EB]" />
                                    <span>Lihat di Maps</span>
                                </a>

                                <a
                                    :href="place.directions_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#2563EB] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#1D4ED8] transition-colors shadow-xs"
                                >
                                    <Navigation class="h-3.5 w-3.5 text-[#FACC15]" />
                                    <span>Petunjuk Arah</span>
                                </a>

                                <a
                                    v-if="place.phone_number"
                                    :href="`tel:${place.phone_number.replace(/\s+/g, '')}`"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-bold text-[#334155] hover:bg-[#F8FAFC] transition-colors ml-auto"
                                >
                                    <Phone class="h-3.5 w-3.5 text-emerald-600" />
                                    <span>Hubungi</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="rounded-2xl border border-dashed border-[#CBD5E1] p-8 text-center text-xs text-[#64748B]">
                    Tidak ada tempat servis yang terdeteksi di dalam radius {{ selectedRadius / 1000 }} km. Coba perbesar radius pencarian atau gunakan pencarian manual dengan nama kota lain.
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- SECTION: FOTO PERANGKAT YANG DIUNGGAH                     -->
            <!-- ========================================================= -->
            <div v-if="diagnosis.images && diagnosis.images.length > 0" class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <div class="flex items-center gap-2 mb-4">
                    <Camera class="h-5 w-5 text-[#2563EB]" />
                    <h2 class="text-lg font-bold text-[#174EA6]">
                        Foto Fisik yang Dianalisis
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div
                        v-for="img in diagnosis.images"
                        :key="img.id"
                        class="rounded-2xl border border-[#E2E8F0] overflow-hidden bg-[#F1F5F9]"
                    >
                        <div class="relative">
                            <img
                                :src="`/diagnosis/images/${img.id}`"
                                :alt="img.file_name"
                                class="h-48 w-full object-cover"
                            />
                            <div class="absolute bottom-2 left-2 rounded-lg bg-black/60 px-2 py-0.5 text-[10px] text-white backdrop-blur-xs font-medium">
                                {{ (img.file_size / 1024).toFixed(0) }} KB
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- DISCLAIMER RESMI BATASAN LAYANAN                          -->
            <!-- ========================================================= -->
            <div class="rounded-2xl border border-amber-400 bg-[#FACC15] p-5 text-xs text-[#174EA6] space-y-1.5 shadow-xs">
                <p class="font-extrabold text-[#174EA6] flex items-center gap-1.5">
                    <AlertTriangle class="h-4 w-4 text-[#174EA6]" />
                    <span>Disclaimer Batasan Layanan TechSoePair</span>
                </p>
                <p class="leading-relaxed text-[#174EA6] font-medium">
                    Hasil analisis di atas merupakan indikasi diagnosis awal berbantuan komputasi kecerdasan buatan, referensi harga suku cadang pasar, dan direktori tempat servis umum. TechSoePair tidak mengklaim tempat servis pihak ketiga sebagai pusat servis resmi (*authorized service center*) tanpa konfirmasi mandiri dari pihak merek. Kepastian kerusakan komponen internal wajib dikonfirmasi melalui pembongkaran fisik dan pengujian langsung oleh teknisi bersertifikasi.
                </p>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- POST-REPAIR CONFIRMATION MODAL                            -->
        <!-- ========================================================= -->
        <div
            v-if="showConfirmModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto"
        >
            <div class="relative w-full max-w-lg rounded-3xl bg-white p-6 sm:p-8 shadow-2xl border border-slate-200 my-8 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <Leaf class="h-5 w-5 text-emerald-600" />
                        <div>
                            <h3 class="text-base font-extrabold text-[#174EA6]">
                                Konfirmasi Hasil Servis Gawai
                            </h3>
                            <p class="text-[11px] text-[#64748B]">Mendukung pencatatan SDG 12.5 (Pencegahan Limbah Elektronik)</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showConfirmModal = false"
                        class="h-8 w-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center cursor-pointer"
                    >
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form @submit.prevent="submitRepairConfirmation" class="space-y-4 text-xs">
                    <!-- Q1: Apakah berhasil diperbaiki? -->
                    <div class="space-y-1.5">
                        <label class="font-bold text-[#174EA6] block">1. Apakah smartphone Anda berhasil diperbaiki?</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label
                                :class="[
                                    confirmForm.is_repaired ? 'border-emerald-500 bg-emerald-50 text-emerald-950 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-700',
                                    'flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition-colors text-xs'
                                ]"
                            >
                                <input type="radio" :value="true" v-model="confirmForm.is_repaired" class="text-emerald-600" />
                                <span>Ya, Berhasil Normal</span>
                            </label>
                            <label
                                :class="[
                                    !confirmForm.is_repaired ? 'border-amber-500 bg-amber-50 text-amber-950 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-700',
                                    'flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition-colors text-xs'
                                ]"
                            >
                                <input type="radio" :value="false" v-model="confirmForm.is_repaired" class="text-amber-600" />
                                <span>Tidak / Daur Ulang</span>
                            </label>
                        </div>
                    </div>

                    <!-- Q2: Komponen apa yang diganti? -->
                    <div v-if="confirmForm.is_repaired" class="space-y-1.5">
                        <label class="font-bold text-[#174EA6] block">2. Komponen apa saja yang diganti oleh teknisi?</label>
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap gap-2">
                                <label
                                    v-for="cName in ['Layar / LCD', 'Baterai', 'Port Charger', 'Kaca Kamera', 'Kaca Belakang']"
                                    :key="cName"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-700 cursor-pointer hover:bg-slate-50"
                                >
                                    <input
                                        type="checkbox"
                                        :value="cName"
                                        v-model="confirmForm.replaced_components"
                                        class="rounded text-[#2563EB]"
                                    />
                                    <span>{{ cName }}</span>
                                </label>
                            </div>
                            <input
                                v-model="confirmForm.custom_component_input"
                                type="text"
                                placeholder="Komponen lainnya (opsional, misal: IC Power, Flexible button)..."
                                class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                            />
                        </div>
                    </div>

                    <!-- Q3: Berapa biaya aktualnya? -->
                    <div class="space-y-1">
                        <label class="font-bold text-[#174EA6] block">3. Berapa total biaya servis aktual yang Anda bayarkan?</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rp</span>
                            <input
                                v-model.number="confirmForm.actual_cost"
                                type="number"
                                min="0"
                                step="10000"
                                required
                                class="w-full rounded-xl border border-slate-200 pl-10 pr-3 py-2 text-xs font-black text-[#174EA6] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                            />
                        </div>
                        <span class="text-[10px] text-slate-400">Total suku cadang + ongkos jasa teknisi.</span>
                    </div>

                    <!-- Q4: Apakah masih digunakan? -->
                    <div class="space-y-1.5">
                        <label class="font-bold text-[#174EA6] block">4. Apakah smartphone ini masih digunakan setelah diservis?</label>
                        <select
                            v-model="confirmForm.device_disposition"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-[#174EA6] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                        >
                            <option value="active_daily">Ya, sebagai gawai utama harian</option>
                            <option value="secondary_backup">Ya, sebagai gawai cadangan / keluarga</option>
                            <option value="resold">Telah dijual kembali (secondhand)</option>
                            <option value="recycled_ewaste">Diarahkan ke fasilitas daur ulang limbah e-waste</option>
                        </select>
                    </div>

                    <!-- Q5: Apakah membatalkan rencana beli HP baru? -->
                    <div class="space-y-1.5">
                        <label class="font-bold text-[#174EA6] block">5. Apakah servis ini membuat Anda membatalkan niat membeli HP baru?</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label
                                :class="[
                                    confirmForm.replacement_cancelled ? 'border-blue-500 bg-blue-50 text-blue-950 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-700',
                                    'flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer transition-colors text-xs'
                                ]"
                            >
                                <input type="radio" :value="true" v-model="confirmForm.replacement_cancelled" class="text-[#2563EB]" />
                                <span>Ya, Batal Beli Baru</span>
                            </label>
                            <label
                                :class="[
                                    !confirmForm.replacement_cancelled ? 'border-slate-300 bg-slate-100 text-slate-900 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-700',
                                    'flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer transition-colors text-xs'
                                ]"
                            >
                                <input type="radio" :value="false" v-model="confirmForm.replacement_cancelled" class="text-slate-600" />
                                <span>Tidak Berencana Ganti</span>
                            </label>
                        </div>
                    </div>

                    <!-- Q6: Tempat servis -->
                    <div class="space-y-1.5">
                        <label class="font-bold text-[#174EA6] block">6. Di mana Anda melakukan perbaikan?</label>
                        <select
                            v-model="confirmForm.technician_type"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-[#174EA6] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                        >
                            <option value="independent_repair_shop">Bengkel Servis Independen / Tempat Servis Terdekat</option>
                            <option value="brand_service_center">Pusat Servis Resmi Merek (Authorized Service Center)</option>
                            <option value="diy_self_repair">Diperbaiki Sendiri (DIY Mandiri)</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <!-- Notes -->
                    <div class="space-y-1">
                        <label class="font-bold text-[#174EA6] block">7. Catatan / Nama Bengkel Servis (Opsional)</label>
                        <textarea
                            v-model="confirmForm.feedback_notes"
                            rows="2"
                            placeholder="Tuliskan nama toko atau pengalaman servis Anda..."
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB]"
                        ></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                        <button
                            type="button"
                            @click="showConfirmModal = false"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="isSubmittingConfirmation"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 px-5 py-2 text-xs font-bold text-white shadow-xs hover:from-emerald-700 hover:to-teal-800 transition-all cursor-pointer disabled:opacity-50"
                        >
                            <Leaf class="h-3.5 w-3.5 text-[#FACC15]" />
                            <span>{{ isSubmittingConfirmation ? 'Menyimpan...' : 'Simpan Konfirmasi SDGs' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
