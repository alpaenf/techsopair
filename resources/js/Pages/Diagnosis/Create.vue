<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Smartphone,
    Layers,
    Camera,
    BatteryCharging,
    Cable,
    Cpu,
    UploadCloud,
    X,
    CheckCircle2,
    ArrowRight,
    ArrowLeft,
    AlertCircle,
    Info,
    ShieldCheck,
    Sparkles,
} from 'lucide-vue-next';

const props = defineProps({
    devices: {
        type: Array,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    brands: {
        type: Array,
        required: true,
    },
});

const currentStep = ref(1);
const selectedBrand = ref('');
const imagePreviews = ref([]);
const uploadError = ref('');

const form = useForm({
    device_id: '',
    is_custom_device: false,
    custom_brand: '',
    custom_model: '',
    custom_market_value: '',
    custom_release_year: new Date().getFullYear(),
    damage_category_id: '',
    symptoms: [],
    description: '',
    images: [],
});

// Filter devices by selected brand
const filteredDevices = computed(() => {
    if (!selectedBrand.value) return [];
    return props.devices.filter((d) => d.brand === selectedBrand.value);
});

// Selected device object
const selectedDevice = computed(() => {
    if (form.is_custom_device) {
        return {
            brand: form.custom_brand || selectedBrand.value || 'Perangkat Khusus',
            model: form.custom_model || 'Model Belum Terdaftar',
            is_custom: true,
        };
    }
    return props.devices.find((d) => d.id === form.device_id) || null;
});

// Selected category object
const selectedCategory = computed(() => {
    return props.categories.find((c) => c.id === form.damage_category_id) || null;
});

// Category icon helper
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
            return Cpu;
    }
};

const selectBrand = (brand) => {
    selectedBrand.value = brand;
    form.is_custom_device = false;
    form.device_id = '';
};

const enableCustomDevice = () => {
    form.is_custom_device = true;
    form.device_id = '';
    if (!form.custom_brand && selectedBrand.value) {
        form.custom_brand = selectedBrand.value;
    }
};

const disableCustomDevice = () => {
    form.is_custom_device = false;
};

const selectCategory = (catId) => {
    form.damage_category_id = catId;
    form.symptoms = []; // reset symptoms when category changes
};

const toggleSymptom = (symptomId) => {
    const symObj = (selectedCategory.value?.symptoms || []).find((s) => s.id === symptomId);
    const isHealthCheck = symObj?.name?.toLowerCase().includes('pemeriksaan rutin');

    const idx = form.symptoms.indexOf(symptomId);
    if (idx > -1) {
        form.symptoms.splice(idx, 1);
    } else {
        if (isHealthCheck) {
            // Uncheck other damage symptoms when health check is selected
            form.symptoms = [symptomId];
        } else {
            // Remove health check symptom if a specific damage symptom is picked
            form.symptoms = form.symptoms.filter((id) => {
                const s = (selectedCategory.value?.symptoms || []).find((item) => item.id === id);
                return !s?.name?.toLowerCase().includes('pemeriksaan rutin');
            });
            form.symptoms.push(symptomId);
        }
    }
};

