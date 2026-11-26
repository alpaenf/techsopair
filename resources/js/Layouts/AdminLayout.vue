<script setup>
import { ref } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import TechSoePairLogo from '@/Components/TechSoePairLogo.vue';
import {
    LayoutDashboard,
    Smartphone,
    AlertTriangle,
    Wrench,
    BookOpen,
    Activity,
    Calculator,
    Sliders,
    Leaf,
    Users,
    Settings,
    FileText,
    LogOut,
    Menu,
    X,
    ExternalLink,
    Shield,
    CheckCircle2,
    AlertCircle,
    Info,
    ChevronRight,
} from 'lucide-vue-next';

defineProps({
    title: {
        type: String,
        default: 'Admin Workspace',
    },
    breadcrumbs: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const mobileMenuOpen = ref(false);

const navGroups = [
    {
        name: 'OVERVIEW',
        items: [
            {
                name: 'Dashboard',
                href: '/admin/dashboard',
                icon: LayoutDashboard,
                active: () => page.url === '/admin' || page.url === '/admin/dashboard',
            },
        ],
    },
    {
        name: 'MASTER DATA',
        items: [
            {
                name: 'Device Catalog',
                href: '/admin/devices',
                icon: Smartphone,
                active: () => page.url.startsWith('/admin/devices'),
            },
            {
                name: 'Damage & Symptoms',
                href: '/admin/damages',
                icon: AlertTriangle,
                active: () => page.url.startsWith('/admin/damages'),
            },
            {
                name: 'Spare Parts',
                href: '/admin/spare-parts',
                icon: Wrench,
                active: () => page.url.startsWith('/admin/spare-parts'),
            },
            {
                name: 'Repair Guides',
                href: '/admin/guides',
                icon: BookOpen,
                active: () => page.url.startsWith('/admin/guides'),
            },
        ],
    },
    {
        name: 'OPERATIONS',
        items: [
            {
                name: 'Diagnosis Monitoring',
                href: '/admin/diagnoses',
                icon: Activity,
                active: () => page.url.startsWith('/admin/diagnoses'),
            },
            {
                name: 'Repair Cost Management',
                href: '/admin/repair-costs',
                icon: Calculator,
                active: () => page.url.startsWith('/admin/repair-costs'),
            },
            {
                name: 'Repair Decision Settings',
                href: '/admin/repair-decisions',
                icon: Sliders,
                active: () => page.url.startsWith('/admin/repair-decisions'),
            },
        ],
    },
    {
        name: 'SUSTAINABILITY',
        items: [
            {
                name: 'SDGs Impact Monitoring',
                href: '/admin/impact',
                icon: Leaf,
                active: () => page.url.startsWith('/admin/impact'),
            },
        ],
    },
    {
        name: 'SYSTEM',
        items: [
            {
                name: 'User Management',
                href: '/admin/users',
                icon: Users,
                active: () => page.url.startsWith('/admin/users'),
            },
            {
                name: 'System Settings',
                href: '/admin/settings',
                icon: Settings,
                active: () => page.url.startsWith('/admin/settings'),
            },
            {
                name: 'Activity Logs',
                href: '/admin/activity-logs',
                icon: FileText,
                active: () => page.url.startsWith('/admin/activity-logs'),
            },
        ],
    },
];

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen flex bg-[#F8FAFC] text-[#334155] font-sans antialiased selection:bg-[#2563EB] selection:text-white">
        <!-- ========================================================= -->
        <!-- 1. DESKTOP SIDEBAR                                       -->
        <!-- ========================================================= -->
        <aside
            class="hidden lg:flex flex-col fixed inset-y-0 left-0 w-64 xl:w-72 bg-white border-r border-[#E2E8F0] z-30 shadow-xs"
            aria-label="Admin Navigation"
        >
            <!-- Brand Logo & Admin Badge -->
            <div class="h-16 flex items-center justify-between px-6 border-b border-[#E2E8F0] shrink-0">
                <Link href="/admin/dashboard" class="focus:outline-none focus:ring-2 focus:ring-[#2563EB] rounded-lg">
                    <TechSoePairLogo />
                </Link>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-100 text-[#174EA6] border border-blue-200">
                    <Shield class="h-3 w-3 text-[#174EA6]" />
                    Admin
                </span>
            </div>

            <!-- Return to User Portal Shortcut -->
            <div class="p-3 border-b border-[#F1F5F9] shrink-0">
                <Link
                    href="/dashboard"
                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-[#174EA6] bg-blue-50/70 hover:bg-blue-100/70 border border-blue-100 transition-colors"
                >
                    <span class="flex items-center gap-2">
                        <ExternalLink class="h-3.5 w-3.5 text-[#174EA6]" />
                        <span>Buka Aplikasi User</span>
                    </span>
                    <span class="text-[10px] font-bold text-blue-600 bg-white px-2 py-0.5 rounded-full shadow-2xs">Portal</span>
                </Link>
            </div>

            <!-- Nav Groups -->
            <div class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-5">
                <div v-for="group in navGroups" :key="group.name" class="space-y-1">
                    <p class="px-3 text-[10px] font-extrabold tracking-wider uppercase text-[#94A3B8]">
                        {{ group.name }}
                    </p>
                    <div class="space-y-0.5">
                        <Link
                            v-for="item in group.items"
                            :key="item.name"
                            :href="item.href"
                            :class="[
                                item.active()
                                    ? 'bg-[#174EA6] text-white font-bold shadow-sm shadow-blue-900/10'
                                    : 'text-[#64748B] hover:text-[#174EA6] hover:bg-[#F1F5F9] font-medium',
                                'flex items-center gap-3 px-3 py-2 rounded-xl text-xs transition-colors'
                            ]"
                        >
                            <component
                                :is="item.icon"
                                :class="[item.active() ? 'text-[#FACC15]' : 'text-[#64748B]', 'h-4 w-4 shrink-0']"
                                aria-hidden="true"
                            />
                            <span class="truncate">{{ item.name }}</span>
                            <span
                                v-if="item.active()"
                                class="ml-auto h-1.5 w-1.5 rounded-full bg-[#FACC15]"
                            ></span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Admin Profile & Logout -->
            <div class="p-4 border-t border-[#E2E8F0] shrink-0 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-[#174EA6] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                            {{ page.props.auth.user ? page.props.auth.user.name.charAt(0).toUpperCase() : 'A' }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-bold text-[#1E293B] truncate">
                                {{ page.props.auth.user ? page.props.auth.user.name : 'Administrator' }}
                            </p>
                            <p class="text-[11px] text-[#64748B] truncate">
                                {{ page.props.auth.user ? page.props.auth.user.email : '' }}
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="logout"
                        class="p-1.5 rounded-lg text-[#64748B] hover:text-rose-600 hover:bg-rose-50 transition-colors"
                        title="Keluar"
                        aria-label="Keluar"
                    >
                        <LogOut class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </aside>

        <!-- ========================================================= -->
        <!-- 2. MOBILE DRAWER SIDEBAR                                 -->
        <!-- ========================================================= -->
        <div
            v-if="mobileMenuOpen"
            class="fixed inset-0 z-50 lg:hidden flex"
            role="dialog"
            aria-modal="true"
        >
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="mobileMenuOpen = false"></div>
            <div class="relative w-72 max-w-[85vw] bg-white flex flex-col h-full shadow-2xl z-10">
                <div class="h-16 flex items-center justify-between px-5 border-b border-[#E2E8F0]">
                    <TechSoePairLogo />
                    <button
                        type="button"
                        @click="mobileMenuOpen = false"
                        class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100"
                        aria-label="Tutup menu"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div class="p-3 border-b border-[#F1F5F9]">
                    <Link
                        href="/dashboard"
                        class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-[#174EA6] bg-blue-50/70 border border-blue-100"
                        @click="mobileMenuOpen = false"
                    >
                        <span class="flex items-center gap-2">
                            <ExternalLink class="h-3.5 w-3.5 text-[#174EA6]" />
                            <span>Buka Aplikasi User</span>
                        </span>
                    </Link>
                </div>

                <div class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-5">
                    <div v-for="group in navGroups" :key="group.name" class="space-y-1">
                        <p class="px-3 text-[10px] font-extrabold tracking-wider uppercase text-[#94A3B8]">
                            {{ group.name }}
                        </p>
                        <div class="space-y-0.5">
                            <Link
                                v-for="item in group.items"
                                :key="item.name"
                                :href="item.href"
                                :class="[
                                    item.active()
                                        ? 'bg-[#174EA6] text-white font-bold'
                                        : 'text-[#64748B] hover:text-[#174EA6] hover:bg-[#F1F5F9] font-medium',
                                    'flex items-center gap-3 px-3 py-2 rounded-xl text-xs transition-colors'
                                ]"
                                @click="mobileMenuOpen = false"
                            >
                                <component
                                    :is="item.icon"
                                    :class="[item.active() ? 'text-[#FACC15]' : 'text-[#64748B]', 'h-4 w-4 shrink-0']"
                                />
                                <span>{{ item.name }}</span>
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="p-4 border-t border-[#E2E8F0] bg-white">
                    <button
                        type="button"
                        @click="logout"
                        class="w-full flex items-center justify-center gap-2 py-2 text-xs font-bold text-rose-600 bg-rose-50 rounded-xl hover:bg-rose-100 transition-colors"
                    >
                        <LogOut class="h-4 w-4" />
                        <span>Keluar Akun Admin</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- 3. MAIN CONTENT CONTAINER                                -->
        <!-- ========================================================= -->
        <div class="flex-1 lg:pl-64 xl:pl-72 flex flex-col min-h-screen">
            <!-- Admin Topbar Header -->
            <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur-md border-b border-[#E2E8F0] px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <!-- Left: Hamburger (mobile) + Page Title & Breadcrumbs -->
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="mobileMenuOpen = true"
                        class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
                        aria-label="Buka menu navigasi"
                    >
                        <Menu class="h-5 w-5" />
                    </button>
                    <div>
                        <div v-if="breadcrumbs && breadcrumbs.length" class="flex items-center gap-1.5 text-xs text-[#64748B] mb-0.5">
                            <Link href="/admin/dashboard" class="hover:text-[#174EA6]">Admin</Link>
                            <template v-for="(crumb, idx) in breadcrumbs" :key="idx">
                                <ChevronRight class="h-3 w-3 text-slate-400" />
                                <Link v-if="crumb.href" :href="crumb.href" class="hover:text-[#174EA6]">{{ crumb.label }}</Link>
                                <span v-else class="text-slate-700 font-semibold">{{ crumb.label }}</span>
                            </template>
                        </div>
                        <h1 class="text-sm sm:text-base font-extrabold text-[#0F172A] tracking-tight">
                            {{ title }}
                        </h1>
                    </div>
                </div>

                <!-- Right: Quick Status & Actions -->
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-semibold border border-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Sistem Aktif</span>
                    </div>

                    <Link
                        href="/dashboard"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-blue-200 bg-blue-50/80 hover:bg-blue-100 text-xs font-bold text-[#174EA6] transition-colors"
                        title="Buka portal user"
                    >
                        <ExternalLink class="h-3.5 w-3.5" />
                        <span class="hidden md:inline">Portal User</span>
                    </Link>
                </div>
            </header>

            <!-- Flash Alerts -->
            <div v-if="page.props.flash && (page.props.flash.success || page.props.flash.error || page.props.flash.info)" class="px-4 sm:px-6 lg:px-8 pt-4">
                <div
                    v-if="page.props.flash.success"
                    class="flex items-center gap-2 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium"
                >
                    <CheckCircle2 class="h-4 w-4 text-emerald-600 shrink-0" />
                    <span>{{ page.props.flash.success }}</span>
                </div>
                <div
                    v-if="page.props.flash.error"
                    class="flex items-center gap-2 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium"
                >
                    <AlertCircle class="h-4 w-4 text-rose-600 shrink-0" />
                    <span>{{ page.props.flash.error }}</span>
                </div>
                <div
                    v-if="page.props.flash.info"
                    class="flex items-center gap-2 p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-[#174EA6] text-xs font-medium"
                >
                    <Info class="h-4 w-4 text-[#174EA6] shrink-0" />
                    <span>{{ page.props.flash.info }}</span>
                </div>
            </div>

            <!-- Page Content Slot -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
