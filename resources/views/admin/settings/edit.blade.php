<x-panel-layout heading="Pengaturan Sistem" title="Pengaturan Sistem">
    <div class="mb-5">
        <a href="{{ route('admin.dashboard') }}" class="link-forest text-sm font-semibold">← Kembali ke dashboard</a>
    </div>

    <div class="grid items-start gap-5 lg:grid-cols-[1.4fr_1fr]">
        <div class="glass sheen p-6">
            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Informasi & Kebijakan</h3>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
                Berlaku untuk seluruh sistem: ditampilkan di halaman publik dan dipakai kalkulasi pembatalan.
            </p>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="business_name" :value="'Nama usaha'" />
                    <x-text-input id="business_name" name="business_name" type="text" class="mt-1.5 block w-full"
                                  :value="old('business_name', $settings['business_name'])" required maxlength="120" />
                    <x-input-error class="mt-2" :messages="$errors->get('business_name')" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="business_email" :value="'Email usaha'" />
                        <x-text-input id="business_email" name="business_email" type="email" class="mt-1.5 block w-full"
                                      :value="old('business_email', $settings['business_email'])" required maxlength="190" />
                        <x-input-error class="mt-2" :messages="$errors->get('business_email')" />
                    </div>
                    <div>
                        <x-input-label for="business_phone" :value="'Telepon usaha'" />
                        <x-text-input id="business_phone" name="business_phone" type="text" class="mt-1.5 block w-full"
                                      :value="old('business_phone', $settings['business_phone'])" required maxlength="30" />
                        <x-input-error class="mt-2" :messages="$errors->get('business_phone')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="business_address" :value="'Alamat basecamp'" />
                    <x-text-input id="business_address" name="business_address" type="text" class="mt-1.5 block w-full"
                                  :value="old('business_address', $settings['business_address'])" required maxlength="255" />
                    <x-input-error class="mt-2" :messages="$errors->get('business_address')" />
                </div>

                <div>
                    <x-input-label for="operational_hours" :value="'Jam operasional'" />
                    <x-text-input id="operational_hours" name="operational_hours" type="text" class="mt-1.5 block w-full"
                                  :value="old('operational_hours', $settings['operational_hours'])" required maxlength="60" placeholder="mis. 08.00 - 20.00 WIB" />
                    <x-input-error class="mt-2" :messages="$errors->get('operational_hours')" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="cancellation_deadline_days" :value="'Batas pembatalan (hari sebelum sewa)'" />
                        <x-text-input id="cancellation_deadline_days" name="cancellation_deadline_days" type="number" min="0" max="30"
                                      class="mt-1.5 block w-full"
                                      :value="old('cancellation_deadline_days', $settings['cancellation_deadline_days'])" required />
                        <x-input-error class="mt-2" :messages="$errors->get('cancellation_deadline_days')" />
                        <p class="mt-2 text-xs text-mountain-500 dark:text-mist-400">Pengajuan pembatalan ditutup H-n sebelum tanggal mulai sewa.</p>
                    </div>
                    <div>
                        <x-input-label for="default_refund_percentage" :value="'Refund bawaan (%)'" />
                        <x-text-input id="default_refund_percentage" name="default_refund_percentage" type="number" min="0" max="100"
                                      class="mt-1.5 block w-full"
                                      :value="old('default_refund_percentage', $settings['default_refund_percentage'])" required />
                        <x-input-error class="mt-2" :messages="$errors->get('default_refund_percentage')" />
                        <p class="mt-2 text-xs text-mountain-500 dark:text-mist-400">Persentase total sewa yang direfund saat pembatalan disetujui.</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-1">
                    <x-btn type="submit" variant="primary">Simpan Pengaturan</x-btn>
                </div>
            </form>
        </div>

        <x-glass-card pad="p-5">
            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Dampak Kebijakan</h3>
            <ul class="mt-4 space-y-3 text-sm text-mountain-600 dark:text-mist-300">
                <li class="flex items-start gap-2.5">
                    <x-outdoor-icon name="jam" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                    <span>Batas pembatalan saat ini <strong class="text-mountain-800 dark:text-mist-100">H-{{ $settings['cancellation_deadline_days'] }}</strong> — pengajuan setelah itu ditolak otomatis oleh sistem.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <x-outdoor-icon name="dompet" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                    <span>Refund bawaan <strong class="text-mountain-800 dark:text-mist-100">{{ $settings['default_refund_percentage'] }}%</strong> dari total sewa, hanya untuk booking yang sudah lunas.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <x-outdoor-icon name="bukutamu" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                    <span>Informasi usaha tampil di halaman publik dan digunakan staff saat menghubungi peminjam.</span>
                </li>
            </ul>
        </x-glass-card>
    </div>
</x-panel-layout>
