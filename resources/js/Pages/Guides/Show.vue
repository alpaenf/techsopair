<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Clock,
    ArrowLeft,
    BookOpen,
    Share2,
    CheckCircle2,
    ChevronRight,
    Smartphone,
    ArrowRight,
} from 'lucide-vue-next';

defineProps({
    guide: {
        type: Object,
        required: true,
    },
    relatedGuides: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const layoutComponent = computed(() => (page.props.auth?.user ? AuthenticatedLayout : PublicLayout));
</script>

<template>
    <component :is="layoutComponent">
        <Head :title="`${guide.title} - Panduan TechSoePair`" />

        <div :class="page.props.auth?.user ? 'space-y-6' : ''">
            <!-- Breadcrumb Navigation -->
            <nav :class="page.props.auth?.user ? 'text-xs text-[#64748B]' : 'bg-white border-b border-[#E2E8F0] py-3 text-xs text-[#64748B]'">
                <div :class="page.props.auth?.user ? 'flex items-center gap-2' : 'mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 flex items-center gap-2'">
                    <Link :href="page.props.auth?.user ? '/dashboard' : '/'" class="hover:text-[#174EA6]">
                        {{ page.props.auth?.user ? 'Dashboard' : 'Beranda' }}
                    </Link>
                    <ChevronRight class="h-3 w-3" />
                    <Link href="/guides" class="hover:text-[#174EA6]">Panduan</Link>
                    <ChevronRight class="h-3 w-3" />
                    <span class="text-[#174EA6] font-semibold truncate">{{ guide.title }}</span>
                </div>
            </nav>

            <!-- Article Body -->
            <article :class="page.props.auth?.user ? 'rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-10 shadow-xs' : 'py-12 bg-white'">
                <div :class="page.props.auth?.user ? '' : 'mx-auto max-w-4xl px-4 sm:px-6 lg:px-8'">
                    <!-- Back Link -->
                    <Link
                        href="/guides"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#2563EB] hover:text-[#1D4ED8] mb-6"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        Kembali ke Daftar Panduan
                    </Link>

                    <!-- Article Metadata -->
                    <div class="space-y-3 pb-8 border-b border-[#E2E8F0]">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 text-xs font-black text-[#174EA6] shadow-xs">
                                Kategori: {{ guide.category }}
                            </span>
                            <span class="text-[#64748B] flex items-center gap-1">
                                <Clock class="h-3.5 w-3.5" />
                                Estimasi Waktu Baca {{ guide.reading_time }} Menit
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-[#174EA6] leading-tight">
                            {{ guide.title }}
                        </h1>

                        <p class="text-base text-[#64748B] leading-relaxed">
                            {{ guide.summary }}
                        </p>
                    </div>

                    <!-- Main Guide Content -->
                    <div class="py-8 prose prose-slate max-w-none text-[#334155] leading-relaxed">
                        <div class="whitespace-pre-line text-sm sm:text-base space-y-4">
                            {{ guide.content }}
                        </div>
                    </div>

                    <!-- CTA Box Inside Article -->
                    <div class="mt-8 rounded-2xl border border-blue-200 bg-blue-50/70 p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="space-y-1 text-left">
                            <h4 class="text-sm font-bold text-[#174EA6]">Khawatir dengan Kondisi Smartphone Anda?</h4>
                            <p class="text-xs text-[#64748B]">
                                Jalankan diagnosis awal untuk mengetahui indikasi kerusakan fisik dan estimasi biaya perbaikan.
                            </p>
                        </div>
                        <Link
                            href="/diagnosis"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#174EA6] hover:bg-[#153e85] px-5 py-2.5 text-xs font-semibold text-white shadow-sm shrink-0"
                        >
                            <span>Mulai Diagnosis</span>
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </div>
                </div>
            </article>

            <!-- Related Guides Section -->
            <section v-if="relatedGuides && relatedGuides.length > 0" :class="page.props.auth?.user ? 'rounded-3xl border border-[#E2E8F0] bg-white p-6 sm:p-8 shadow-xs' : 'py-12 bg-[#F1F5F9] border-t border-[#E2E8F0]'">
                <div :class="page.props.auth?.user ? '' : 'mx-auto max-w-4xl px-4 sm:px-6 lg:px-8'">
                    <h3 class="text-lg font-bold text-[#174EA6] mb-6">Panduan Terkait Lainnya</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div
                            v-for="item in relatedGuides"
                            :key="item.id"
                            class="flex flex-col justify-between rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-xs hover:shadow-md transition-shadow"
                        >
                            <div class="space-y-2">
                                <span class="rounded-full bg-[#FACC15] border border-amber-400 px-2.5 py-0.5 text-[10px] font-black text-[#174EA6] shadow-xs">
                                    {{ item.category }}
                                </span>
                                <h4 class="text-sm font-bold text-[#174EA6] line-clamp-2">
                                    <Link :href="`/guides/${item.slug}`" class="hover:underline">
                                        {{ item.title }}
                                    </Link>
                                </h4>
                                <p class="text-xs text-[#64748B] line-clamp-2">
                                    {{ item.summary }}
                                </p>
                            </div>
                            <div class="pt-3 mt-3 border-t border-[#E2E8F0]">
                                <Link
                                    :href="`/guides/${item.slug}`"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-[#2563EB] hover:text-[#1D4ED8]"
                                >
                                    Baca Panduan
                                    <ArrowRight class="h-3 w-3" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </component>
</template>
