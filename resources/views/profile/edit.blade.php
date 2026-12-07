<x-app-layout :title="'Profil'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-glacier-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-glacier-300">
            <x-outdoor-icon name="pengguna" class="h-3.5 w-3.5" /> Akun saya
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Profil</h2>
        <p class="mt-1.5 text-sm text-mountain-600 dark:text-mist-300">Perbarui data diri, kata sandi, atau hapus akunmu.</p>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="glass sheen max-w-2xl p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="glass sheen max-w-2xl p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="glass sheen max-w-2xl p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
