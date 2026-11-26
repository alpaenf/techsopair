<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Wrench,
    Plus,
    Upload,
    Search,
    Filter,
    Edit3,
    Trash2,
    ExternalLink,
    CheckCircle2,
    X,
    Database,
    Tag,
} from 'lucide-vue-next';

const props = defineProps({
    prices: Object,
    filters: Object,
    sources: Array,
    devices: Array,
    repair_components: Array,
    total_references: Number,
});

const search = ref(props.filters.search || '');
const qualityTier = ref(props.filters.quality_tier || '');
const priceSourceId = ref(props.filters.price_source_id || '');

const handleFilter = () => {
    router.get('/admin/spare-parts', {
        search: search.value || undefined,
        quality_tier: qualityTier.value || undefined,
        price_source_id: priceSourceId.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const resetFilter = () => {
    search.value = '';
    qualityTier.value = '';
    priceSourceId.value = '';
    handleFilter();
};

// Modal: Create Spare Part Price
const isCreateModalOpen = ref(false);
const createForm = useForm({
    device_id: '',
    repair_component_id: '',
    price_source_id: '',
    quality_tier: 'OEM',
    price_min: 250000,
    price_max: 450000,
    product_title: '',
    reference_url: '',
    last_checked_at: new Date().toISOString().split('T')[0],
});

const openCreateModal = () => {
    createForm.reset();
    createForm.clearErrors();
    createForm.device_id = props.devices && props.devices.length ? props.devices[0].id : '';
    createForm.repair_component_id = props.repair_components && props.repair_components.length ? props.repair_components[0].id : '';
    createForm.price_source_id = props.sources && props.sources.length ? props.sources[0].id : '';
    createForm.quality_tier = 'OEM';
    createForm.price_min = 250000;
    createForm.price_max = 450000;
    createForm.last_checked_at = new Date().toISOString().split('T')[0];
    isCreateModalOpen.value = true;
};

const submitCreate = () => {
    createForm.post('/admin/spare-parts', {
        onSuccess: () => {
            isCreateModalOpen.value = false;
        },
    });
};

// Modal: Edit Price
const isEditModalOpen = ref(false);
const editingPrice = ref(null);
const editForm = useForm({
    price_source_id: '',
    quality_tier: 'OEM',
    price_min: 0,
    price_max: 0,
    product_title: '',
    reference_url: '',
    in_stock: true,
});

const openEditModal = (price) => {
    editingPrice.value = price;
    editForm.clearErrors();
    editForm.price_source_id = price.price_source_id;
    editForm.quality_tier = price.quality_tier;
    editForm.price_min = price.price_min;
    editForm.price_max = price.price_max;
    editForm.product_title = price.product_title || '';
    editForm.reference_url = price.reference_url || '';
    editForm.in_stock = Boolean(price.in_stock);
    isEditModalOpen.value = true;
};

const submitEdit = () => {
    editForm.put(`/admin/spare-parts/${editingPrice.value.id}`, {
        onSuccess: () => {
            isEditModalOpen.value = false;
        },
    });
};

const deletePrice = (price) => {
    if (confirm('Hapus referensi harga suku cadang ini?')) {
        router.delete(`/admin/spare-parts/${price.id}`);
    }
};

// Modal: Import CSV
const isImportModalOpen = ref(false);
const importForm = useForm({
    file: null,
    default_price_source_id: '',
});

const openImportModal = () => {
    importForm.reset();
    importForm.clearErrors();
    importForm.default_price_source_id = props.sources && props.sources.length ? props.sources[0].id : '';
    isImportModalOpen.value = true;
};

const submitImport = () => {
    importForm.post('/admin/spare-parts/import', {
        onSuccess: () => {
            isImportModalOpen.value = false;
        },
    });
};

// Modal: New Price Source
const isSourceModalOpen = ref(false);
const sourceForm = useForm({
    name: '',
    platform: 'Marketplace',
    website_url: '',
    is_verified: true,
});

const submitSource = () => {
    sourceForm.post('/admin/spare-parts/price-sources', {
        onSuccess: () => {
            isSourceModalOpen.value = false;
            sourceForm.reset();
        },
    });
};

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};
</script>

<template>
    <Head title="Spare Part Management | Admin TechSoePair" />

    <AdminLayout title="Spare Part Management & Price Benchmarks" :breadcrumbs="[{ label: 'Spare Parts' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Katalog Harga Suku Cadang Smartphone</h2>
                    <p class="text-xs text-[#64748B]">
                        Kelola benchmark harga suku cadang multi-kualitas (Original, OEM, Aftermarket) dan tautan referensi pasar.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="isSourceModalOpen = true"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-bold text-[#174EA6] hover:bg-[#F8FAFC] shadow-2xs transition-colors"
                    >
                        <Database class="h-4 w-4" />
                        <span>Sumber Harga</span>
                    </button>
                    <button
                        type="button"
                        @click="openImportModal"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-[#E2E8F0] text-xs font-bold text-slate-700 hover:bg-[#F8FAFC] shadow-2xs transition-colors"
                    >
                        <Upload class="h-4 w-4 text-emerald-600" />
                        <span>Import CSV</span>
                    </button>
                    <button
                        type="button"
                        @click="openCreateModal"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-xs font-bold text-white shadow-xs transition-colors"
                    >
                        <Plus class="h-4 w-4 text-[#FACC15]" />
                        <span>Tambah Referensi Harga</span>
                    </button>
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
                        placeholder="Cari judul produk, komponen, atau model perangkat..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#2563EB]"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <select
                        v-model="qualityTier"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Kualitas</option>
                        <option value="Original">Original</option>
                        <option value="OEM">OEM (High Grade)</option>
                        <option value="Aftermarket">Aftermarket</option>
                    </select>

                    <select
                        v-model="priceSourceId"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Sumber Harga</option>
                        <option v-for="s in sources" :key="s.id" :value="s.id">{{ s.name }} ({{ s.platform }})</option>
                    </select>

                    <button
                        type="button"
                        @click="handleFilter"
                        class="px-4 py-2 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100"
                    >
                        Filter
                    </button>
                    <button
                        v-if="search || qualityTier || priceSourceId"
                        type="button"
                        @click="resetFilter"
                        class="px-3 py-2 rounded-xl text-slate-500 font-medium text-xs hover:bg-slate-100"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Spare Parts Prices Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Komponen & Perangkat</th>
                                <th class="py-3 px-3">Tingkat Kualitas</th>
                                <th class="py-3 px-3">Rentang Harga (Min - Max)</th>
                                <th class="py-3 px-3">Sumber & Verifikasi</th>
                                <th class="py-3 px-3">Pemeriksaan Terakhir</th>
                                <th class="py-3 px-3 text-center">Stok</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="p in prices.data" :key="p.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4">
                                    <p class="font-extrabold text-[#0F172A]">
                                        {{ p.compatible_component?.repair_component?.name || 'Komponen' }}
                                    </p>
                                    <p class="text-[11px] text-[#174EA6] font-semibold">
                                        {{ p.compatible_component?.device ? `${p.compatible_component.device.brand} ${p.compatible_component.device.model}` : '-' }}
                                    </p>
                                    <p v-if="p.product_title" class="text-[10px] text-slate-400 truncate max-w-xs">
                                        {{ p.product_title }}
                                    </p>
                                </td>
                                <td class="py-3 px-3">
                                    <span
                                        v-if="p.quality_tier === 'Original'"
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-100 text-[#174EA6]"
                                    >
                                        Original
                                    </span>
                                    <span
                                        v-else-if="p.quality_tier === 'OEM'"
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800"
                                    >
                                        OEM
                                    </span>
                                    <span
                                        v-else
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-200 text-slate-800"
                                    >
                                        Aftermarket
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-extrabold text-[#0F172A]">
                                    {{ formatRupiah(p.price_min) }} - {{ formatRupiah(p.price_max) }}
                                </td>
                                <td class="py-3 px-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-slate-700">{{ p.price_source?.name || 'Benchmark' }}</span>
                                        <a
                                            v-if="p.reference_url"
                                            :href="p.reference_url"
                                            target="_blank"
                                            class="text-[#174EA6] hover:text-blue-800"
                                            title="Lihat Referensi Pasar"
                                        >
                                            <ExternalLink class="h-3.5 w-3.5" />
                                        </a>
                                    </div>
                                    <p class="text-[10px] text-slate-400">{{ p.price_source?.platform || 'Marketplace' }}</p>
                                </td>
                                <td class="py-3 px-3 text-[11px] text-slate-600">
                                    {{ p.last_checked_at ? new Date(p.last_checked_at).toLocaleDateString('id-ID') : 'Belum dicek' }}
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span
                                        v-if="p.in_stock"
                                        class="inline-block h-2 w-2 rounded-full bg-emerald-500"
                                        title="Tersedia"
                                    ></span>
                                    <span
                                        v-else
                                        class="inline-block h-2 w-2 rounded-full bg-rose-500"
                                        title="Habis"
                                    ></span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="openEditModal(p)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-[#174EA6] hover:bg-blue-50 transition-colors"
                                            title="Edit Harga"
                                        >
                                            <Edit3 class="h-4 w-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deletePrice(p)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                            title="Hapus"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!prices.data.length">
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Tidak ada referensi harga suku cadang yang ditemukan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="prices.links && prices.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan {{ prices.from || 0 }} - {{ prices.to || 0 }} dari {{ prices.total }} referensi harga
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in prices.links"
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

            <!-- MODAL 1: Create Spare Part Price -->
            <div v-if="isCreateModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                    <button
                        type="button"
                        @click="isCreateModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        Tambah Referensi Harga Suku Cadang
                    </h3>
                    <p class="text-xs text-[#64748B] mb-5">
                        Tentukan harga acuan perbaikan untuk smartphone dan kategori modul tertentu.
                    </p>

                    <form @submit.prevent="submitCreate" class="space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Pilih Smartphone</label>
                                <select
                                    v-model="createForm.device_id"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option v-for="d in devices" :key="d.id" :value="d.id">
                                        {{ d.brand }} {{ d.model }}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Modul Komponen</label>
                                <select
                                    v-model="createForm.repair_component_id"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option v-for="c in repair_components" :key="c.id" :value="c.id">
                                        {{ c.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tingkat Kualitas</label>
                                <select
                                    v-model="createForm.quality_tier"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option value="Original">Original</option>
                                    <option value="OEM">OEM (High Grade)</option>
                                    <option value="Aftermarket">Aftermarket</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Sumber Referensi Harga</label>
                                <select
                                    v-model="createForm.price_source_id"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option v-for="s in sources" :key="s.id" :value="s.id">
                                        {{ s.name }} ({{ s.platform }})
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Harga Minimum (Rp)</label>
                                <input
                                    type="number"
                                    v-model="createForm.price_min"
                                    min="0"
                                    step="10000"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Harga Maksimum (Rp)</label>
                                <input
                                    type="number"
                                    v-model="createForm.price_max"
                                    min="0"
                                    step="10000"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul / Tipe Produk (Opsional)</label>
                            <input
                                type="text"
                                v-model="createForm.product_title"
                                placeholder="Contoh: LCD Display Assembly Original OLED Touchscreen"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">URL Referensi Marketplace (Opsional)</label>
                            <input
                                type="url"
                                v-model="createForm.reference_url"
                                placeholder="https://tokopedia.com/..."
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isCreateModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="createForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                Simpan Referensi Harga
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL 2: Edit Price -->
            <div v-if="isEditModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isEditModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">Edit Harga Suku Cadang</h3>
                    <p class="text-xs text-[#64748B] mb-4">Perbarui rentang harga benchmark dan ketersediaan.</p>

                    <form @submit.prevent="submitEdit" class="space-y-4 text-xs">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Harga Min (Rp)</label>
                                <input
                                    type="number"
                                    v-model="editForm.price_min"
                                    min="0"
                                    step="10000"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Harga Max (Rp)</label>
                                <input
                                    type="number"
                                    v-model="editForm.price_max"
                                    min="0"
                                    step="10000"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">URL Referensi</label>
                            <input
                                type="url"
                                v-model="editForm.reference_url"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <input
                                type="checkbox"
                                id="in_stock_check"
                                v-model="editForm.in_stock"
                                class="rounded border-slate-300 text-[#174EA6]"
                            />
                            <label for="in_stock_check" class="font-bold text-slate-700">Komponen Tersedia di Pasaran (In Stock)</label>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isEditModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="editForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL 3: Import CSV -->
            <div v-if="isImportModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isImportModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">Impor Harga Suku Cadang (CSV)</h3>
                    <p class="text-xs text-[#64748B] mb-4">
                        Format kolom wajib: <code class="font-mono bg-slate-100 px-1 py-0.5 rounded text-[11px]">brand,model,component,quality_tier,price_min,price_max</code>
                    </p>

                    <form @submit.prevent="submitImport" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Sumber Harga Default</label>
                            <select
                                v-model="importForm.default_price_source_id"
                                required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                            >
                                <option v-for="s in sources" :key="s.id" :value="s.id">{{ s.name }} ({{ s.platform }})</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pilih Berkas CSV</label>
                            <input
                                type="file"
                                @input="importForm.file = $event.target.files[0]"
                                accept=".csv,.txt"
                                required
                                class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-blue-50 file:text-[#174EA6]"
                            />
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
                                class="px-5 py-2 rounded-xl bg-emerald-600 text-white font-bold disabled:opacity-50"
                            >
                                Proses Impor
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL 4: New Price Source -->
            <div v-if="isSourceModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isSourceModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">Tambah Sumber Harga</h3>
                    <p class="text-xs text-[#64748B] mb-4">Daftarkan marketplace atau authorized service center acuan.</p>

                    <form @submit.prevent="submitSource" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Sumber</label>
                            <input
                                type="text"
                                v-model="sourceForm.name"
                                placeholder="Contoh: Tokopedia Benchmark, Shopee Mall"
                                required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Platform</label>
                            <input
                                type="text"
                                v-model="sourceForm.platform"
                                placeholder="Contoh: Tokopedia, Shopee, Authorized Service Center"
                                required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Website URL (Opsional)</label>
                            <input
                                type="url"
                                v-model="sourceForm.website_url"
                                placeholder="https://..."
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isSourceModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="sourceForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                Simpan Sumber
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
