<x-panel-layout :heading="isset($package) ? 'Ubah Paket' : 'Tambah Paket'" :title="isset($package) ? 'Ubah Paket' : 'Tambah Paket'">
    <div class="mb-5">
        <a href="{{ route('admin.package.index') }}" class="link-forest text-sm font-semibold">â† Kembali ke daftar paket</a>
    </div>

    <div class="max-w-3xl">
        <div class="glass sheen p-6">
            <form method="POST" action="{{ isset($package) ? route('admin.package.update', $package) : route('admin.package.store') }}">
                @csrf
                @isset($package)
                    @method('PUT')
                @endisset

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="'Nama paket'" />
                        <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full"
                                      :value="old('name', $package->name ?? '')" placeholder="mis. Paket Pendakian 4P" required maxlength="120" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="daily_rate" :value="'Tarif / hari (paket)'" />
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-bold text-mountain-500 dark:text-mist-400">Rp</span>
                            <x-text-input id="daily_rate" name="daily_rate" type="number" min="0" class="block w-full !pl-10"
                                          :value="old('daily_rate', $package->daily_rate ?? 0)" required />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('daily_rate')" />
                    </div>
                </div>

                <div class="mt-5">
                    <x-input-label for="description" :value="'Deskripsi'" />
                    <textarea id="description" name="description" rows="2" maxlength="2000"
                              class="input-glass mt-1.5 block w-full"
                              placeholder="mis. Lengkap untuk 4 pemula: tenda, matras, kompor.">{{ old('description', $package->description ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="mt-6">
                    <div class="flex items-center justify-between gap-3">
                        <x-input-label :value="'Isi paket (alat + jumlah)'" />
                        <span class="text-xs font-semibold text-mountain-500 dark:text-mist-400">Centang alat yang termasuk</span>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('items')" />

                    @php
                        $oldItems = old('items');
                        $checkedIds = array_map('intval', (array) ($oldItems ?? array_keys($selected)));
                        $oldQty = old('qty', []);
                    @endphp

                    <div class="mt-3 space-y-2">
                        @forelse ($equipment as $item)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-white/50 bg-white/45 px-4 py-3 transition hover:bg-white/70 dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10">
                                <input type="checkbox" name="items[]" value="{{ $item->id }}"
                                       class="h-4 w-4 rounded accent-pine-600"
                                       @checked(in_array($item->id, $checkedIds)) />
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-mountain-900 dark:text-white">{{ $item->name }}</span>
                                    <span class="block text-xs text-mountain-500 dark:text-mist-400">
                                        {{ $item->category?->name ?? '-' }} Â· Rp{{ number_format($item->daily_rate) }}/hari
                                        @unless ($item->is_active) <span class="font-bold text-dusk-600 dark:text-dusk-400">(nonaktif)</span> @endunless
                                    </span>
                                </span>
                                <span class="shrink-0 text-xs font-bold text-mountain-500 dark:text-mist-400">Jumlah</span>
                                <input type="number" name="qty[{{ $item->id }}]" min="1" max="99"
                                       value="{{ $oldQty[$item->id] ?? ($selected[$item->id] ?? 1) }}"
                                       class="input-glass w-20 shrink-0 text-center" />
                            </label>
                        @empty
                            <div class="rounded-xl border border-dashed border-white/60 bg-white/40 px-4 py-6 text-center text-sm text-mountain-600 dark:border-white/10 dark:bg-white/5 dark:text-mist-300">
                                Belum ada alat. <a href="{{ route('admin.equipment.create') }}" class="link-forest font-bold">Tambah alat dulu</a>.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-btn type="submit" variant="primary">Simpan Paket</x-btn>
                    <x-btn :href="route('admin.package.index')" variant="ghost">Batal</x-btn>
                </div>
            </form>
        </div>
    </div>
</x-panel-layout>
