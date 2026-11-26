<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    AlertTriangle,
    Plus,
    Edit3,
    Trash2,
    Layers,
    CheckCircle2,
    X,
    ChevronDown,
    ChevronRight,
    HelpCircle,
    Smartphone,
    Activity,
} from 'lucide-vue-next';

const props = defineProps({
    categories: Array,
    all_components: Array,
});

// Category Modal
const isCategoryModalOpen = ref(false);
const editingCategory = ref(null);
const categoryForm = useForm({
    name: '',
    description: '',
    icon: 'Smartphone',
});

const openCreateCategory = () => {
    editingCategory.value = null;
    categoryForm.reset();
    categoryForm.clearErrors();
    categoryForm.icon = 'Smartphone';
    isCategoryModalOpen.value = true;
};

const openEditCategory = (cat) => {
    editingCategory.value = cat;
    categoryForm.clearErrors();
    categoryForm.name = cat.name;
    categoryForm.description = cat.description || '';
    categoryForm.icon = cat.icon || 'Smartphone';
    isCategoryModalOpen.value = true;
};

const submitCategory = () => {
    if (editingCategory.value) {
        categoryForm.put(`/admin/damages/categories/${editingCategory.value.id}`, {
            onSuccess: () => {
                isCategoryModalOpen.value = false;
            },
        });
    } else {
        categoryForm.post('/admin/damages/categories', {
            onSuccess: () => {
                isCategoryModalOpen.value = false;
            },
        });
    }
};

const deleteCategory = (cat) => {
    if (confirm(`Yakin ingin menghapus kategori "${cat.name}"?`)) {
        router.delete(`/admin/damages/categories/${cat.id}`);
    }
};

// Symptom Modal
const isSymptomModalOpen = ref(false);
const editingSymptom = ref(null);
const symptomForm = useForm({
    damage_category_id: '',
    name: '',
    description: '',
});

const openCreateSymptom = (categoryId) => {
    editingSymptom.value = null;
    symptomForm.reset();
    symptomForm.clearErrors();
    symptomForm.damage_category_id = categoryId;
    isSymptomModalOpen.value = true;
};

const openEditSymptom = (sym) => {
    editingSymptom.value = sym;
    symptomForm.clearErrors();
    symptomForm.damage_category_id = sym.damage_category_id;
    symptomForm.name = sym.name;
    symptomForm.description = sym.description || '';
    isSymptomModalOpen.value = true;
};

const submitSymptom = () => {
    if (editingSymptom.value) {
        symptomForm.put(`/admin/damages/symptoms/${editingSymptom.value.id}`, {
            onSuccess: () => {
                isSymptomModalOpen.value = false;
            },
        });
    } else {
        symptomForm.post('/admin/damages/symptoms', {
            onSuccess: () => {
                isSymptomModalOpen.value = false;
            },
        });
    }
};

const deleteSymptom = (sym) => {
    if (confirm(`Hapus gejala "${sym.name}"?`)) {
        router.delete(`/admin/damages/symptoms/${sym.id}`);
    }
};
</script>

