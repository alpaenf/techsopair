<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout
        title="Daftar Akun Baru"
        subtitle="Mulai diagnosis smartphone Anda dan simpan riwayat estimasi perbaikan"
    >
        <Head title="Daftar Akun - TechSoePair" />

        <form @submit.prevent="submit" class="space-y-4">
            <!-- 2-column wide layout for Name and Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <InputLabel for="name" value="Nama Lengkap" class="text-xs font-semibold uppercase tracking-wider text-[#334155]" />

                    <TextInput
                        id="name"
                        type="text"
                        class="mt-1 block w-full rounded-xl border-[#E2E8F0] shadow-sm focus:border-[#2563EB] focus:ring-[#2563EB]"
                        v-model="form.name"
                        placeholder="Budi Santoso"
                        required
                        autofocus
                        autocomplete="name"
                    />

                    <InputError class="mt-1.5" :message="form.errors.name" />
                </div>

                <div>
                    <InputLabel for="email" value="Alamat Email" class="text-xs font-semibold uppercase tracking-wider text-[#334155]" />

                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full rounded-xl border-[#E2E8F0] shadow-sm focus:border-[#2563EB] focus:ring-[#2563EB]"
                        v-model="form.email"
                        placeholder="nama@email.com"
                        required
                        autocomplete="username"
                    />

                    <InputError class="mt-1.5" :message="form.errors.email" />
                </div>
            </div>

            <!-- 2-column wide layout for Password and Confirmation -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <InputLabel for="password" value="Kata Sandi" class="text-xs font-semibold uppercase tracking-wider text-[#334155]" />

                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full rounded-xl border-[#E2E8F0] shadow-sm focus:border-[#2563EB] focus:ring-[#2563EB]"
                        v-model="form.password"
                        placeholder="Minimal 8 karakter"
                        required
                        autocomplete="new-password"
                    />

                    <InputError class="mt-1.5" :message="form.errors.password" />
                </div>

                <div>
                    <InputLabel
                        for="password_confirmation"
                        value="Konfirmasi Sandi"
                        class="text-xs font-semibold uppercase tracking-wider text-[#334155]"
                    />

                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full rounded-xl border-[#E2E8F0] shadow-sm focus:border-[#2563EB] focus:ring-[#2563EB]"
                        v-model="form.password_confirmation"
                        placeholder="Ulangi kata sandi"
                        required
                        autocomplete="new-password"
                    />

                    <InputError
                        class="mt-1.5"
                        :message="form.errors.password_confirmation"
                    />
                </div>
            </div>

            <div class="pt-2">
                <PrimaryButton
                    class="w-full text-center"
                    :class="{ 'opacity-50': form.processing }"
                    :disabled="form.processing"
                >
                    {{ form.processing ? 'Mendaftarkan Akun...' : 'Daftar Sekarang' }}
                </PrimaryButton>
            </div>

            <div class="pt-2 border-t border-[#E2E8F0] text-center text-xs text-[#64748B]">
                Sudah memiliki akun terdaftar?
                <Link
                    :href="route('login')"
                    class="ms-1 font-semibold text-[#2563EB] hover:text-[#1D4ED8] hover:underline"
                >
                    Masuk di Sini
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
