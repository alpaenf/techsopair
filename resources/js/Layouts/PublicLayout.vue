<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import TechSoePairLogo from '@/Components/TechSoePairLogo.vue';
import { Menu, X, ArrowRight, ShieldCheck, ChevronRight } from 'lucide-vue-next';

const page = usePage();
const mobileMenuOpen = ref(false);
const isScrolled = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 25;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
};
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#F1F5F9] text-[#334155] font-sans antialiased selection:bg-[#2563EB] selection:text-white">
        <!-- Sticky Header / Dynamic Capsule Navbar on Scroll -->
        <header
            class="sticky top-0 z-50 w-full transition-all duration-300 ease-in-out"
            :class="[
                isScrolled
                    ? 'pt-3 sm:pt-4 px-3 sm:px-6 bg-transparent border-transparent pointer-events-none'
                    : 'pt-0 px-0 bg-white/95 backdrop-blur-md border-b border-[#E2E8F0]'
            ]"
        >
            <div
                class="mx-auto flex items-center justify-between transition-all duration-300 ease-in-out pointer-events-auto"
                :class="[
                    isScrolled
                        ? 'max-w-5xl rounded-full bg-white/95 backdrop-blur-md border border-[#E2E8F0] shadow-xl shadow-slate-300/40 px-5 sm:px-7 h-14'
                        : 'max-w-7xl px-4 sm:px-6 lg:px-8 h-16'
                ]"
            >
                <!-- Brand Logo -->
                <Link href="/" class="focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2 rounded-lg shrink-0">
                    <TechSoePairLogo />
                </Link>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-1.5 lg:gap-2 text-sm font-medium">
                    <Link
                        href="/"
                        :class="[
                            page.url === '/'
                                ? 'text-[#174EA6] font-black bg-blue-50/90 shadow-2xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-slate-50',
                            'px-3.5 py-1.5 rounded-full transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        Beranda
                    </Link>
                    <Link
                        href="/diagnosis"
                        :class="[
                            page.url.startsWith('/diagnosis')
                                ? 'text-[#174EA6] font-black bg-blue-50/90 shadow-2xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-slate-50',
                            'px-3.5 py-1.5 rounded-full transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        Diagnosis
                    </Link>
                    <Link
                        href="/guides"
                        :class="[
                            page.url.startsWith('/guides')
                                ? 'text-[#174EA6] font-black bg-blue-50/90 shadow-2xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-slate-50',
                            'px-3.5 py-1.5 rounded-full transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        Panduan
                    </Link>
                    <Link
                        href="/impact"
                        :class="[
                            page.url.startsWith('/impact')
                                ? 'text-emerald-900 font-black bg-emerald-50 shadow-2xs'
                                : 'text-[#64748B] hover:text-emerald-800 hover:bg-emerald-50/40',
                            'px-3.5 py-1.5 rounded-full transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-emerald-500'
                        ]"
                    >
                        Dampak SDGs
                    </Link>
                    <Link
                        href="/about"
                        :class="[
                            page.url === '/about'
                                ? 'text-[#174EA6] font-black bg-blue-50/90 shadow-2xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-slate-50',
                            'px-3.5 py-1.5 rounded-full transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        Tentang
                    </Link>
                </nav>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-2.5 shrink-0">
                    <template v-if="page.props.auth && page.props.auth.user">
                        <Link
                            href="/dashboard"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-xs font-bold text-[#174EA6] shadow-2xs hover:bg-[#F1F5F9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#2563EB] whitespace-nowrap"
                        >
                            Dashboard
                        </Link>
                        <Link
                            href="/diagnosis"
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#174EA6] hover:bg-[#153e85] px-5 py-2 text-xs font-bold text-white shadow-xs transition-colors focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2 whitespace-nowrap"
                        >
                            <span>Diagnosis Baru</span>
                            <ArrowRight class="h-3.5 w-3.5 text-[#FACC15]" aria-hidden="true" />
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            href="/login"
                            class="inline-flex items-center justify-center rounded-full px-4 py-2 text-xs font-bold text-[#174EA6] hover:bg-[#F1F5F9] transition-colors focus:outline-none focus:ring-2 focus:ring-[#2563EB] whitespace-nowrap"
                        >
                            Masuk
                        </Link>
                        <Link
                            href="/register"
                            class="inline-flex items-center justify-center rounded-full bg-[#174EA6] hover:bg-[#153e85] px-5 py-2 text-xs font-bold text-white shadow-xs transition-colors focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2 whitespace-nowrap"
                        >
                            Daftar Akun
                        </Link>
                    </template>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button
                        type="button"
                        @click="toggleMobileMenu"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#64748B] hover:text-[#174EA6] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        :aria-expanded="mobileMenuOpen"
                        aria-label="Buka menu navigasi"
                    >
                        <Menu v-if="!mobileMenuOpen" class="h-4 w-4" aria-hidden="true" />
                        <X v-else class="h-4 w-4" aria-hidden="true" />
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer Menu -->
            <div
                v-if="mobileMenuOpen"
                class="transition-all duration-200 pointer-events-auto md:hidden"
                :class="isScrolled ? 'mx-auto max-w-5xl mt-2 px-3' : 'w-full border-b border-[#E2E8F0] bg-white'"
            >
                <div
                    class="p-4 space-y-3"
                    :class="isScrolled ? 'rounded-3xl border border-[#E2E8F0] bg-white/95 backdrop-blur-md shadow-xl' : ''"
                >
                    <div class="flex flex-col space-y-1 text-sm font-medium">
                        <Link
                            href="/"
                            class="rounded-xl px-3 py-2 text-[#334155] hover:bg-[#F1F5F9] hover:text-[#174EA6]"
                            @click="mobileMenuOpen = false"
                        >
                            Beranda
                        </Link>
                        <Link
                            href="/diagnosis"
                            class="rounded-xl px-3 py-2 text-[#334155] hover:bg-[#F1F5F9] hover:text-[#174EA6]"
                            @click="mobileMenuOpen = false"
                        >
                            Diagnosis
                        </Link>
                        <Link
                            href="/guides"
                            class="rounded-xl px-3 py-2 text-[#334155] hover:bg-[#F1F5F9] hover:text-[#174EA6]"
                            @click="mobileMenuOpen = false"
                        >
                            Panduan Perawatan
                        </Link>
                        <Link
                            href="/impact"
                            class="rounded-xl px-3 py-2 text-emerald-800 hover:bg-emerald-50 hover:text-emerald-900"
                            @click="mobileMenuOpen = false"
                        >
                            Dampak SDGs (SDG 12)
                        </Link>
                        <Link
                            href="/about"
                            class="rounded-xl px-3 py-2 text-[#334155] hover:bg-[#F1F5F9] hover:text-[#174EA6]"
                            @click="mobileMenuOpen = false"
                        >
                            Tentang Platform
                        </Link>
                    </div>

                    <div class="border-t border-[#E2E8F0] pt-3 flex flex-col gap-2">
                        <template v-if="page.props.auth && page.props.auth.user">
                            <Link
                                href="/dashboard"
                                class="flex w-full items-center justify-center rounded-xl border border-[#E2E8F0] bg-white py-2.5 text-xs font-bold text-[#174EA6]"
                                @click="mobileMenuOpen = false"
                            >
                                Masuk ke Dashboard
                            </Link>
                        </template>
                        <template v-else>
                            <Link
                                href="/login"
                                class="flex w-full items-center justify-center rounded-xl border border-[#E2E8F0] bg-white py-2 text-xs font-bold text-[#174EA6]"
                                @click="mobileMenuOpen = false"
                            >
                                Masuk
                            </Link>
                            <Link
                                href="/register"
                                class="flex w-full items-center justify-center rounded-xl bg-[#174EA6] py-2 text-xs font-bold text-white shadow-xs"
                                @click="mobileMenuOpen = false"
                            >
                                Daftar Akun
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Slot -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Public Footer -->
        <footer class="border-t border-[#E2E8F0] bg-white pt-12 pb-8 text-[#64748B]">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-[#E2E8F0]">
                    <!-- Brand info -->
                    <div class="md:col-span-2 space-y-4">
                        <TechSoePairLogo />
                        <p class="text-sm leading-relaxed text-[#64748B] max-w-md">
                            Platform berbasis kecerdasan buatan dan basis data referensi komponen untuk membantu pengguna memahami kondisi kerusakan smartphone, estimasi biaya servis, serta pertimbangan perbaikan yang transparan.
                        </p>
                        <div class="flex items-center gap-2 text-xs text-[#174EA6] font-medium bg-[#F1F5F9] px-3 py-2 rounded-lg w-fit">
                            <ShieldCheck class="h-4 w-4 text-[#2563EB]" aria-hidden="true" />
                            <span>Diagnosis Awal Terukur & Transparansi Data Harga</span>
                        </div>
                    </div>

                    <!-- Navigation column -->
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-[#174EA6] mb-3">Layanan</h4>
                        <ul class="space-y-2 text-sm">
                            <li><Link href="/diagnosis" class="hover:text-[#174EA6] transition-colors">Mulai Diagnosis</Link></li>
                            <li><Link href="/guides" class="hover:text-[#174EA6] transition-colors">Panduan Perawatan</Link></li>
                            <li><Link href="/about" class="hover:text-[#174EA6] transition-colors">Tentang TechSoePair</Link></li>
                            <li><Link href="/dashboard" class="hover:text-[#174EA6] transition-colors">Dashboard Pengguna</Link></li>
                        </ul>
                    </div>

                    <!-- Disclaimer & Info -->
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-[#174EA6] mb-3">Ketentuan</h4>
                        <p class="text-xs leading-relaxed text-[#64748B]">
                            Hasil analisis TechSoePair adalah indikasi awal dan estimasi berbasis acuan pasar, bukan pengganti pemeriksaan fisik oleh teknisi berpengalaman.
                        </p>
                        <p class="text-xs text-[#64748B] mt-2">
                            Versi MVP 1.0 (Rumah Web Fondasi)
                        </p>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#64748B]">
                    <p>&copy; 2026 TechSoePair. Hak Cipta Dilindungi Undang-Undang.</p>
                    <p>Dikembangkan untuk ekosistem reparasi smartphone yang lebih transparan dan efisien.</p>
                </div>
            </div>
        </footer>
    </div>
</template>
