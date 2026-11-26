<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Smartphone,
    Plus,
    Upload,
    Database,
    Search,
    Filter,
    Edit3,
    Trash2,
    CheckCircle2,
    AlertCircle,
    AlertTriangle,
    Layers,
    Activity,
    ExternalLink,
    RefreshCw,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    devices: Object,
    filters: Object,
    brands: Array,
    quality_metrics: Object,
    sources: Array,
});

const search = ref(props.filters.search || '');
const brandFilter = ref(props.filters.brand || '');
const statusFilter = ref(props.filters.status || '');

const handleFilter = () => {
    router.get('/admin/devices', {
        search: search.value || undefined,
        brand: brandFilter.value || undefined,
        status: statusFilter.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const resetFilter = () => {
    search.value = '';
    brandFilter.value = '';
    statusFilter.value = '';
    handleFilter();
};

// Modal States
const isDeviceModalOpen = ref(false);
const editingDevice = ref(null);
const isImportModalOpen = ref(false);
const isSourcesModalOpen = ref(false);

// Device Form
const deviceForm = useForm({
    brand: '',
    model: '',
    estimated_market_value: 1500000,
    release_year: 2022,
    is_active: true,
});

const openCreateDevice = () => {
    editingDevice.value = null;
    deviceForm.reset();
    deviceForm.clearErrors();
    deviceForm.brand = props.brands && props.brands.length ? props.brands[0] : 'Samsung';
    deviceForm.estimated_market_value = 2000000;
    deviceForm.release_year = new Date().getFullYear() - 2;
    deviceForm.is_active = true;
    isDeviceModalOpen.value = true;
};

const openEditDevice = (device) => {
    editingDevice.value = device;
    deviceForm.clearErrors();
    deviceForm.brand = device.brand;
    deviceForm.model = device.model;
    deviceForm.estimated_market_value = device.estimated_market_value;
    deviceForm.release_year = device.release_year;
    deviceForm.is_active = Boolean(device.is_active);
    isDeviceModalOpen.value = true;
};

const submitDevice = () => {
    if (editingDevice.value) {
        deviceForm.put(`/admin/devices/${editingDevice.value.id}`, {
            onSuccess: () => {
                isDeviceModalOpen.value = false;
            },
        });
    } else {
        deviceForm.post('/admin/devices', {
            onSuccess: () => {
                isDeviceModalOpen.value = false;
            },
        });
    }
};

const deleteDevice = (device) => {
    if (confirm(`Yakin ingin menghapus/menonaktifkan ${device.brand} ${device.model}?`)) {
        router.delete(`/admin/devices/${device.id}`);
    }
};

// Import Form
const importForm = useForm({
    file: null,
});

const submitImport = () => {
    importForm.post('/admin/devices/import', {
        onSuccess: () => {
            isImportModalOpen.value = false;
            importForm.reset();
        },
    });
};

// Add Source Form
const sourceForm = useForm({
    name: '',
    format: 'csv',
    source_url: '',
    is_active: true,
});

const submitSource = () => {
    sourceForm.post('/admin/devices/sources', {
        onSuccess: () => {
            sourceForm.reset();
        },
    });
};

const syncSource = (source) => {
    router.post(`/admin/devices/sources/${source.id}/sync`);
};

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};
</script>

<template>
    <Head title="Device Catalog Integration | Admin TechSoePair" />

    <AdminLayout title="Device Catalog Integration & Dataset Sources" :breadcrumbs="[{ label: 'Device Catalog' }]">
        <div class="space-y-6">
            <!-- Top Action Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Katalog Perangkat Smartphone</h2>
                    <p class="text-xs text-[#64748B]">
                        Kelola sumber dataset, sinkronisasi model gawai, dan acuan nilai pasar untuk kalkulasi Repair vs Replace.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="isSourcesModalOpen = true"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-bold text-[#174EA6] hover:bg-[#F8FAFC] shadow-2xs transition-colors"
                    >
                        <Database class="h-4 w-4" />
                        <span>Sumber Dataset ({{ sources ? sources.length : 0 }})</span>
                    </button>
                    <button
                        type="button"
                        @click="isImportModalOpen = true"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-bold text-slate-700 hover:bg-[#F8FAFC] shadow-2xs transition-colors"
                    >
                        <Upload class="h-4 w-4 text-emerald-600" />
                        <span>Import CSV/JSON</span>
                    </button>
                    <button
                        type="button"
                        @click="openCreateDevice"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-xs font-bold text-white shadow-xs transition-colors"
                    >
                        <Plus class="h-4 w-4 text-[#FACC15]" />
                        <span>Tambah Perangkat</span>
                    </button>
                </div>
            </div>

            <!-- Data Quality Metrics Card -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Total Perangkat</p>
                    <p class="text-2xl font-black text-[#0F172A] mt-1">{{ quality_metrics.total_devices }}</p>
                    <p class="text-[11px] text-emerald-600 font-semibold mt-1">Terdaftar aktif</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Nilai Pasar Kosong (Rp 0)</p>
                    <p class="text-2xl font-black" :class="quality_metrics.zero_market_value > 0 ? 'text-amber-600' : 'text-slate-600'">
                        {{ quality_metrics.zero_market_value }}
                    </p>
                    <p class="text-[11px] text-[#64748B] mt-1">Perlu penetapan nilai pasar</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Tanpa Suku Cadang</p>
                    <p class="text-2xl font-black" :class="quality_metrics.without_components > 0 ? 'text-blue-600' : 'text-slate-600'">
                        {{ quality_metrics.without_components }}
                    </p>
                    <p class="text-[11px] text-[#64748B] mt-1">Belum dipetakan komponennya</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Potensi Duplikasi</p>
                    <p class="text-2xl font-black" :class="quality_metrics.potential_duplicates_count > 0 ? 'text-rose-600' : 'text-emerald-600'">
                        {{ quality_metrics.potential_duplicates_count }}
                    </p>
                    <p class="text-[11px] text-[#64748B] mt-1">Kualitas data normalisasi</p>
                </div>
            </div>

            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs flex flex-col md:flex-row items-center gap-3">
                <div class="relative flex-1 w-full">
                    <Search class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        type="text"
                        v-model="search"
                        @keyup.enter="handleFilter"
                        placeholder="Cari berdasarkan model atau merek smartphone..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#2563EB] focus:border-transparent placeholder:text-slate-400"
                    />
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <select
                        v-model="brandFilter"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 focus:ring-2 focus:ring-[#2563EB] bg-white text-[#334155]"
                    >
                        <option value="">Semua Merek</option>
                        <option v-for="b in brands" :key="b" :value="b">{{ b }}</option>
                    </select>

                    <select
                        v-model="statusFilter"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 focus:ring-2 focus:ring-[#2563EB] bg-white text-[#334155]"
                    >
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>

                    <button
                        type="button"
                        @click="handleFilter"
                        class="px-4 py-2 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100 transition-colors"
                    >
                        Filter
                    </button>
                    <button
                        v-if="search || brandFilter || statusFilter"
                        type="button"
                        @click="resetFilter"
                        class="px-3 py-2 rounded-xl text-slate-500 font-medium text-xs hover:bg-slate-100"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Device Catalog Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Merek & Model Gawai</th>
                                <th class="py-3 px-3">Tahun Rilis</th>
                                <th class="py-3 px-3">Nilai Pasar Acuan</th>
                                <th class="py-3 px-3 text-center">Komponen Terpetakan</th>
                                <th class="py-3 px-3 text-center">Diagnosis Terkait</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="dev in devices.data" :key="dev.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="h-8 w-8 rounded-xl bg-blue-50 text-[#174EA6] flex items-center justify-center font-black text-xs shrink-0">
                                            {{ dev.brand.charAt(0) }}
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-[#0F172A]">{{ dev.brand }} {{ dev.model }}</p>
                                            <p class="text-[11px] text-[#64748B]">ID Perangkat #{{ dev.id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 font-semibold text-slate-700">
                                    {{ dev.release_year || 'N/A' }}
                                </td>
                                <td class="py-3 px-3">
                                    <span class="font-extrabold text-[#0F172A]">
                                        {{ formatRupiah(dev.estimated_market_value) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-[#174EA6]">
                                        {{ dev.compatible_components_count }} Komponen
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                        {{ dev.diagnoses_count }}x
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span
                                        v-if="dev.is_active"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                    >
                                        <CheckCircle2 class="h-3 w-3" /> Aktif
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700"
                                    >
                                        Nonaktif
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="openEditDevice(dev)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-[#174EA6] hover:bg-blue-50 transition-colors"
                                            title="Edit Perangkat"
                                        >
                                            <Edit3 class="h-4 w-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteDevice(dev)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                            title="Hapus / Nonaktifkan"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!devices.data.length">
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Tidak ada perangkat yang sesuai dengan kriteria filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div v-if="devices.links && devices.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan <span class="font-bold text-[#0F172A]">{{ devices.from || 0 }}</span> - <span class="font-bold text-[#0F172A]">{{ devices.to || 0 }}</span> dari total <span class="font-bold text-[#0F172A]">{{ devices.total }}</span> gawai
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in devices.links"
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

            <!-- MODAL 1: Tambah / Edit Device -->
            <div v-if="isDeviceModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isDeviceModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        {{ editingDevice ? 'Edit Data Gawai' : 'Tambah Gawai Baru' }}
                    </h3>
                    <p class="text-xs text-[#64748B] mb-5">
                        Pastikan nama merek dan model sesuai format standar untuk akurasi pencarian.
                    </p>

                    <form @submit.prevent="submitDevice" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Merek Smartphone</label>
                            <input
                                type="text"
                                v-model="deviceForm.brand"
                                placeholder="Contoh: Apple, Samsung, Xiaomi"
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            />
                            <p v-if="deviceForm.errors.brand" class="text-rose-600 text-[11px] mt-0.5">{{ deviceForm.errors.brand }}</p>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Model / Tipe Perangkat</label>
                            <input
                                type="text"
                                v-model="deviceForm.model"
                                placeholder="Contoh: iPhone 12, Galaxy S21, Redmi Note 11"
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            />
                            <p v-if="deviceForm.errors.model" class="text-rose-600 text-[11px] mt-0.5">{{ deviceForm.errors.model }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nilai Pasar Acuan (Rp)</label>
                                <input
                                    type="number"
                                    v-model="deviceForm.estimated_market_value"
                                    min="0"
                                    step="50000"
                                    required
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                                />
                                <p v-if="deviceForm.errors.estimated_market_value" class="text-rose-600 text-[11px] mt-0.5">{{ deviceForm.errors.estimated_market_value }}</p>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tahun Rilis</label>
                                <input
                                    type="number"
                                    v-model="deviceForm.release_year"
                                    min="2010"
                                    :max="new Date().getFullYear() + 1"
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                                />
                                <p v-if="deviceForm.errors.release_year" class="text-rose-600 text-[11px] mt-0.5">{{ deviceForm.errors.release_year }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <input
                                type="checkbox"
                                id="is_active_device"
                                v-model="deviceForm.is_active"
                                class="rounded border-slate-300 text-[#174EA6] focus:ring-[#2563EB]"
                            />
                            <label for="is_active_device" class="font-semibold text-slate-700">Tampilkan gawai dalam formulir diagnosis pengguna</label>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isDeviceModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="deviceForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-white font-bold disabled:opacity-50"
                            >
                                {{ editingDevice ? 'Simpan Perubahan' : 'Tambahkan Perangkat' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL 2: Import CSV / JSON -->
            <div v-if="isImportModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isImportModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        Impor Katalog Perangkat (CSV / JSON)
                    </h3>
                    <p class="text-xs text-[#64748B] mb-4">
                        Unggah berkas dataset perangkat smartphone untuk memperbarui katalog secara massal tanpa input manual satu per satu.
                    </p>

                    <div class="p-3.5 rounded-2xl bg-blue-50 border border-blue-100 text-xs text-blue-900 space-y-1.5 mb-4">
                        <p class="font-bold flex items-center gap-1.5">
                            <AlertCircle class="h-4 w-4 text-[#174EA6]" />
                            Format Kolom yang Didukung:
                        </p>
                        <p class="text-[11px] font-mono bg-white p-2 rounded-lg border border-blue-200">
                            brand,model,estimated_market_value,release_year
                        </p>
                        <p class="text-[11px] text-blue-700">
                            Jika nama merek dan model sudah ada, sistem akan memperbarui nilai pasar & tahun rilis secara otomatis (deteksi duplikasi otomatis).
                        </p>
                    </div>

                    <form @submit.prevent="submitImport" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Pilih Berkas CSV / JSON</label>
                            <input
                                type="file"
                                @input="importForm.file = $event.target.files[0]"
                                accept=".csv,.json,.txt"
                                required
                                class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[#174EA6] hover:file:bg-blue-100"
                            />
                            <p v-if="importForm.errors.file" class="text-rose-600 text-[11px] mt-1">{{ importForm.errors.file }}</p>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isImportModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="importForm.processing"
                                class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold disabled:opacity-50 flex items-center gap-2"
                            >
                                <Upload class="h-4 w-4" />
                                <span>Proses Impor</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL 3: Sumber Dataset (Catalog Sources) -->
            <div v-if="isSourcesModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                    <button
                        type="button"
                        @click="isSourcesModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        Sumber Dataset & API Katalog Smartphone
                    </h3>
                    <p class="text-xs text-[#64748B] mb-5">
                        Kelola sumber eksternal untuk sinkronisasi spesifikasi smartphone tanpa merepotkan administrator menginput satu per satu.
                    </p>

                    <!-- Sources List -->
                    <div class="space-y-3 mb-6">
                        <div
                            v-for="src in sources"
                            :key="src.id"
                            class="p-4 rounded-2xl border border-slate-200 bg-[#F8FAFC] flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                        >
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-extrabold text-xs text-[#0F172A]">{{ src.name }}</h4>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase bg-slate-200 text-slate-700 font-bold">
                                        {{ src.format }}
                                    </span>
                                    <span
                                        v-if="src.connection_status === 'connected'"
                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                    >
                                        Terhubung
                                    </span>
                                    <span
                                        v-else
                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600"
                                    >
                                        Siaga (Idle)
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 font-mono">{{ src.source_url || 'Sumber Berkas Lokal' }}</p>
                                <p class="text-[10px] text-slate-400">
                                    Terakhir disinkronkan: {{ src.last_synced_at ? new Date(src.last_synced_at).toLocaleString('id-ID') : 'Belum pernah' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click="syncSource(src)"
                                    class="px-3 py-1.5 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100 transition-colors flex items-center gap-1.5"
                                >
                                    <RefreshCw class="h-3.5 w-3.5" />
                                    <span>Sinkronisasi</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Register New Source Form -->
                    <div class="p-4 rounded-2xl border border-blue-100 bg-blue-50/50">
                        <h4 class="font-extrabold text-xs text-[#174EA6] mb-3">Daftarkan Sumber Dataset Baru</h4>
                        <form @submit.prevent="submitSource" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="sm:col-span-1">
                                <label class="block font-bold text-slate-700 mb-1">Nama Sumber</label>
                                <input
                                    type="text"
                                    v-model="sourceForm.name"
                                    placeholder="Contoh: GSMArena Feed"
                                    required
                                    class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs"
                                />
                            </div>
                            <div class="sm:col-span-1">
                                <label class="block font-bold text-slate-700 mb-1">Format</label>
                                <select v-model="sourceForm.format" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs bg-white">
                                    <option value="csv">CSV</option>
                                    <option value="json">JSON</option>
                                    <option value="api">REST API</option>
                                </select>
                            </div>
                            <div class="sm:col-span-1">
                                <label class="block font-bold text-slate-700 mb-1">URL Sumber / Endpoint</label>
                                <input
                                    type="text"
                                    v-model="sourceForm.source_url"
                                    placeholder="https://..."
                                    class="w-full px-3 py-1.5 rounded-xl border border-slate-300 text-xs"
                                />
                            </div>
                            <div class="sm:col-span-3 flex justify-end">
                                <button
                                    type="submit"
                                    :disabled="sourceForm.processing"
                                    class="px-4 py-1.5 rounded-xl bg-[#174EA6] text-white font-bold text-xs hover:bg-[#153e85] disabled:opacity-50"
                                >
                                    Simpan Sumber
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
