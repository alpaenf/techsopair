<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout
        title="Masuk ke Akun Anda"
        subtitle="Kelola dan pantau seluruh hasil riwayat diagnosis smartphone Anda"
    >
        <Head title="Masuk - TechSoePair" />

        <div v-if="status" class="mb-4 text-xs font-medium text-emerald-700 bg-emerald-50 p-3 rounded-xl border border-emerald-200">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="email" value="Alamat Email" class="text-xs font-semibold uppercase tracking-wider text-[#334155]" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full rounded-xl border-[#E2E8F0] shadow-sm focus:border-[#2563EB] focus:ring-[#2563EB]"
                    v-model="form.email"
                    placeholder="nama@email.com"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-1.5" :message="form.errors.email" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <InputLabel for="password" value="Kata Sandi" class="text-xs font-semibold uppercase tracking-wider text-[#334155]" />
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-xs text-[#2563EB] hover:text-[#1D4ED8] hover:underline"
                    >
                        Lupa kata sandi?
                    </Link>
                </div>

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full rounded-xl border-[#E2E8F0] shadow-sm focus:border-[#2563EB] focus:ring-[#2563EB]"
                    v-model="form.password"
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-1.5" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center cursor-pointer">
                    <Checkbox name="remember" v-model:checked="form.remember" class="rounded text-[#2563EB] focus:ring-[#2563EB]" />
                    <span class="ms-2 text-xs font-medium text-[#64748B]">Ingat sesi saya</span>
                </label>
            </div>

            <div class="pt-2">
                <PrimaryButton
                    class="w-full text-center"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    {{ form.processing ? 'Memproses...' : 'Masuk ke Platform' }}
                </PrimaryButton>
            </div>

            <div class="pt-2 border-t border-[#E2E8F0] text-center text-xs text-[#64748B]">
                Belum memiliki akun TechSoePair?
                <Link
                    :href="route('register')"
                    class="ms-1 font-semibold text-[#2563EB] hover:text-[#1D4ED8] hover:underline"
                >
                    Daftar Akun Baru
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
