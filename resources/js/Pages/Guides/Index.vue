<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Search,
    Clock,
    ArrowRight,
    BookOpen,
    Filter,
    ChevronLeft,
    ChevronRight,
    Layers,
    Sparkles,
} from 'lucide-vue-next';

const props = defineProps({
    guides: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        required: true,
    },
    selectedCategory: {
        type: String,
        default: 'Semua',
    },
    search: {
        type: String,
        default: '',
    },
});

const page = usePage();
const layoutComponent = computed(() => (page.props.auth?.user ? AuthenticatedLayout : PublicLayout));

const searchQuery = ref(props.search);
const activeCategory = ref(props.selectedCategory);

const filterCategory = (category) => {
    activeCategory.value = category;
    router.get(
        '/guides',
        {
            category: category === 'Semua' ? '' : category,
            search: searchQuery.value || '',
        },
        { preserveState: true, replace: true }
    );
};

const handleSearch = () => {
    router.get(
        '/guides',
        {
            category: activeCategory.value === 'Semua' ? '' : activeCategory.value,
            search: searchQuery.value || '',
        },
        { preserveState: true, replace: true }
    );
};
</script>

<template>
    <component :is="layoutComponent">
        <Head title="Panduan Perawatan Smartphone - TechSoePair" />

        <div :class="page.props.auth?.user ? 'space-y-6' : ''">
            <!-- Header Section -->
            <section :class="page.props.auth?.user ? 'rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs' : 'bg-white border-b border-[#E2E8F0] py-12'">
                <div :class="page.props.auth?.user ? '' : 'mx-auto max-w-7xl px-4 sm:px-6 lg:px-8'">
                    <div class="max-w-2xl">
                        <span class="inline-block rounded-full bg-[#FACC15] border border-amber-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#174EA6] shadow-xs">
                            Pusat Edukasi & Tips
                        </span>
                        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#174EA6] tracking-tight mt-2">
                            Panduan Perawatan & Solusi Smartphone
                        </h1>
                        <p class="mt-2 text-xs sm:text-sm text-[#64748B] leading-relaxed">
                            Kumpulan artikel dan tips teknis praktis untuk merawat baterai, layar, modul kamera, serta memahami penanganan pertama saat smartphone mengalami gangguan.
                        </p>
                    </div>

                    <!-- Search bar & Categories filter -->
                    <div class="mt-6 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                        <!-- Search input -->
                        <div class="relative max-w-md w-full">
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Cari topik panduan (contoh: baterai, retak, port charger)..."
                                class="w-full rounded-2xl border-[#E2E8F0] pl-10 pr-4 py-2.5 text-sm text-[#334155] focus:border-[#2563EB] focus:ring-[#2563EB]"
                                @keydown.enter="handleSearch"
                            />
                            <Search class="absolute left-3.5 top-3 h-4 w-4 text-[#F59E0B]" aria-hidden="true" />
                        </div>

                        <!-- Category Pills -->
                        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0">
                            <button
                                v-for="cat in categories"
                                :key="cat"
                                type="button"
                                @click="filterCategory(cat)"
                                :class="[
                                    activeCategory === cat
                                        ? 'bg-[#174EA6] text-white shadow-xs font-bold ring-2 ring-[#FACC15]'
                                        : 'bg-white text-[#64748B] border border-[#E2E8F0] hover:bg-[#F1F5F9]',
                                    'rounded-xl px-4 py-2 text-xs whitespace-nowrap transition-all focus:outline-none cursor-pointer'
                                ]"
                            >
                                {{ cat }}
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main Guides Listing -->
            <section :class="page.props.auth?.user ? 'pt-2' : 'py-12'">
                <div :class="page.props.auth?.user ? '' : 'mx-auto max-w-7xl px-4 sm:px-6 lg:px-8'">
                    <!-- If Guides Available -->
                    <div v-if="guides.data && guides.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div
                            v-for="guide in guides.data"
                            :key="guide.id"
                            class="flex flex-col justify-between rounded-3xl border border-[#E2E8F0] bg-white p-6 shadow-xs hover:shadow-md hover:border-amber-300 transition-all"
                        >
                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 text-xs font-black text-[#174EA6] shadow-xs">
                                        {{ guide.category }}
                                    </span>
                                    <span class="flex items-center gap-1 text-[#64748B]">
                                        <Clock class="h-3.5 w-3.5 text-[#F59E0B]" />
                                        {{ guide.reading_time }} menit baca
                                    </span>
                                </div>

                                <h2 class="text-base font-bold text-[#174EA6] line-clamp-2">
                                    <Link :href="`/guides/${guide.slug}`" class="hover:underline">
                                        {{ guide.title }}
                                    </Link>
                                </h2>

                                <p class="text-xs text-[#64748B] line-clamp-3 leading-relaxed">
                                    {{ guide.summary }}
                                </p>
                            </div>

                            <div class="pt-4 mt-4 border-t border-[#E2E8F0] flex items-center justify-between">
                                <Link
                                    :href="`/guides/${guide.slug}`"
                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#2563EB] hover:text-[#174EA6]"
                                >
                                    <span>Baca Artikel Lengkap</span>
                                    <ArrowRight class="h-3.5 w-3.5 text-[#F59E0B]" />
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-16 bg-white rounded-3xl border border-[#E2E8F0] p-8 max-w-xl mx-auto">
                        <BookOpen class="h-12 w-12 text-[#F59E0B] mx-auto mb-3" />
                        <h3 class="text-base font-bold text-[#174EA6]">Tidak Ada Panduan Ditemukan</h3>
                        <p class="text-xs text-[#64748B] mt-1">
                            Belum ada artikel panduan yang sesuai dengan kriteria pencarian "{{ searchQuery || activeCategory }}".
                        </p>
                        <button
                            type="button"
                            @click="filterCategory('Semua'); searchQuery = ''"
                            class="mt-4 inline-flex items-center justify-center rounded-xl bg-[#174EA6] hover:bg-[#153e85] px-5 py-2.5 text-xs font-bold text-white shadow-sm"
                        >
                            Tampilkan Semua Panduan
                        </button>
                    </div>

                    <!-- Pagination -->
                    <div v-if="guides.links && guides.links.length > 3" class="mt-10 flex items-center justify-center gap-1">
                        <template v-for="(link, index) in guides.links" :key="index">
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
            </section>
        </div>
    </component>
</template>