// Handle photo upload
const handleImageUpload = (event) => {
    uploadError.value = '';
    const files = Array.from(event.target.files || []);

    if (form.images.length + files.length > 3) {
        uploadError.value = 'Maksimal 3 foto yang dapat diunggah per sesi diagnosis.';
        return;
    }

    for (const file of files) {
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            uploadError.value = 'Format file tidak didukung. Harap gunakan format JPG, PNG, atau WEBP.';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            uploadError.value = `Ukuran file "${file.name}" melebihi batas maksimal 5 MB.`;
            return;
        }

        form.images.push(file);

        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreviews.value.push({
                url: e.target.result,
                name: file.name,
                size: (file.size / 1024).toFixed(0) + ' KB',
            });
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = (index) => {
    form.images.splice(index, 1);
    imagePreviews.value.splice(index, 1);
};

// Step validations
const canProceedFromStep1 = computed(() => {
    if (form.is_custom_device) {
        return !!form.custom_brand?.trim() && !!form.custom_model?.trim();
    }
    return !!form.device_id;
});
const canProceedFromStep2 = computed(() => !!form.damage_category_id);
const canProceedFromStep3 = computed(() => form.symptoms.length > 0);

const nextStep = () => {
    if (currentStep.value === 1 && !canProceedFromStep1.value) return;
    if (currentStep.value === 2 && !canProceedFromStep2.value) return;
    if (currentStep.value === 3 && !canProceedFromStep3.value) return;
    if (currentStep.value < 5) currentStep.value++;
};

const prevStep = () => {
    if (currentStep.value > 1) currentStep.value--;
};

const submitDiagnosis = () => {
    form.post(route('diagnosis.store'), {
        forceFormData: true,
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Diagnosis Smartphone Baru - TechSoePair" />

        <div class="mx-auto max-w-4xl space-y-6">
            <!-- Header section -->
            <div>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#FACC15] border border-amber-400 px-3 py-1 text-xs font-extrabold text-[#174EA6] shadow-xs mb-1">
                    <Sparkles class="h-3.5 w-3.5 text-[#174EA6]" />
                    <span>Formulir Diagnosis Terarah</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#174EA6]">
                    Uji Kondisi & Estimasi Kerusakan Smartphone
                </h1>
                <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                    Lengkapi informasi model perangkat, gejala keluhan, dan foto fisik untuk mendapatkan rekomendasi perbaikan awal.
                </p>
            </div>

            <!-- Multi-step Indicator Bar -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-4 shadow-xs">
                <div class="grid grid-cols-5 gap-2 text-center text-xs font-medium">
                    <div
                        v-for="step in [
                            { num: 1, label: 'Perangkat' },
                            { num: 2, label: 'Kategori' },
                            { num: 3, label: 'Gejala' },
                            { num: 4, label: 'Foto' },
                            { num: 5, label: 'Tinjau' },
                        ]"
                        :key="step.num"
                        class="flex flex-col items-center gap-1.5"
                    >
                        <div
                            :class="[
                                currentStep === step.num
                                    ? 'bg-[#174EA6] text-white ring-4 ring-amber-200 font-bold'
                                    : currentStep > step.num
                                    ? 'bg-gradient-to-tr from-[#174EA6] to-[#2563EB] text-white ring-2 ring-[#FACC15]'
                                    : 'bg-[#F1F5F9] text-[#64748B]',
                                'flex h-8 w-8 sm:h-9 sm:w-9 items-center justify-center rounded-full text-xs transition-all shadow-xs'
                            ]"
                        >
                            <CheckCircle2 v-if="currentStep > step.num" class="h-4 w-4 text-[#FACC15]" aria-hidden="true" />
                            <span v-else>{{ step.num }}</span>
                        </div>
                        <span
                            :class="[
                                currentStep === step.num ? 'text-[#174EA6] font-bold' : 'text-[#64748B]',
                                'text-[11px] truncate max-w-full'
                            ]"
                        >
                            {{ step.label }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Form Container Card -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs">
                <!-- STEP 1: PILIH PERANGKAT -->
                <div v-if="currentStep === 1" class="space-y-6">
                    <div>
                        <h2 class="text-base font-bold text-[#174EA6]">Langkah 1: Pilih Merek dan Model Smartphone</h2>
                        <p class="text-xs text-[#64748B] mt-1">
                            Pilih merek ponsel cerdas Anda, kemudian tentukan seri model yang sesuai.
                        </p>
                    </div>

                    <!-- Helpful Tips to verify model in Settings -->
                    <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-3.5 flex items-start gap-3 text-xs">
                        <Info class="h-4 w-4 text-[#174EA6] shrink-0 mt-0.5" />
                        <div class="space-y-0.5 text-[#334155]">
                            <p class="font-bold text-[#174EA6]">Tips Mengetahui Model Pasti Ponsel Anda:</p>
                            <p class="text-[11px] text-[#475569] leading-relaxed">
                                Buka menu <strong>Pengaturan > Tentang Ponsel (Settings > About Phone)</strong> untuk melihat nama model dan nomor seri resmi. Anda juga dapat memeriksa stiker bodi belakang atau dus pembelian.
                            </p>
                        </div>
                    </div>

                    <!-- Mode Toggle: Catalog vs Custom Unlisted -->
                    <div v-if="!form.is_custom_device" class="space-y-5">
                        <!-- Brand Selector Pills -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#334155] mb-2.5">
                                Merek Smartphone
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="b in brands"
                                    :key="b"
                                    type="button"
                                    @click="selectBrand(b)"
                                    :class="[
                                        selectedBrand === b
                                            ? 'bg-[#174EA6] text-white font-extrabold border-[#174EA6] shadow-xs ring-2 ring-[#FACC15]'
                                            : 'bg-white text-[#334155] border-[#E2E8F0] hover:bg-[#F1F5F9]',
                                        'rounded-xl border px-4 py-2 text-xs transition-all focus:outline-none cursor-pointer'
                                    ]"
                                >
                                    {{ b }}
                                </button>
                            </div>
                        </div>

                        <!-- Model Selector Grid -->
                        <div v-if="selectedBrand">
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#334155] mb-2.5">
                                Pilih Model {{ selectedBrand }}
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                <button
                                    v-for="dev in filteredDevices"
                                    :key="dev.id"
                                    type="button"
                                    @click="form.device_id = dev.id"
                                    :class="[
                                        form.device_id === dev.id
                                            ? 'border-amber-400 bg-amber-50/70 text-[#174EA6] ring-2 ring-amber-400 shadow-xs'
                                            : 'border-[#E2E8F0] bg-white text-[#334155] hover:bg-[#F1F5F9]',
                                        'flex flex-col text-left rounded-2xl border p-4 transition-all focus:outline-none cursor-pointer'
                                    ]"
                                >
                                    <span class="font-bold text-xs">{{ dev.model }}</span>
                                    <span class="text-[11px] text-[#64748B] mt-0.5">Tahun Rilis: {{ dev.release_year || 'N/A' }}</span>
                                    <span class="text-[10px] text-amber-900 font-bold bg-amber-100/80 px-2 py-0.5 rounded-md mt-2 w-fit">
                                        Est. Nilai: Rp {{ Number(dev.estimated_market_value).toLocaleString('id-ID') }}
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div v-else class="rounded-2xl border border-dashed border-[#E2E8F0] p-6 text-center text-xs text-[#64748B]">
                            Silakan klik salah satu merek smartphone di atas untuk melihat daftar model yang tersedia.
                        </div>
                    </div>

                    <!-- Unlisted Device Option Card -->
                    <div class="pt-2 border-t border-[#E2E8F0]">
                        <div v-if="!form.is_custom_device" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0]">
                            <div>
                                <p class="text-xs font-bold text-[#0F172A]">Model smartphone Anda tidak ditemukan di daftar katalog?</p>
                                <p class="text-[11px] text-[#64748B]">Anda tetap dapat melakukan diagnosis dengan memasukkan nama merek dan tipe ponsel secara manual.</p>
                            </div>
                            <button
                                type="button"
                                @click="enableCustomDevice"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 text-[#174EA6] border border-blue-200 text-xs font-bold hover:bg-blue-100 transition-colors shrink-0"
                            >
                                <span>Input Model Manual</span>
                                <ArrowRight class="h-3.5 w-3.5" />
                            </button>
                        </div>

                        <div v-else class="space-y-4 p-5 rounded-2xl bg-amber-50/40 border border-amber-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <Smartphone class="h-4 w-4 text-amber-700" />
                                    <h3 class="text-xs font-bold text-amber-950 uppercase tracking-wider">Input Model Belum Terdaftar</h3>
                                </div>
                                <button
                                    type="button"
                                    @click="disableCustomDevice"
                                    class="text-xs font-bold text-[#2563EB] hover:underline"
                                >
                                    Kembali ke Pilihan Katalog
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-[#334155] mb-1">Merek Ponsel <span class="text-red-500">*</span></label>
                                    <input
                                        type="text"
                                        v-model="form.custom_brand"
                                        placeholder="Contoh: Infinix, Sharp, Tecno, ASUS..."
                                        class="w-full rounded-xl border-[#E2E8F0] p-2.5 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                                    />
                                    <div v-if="form.errors.custom_brand" class="text-[11px] text-red-600 mt-1">
                                        {{ form.errors.custom_brand }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#334155] mb-1">Nama / Seri Model Lengkap <span class="text-red-500">*</span></label>
                                    <input
                                        type="text"
                                        v-model="form.custom_model"
                                        placeholder="Contoh: Zero 30 5G, Aquos Sense 8..."
                                        class="w-full rounded-xl border-[#E2E8F0] p-2.5 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                                    />
                                    <div v-if="form.errors.custom_model" class="text-[11px] text-red-600 mt-1">
                                        {{ form.errors.custom_model }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#334155] mb-1">Perkiraan Harga Beli / Nilai Pasar (Rp)</label>
                                    <input
                                        type="number"
                                        v-model="form.custom_market_value"
                                        placeholder="Contoh: 3500000"
                                        class="w-full rounded-xl border-[#E2E8F0] p-2.5 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                                    />
                                    <p class="text-[10px] text-[#64748B] mt-0.5">Digunakan untuk acuan rasio perbaikan vs ganti unit baru.</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#334155] mb-1">Tahun Rilis (Opsional)</label>
                                    <input
                                        type="number"
                                        v-model="form.custom_release_year"
                                        placeholder="2023"
                                        class="w-full rounded-xl border-[#E2E8F0] p-2.5 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="form.errors.device_id" class="text-xs text-red-600">
                        {{ form.errors.device_id }}
                    </div>
                </div>

                <!-- STEP 2: PILIH KATEGORI KERUSAKAN -->
                <div v-if="currentStep === 2" class="space-y-6">
                    <div>
                        <h2 class="text-base font-bold text-[#174EA6]">Langkah 2: Pilih Kategori Masalah</h2>
                        <p class="text-xs text-[#64748B] mt-1">
                            Pilih bagian atau komponen smartphone yang saat ini mengalami keluhan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="selectCategory(cat.id)"
                            :class="[
                                form.damage_category_id === cat.id
                                    ? 'border-amber-400 bg-amber-50/70 ring-2 ring-amber-400 shadow-xs'
                                    : 'border-[#E2E8F0] bg-white hover:bg-[#F1F5F9]',
                                'flex items-start gap-3.5 rounded-2xl border p-4 text-left transition-all focus:outline-none cursor-pointer'
                            ]"
                        >
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 border border-blue-200 text-[#174EA6]">
                                <component :is="getCategoryIcon(cat.slug)" class="h-5 w-5 text-[#174EA6]" />
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#174EA6]">{{ cat.name }}</h3>
                                <p class="text-xs text-[#64748B] mt-1 leading-relaxed">{{ cat.description }}</p>
                            </div>
                        </button>
                    </div>

                    <div v-if="form.errors.damage_category_id" class="text-xs text-red-600">
                        {{ form.errors.damage_category_id }}
                    </div>
                </div>

                <!-- STEP 3: PILIH GEJALA & DESKRIPSI -->
                <div v-if="currentStep === 3" class="space-y-6">
                    <div>
                        <h2 class="text-base font-bold text-[#174EA6]">Langkah 3: Pilih Gejala Kerusakan</h2>
                        <p class="text-xs text-[#64748B] mt-1">
                            Centang satu atau lebih kondisi yang terjadi pada {{ selectedCategory ? selectedCategory.name : 'perangkat Anda' }}.
                        </p>
                    </div>

                    <div v-if="selectedCategory && selectedCategory.symptoms" class="space-y-2.5">
                        <label
                            v-for="sym in selectedCategory.symptoms"
                            :key="sym.id"
                            :class="[
                                sym.name.includes('Pemeriksaan Rutin')
                                    ? (form.symptoms.includes(sym.id) ? 'bg-emerald-50/90 border-emerald-400 ring-2 ring-emerald-300' : 'bg-emerald-50/40 border-emerald-200 hover:bg-emerald-50/80')
                                    : (form.symptoms.includes(sym.id) ? 'bg-blue-50/50 border-[#174EA6]' : 'border-[#E2E8F0] hover:bg-[#F1F5F9]'),
                                'flex items-start gap-3 rounded-2xl border p-3.5 transition-all cursor-pointer'
                            ]"
                        >
                            <input
                                type="checkbox"
                                :value="sym.id"
                                :checked="form.symptoms.includes(sym.id)"
                                @change="toggleSymptom(sym.id)"
                                class="mt-0.5 rounded border-[#E2E8F0] text-[#174EA6] focus:ring-[#FACC15]"
                            />
                            <div class="text-xs text-[#334155] leading-relaxed">
                                <div v-if="sym.name.includes('Pemeriksaan Rutin')" class="flex items-center gap-1.5 mb-1">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <ShieldCheck class="h-3 w-3 text-emerald-600" />
                                        <span>Opsi Health Check (Kondisi Normal)</span>
                                    </span>
                                </div>
                                <span class="font-medium" :class="sym.name.includes('Pemeriksaan Rutin') ? 'text-emerald-950 font-bold' : ''">{{ sym.name }}</span>
                                <p v-if="sym.description" class="text-[11px] text-[#64748B] mt-0.5">{{ sym.description }}</p>
                            </div>
                        </label>
                    </div>

                    <!-- Additional Notes Textarea -->
                    <div>
                        <label for="desc" class="block text-xs font-bold uppercase tracking-wider text-[#334155] mb-1.5">
                            Deskripsi Tambahan (Opsional)
                        </label>
                        <textarea
                            id="desc"
                            v-model="form.description"
                            rows="3"
                            placeholder="Jelaskan riwayat insiden (contoh: terjatuh dari meja, terkena percikan air, atau mulai lambat setelah update)..."
                            class="w-full rounded-2xl border-[#E2E8F0] p-3.5 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                        ></textarea>
                    </div>

                    <div v-if="form.errors.symptoms" class="text-xs text-red-600">
                        {{ form.errors.symptoms }}
                    </div>
                </div>

                <!-- STEP 4: UNGGAH FOTO FISIK -->
                <div v-if="currentStep === 4" class="space-y-6">
                    <div>
                        <h2 class="text-base font-bold text-[#174EA6]">Langkah 4: Unggah Foto Kondisi Smartphone</h2>
                        <p class="text-xs text-[#64748B] mt-1">
                            Foto membantu algoritma menganalisis kerusakan fisik secara visual. Maksimal 3 foto (JPG, PNG, WEBP, maks 5 MB).
                        </p>
                    </div>

                    <!-- Target Device Confirmation Badge to prevent mismatch -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2.5">
                            <Smartphone class="h-4 w-4 text-[#174EA6] shrink-0" />
                            <div class="flex items-center flex-wrap gap-2">
                                <span class="text-[#64748B]">Target Ponsel yang Didiagnosis:</span>
                                <strong class="text-[#0F172A] font-extrabold">{{ selectedDevice ? `${selectedDevice.brand} ${selectedDevice.model}` : 'Smartphone' }}</strong>
                                <span v-if="form.is_custom_device" class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                    Model Kustom (Belum Terdaftar)
                                </span>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="currentStep = 1"
                            class="text-[11px] font-bold text-[#2563EB] hover:underline self-start sm:self-auto"
                        >
                            Ubah Model
                        </button>
                    </div>

                    <!-- Shooting Tips / Multi-Angle Guidance Cards -->
                    <div class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <Sparkles class="h-4 w-4 text-[#174EA6]" />
                            <h3 class="text-xs font-bold text-[#174EA6] uppercase tracking-wider">
                                Panduan Pemotretan untuk Akurasi Diagnosis Maksimal
                            </h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                <div class="flex items-center gap-1.5 font-bold text-[#0F172A] mb-1">
                                    <span class="h-5 w-5 rounded-full bg-blue-100 text-[#174EA6] flex items-center justify-center text-[10px]">1</span>
                                    <span>Nyalakan Layar</span>
                                </div>
                                <p class="text-[11px] text-[#64748B] leading-relaxed">
                                    Aktifkan layar dengan kecerahan cukup agar dead pixel, garis warna, atau noda kristal cair (ink bleed) terbaca jelas oleh AI.
                                </p>
                            </div>
                            <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                <div class="flex items-center gap-1.5 font-bold text-[#0F172A] mb-1">
                                    <span class="h-5 w-5 rounded-full bg-blue-100 text-[#174EA6] flex items-center justify-center text-[10px]">2</span>
                                    <span>Hindari Pantulan Lampu</span>
                                </div>
                                <p class="text-[11px] text-[#64748B] leading-relaxed">
                                    Miringkan sudut ponsel sedikit dari cahaya lampu langsung agar silau pantulan tidak mengaburkan baret mikro atau retak kaca.
                                </p>
                            </div>
                            <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                <div class="flex items-center gap-1.5 font-bold text-[#0F172A] mb-1">
                                    <span class="h-5 w-5 rounded-full bg-blue-100 text-[#174EA6] flex items-center justify-center text-[10px]">3</span>
                                    <span>Rekomendasi 3 Sudut</span>
                                </div>
                                <p class="text-[11px] text-[#64748B] leading-relaxed">
                                    Foto 1: Layar depan utuh. Foto 2: Sudut/bezel benturan atau retak. Foto 3: Modul kamera atau bodi belakang.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Drag and Drop Box -->
                    <div
                        v-if="form.images.length < 3"
                        class="relative rounded-3xl border-2 border-dashed border-amber-300 bg-amber-50/30 p-6 text-center hover:bg-amber-50/60 transition-colors"
                    >
                        <input
                            type="file"
                            multiple
                            accept="image/jpeg,image/png,image/webp"
                            @change="handleImageUpload"
                            class="absolute inset-0 h-full w-full opacity-0 cursor-pointer"
                        />
                        <div class="flex flex-col items-center justify-center space-y-2">
                            <UploadCloud class="h-10 w-10 text-[#F59E0B]" />
                            <p class="text-xs font-bold text-[#174EA6]">
                                Klik atau seret foto kondisi smartphone ke sini
                            </p>
                            <p class="text-[11px] text-[#64748B]">
                                JPG, PNG, atau WEBP hingga 5 MB (Tersisa {{ 3 - form.images.length }} foto)
                            </p>
                        </div>
                    </div>

                    <!-- Upload Error Banner -->
                    <div v-if="uploadError" class="rounded-2xl border border-red-200 bg-red-50 p-3 text-xs text-red-700 flex items-center gap-2">
                        <AlertCircle class="h-4 w-4 shrink-0" />
                        <span>{{ uploadError }}</span>
                    </div>

                    <!-- Image Previews Grid -->
                    <div v-if="imagePreviews.length > 0" class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <div
                            v-for="(img, idx) in imagePreviews"
                            :key="idx"
                            class="relative rounded-2xl border border-[#E2E8F0] overflow-hidden bg-white shadow-xs"
                        >
                            <div class="absolute top-2 left-2 z-10 px-2 py-0.5 rounded-md bg-slate-900/80 backdrop-blur-xs text-[10px] font-bold text-white">
                                {{ idx === 0 ? 'Sudut 1: Tampak Depan' : idx === 1 ? 'Sudut 2: Sudut / Bezel' : 'Sudut 3: Bodi Belakang' }}
                            </div>
                            <img :src="img.url" :alt="img.name" class="h-32 w-full object-cover" />
                            <div class="p-2 text-[10px] text-[#64748B] flex items-center justify-between">
                                <span class="truncate max-w-[120px] font-medium">{{ img.name }}</span>
                                <span>{{ img.size }}</span>
                            </div>
                            <button
                                type="button"
                                @click="removeImage(idx)"
                                class="absolute top-1.5 right-1.5 z-10 flex h-6 w-6 items-center justify-center rounded-full bg-red-600 text-white shadow-sm hover:bg-red-700"
                                aria-label="Hapus foto"
                            >
                                <X class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-amber-400 bg-[#FACC15] p-4 text-xs text-[#174EA6] flex items-start gap-2.5 shadow-xs">
                        <Info class="h-4 w-4 shrink-0 text-[#174EA6] mt-0.5" />
                        <span class="text-[11px] leading-relaxed font-semibold">
                            Foto Anda disimpan secara privat pada server berkeamanan tinggi dan hanya dapat diakses oleh akun Anda untuk keperluan analisis diagnosis.
                        </span>
                    </div>
                </div>

                <!-- STEP 5: TINJAU & KIRIM DIAGNOSIS -->
                <div v-if="currentStep === 5" class="space-y-6">
                    <div>
                        <h2 class="text-base font-bold text-[#174EA6]">Langkah 5: Tinjau Ringkasan Diagnosis</h2>
                        <p class="text-xs text-[#64748B] mt-1">
                            Periksa kembali data sebelum mengirimkan diagnosis untuk proses komputasi.
                        </p>
                    </div>

                    <div class="rounded-3xl border border-[#E2E8F0] bg-[#F1F5F9] p-5 space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="text-[#64748B] block text-[11px]">Smartphone Terpilih</span>
                                <span class="font-extrabold text-[#174EA6] text-sm">
                                    {{ selectedDevice ? `${selectedDevice.brand} ${selectedDevice.model}` : 'Belum dipilih' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-[#64748B] block text-[11px]">Kategori Kerusakan</span>
                                <span class="font-extrabold text-[#174EA6] text-sm">
                                    {{ selectedCategory ? selectedCategory.name : 'Belum dipilih' }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-[#E2E8F0] pt-3">
                            <span class="text-[#64748B] block text-[11px] mb-1.5 font-medium">Gejala yang Dilaporkan ({{ form.symptoms.length }})</span>
                            <ul class="space-y-1">
                                <li
                                    v-for="symId in form.symptoms"
                                    :key="symId"
                                    class="flex items-center gap-2 text-[#334155]"
                                >
                                    <CheckCircle2 class="h-3.5 w-3.5 text-[#F59E0B] shrink-0" />
                                    <span>{{ (selectedCategory?.symptoms || []).find(s => s.id === symId)?.name }}</span>
                                </li>
                            </ul>
                        </div>

                        <div v-if="form.description" class="border-t border-[#E2E8F0] pt-3">
                            <span class="text-[#64748B] block text-[11px] mb-0.5 font-medium">Catatan Tambahan</span>
                            <p class="text-[#334155] italic">{{ form.description }}</p>
                        </div>

                        <div class="border-t border-[#E2E8F0] pt-3">
                            <span class="text-[#64748B] block text-[11px] mb-1 font-medium">Foto Terlampir</span>
                            <span class="font-bold text-[#174EA6]">{{ form.images.length }} foto diunggah</span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-amber-400 bg-[#FACC15] p-4 text-xs text-[#174EA6] flex items-start gap-2.5 shadow-xs">
                        <ShieldCheck class="h-5 w-5 shrink-0 text-[#174EA6] mt-0.5" />
                        <div class="space-y-0.5">
                            <p class="font-extrabold text-[#174EA6]">Transparansi Analisis</p>
                            <p class="text-[11px] leading-relaxed text-[#174EA6] font-semibold">
                                Sistem akan memproses korelasi gejala dengan basis pengetahuan komponen dan referensi pasar Q4 2026 untuk menyajikan estimasi biaya dan rasio repair vs replace.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Action Buttons -->
                <div class="mt-8 flex items-center justify-between border-t border-[#E2E8F0] pt-6">
                    <button
                        v-if="currentStep > 1"
                        type="button"
                        @click="prevStep"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-2xl border border-[#E2E8F0] bg-white px-4 py-2 text-xs font-bold text-[#334155] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#2563EB] cursor-pointer"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Sebelumnya</span>
                    </button>
                    <div v-else></div>

                    <div>
                        <button
                            v-if="currentStep < 5"
                            type="button"
                            @click="nextStep"
                            :disabled="(currentStep === 1 && !canProceedFromStep1) || (currentStep === 2 && !canProceedFromStep2) || (currentStep === 3 && !canProceedFromStep3)"
                            class="inline-flex min-h-[44px] items-center gap-1.5 rounded-2xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:from-[#1D4ED8] hover:to-[#1E40AF] disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-[#2563EB] cursor-pointer"
                        >
                            <span>Lanjutkan</span>
                            <ArrowRight class="h-3.5 w-3.5 text-[#FACC15]" />
                        </button>

                        <button
                            v-else
                            type="button"
                            @click="submitDiagnosis"
                            :disabled="form.processing"
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-2xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-6 py-2.5 text-xs font-extrabold text-white shadow-sm hover:from-[#1D4ED8] hover:to-[#1E40AF] disabled:opacity-50 focus:outline-none focus:ring-2 focus:ring-[#2563EB] cursor-pointer"
                        >
                            <span v-if="form.processing">Menganalisis Kerusakan...</span>
                            <span v-else>Kirim & Proses Diagnosis</span>
                            <CheckCircle2 v-if="!form.processing" class="h-4 w-4 text-[#FACC15]" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
