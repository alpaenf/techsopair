<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import {
    Sliders,
    Save,
    CheckCircle2,
    AlertTriangle,
    RefreshCw,
    ShieldCheck,
    Info,
    HelpCircle,
} from 'lucide-vue-next';

const props = defineProps({
    rules: Array,
});

const form = useForm({
    rules: props.rules.map(r => ({
        id: r.id,
        rule_key: r.rule_key,
        rule_name: r.rule_name,
        rule_value: r.rule_value,
        value_type: r.value_type,
        description: r.description,
    })),
});

const submit = () => {
    form.post('/admin/repair-decisions', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Repair Decision Settings | Admin TechSoePair" />

    <AdminLayout title="Repair Decision Settings (Repair vs Replace Rules)" :breadcrumbs="[{ label: 'Repair Decision Settings' }]">
        <div class="space-y-6 max-w-5xl">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0F172A]">Aturan & Parameter Keputusan Repair vs Replace</h2>
                    <p class="text-xs text-[#64748B]">
                        Konfigurasikan ambang batas rasio biaya, batas usia gawai, dan kata kunci gejala kritis secara dinamis.
                    </p>
                </div>
                <button
                    type="button"
                    @click="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-xs font-bold text-white shadow-xs transition-colors disabled:opacity-50"
                >
                    <Save class="h-4 w-4 text-[#FACC15]" />
                    <span>Simpan Pengaturan Aturan</span>
                </button>
            </div>

            <!-- Decision Tier Explanation Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="p-4 rounded-2xl bg-blue-50/80 border border-blue-200 space-y-2">
                    <div class="flex items-center gap-2 text-[#174EA6] font-bold">
                        <CheckCircle2 class="h-4 w-4" />
                        <span>A. Recommended to Repair</span>
                    </div>
                    <p class="text-blue-900 leading-relaxed text-[11px]">
                        Rasio estimasi biaya perbaikan rendah (hemat) terhadap nilai pasar gawai. Memperpanjang usia pakai dan mencegah timbulan e-waste (SDG 12.5).
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 space-y-2">
                    <div class="flex items-center gap-2 text-amber-800 font-bold">
                        <AlertTriangle class="h-4 w-4" />
                        <span>B. Further Inspection Required</span>
                    </div>
                    <p class="text-amber-900 leading-relaxed text-[11px]">
                        Terdeteksi gejala korsleting, kemasukan air, baterai kembung, suku cadang langka, atau biaya mendekati titik impas. Diperlukan inspeksi fisik teknisi.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-rose-50/80 border border-rose-200 space-y-2">
                    <div class="flex items-center gap-2 text-rose-800 font-bold">
                        <RefreshCw class="h-4 w-4" />
                        <span>C. Consider Replacement</span>
                    </div>
                    <p class="text-rose-900 leading-relaxed text-[11px]">
                        Biaya servis melebihi batas kelayakan ekonomis (> 65% nilai pasar) atau perangkat berusia tua (> 6 tahun) yang sudah habis masa siklus dukungannya.
                    </p>
                </div>
            </div>

            <!-- Rule Parameters Form -->
            <div class="bg-white rounded-2xl p-6 border border-[#E2E8F0] shadow-2xs space-y-6">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-extrabold text-sm text-[#0F172A]">Parameter Keputusan Sistem Pakar</h3>
                    <p class="text-xs text-[#64748B]">Perubahan nilai di bawah ini langsung memengaruhi evaluasi diagnosis berikutnya secara real-time.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-5 text-xs">
                    <div v-for="(rule, idx) in form.rules" :key="rule.rule_key" class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <label class="font-bold text-sm text-[#0F172A]">{{ rule.rule_name }}</label>
                                <p class="text-xs text-[#64748B] mt-0.5">{{ rule.description }}</p>
                            </div>
                            <div class="w-full sm:w-64 shrink-0">
                                <div v-if="rule.value_type === 'float' || rule.value_type === 'integer'" class="relative">
                                    <input
                                        type="number"
                                        v-model="rule.rule_value"
                                        step="any"
                                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-right pr-10 focus:ring-2 focus:ring-[#2563EB]"
                                    />
                                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 font-bold text-slate-400">
                                        {{ rule.rule_key.includes('ratio') ? '%' : 'Thn' }}
                                    </span>
                                </div>
                                <div v-else>
                                    <textarea
                                        v-model="rule.rule_value"
                                        rows="2"
                                        class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#2563EB]"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-6 py-2.5 rounded-xl bg-[#174EA6] hover:bg-[#153e85] text-white font-bold text-xs disabled:opacity-50 shadow-xs"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Semua Parameter' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
