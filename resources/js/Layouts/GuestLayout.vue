<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2 } from 'lucide-vue-next';

defineProps({
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#F1F5F9] px-4 py-8 sm:px-6 lg:px-8 font-sans antialiased text-[#334155]">
        <!-- Wide Landscape Card Container -->
        <div class="w-full max-w-4xl bg-white border border-[#E2E8F0] rounded-3xl shadow-sm overflow-hidden my-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Left Branded Panel with Blue Background & White-Stroke Logo -->
                <div class="lg:col-span-5 bg-gradient-to-br from-[#174EA6] via-[#174EA6] to-[#2563EB] text-white p-8 sm:p-10 flex flex-col justify-between">
                    <div>
                        <!-- Logo with white-stroke directly on blue background -->
                        <div class="mb-6">
                            <Link href="/" class="inline-block focus:outline-none focus:ring-2 focus:ring-[#FACC15] rounded-lg">
                                <img
                                    src="/images/logo-on-dark.png"
                                    alt="TechSoePair"
                                    class="h-12 sm:h-14 w-auto object-contain drop-shadow-sm"
                                />
                            </Link>
                        </div>

                        <!-- Yellow Accent Divider -->
                        <div class="h-1 w-12 rounded-full bg-[#FACC15] mb-4"></div>

                        <h2 class="text-2xl font-extrabold tracking-tight text-white leading-tight">
                            {{ title }}
                        </h2>
                        <p class="mt-2 text-xs sm:text-sm text-blue-100 leading-relaxed">
                            {{ subtitle }}
                        </p>

                        <div class="mt-6 space-y-2.5 text-xs text-blue-100/95 border-t border-white/15 pt-5">
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-[#FACC15] shrink-0" />
                                <span>Diagnosis awal kerusakan smartphone</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-[#FACC15] shrink-0" />
                                <span>Estimasi suku cadang & ongkos jasa</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="h-4 w-4 text-[#FACC15] shrink-0" />
                                <span>Perhitungan repair vs replace transparan</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-white/15">
                        <Link
                            href="/"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-100 hover:text-white transition-colors"
                        >
                            <ArrowLeft class="h-3.5 w-3.5 text-[#FACC15]" />
                            <span>Kembali ke Beranda Utama</span>
                        </Link>
                    </div>
                </div>

                <!-- Right Form Content Panel -->
                <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center bg-white">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
