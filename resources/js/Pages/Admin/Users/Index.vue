<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Users,
    Shield,
    CheckCircle2,
    XCircle,
    Search,
    Filter,
    ShieldCheck,
    UserCheck,
    UserX,
    Lock,
} from 'lucide-vue-next';

const props = defineProps({
    users: Object,
    filters: Object,
    counts: Object,
});

const search = ref(props.filters.search || '');
const role = ref(props.filters.role || '');
const status = ref(props.filters.status || '');

const handleFilter = () => {
    router.get('/admin/users', {
        search: search.value || undefined,
        role: role.value || undefined,
        status: status.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const resetFilter = () => {
    search.value = '';
    role.value = '';
    status.value = '';
    handleFilter();
};

const updateRole = (user, newRole) => {
    if (confirm(`Ubah hak akses ${user.name} menjadi ${newRole.toUpperCase()}?`)) {
        router.put(`/admin/users/${user.id}/role`, { role: newRole });
    }
};

const toggleStatus = (user) => {
    const action = user.is_active ? 'menonaktifkan' : 'mengaktifkan kembali';
    if (confirm(`Yakin ingin ${action} akun ${user.name}?`)) {
        router.put(`/admin/users/${user.id}/toggle-status`);
    }
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};
</script>

<template>
    <Head title="User Management | Admin TechSoePair" />

    <AdminLayout title="User Management & Role-Based Access Control" :breadcrumbs="[{ label: 'User Management' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Kelola Akun Pengguna & Hak Akses</h2>
                    <p class="text-xs text-[#64748B]">
                        Atur peran administrator, status keaktifan akun, dan pantau aktivitas pengguna platform.
                    </p>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Total Akun Terdaftar</p>
                    <p class="text-2xl font-black text-[#0F172A] mt-1">{{ counts.total }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Pengelola Administrator</p>
                    <p class="text-2xl font-black text-[#174EA6] mt-1">{{ counts.admins }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs">
                    <p class="text-[11px] font-bold uppercase text-[#64748B]">Akun Aktif</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">{{ counts.active }}</p>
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
                        placeholder="Cari nama pengguna atau email..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#2563EB]"
                    />
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <select
                        v-model="role"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Peran</option>
                        <option value="admin">Administrator</option>
                        <option value="user">User Biasa</option>
                    </select>

                    <select
                        v-model="status"
                        @change="handleFilter"
                        class="rounded-xl border border-slate-200 text-xs py-2 px-3 bg-white text-[#334155]"
                    >
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>

                    <button
                        type="button"
                        @click="handleFilter"
                        class="px-4 py-2 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100"
                    >
                        Filter
                    </button>
                    <button
                        v-if="search || role || status"
                        type="button"
                        @click="resetFilter"
                        class="px-3 py-2 rounded-xl text-slate-500 font-medium text-xs hover:bg-slate-100"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Nama & Email Pengguna</th>
                                <th class="py-3 px-3">Peran (Role)</th>
                                <th class="py-3 px-3 text-center">Status Akun</th>
                                <th class="py-3 px-3 text-center">Total Diagnosis</th>
                                <th class="py-3 px-3 text-center">Konfirmasi Servis</th>
                                <th class="py-3 px-3">Terdaftar</th>
                                <th class="py-3 px-4 text-right">Kelola Hak Akses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="u in users.data" :key="u.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-gradient-to-br from-[#174EA6] to-[#2563EB] text-white font-bold flex items-center justify-center shrink-0">
                                            {{ u.name.charAt(0).toUpperCase() }}
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-[#0F172A]">{{ u.name }}</p>
                                            <p class="text-[11px] text-[#64748B]">{{ u.email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <span
                                        v-if="u.role === 'admin'"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-100 text-[#174EA6] border border-blue-200"
                                    >
                                        <Shield class="h-3 w-3" /> Admin
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700"
                                    >
                                        User
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span
                                        v-if="u.is_active"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                    >
                                        <CheckCircle2 class="h-3 w-3" /> Aktif
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800"
                                    >
                                        <XCircle class="h-3 w-3" /> Nonaktif
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center font-bold text-slate-800">
                                    {{ u.diagnoses_count }}x
                                </td>
                                <td class="py-3 px-3 text-center font-bold text-emerald-700">
                                    {{ u.repair_confirmations_count }}x
                                </td>
                                <td class="py-3 px-3 text-[11px] text-slate-500">
                                    {{ formatDate(u.created_at) }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Role Toggle -->
                                        <button
                                            v-if="u.role === 'user'"
                                            type="button"
                                            @click="updateRole(u, 'admin')"
                                            class="px-2.5 py-1 rounded-lg bg-blue-50 text-[#174EA6] hover:bg-blue-100 text-[11px] font-bold transition-colors"
                                            title="Jadikan Administrator"
                                        >
                                            Jadikan Admin
                                        </button>
                                        <button
                                            v-else-if="u.id !== $page.props.auth.user.id"
                                            type="button"
                                            @click="updateRole(u, 'user')"
                                            class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-[11px] font-bold transition-colors"
                                            title="Ubah Jadi User Biasa"
                                        >
                                            Ubah ke User
                                        </button>

                                        <!-- Status Toggle -->
                                        <button
                                            v-if="u.id !== $page.props.auth.user.id"
                                            type="button"
                                            @click="toggleStatus(u)"
                                            :class="u.is_active ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-700 hover:bg-emerald-50'"
                                            class="p-1.5 rounded-lg text-xs font-bold transition-colors"
                                            :title="u.is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun'"
                                        >
                                            <UserX v-if="u.is_active" class="h-4 w-4" />
                                            <UserCheck v-else class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="users.links && users.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan {{ users.from || 0 }} - {{ users.to || 0 }} dari {{ users.total }} akun
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in users.links"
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
