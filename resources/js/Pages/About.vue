<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import {
    ShieldCheck,
    Cpu,
    Database,
    Layers,
    CheckCircle2,
    ArrowRight,
    Users,
    Code2,
    LineChart,
} from 'lucide-vue-next';
</script>

<template>
    <PublicLayout>
        <Head title="Tentang Platform - TechSoePair" />

        <!-- Header Hero -->
        <section class="bg-white border-b border-[#E2E8F0] py-16">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center space-y-4">
                <span class="inline-block rounded-full bg-[#FACC15] border border-amber-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-[#174EA6] shadow-xs">
                    Tentang TechSoePair
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#174EA6]">
                    Membangun Transparansi dalam Dunia Reparasi Smartphone
                </h1>
                <p class="text-base sm:text-lg text-[#64748B] max-w-2xl mx-auto leading-relaxed">
                    TechSoePair hadir untuk menjembatani kesenjangan informasi antara pemilik smartphone dan penyedia jasa perbaikan melalui analisis kerusakan awal berbantuan kecerdasan buatan.
                </p>
            </div>
        </section>

        <!-- Vision and Core Principles -->
        <section class="py-16 bg-[#F1F5F9]">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xs">
                        <div class="h-10 w-10 rounded-xl bg-blue-50 text-[#174EA6] flex items-center justify-center mb-4">
                            <ShieldCheck class="h-5 w-5 text-[#2563EB]" />
                        </div>
                        <h2 class="text-lg font-bold text-[#174EA6] mb-2">Visi Platform</h2>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Mewujudkan ekosistem servis gawai yang transparan, terukur, dan dapat diandalkan oleh masyarakat umum sebelum mengambil keputusan pengeluaran biaya perbaikan atau penggantian perangkat.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xs">
                        <div class="h-10 w-10 rounded-xl bg-blue-50 text-[#174EA6] flex items-center justify-center mb-4">
                            <LineChart class="h-5 w-5 text-[#2563EB]" />
                        </div>
                        <h2 class="text-lg font-bold text-[#174EA6] mb-2">Metodologi & Data Referensi</h2>
                        <p class="text-xs text-[#64748B] leading-relaxed">
                            Estimasi biaya dihitung dari kompilasi harga suku cadang OEM/Aftermarket dan batas wajar upah teknisi per kuartal. Kami secara tegas membedakan data referensi riil dan data simulasi untuk menjaga kejujuran informasi.
                        </p>
                    </div>
                </div>

                <!-- Technical Architecture Overview -->
                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-8 shadow-xs">
                    <h3 class="text-lg font-bold text-[#174EA6] mb-4">Arsitektur Teknologi Fondasi</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-[#F1F5F9]">
                            <Code2 class="h-5 w-5 text-[#2563EB] shrink-0 mt-0.5" />
                            <div>
                                <p class="font-bold text-[#334155]">Backend: Laravel 13</p>
                                <p class="text-[#64748B]">Pusat pengelolaan logika bisnis, autentikasi sesi aman, Form Request terstruktur, dan abstraksi layanan servis.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-xl bg-[#F1F5F9]">
                            <Layers class="h-5 w-5 text-[#2563EB] shrink-0 mt-0.5" />
                            <div>
                                <p class="font-bold text-[#334155]">Frontend: Vue 3 & Inertia.js</p>
                                <p class="text-[#64748B]">Antarmuka interaktif Single Page Application berbasis Composition API dengan sinkronisasi state yang efisien.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-xl bg-[#F1F5F9]">
                            <Cpu class="h-5 w-5 text-[#2563EB] shrink-0 mt-0.5" />
                            <div>
                                <p class="font-bold text-[#334155]">AI Service Layer: Service Abstraction</p>
                                <p class="text-[#64748B]">Arsitektur modular yang memfasilitasi transisi pluggable ke layanan inferensi model Python FastAPI / YOLO Computer Vision.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-3 rounded-xl bg-[#F1F5F9]">
                            <Database class="h-5 w-5 text-[#2563EB] shrink-0 mt-0.5" />
                            <div>
                                <p class="font-bold text-[#334155]">Keamanan & Penyimpanan Privat</p>
                                <p class="text-[#64748B]">Foto kondisi perangkat disimpan pada media penyimpanan privat berotorisasi dengan kontrol akses ketat.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="text-center pt-4">
                    <Link
                        href="/diagnosis"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#2563EB] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#1D4ED8]"
                    >
                        <span>Coba Layanan Diagnosis TechSoePair</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
