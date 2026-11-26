<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    FileText,
    Search,
    Filter,
    Clock,
    User,
    Shield,
    Calendar,
} from 'lucide-vue-next';

const props = defineProps({
    logs: Object,
    filters: Object,
    modules: Array,
});

const search = ref(props.filters.search || '');
const module = ref(props.filters.module || '');

const handleFilter = () => {
    router.get('/admin/activity-logs', {
        search: search.value || undefined,
        module: module.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const resetFilter = () => {
    search.value = '';
    module.value = '';
    handleFilter();
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' });
};
</script>

<template>
    <Head title="Activity Logs | Admin TechSoePair" />

    <AdminLayout title="System Activity Logs & Administrative Audit Trail" :breadcrumbs="[{ label: 'Activity Logs' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Riwayat Aktivitas & Audit Trail</h2>
                    <p class="text-xs text-[#64748B]">
                        Rekaman seluruh tindakan pengubahan katalog, role pengguna, konfigurasi aturan, dan ekspor laporan.
                    </p>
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
                        placeholder="Cari deskripsi aktivitas, aksi, atau IP address..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#2563EB]"
                    />
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <select
                        v-model="module"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Modul</option>
                        <option v-for="m in modules" :key="m" :value="m">{{ m }}</option>
                    </select>

                    <button
                        type="button"
                        @click="handleFilter"
                        class="px-4 py-2 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100"
                    >
                        Filter
                    </button>
                    <button
                        v-if="search || module"
                        type="button"
                        @click="resetFilter"
                        class="px-3 py-2 rounded-xl text-slate-500 font-medium text-xs hover:bg-slate-100"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Logs Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-3">Pelaksana</th>
                                <th class="py-3 px-3">Modul</th>
                                <th class="py-3 px-3">Aksi</th>
                                <th class="py-3 px-4">Deskripsi Rincian</th>
                                <th class="py-3 px-3 text-right">Alamat IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="log in logs.data" :key="log.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                                    {{ formatDate(log.created_at) }}
                                </td>
                                <td class="py-3 px-3">
                                    <p class="font-bold text-[#0F172A]">{{ log.user ? log.user.name : 'Sistem Otomatis' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ log.user ? log.user.email : '-' }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ log.module }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-semibold text-[#174EA6]">
                                    {{ log.action }}
                                </td>
                                <td class="py-3 px-4 text-slate-700 max-w-md">
                                    {{ log.description }}
                                </td>
                                <td class="py-3 px-3 text-right font-mono text-[11px] text-slate-400">
                                    {{ log.ip_address || '127.0.0.1' }}
                                </td>
                            </tr>
                            <tr v-if="!logs.data.length">
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada catatan aktivitas sistem.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="logs.links && logs.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan {{ logs.from || 0 }} - {{ logs.to || 0 }} dari {{ logs.total }} log
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in logs.links"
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
