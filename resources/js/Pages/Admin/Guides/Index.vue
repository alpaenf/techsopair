<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    BookOpen,
    Plus,
    Edit3,
    Trash2,
    Eye,
    Search,
    CheckCircle2,
    X,
    ExternalLink,
    Clock,
} from 'lucide-vue-next';

const props = defineProps({
    guides: Object,
    filters: Object,
    damage_categories: Array,
});

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');

const handleFilter = () => {
    router.get('/admin/guides', {
        search: search.value || undefined,
        category: category.value || undefined,
    }, {
        preserveState: true,
        replace: true,
    });
};

const resetFilter = () => {
    search.value = '';
    category.value = '';
    handleFilter();
};

const isModalOpen = ref(false);
const editingGuide = ref(null);

const form = useForm({
    title: '',
    category: 'Layar & Panel Visual',
    damage_category_id: '',
    summary: '',
    content: '',
    reading_time: 5,
    is_published: true,
});

const openCreate = () => {
    editingGuide.value = null;
    form.reset();
    form.clearErrors();
    form.category = 'Layar & Panel Visual';
    form.damage_category_id = props.damage_categories && props.damage_categories.length ? props.damage_categories[0].id : '';
    form.reading_time = 5;
    form.is_published = true;
    isModalOpen.value = true;
};

const openEdit = (guide) => {
    editingGuide.value = guide;
    form.clearErrors();
    form.title = guide.title;
    form.category = guide.category;
    form.damage_category_id = guide.damage_category_id || '';
    form.summary = guide.summary;
    form.content = guide.content;
    form.reading_time = guide.reading_time;
    form.is_published = Boolean(guide.is_published);
    isModalOpen.value = true;
};

const submit = () => {
    if (editingGuide.value) {
        form.put(`/admin/guides/${editingGuide.value.id}`, {
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post('/admin/guides', {
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    }
};

const deleteGuide = (guide) => {
    if (confirm(`Hapus panduan "${guide.title}"?`)) {
        router.delete(`/admin/guides/${guide.id}`);
    }
};
</script>

<template>
    <Head title="Repair Guide Management | Admin TechSoePair" />

    <AdminLayout title="Repair Guide Management & Maintenance Education" :breadcrumbs="[{ label: 'Repair Guides' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Katalog Panduan Perawatan & Servis</h2>
                    <p class="text-xs text-[#64748B]">
                        Edukasi pengguna mengenai tips pemeliharaan perangkat, pemeriksaan awal kerusakan, dan pencegahan limbah elektronik.
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreate"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-xs font-bold text-white shadow-xs transition-colors"
                >
                    <Plus class="h-4 w-4 text-[#FACC15]" />
                    <span>Tambah Panduan Baru</span>
                </button>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl p-4 border border-[#E2E8F0] shadow-2xs flex flex-col md:flex-row items-center gap-3">
                <div class="relative flex-1 w-full">
                    <Search class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        type="text"
                        v-model="search"
                        @keyup.enter="handleFilter"
                        placeholder="Cari judul panduan atau ringkasan..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#2563EB]"
                    />
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <button
                        type="button"
                        @click="handleFilter"
                        class="px-4 py-2 rounded-xl bg-blue-50 text-[#174EA6] font-bold text-xs hover:bg-blue-100"
                    >
                        Cari
                    </button>
                    <button
                        v-if="search"
                        type="button"
                        @click="resetFilter"
                        class="px-3 py-2 rounded-xl text-slate-500 font-medium text-xs hover:bg-slate-100"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <!-- Guides Table -->
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[#64748B] font-semibold border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Judul Panduan</th>
                                <th class="py-3 px-3">Kategori & Kerusakan</th>
                                <th class="py-3 px-3">Waktu Baca</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="g in guides.data" :key="g.id" class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-4 max-w-md">
                                    <p class="font-extrabold text-[#0F172A]">{{ g.title }}</p>
                                    <p class="text-[11px] text-[#64748B] line-clamp-1 mt-0.5">{{ g.summary }}</p>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-[#174EA6]">
                                        {{ g.category }}
                                    </span>
                                    <p v-if="g.damage_category" class="text-[10px] text-slate-400 mt-0.5">
                                        Kerusakan: {{ g.damage_category.name }}
                                    </p>
                                </td>
                                <td class="py-3 px-3 font-semibold text-slate-600">
                                    {{ g.reading_time }} Menit
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span
                                        v-if="g.is_published"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"
                                    >
                                        <CheckCircle2 class="h-3 w-3" /> Tayang
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700"
                                    >
                                        Draf
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a
                                            :href="`/guides/${g.slug}`"
                                            target="_blank"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-[#174EA6] hover:bg-slate-100"
                                            title="Lihat Halaman Publik"
                                        >
                                            <ExternalLink class="h-4 w-4" />
                                        </a>
                                        <button
                                            type="button"
                                            @click="openEdit(g)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-[#174EA6] hover:bg-blue-50 transition-colors"
                                            title="Edit"
                                        >
                                            <Edit3 class="h-4 w-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteGuide(g)"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                            title="Hapus"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!guides.data.length">
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    Belum ada panduan perbaikan yang sesuai.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="guides.links && guides.links.length > 3" class="p-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-xs text-[#64748B]">
                        Menampilkan {{ guides.from || 0 }} - {{ guides.to || 0 }} dari {{ guides.total }} panduan
                    </p>
                    <div class="flex items-center gap-1">
                        <Link
                            v-for="(link, i) in guides.links"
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

            <!-- MODAL: Guide Form -->
            <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                    <button
                        type="button"
                        @click="isModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        {{ editingGuide ? 'Edit Panduan Perbaikan' : 'Tulis Panduan Baru' }}
                    </h3>
                    <p class="text-xs text-[#64748B] mb-5">
                        Konten mencakup penjelasan kerusakan, pemeriksaan awal, dan tips perawatan smartphone.
                    </p>

                    <form @submit.prevent="submit" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Artikel Panduan</label>
                            <input
                                type="text"
                                v-model="form.title"
                                placeholder="Contoh: Langkah Diagnostik Saat Baterai Smartphone Cepat Panas"
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kelompok Kategori</label>
                                <input
                                    type="text"
                                    v-model="form.category"
                                    placeholder="Contoh: Baterai & Daya"
                                    required
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300"
                                />
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tautan Kategori Kerusakan</label>
                                <select
                                    v-model="form.damage_category_id"
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white"
                                >
                                    <option value="">Tidak Terkait Khusus</option>
                                    <option v-for="c in damage_categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Estimasi Baca (Menit)</label>
                                <input
                                    type="number"
                                    v-model="form.reading_time"
                                    min="1"
                                    max="60"
                                    required
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Ringkasan Singkat (Summary)</label>
                            <textarea
                                v-model="form.summary"
                                rows="2"
                                placeholder="Ikhtisar 1-2 kalimat untuk kartu panduan..."
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300"
                            ></textarea>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Isi Lengkap Panduan (Markdown / Teks Terstruktur)</label>
                            <textarea
                                v-model="form.content"
                                rows="8"
                                placeholder="Tuliskan langkah-langkah pemeriksaan, tindakan yang disarankan, dan tips perawatan..."
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-[11px]"
                            ></textarea>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <input
                                type="checkbox"
                                id="is_published_check"
                                v-model="form.is_published"
                                class="rounded border-slate-300 text-[#174EA6]"
                            />
                            <label for="is_published_check" class="font-bold text-slate-700">Publikasikan panduan ini agar dapat dibaca pengunjung</label>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                {{ editingGuide ? 'Simpan Perubahan' : 'Publikasikan Panduan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
