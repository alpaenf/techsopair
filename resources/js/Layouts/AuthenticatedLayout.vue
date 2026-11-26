<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import TechSoePairLogo from '@/Components/TechSoePairLogo.vue';
import {
    LayoutDashboard,
    PlusCircle,
    History,
    BookOpen,
    User,
    LogOut,
    ChevronDown,
    CheckCircle2,
    AlertCircle,
    Cpu,
    ArrowUpRight,
    Sparkles,
    Shield,
} from 'lucide-vue-next';

const page = usePage();
const userDropdownOpen = ref(false);
</script>

<template>
    <div class="min-h-screen flex bg-[#F1F5F9] text-[#334155] font-sans antialiased selection:bg-[#2563EB] selection:text-white">
        <!-- ========================================================= -->
        <!-- 1. DESKTOP PERMANENT SIDEBAR (Visible on md and up)        -->
        <!-- ========================================================= -->
        <aside
            class="hidden md:flex flex-col fixed inset-y-0 left-0 w-64 lg:w-72 bg-white border-r border-[#E2E8F0] z-30 shadow-xs"
            aria-label="Navigasi Utama Desktop"
        >
            <!-- Sidebar Top: Brand Logo -->
            <div class="h-20 flex items-center px-6 border-b border-[#E2E8F0] shrink-0">
                <Link href="/dashboard" class="focus:outline-none focus:ring-2 focus:ring-[#2563EB] rounded-lg">
                    <TechSoePairLogo />
                </Link>
            </div>

            <!-- Sidebar Quick Action CTA -->
            <div class="p-4 border-b border-[#F1F5F9] shrink-0">
                <Link
                    href="/diagnosis"
                    class="group relative flex items-center justify-between overflow-hidden rounded-2xl bg-gradient-to-r from-[#174EA6] via-[#1D4ED8] to-[#2563EB] p-3.5 text-white shadow-md shadow-blue-900/10 hover:shadow-lg hover:shadow-blue-900/20 transition-all focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-[#FACC15] backdrop-blur-xs group-hover:scale-105 transition-transform">
                            <PlusCircle class="h-5 w-5" aria-hidden="true" />
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-extrabold tracking-tight">Diagnosis Baru</p>
                            <p class="text-[11px] text-blue-100 font-medium">Uji Kerusakan AI</p>
                        </div>
                    </div>
                    <ArrowUpRight class="h-4 w-4 text-blue-200 group-hover:text-[#FACC15] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-transform" />
                </Link>
            </div>

            <!-- Sidebar Navigation Links -->
            <div class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-6">
                <!-- Main Nav Group -->
                <div class="space-y-1.5">
                    <p class="px-3 text-[11px] font-bold tracking-wider uppercase text-[#94A3B8]">
                        Menu Workspace
                    </p>

                    <!-- Dashboard -->
                    <Link
                        href="/dashboard"
                        :class="[
                            page.url === '/dashboard'
                                ? 'bg-blue-50/80 text-[#174EA6] font-bold shadow-xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-[#F8FAFC]',
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        <LayoutDashboard
                            :class="[page.url === '/dashboard' ? 'text-[#174EA6]' : 'text-[#64748B]', 'h-4 w-4 shrink-0']"
                            aria-hidden="true"
                        />
                        <span>Dashboard</span>
                        <span v-if="page.url === '/dashboard'" class="ml-auto h-2 w-2 rounded-full bg-[#174EA6]"></span>
                    </Link>

                    <!-- Riwayat Diagnosis -->
                    <Link
                        href="/diagnosis/history"
                        :class="[
                            page.url.startsWith('/diagnosis/history')
                                ? 'bg-blue-50/80 text-[#174EA6] font-bold shadow-xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-[#F8FAFC]',
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        <History
                            :class="[page.url.startsWith('/diagnosis/history') ? 'text-[#174EA6]' : 'text-[#64748B]', 'h-4 w-4 shrink-0']"
                            aria-hidden="true"
                        />
                        <span>Riwayat Diagnosis</span>
                        <span v-if="page.url.startsWith('/diagnosis/history')" class="ml-auto h-2 w-2 rounded-full bg-[#174EA6]"></span>
                    </Link>

                    <!-- Panduan Perawatan -->
                    <Link
                        href="/guides"
                        :class="[
                            page.url.startsWith('/guides')
                                ? 'bg-blue-50/80 text-[#174EA6] font-bold shadow-xs'
                                : 'text-[#64748B] hover:text-[#174EA6] hover:bg-[#F8FAFC]',
                            'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all focus:outline-none focus:ring-2 focus:ring-[#2563EB]'
                        ]"
                    >
                        <BookOpen
                            :class="[page.url.startsWith('/guides') ? 'text-[#174EA6]' : 'text-[#64748B]', 'h-4 w-4 shrink-0']"
                            aria-hidden="true"
                        />
                        <span>Panduan Perawatan</span>
                        <span v-if="page.url.startsWith('/guides')" class="ml-auto h-2 w-2 rounded-full bg-[#174EA6]"></span>
                    </Link>

                    <!-- Admin Dashboard Quick Switch (Admin Only) -->
                    <div v-if="page.props.auth && page.props.auth.user && page.props.auth.user.role === 'admin'" class="pt-2">
                        <Link
                            href="/admin/dashboard"
                            class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold text-white bg-[#174EA6] hover:bg-[#153e85] shadow-xs transition-all focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        >
                            <span class="flex items-center gap-2.5">
                                <Shield class="h-4 w-4 text-[#FACC15]" />
                                <span>Admin Dashboard</span>
                            </span>
                            <ArrowUpRight class="h-3.5 w-3.5 text-blue-200" />
                        </Link>
                    </div>
                </div>

                <!-- AI System Status Card -->
                <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-3.5">
                    <div class="flex items-center gap-2 mb-1.5">
                        <div class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                        </div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wide text-[#174EA6]">AI Vision Engine</span>
                    </div>
                    <p class="text-[11px] text-[#64748B] leading-relaxed">
                        YOLOv8 Computer Vision siap mendeteksi retak layar, goresan, dan dead pixel.
                    </p>
                </div>
            </div>

            <!-- Sidebar User Profile Footer -->
            <div class="p-3.5 border-t border-[#E2E8F0] bg-white shrink-0">
                <div class="flex items-center justify-between rounded-2xl p-2 hover:bg-[#F8FAFC] transition-colors">
                    <Link href="/profile" class="flex items-center gap-3 min-w-0 flex-1 focus:outline-none">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#174EA6] to-[#2563EB] text-xs font-bold text-white shadow-xs ring-2 ring-[#FACC15]">
                            {{ ($page.props.auth.user.name || 'U').charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0 flex-1 text-left">
                            <p class="text-xs font-bold text-[#174EA6] truncate">
                                {{ $page.props.auth.user.name }}
                            </p>
                            <p class="text-[11px] text-[#64748B] truncate">
                                {{ $page.props.auth.user.email }}
                            </p>
                        </div>
                    </Link>

                    <div class="flex items-center gap-1 shrink-0 ml-1">
                        <Link
                            href="/profile"
                            title="Pengaturan Profil"
                            class="p-1.5 rounded-lg text-[#64748B] hover:text-[#174EA6] hover:bg-blue-50 transition-colors focus:outline-none focus:ring-2 focus:ring-[#2563EB]"
                        >
                            <User class="h-4 w-4" aria-hidden="true" />
                        </Link>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            title="Keluar Akun"
                            class="p-1.5 rounded-lg text-[#64748B] hover:text-red-600 hover:bg-red-50 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 cursor-pointer"
                        >
                            <LogOut class="h-4 w-4" aria-hidden="true" />
                        </Link>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ========================================================= -->
        <!-- 2. MAIN WORKSPACE CONTENT WRAPPER                          -->
        <!-- (Left padding on desktop to clear the fixed sidebar)       -->
        <!-- ========================================================= -->
        <div class="flex-1 flex flex-col min-w-0 md:pl-64 lg:pl-72">
            <!-- Desktop Topbar (Minimal Header for Breadcrumb/Context) -->
            <header class="hidden md:flex h-16 items-center border-b border-[#E2E8F0] bg-white/80 backdrop-blur-md px-6 lg:px-8 sticky top-0 z-20">
                <div class="flex items-center gap-2 text-xs text-[#64748B]">
                    <span class="font-medium">Workspace</span>
                    <span>/</span>
                    <span class="font-bold text-[#174EA6] capitalize">
                        {{ page.url.split('/')[1] || 'Dashboard' }}
                    </span>
                </div>
            </header>

            <!-- Mobile Top Header Bar (md:hidden) -->
            <header class="sticky top-0 z-40 w-full border-b border-[#E2E8F0] bg-white px-4 h-16 flex items-center justify-between md:hidden shadow-xs">
                <Link href="/dashboard" class="focus:outline-none focus:ring-2 focus:ring-[#2563EB] rounded-lg">
                    <TechSoePairLogo />
                </Link>

                <div class="flex items-center gap-2">
                    <Link
                        href="/diagnosis"
                        class="inline-flex items-center gap-1 rounded-xl bg-gradient-to-r from-[#174EA6] to-[#2563EB] px-3 py-1.5 text-xs font-bold text-white shadow-xs"
                    >
                        <PlusCircle class="h-3.5 w-3.5 text-[#FACC15]" />
                        <span>Mulai</span>
                    </Link>

                    <div class="relative">
                        <button
                            type="button"
                            @click="userDropdownOpen = !userDropdownOpen"
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#174EA6] to-[#2563EB] text-xs font-bold text-white shadow-xs ring-1 ring-[#FACC15]"
                        >
                            {{ ($page.props.auth.user.name || 'U').charAt(0).toUpperCase() }}
                        </button>

                        <div
                            v-if="userDropdownOpen"
                            class="absolute right-0 mt-2 w-48 rounded-2xl border border-[#E2E8F0] bg-white p-1.5 shadow-xl z-50"
                            @click="userDropdownOpen = false"
                        >
                            <div class="px-3 py-2 border-b border-[#E2E8F0] mb-1">
                                <p class="text-xs font-bold text-[#174EA6] truncate">{{ $page.props.auth.user.name }}</p>
                                <p class="text-[11px] text-[#64748B] truncate">{{ $page.props.auth.user.email }}</p>
                            </div>
                            <Link
                                href="/profile"
                                class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-[#334155] hover:bg-[#F1F5F9] hover:text-[#174EA6]"
                            >
                                <User class="h-3.5 w-3.5 text-[#64748B]" />
                                Pengaturan Profil
                            </Link>
                            <Link
                                href="/logout"
                                method="post"
                                as="button"
                                class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50 text-left"
                            >
                                <LogOut class="h-3.5 w-3.5 text-red-500" />
                                Keluar Akun
                            </Link>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Alert Notification -->
            <div v-if="page.props.flash && page.props.flash.success" class="bg-amber-50 border-b border-amber-200 px-4 py-3 text-sm text-amber-900">
                <div class="mx-auto max-w-7xl flex items-center gap-2">
                    <CheckCircle2 class="h-4 w-4 text-amber-600 shrink-0" aria-hidden="true" />
                    <span>{{ page.props.flash.success }}</span>
                </div>
            </div>
            <div v-if="page.props.flash && page.props.flash.error" class="bg-red-50 border-b border-red-200 px-4 py-3 text-sm text-red-800">
                <div class="mx-auto max-w-7xl flex items-center gap-2">
                    <AlertCircle class="h-4 w-4 text-red-600 shrink-0" aria-hidden="true" />
                    <span>{{ page.props.flash.error }}</span>
                </div>
            </div>

            <!-- Optional Header Slot -->
            <div v-if="$slots.header" class="border-b border-[#E2E8F0] bg-white py-6">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </div>

            <!-- Main Workspace Body (pb-24 on mobile so bottom bar does not block content) -->
            <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 pb-24 md:pb-8">
                <div class="mx-auto max-w-6xl">
                    <slot />
                </div>
            </main>

            <!-- Workspace Footer (Desktop) -->
            <footer class="hidden md:block border-t border-[#E2E8F0] bg-white py-4 text-center text-xs text-[#64748B]">
                <p>&copy; 2026 TechSoePair. Platform Diagnosis Smartphone Awal Berbasis AI.</p>
            </footer>
        </div>

        <!-- ========================================================= -->
        <!-- 3. INSTAGRAM-STYLE MOBILE BOTTOM NAVIGATION BAR            -->
        <!-- (Visible on mobile only, md:hidden)                        -->
        <!-- ========================================================= -->
        <nav
            class="fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-t border-[#E2E8F0] px-2 py-1 md:hidden shadow-[0_-4px_16px_rgba(0,0,0,0.06)]"
            aria-label="Navigasi Bawah Mobile"
        >
            <div class="grid grid-cols-5 items-center justify-around text-center">
                <!-- 1. Beranda / Dashboard -->
                <Link
                    href="/dashboard"
                    :class="[
                        page.url === '/dashboard' ? 'text-[#174EA6] font-bold' : 'text-[#64748B] hover:text-[#174EA6]',
                        'flex flex-col items-center justify-center py-1 text-[10px] transition-colors focus:outline-none'
                    ]"
                >
                    <div class="relative">
                        <LayoutDashboard class="h-5 w-5" />
                        <span v-if="page.url === '/dashboard'" class="absolute -top-1 -right-1 h-1.5 w-1.5 rounded-full bg-[#FACC15]"></span>
                    </div>
                    <span class="mt-0.5">Beranda</span>
                </Link>

                <!-- 2. Riwayat -->
                <Link
                    href="/diagnosis/history"
                    :class="[
                        page.url.startsWith('/diagnosis/history') ? 'text-[#174EA6] font-bold' : 'text-[#64748B] hover:text-[#174EA6]',
                        'flex flex-col items-center justify-center py-1 text-[10px] transition-colors focus:outline-none'
                    ]"
                >
                    <div class="relative">
                        <History class="h-5 w-5" />
                        <span v-if="page.url.startsWith('/diagnosis/history')" class="absolute -top-1 -right-1 h-1.5 w-1.5 rounded-full bg-[#FACC15]"></span>
                    </div>
                    <span class="mt-0.5">Riwayat</span>
                </Link>

                <!-- 3. Center Action Button: Diagnosis Baru (IG style floating icon) -->
                <Link
                    href="/diagnosis"
                    class="flex flex-col items-center justify-center -mt-5 focus:outline-none group"
                    aria-label="Diagnosis Baru"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-tr from-[#174EA6] to-[#2563EB] text-white shadow-lg shadow-blue-600/30 border-2 border-white ring-2 ring-[#FACC15] group-active:scale-95 transition-transform">
                        <PlusCircle class="h-6 w-6 text-[#FACC15]" />
                    </div>
                    <span class="mt-0.5 text-[10px] font-bold text-[#174EA6]">Diagnosis</span>
                </Link>

                <!-- 4. Panduan -->
                <Link
                    href="/guides"
                    :class="[
                        page.url.startsWith('/guides') ? 'text-[#174EA6] font-bold' : 'text-[#64748B] hover:text-[#174EA6]',
                        'flex flex-col items-center justify-center py-1 text-[10px] transition-colors focus:outline-none'
                    ]"
                >
                    <div class="relative">
                        <BookOpen class="h-5 w-5" />
                        <span v-if="page.url.startsWith('/guides')" class="absolute -top-1 -right-1 h-1.5 w-1.5 rounded-full bg-[#FACC15]"></span>
                    </div>
                    <span class="mt-0.5">Panduan</span>
                </Link>

                <!-- 5. Profil -->
                <Link
                    href="/profile"
                    :class="[
                        page.url === '/profile' ? 'text-[#174EA6] font-bold' : 'text-[#64748B] hover:text-[#174EA6]',
                        'flex flex-col items-center justify-center py-1 text-[10px] transition-colors focus:outline-none'
                    ]"
                >
                    <div class="relative">
                        <User class="h-5 w-5" />
                        <span v-if="page.url === '/profile'" class="absolute -top-1 -right-1 h-1.5 w-1.5 rounded-full bg-[#FACC15]"></span>
                    </div>
                    <span class="mt-0.5">Profil</span>
                </Link>
            </div>
        </nav>
    </div>
</template>
