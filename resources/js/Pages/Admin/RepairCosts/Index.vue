<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Calculator,
    Plus,
    Edit3,
    Trash2,
    DollarSign,
    Wrench,
    Info,
    CheckCircle2,
    Layers,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    service_fees: Array,
    components: Array,
    brands: Array,
});

const isFeeModalOpen = ref(false);
const editingFee = ref(null);

const feeForm = useForm({
    repair_component_id: '',
    device_brand: '',
    service_tier: 'Standar',
    labor_fee_min: 75000,
    labor_fee_max: 150000,
    description: '',
});

const openCreateFee = () => {
    editingFee.value = null;
    feeForm.reset();
    feeForm.clearErrors();
    feeForm.repair_component_id = props.components && props.components.length ? props.components[0].id : '';
    feeForm.service_tier = 'Standar';
    feeForm.labor_fee_min = 75000;
    feeForm.labor_fee_max = 150000;
    isFeeModalOpen.value = true;
};

const openEditFee = (fee) => {
    editingFee.value = fee;
    feeForm.clearErrors();
    feeForm.repair_component_id = fee.repair_component_id;
    feeForm.device_brand = fee.device_brand || '';
    feeForm.service_tier = fee.service_tier;
    feeForm.labor_fee_min = fee.labor_fee_min;
    feeForm.labor_fee_max = fee.labor_fee_max;
    feeForm.description = fee.description || '';
    isFeeModalOpen.value = true;
};

const submitFee = () => {
    if (editingFee.value) {
        feeForm.put(`/admin/repair-costs/service-fees/${editingFee.value.id}`, {
            onSuccess: () => {
                isFeeModalOpen.value = false;
            },
        });
    } else {
        feeForm.post('/admin/repair-costs/service-fees', {
            onSuccess: () => {
                isFeeModalOpen.value = false;
            },
        });
    }
};

const deleteFee = (fee) => {
    if (confirm('Hapus standar biaya jasa teknisi ini?')) {
        router.delete(`/admin/repair-costs/service-fees/${fee.id}`);
    }
};

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val || 0);
};
</script>

<template>
    <Head title="Repair Cost Management | Admin TechSoePair" />

    <AdminLayout title="Repair Cost Management & Labor Fee Formulas" :breadcrumbs="[{ label: 'Repair Cost Management' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Kalkulasi Estimasi Biaya Servis</h2>
                    <p class="text-xs text-[#64748B]">
                        Konfigurasi formula estimasi biaya transparan dan standar upah jasa teknisi per jenis modul perbaikan.
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreateFee"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-xs font-bold text-white shadow-xs transition-colors"
                >
                    <Plus class="h-4 w-4 text-[#FACC15]" />
                    <span>Tambah Standar Biaya Jasa</span>
                </button>
            </div>

            <!-- Formula Banner -->
            <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-2xl p-6 text-white shadow-sm space-y-3">
                <div class="flex items-center gap-2 text-xs font-bold text-blue-200 uppercase tracking-wider">
                    <Calculator class="h-4 w-4 text-[#FACC15]" />
                    <span>Formula Utama Perhitungan Biaya Servis TechSoePair</span>
                </div>
                <div class="p-4 rounded-xl bg-white/10 backdrop-blur-xs font-mono text-xs sm:text-sm font-bold text-white border border-white/15">
                    Total Estimated Repair Cost = Spare Part Price + Technician Service Fee
                </div>
                <p class="text-xs text-blue-100 leading-relaxed max-w-3xl">
                    Sistem menyajikan transparansi biaya dengan memisahkan harga komponen fisik dari ongkos pengerjaan teknisi. Perubahan acuan biaya di sini hanya berlaku untuk diagnosis baru dan tidak mengubah riwayat diagnosis masa lalu.
                </p>
            </div>

            <!-- Technician Service Fees Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-sm text-[#0F172A]">Daftar Standar Biaya Jasa Teknisi</h3>
                        <p class="text-xs text-[#64748B]">Biaya jasa berdasarkan tingkat kesulitan penggantian komponen</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Modul Komponen</th>
                                <th class="py-3 px-3">Cakupan Merek</th>
                                <th class="py-3 px-3">Tingkat Layanan</th>
                                <th class="py-3 px-3">Rentang Jasa (Min - Max)</th>
                                <th class="py-3 px-3">Keterangan</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="fee in service_fees" :key="fee.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4">
                                    <p class="font-bold text-[#0F172A]">{{ fee.repair_component?.name || 'Semua Komponen' }}</p>
                                    <p class="text-[11px] text-[#64748B]">Tingkat kesulitan: {{ fee.repair_component?.difficulty_level || 'Sedang' }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span v-if="fee.device_brand" class="font-bold text-slate-700">
                                        {{ fee.device_brand }}
                                    </span>
                                    <span v-else class="text-slate-400 font-medium">
                                        Semua Merek Gawai
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-[#174EA6]">
                                        {{ fee.service_tier }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-extrabold text-[#0F172A]">
                                    {{ formatRupiah(fee.labor_fee_min) }} - {{ formatRupiah(fee.labor_fee_max) }}
                                </td>
                                <td class="py-3 px-3 text-[11px] text-slate-500 max-w-xs truncate">
                                    {{ fee.description || '-' }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="openEditFee(fee)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-[#174EA6] hover:bg-blue-50 transition-colors"
                                            title="Edit Biaya Jasa"
                                        >
                                            <Edit3 class="h-4 w-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteFee(fee)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                            title="Hapus"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!service_fees.length">
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada acuan biaya jasa teknisi terdaftar.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL: Fee -->
            <div v-if="isFeeModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isFeeModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        {{ editingFee ? 'Edit Acuan Biaya Jasa' : 'Tambah Acuan Biaya Jasa' }}
                    </h3>
                    <p class="text-xs text-[#64748B] mb-4">
                        Atur patokan ongkos kerja teknisi untuk jenis servis tertentu.
                    </p>

                    <form @submit.prevent="submitFee" class="space-y-4 text-xs">
                        <div v-if="!editingFee">
                            <label class="block font-bold text-slate-700 mb-1">Modul Komponen</label>
                            <select
                                v-model="feeForm.repair_component_id"
                                required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                            >
                                <option v-for="c in components" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Merek Spesifik (Opsional)</label>
                                <select
                                    v-model="feeForm.device_brand"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option value="">Semua Merek</option>
                                    <option v-for="b in brands" :key="b" :value="b">{{ b }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tingkat Layanan</label>
                                <select
                                    v-model="feeForm.service_tier"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option value="Standar">Standar</option>
                                    <option value="Express">Express</option>
                                    <option value="Service Center">Service Center Resmi</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Biaya Jasa Min (Rp)</label>
                                <input
                                    type="number"
                                    v-model="feeForm.labor_fee_min"
                                    min="0"
                                    step="5000"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Biaya Jasa Max (Rp)</label>
                                <input
                                    type="number"
                                    v-model="feeForm.labor_fee_max"
                                    min="0"
                                    step="5000"
                                    required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Keterangan Tambahan</label>
                            <input
                                type="text"
                                v-model="feeForm.description"
                                placeholder="Contoh: Termasuk lem waterproof & garansi pengerjaan 14 hari"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300"
                            />
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isFeeModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="feeForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                Simpan Acuan Jasa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
