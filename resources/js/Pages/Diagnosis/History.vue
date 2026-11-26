<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    History,
    Smartphone,
    PlusCircle,
    ArrowRight,
    Calendar,
    ChevronRight,
    Search,
    Filter,
} from 'lucide-vue-next';

const props = defineProps({
    diagnoses: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    selectedStatus: {
        type: String,
        default: '',
    },
    selectedCategory: {
        type: String,
        default: '',
    },
});

const filterStatus = ref(props.selectedStatus);
const filterCat = ref(props.selectedCategory);

const applyFilters = () => {
    router.get(
        '/diagnosis/history',
        {
            status: filterStatus.value || '',
            category: filterCat.value || '',
        },
        { preserveState: true, replace: true }
    );
};

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return 'N/A';
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Riwayat Diagnosis - TechSoePair" />

        <div class="mx-auto max-w-5xl space-y-6">
            <!-- Header with Quick Action -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block rounded-full bg-[#FACC15] border border-amber-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#174EA6] shadow-xs">
                        Arsip Pengujian
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#174EA6] mt-1">
                        Riwayat Diagnosis Smartphone
                    </h1>
                    <p class="text-xs sm:text-sm text-[#64748B] mt-1">
                        Daftar seluruh catatan diagnosis dan estimasi perbaikan yang pernah Anda lakukan.
                    </p>
                </div>

                <Link
                    href="/diagnosis"
                    class="inline-flex min-h-[44px] items-center gap-1.5 rounded-2xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-4 py-2 text-xs font-bold text-white shadow-sm hover:from-[#1D4ED8] hover:to-[#1E40AF] transition-colors shrink-0"
                >
                    <PlusCircle class="h-4 w-4 text-[#FACC15]" />
                    <span>Mulai Diagnosis Baru</span>
                </Link>
            </div>

            <!-- Filter Controls -->
            <div class="rounded-3xl border border-[#E2E8F0] bg-white p-4 shadow-xs flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2 text-xs font-bold text-[#174EA6]">
                    <Filter class="h-3.5 w-3.5 text-[#F59E0B]" />
                    <span>Filter:</span>
                </div>

                <!-- Category Filter -->
                <select
                    v-model="filterCat"
                    @change="applyFilters"
                    class="rounded-xl border-[#E2E8F0] py-2 pl-3 pr-8 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                >
                    <option value="">Semua Kategori</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.slug">
                        {{ cat.name }}
                    </option>
                </select>

                <!-- Status Filter -->
                <select
                    v-model="filterStatus"
                    @change="applyFilters"
                    class="rounded-xl border-[#E2E8F0] py-2 pl-3 pr-8 text-xs text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                >
                    <option value="">Semua Status</option>
                    <option value="completed">Selesai Dianalisis</option>
                    <option value="processing">Sedang Diproses</option>
                    <option value="pending">Menunggu</option>
                </select>

                <button
                    v-if="filterCat || filterStatus"
                    type="button"
                    @click="filterCat = ''; filterStatus = ''; applyFilters()"
                    class="text-xs text-[#64748B] hover:text-[#174EA6] underline ms-auto"
                >
                    Reset Filter
                </button>
            </div>

            <!-- Diagnoses List Table / Cards -->
            <div v-if="diagnoses.data && diagnoses.data.length > 0" class="space-y-3">
                <div
                    v-for="item in diagnoses.data"
                    :key="item.id"
                    class="rounded-3xl border border-[#E2E8F0] bg-white p-5 shadow-xs hover:border-amber-300 hover:shadow-sm transition-all"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 font-black text-[#174EA6] shadow-xs">
                                    #{{ item.id }}
                                </span>
                                <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 text-[11px] font-black text-[#174EA6] shadow-xs">
                                    {{ item.category?.name || 'Komponen' }}
                                </span>
                                <span class="text-[#64748B] flex items-center gap-1 text-[11px]">
                                    <Calendar class="h-3 w-3 text-[#F59E0B]" />
                                    {{ formatDate(item.created_at) }}
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-[#174EA6]">
                                {{ item.device?.brand }} {{ item.device?.model }}
                            </h3>

                            <p v-if="item.result" class="text-xs text-[#64748B] line-clamp-1">
                                Indikasi: {{ item.result.detected_category }}
                            </p>
                        </div>

                        <!-- Right Side Cost & Link -->
                        <div class="flex flex-col sm:items-end justify-between sm:justify-center gap-2 pt-3 sm:pt-0 border-t sm:border-t-0 border-[#E2E8F0]">
                            <div v-if="item.repair_cost" class="text-left sm:text-right">
                                <span class="text-[10px] text-[#64748B] uppercase block font-medium">Rentang Estimasi</span>
                                <span class="text-sm font-extrabold text-[#174EA6]">
                                    {{ formatCurrency(item.repair_cost.total_cost_min) }} - {{ formatCurrency(item.repair_cost.total_cost_max) }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span
                                    v-if="item.repair_cost"
                                    :class="[
                                        item.repair_cost.recommendation_type === 'repair'
                                            ? 'bg-amber-100 text-amber-950 border border-amber-300'
                                            : item.repair_cost.recommendation_type === 'replace'
                                            ? 'bg-blue-100 text-blue-900 border border-blue-200'
                                            : 'bg-slate-100 text-slate-800',
                                        'rounded-full px-2.5 py-0.5 text-[10px] font-bold'
                                    ]"
                                >
                                    {{ item.repair_cost.recommendation_type === 'repair' ? 'Layak Servis' : item.repair_cost.recommendation_type === 'replace' ? 'Ganti Unit' : 'Evaluasi' }}
                                </span>

                                <Link
                                    :href="`/diagnosis/${item.id}`"
                                    class="inline-flex min-h-[36px] items-center gap-1 rounded-xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-3.5 py-1.5 text-xs font-bold text-white hover:from-[#1D4ED8] hover:to-[#1E40AF] transition-colors"
                                >
                                    <span>Detail</span>
                                    <ChevronRight class="h-3.5 w-3.5 text-[#FACC15]" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="diagnoses.links && diagnoses.links.length > 3" class="mt-8 flex items-center justify-center gap-1">
                    <template v-for="(link, index) in diagnoses.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            v-html="link.label"
                            :class="[
                                link.active
                                    ? 'bg-[#174EA6] text-white font-bold ring-2 ring-[#FACC15]'
                                    : 'bg-white text-[#334155] border border-[#E2E8F0] hover:bg-[#F1F5F9]',
                                'flex h-9 min-w-[36px] items-center justify-center rounded-xl px-3 text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                            ]"
                        />
                        <span
                            v-else
                            v-html="link.label"
                            class="flex h-9 min-w-[36px] items-center justify-center rounded-xl px-3 text-xs text-[#64748B] bg-slate-100 cursor-not-allowed opacity-60"
                        />
                    </template>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16 bg-white rounded-3xl border border-[#E2E8F0] p-8 max-w-md mx-auto">
                <History class="h-12 w-12 text-amber-500 mx-auto mb-3" />
                <h3 class="text-base font-bold text-[#174EA6]">Belum Ada Riwayat Diagnosis</h3>
                <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                    Anda belum pernah menjalankan sesi pengujian smartphone. Mulai sekarang untuk mendapatkan analisis kerusakan dan estimasi biaya perbaikan.
                </p>
                <Link
                    href="/diagnosis"
                    class="mt-4 inline-flex min-h-[44px] items-center gap-1.5 rounded-2xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:from-[#1D4ED8] hover:to-[#1E40AF]"
                >
                    <PlusCircle class="h-4 w-4 text-[#FACC15]" />
                    <span>Mulai Diagnosis Baru</span>
                </Link>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