<template>
    <Head title="Damage & Symptoms Management | Admin TechSoePair" />

    <AdminLayout title="Damage Categories & Symptoms Management" :breadcrumbs="[{ label: 'Damage & Symptoms' }]">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Kategori Kerusakan & Aturan Gejala</h2>
                    <p class="text-xs text-[#64748B]">
                        Kelola taksonomi kerusakan gawai, gejala diagnosa, dan pemetaan ke modul suku cadang pengganti.
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreateCategory"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-xs font-bold text-white shadow-xs transition-colors"
                >
                    <Plus class="h-4 w-4 text-[#FACC15]" />
                    <span>Tambah Kategori Kerusakan</span>
                </button>
            </div>

            <!-- Categories Accordion / Cards List -->
            <div class="space-y-4">
                <div
                    v-for="cat in categories"
                    :key="cat.id"
                    class="bg-white rounded-2xl border border-[#E2E8F0] shadow-2xs overflow-hidden"
                >
                    <!-- Category Header -->
                    <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#F8FAFC]/50">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-blue-100 text-[#174EA6] flex items-center justify-center font-bold shrink-0">
                                <AlertTriangle class="h-5 w-5" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-extrabold text-sm text-[#0F172A]">{{ cat.name }}</h3>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-slate-200 text-slate-700 font-bold">
                                        slug: {{ cat.slug }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-[#174EA6]">
                                        {{ cat.diagnoses_count }} Diagnosis
                                    </span>
                                </div>
                                <p class="text-xs text-[#64748B] mt-0.5">{{ cat.description || 'Tidak ada deskripsi rincian.' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button
                                type="button"
                                @click="openCreateSymptom(cat.id)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-[#174EA6] text-xs font-bold hover:bg-blue-100 transition-colors"
                            >
                                <Plus class="h-3.5 w-3.5" />
                                <span>Tambah Gejala</span>
                            </button>
                            <button
                                type="button"
                                @click="openEditCategory(cat)"
                                class="p-1.5 rounded-lg text-slate-500 hover:text-[#174EA6] hover:bg-slate-100"
                                title="Edit Kategori"
                            >
                                <Edit3 class="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                @click="deleteCategory(cat)"
                                class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50"
                                title="Hapus Kategori"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <!-- Symptoms & Mapped Components Section -->
                    <div class="p-5 grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Left: Symptoms List -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                    <Activity class="h-3.5 w-3.5 text-blue-600" />
                                    <span>Gejala yang Dikeluhkan ({{ cat.symptoms ? cat.symptoms.length : 0 }})</span>
                                </h4>
                            </div>

                            <div class="space-y-2">
                                <div
                                    v-for="sym in cat.symptoms"
                                    :key="sym.id"
                                    class="p-3 rounded-xl border border-slate-200 bg-white flex items-start justify-between gap-3 text-xs hover:border-blue-200 transition-colors"
                                >
                                    <div class="space-y-0.5">
                                        <p class="font-bold text-[#0F172A]">{{ sym.name }}</p>
                                        <p v-if="sym.description" class="text-[11px] text-[#64748B]">{{ sym.description }}</p>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button
                                            type="button"
                                            @click="openEditSymptom(sym)"
                                            class="p-1 rounded text-slate-400 hover:text-[#174EA6]"
                                            title="Edit Gejala"
                                        >
                                            <Edit3 class="h-3.5 w-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteSymptom(sym)"
                                            class="p-1 rounded text-slate-400 hover:text-rose-600"
                                            title="Hapus Gejala"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </div>
                                <p v-if="!cat.symptoms || !cat.symptoms.length" class="text-xs text-slate-400 py-2 italic">
                                    Belum ada gejala ditambahkan untuk kategori ini.
                                </p>
                            </div>
                        </div>

                        <!-- Right: Mapped Repair Components -->
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                    <Layers class="h-3.5 w-3.5 text-emerald-600" />
                                    <span>Pemetaan Modul Suku Cadang Terkait</span>
                                </h4>
                            </div>

                            <div class="space-y-2">
                                <div
                                    v-for="comp in cat.repair_components"
                                    :key="comp.id"
                                    class="p-3 rounded-xl border border-emerald-100 bg-emerald-50/40 flex items-center justify-between text-xs"
                                >
                                    <div>
                                        <p class="font-bold text-emerald-950">{{ comp.name }}</p>
                                        <p class="text-[11px] text-emerald-800">Tingkat Kesulitan: {{ comp.difficulty_level }} • Estimasi Waktu: {{ comp.estimated_repair_time_minutes }} Menit</p>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-emerald-700 border border-emerald-200">
                                        Terhubung
                                    </span>
                                </div>
                                <p v-if="!cat.repair_components || !cat.repair_components.length" class="text-xs text-slate-400 py-2 italic">
                                    Belum ada modul suku cadang yang terhubung secara spesifik.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL: Category -->
            <div v-if="isCategoryModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isCategoryModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        {{ editingCategory ? 'Edit Kategori Kerusakan' : 'Tambah Kategori Kerusakan' }}
                    </h3>
                    <p class="text-xs text-[#64748B] mb-4">
                        Tentukan nama dan deskripsi kerusakan untuk mengelompokkan keluhan smartphone.
                    </p>

                    <form @submit.prevent="submitCategory" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Kategori</label>
                            <input
                                type="text"
                                v-model="categoryForm.name"
                                placeholder="Contoh: Layar, Baterai, Kamera"
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            />
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                            <textarea
                                v-model="categoryForm.description"
                                rows="3"
                                placeholder="Jelaskan jenis-jenis kerusakan yang termasuk..."
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            ></textarea>
                        </div>
                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isCategoryModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="categoryForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- MODAL: Symptom -->
            <div v-if="isSymptomModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
                    <button
                        type="button"
                        @click="isSymptomModalOpen = false"
                        class="absolute right-5 top-5 p-1 rounded-lg text-slate-400 hover:text-slate-600"
                    >
                        <X class="h-5 w-5" />
                    </button>

                    <h3 class="text-base font-extrabold text-[#0F172A] mb-1">
                        {{ editingSymptom ? 'Edit Gejala Kerusakan' : 'Tambah Gejala Kerusakan' }}
                    </h3>
                    <p class="text-xs text-[#64748B] mb-4">
                        Gejala ini akan muncul sebagai opsi checkbox pada formulir diagnosis pengguna.
                    </p>

                    <form @submit.prevent="submitSymptom" class="space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Kategori Induk</label>
                            <select
                                v-model="symptomForm.damage_category_id"
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white"
                            >
                                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Gejala</label>
                            <input
                                type="text"
                                v-model="symptomForm.name"
                                placeholder="Contoh: Kaca retak seribu tapi sentuhan masih merespons"
                                required
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            />
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Deskripsi Tambahan (Opsional)</label>
                            <textarea
                                v-model="symptomForm.description"
                                rows="2"
                                placeholder="Petunjuk teknis tambahan..."
                                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#2563EB]"
                            ></textarea>
                        </div>

                        <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="isSymptomModalOpen = false"
                                class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="symptomForm.processing"
                                class="px-5 py-2 rounded-xl bg-[#174EA6] text-white font-bold disabled:opacity-50"
                            >
                                Simpan Gejala
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
