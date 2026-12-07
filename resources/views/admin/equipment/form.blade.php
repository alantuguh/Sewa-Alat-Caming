<x-panel-layout :heading="isset($equipment) ? 'Ubah Alat' : 'Tambah Alat'" :title="isset($equipment) ? 'Ubah Alat' : 'Tambah Alat'">
    <div class="mb-5">
        <a href="{{ route('admin.equipment.index') }}" class="link-forest text-sm font-semibold">â† Kembali ke daftar alat</a>
    </div>

    <div class="max-w-3xl">
        <div class="glass sheen p-6">
            <form method="POST" action="{{ isset($equipment) ? route('admin.equipment.update', $equipment) : route('admin.equipment.store') }}"
                  enctype="multipart/form-data">
                @csrf
                @isset($equipment)
                    @method('PUT')
                @endisset

                @if ($categories->isEmpty())
                    <div class="rounded-xl bg-dusk-100/80 px-4 py-3 text-sm font-semibold text-dusk-800 ring-1 ring-inset ring-dusk-500/30 dark:bg-dusk-500/15 dark:text-dusk-300 dark:ring-dusk-400/40">
                        Belum ada kategori. <a href="{{ route('admin.category.create') }}" class="underline">Buat kategori dulu</a> sebelum menambah alat.
                    </div>
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="'Nama alat'" />
                        <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full"
                                      :value="old('name', $equipment->name ?? '')" placeholder="mis. Tenda Eiger 4P" required maxlength="120" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="category_id" :value="'Kategori'" />
                        <select id="category_id" name="category_id" class="input-glass mt-1.5 w-full" required>
                            <option value="">Pilih kategoriâ€¦</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $equipment->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                    </div>
                </div>

                <div class="mt-5">
                    <x-input-label for="description" :value="'Deskripsi singkat'" />
                    <textarea id="description" name="description" rows="3" maxlength="2000"
                              class="input-glass mt-1.5 block w-full"
                              placeholder="mis. Tenda dome 4 orang, frame aluminium, tahan hujan deras.">{{ old('description', $equipment->description ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <x-input-label for="total_stock" :value="'Total stok'" />
                        <x-text-input id="total_stock" name="total_stock" type="number" min="0" max="9999" class="mt-1.5 block w-full"
                                      :value="old('total_stock', $equipment->total_stock ?? 1)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('total_stock')" />
                    </div>

                    <div>
                        <x-input-label for="daily_rate" :value="'Harga / hari'" />
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-bold text-mountain-500 dark:text-mist-400">Rp</span>
                            <x-text-input id="daily_rate" name="daily_rate" type="number" min="0" class="block w-full !pl-10"
                                          :value="old('daily_rate', $equipment->daily_rate ?? 0)" required />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('daily_rate')" />
                    </div>

                    <div>
                        <x-input-label for="deposit_amount" :value="'Deposit'" />
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-bold text-mountain-500 dark:text-mist-400">Rp</span>
                            <x-text-input id="deposit_amount" name="deposit_amount" type="number" min="0" class="block w-full !pl-10"
                                          :value="old('deposit_amount', $equipment->deposit_amount ?? 0)" required />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('deposit_amount')" />
                    </div>

                    <div>
                        <x-input-label for="replacement_cost" :value="'Biaya ganti'" />
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-bold text-mountain-500 dark:text-mist-400">Rp</span>
                            <x-text-input id="replacement_cost" name="replacement_cost" type="number" min="0" class="block w-full !pl-10"
                                          :value="old('replacement_cost', $equipment->replacement_cost ?? 0)" required />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('replacement_cost')" />
                    </div>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="image" :value="'Foto utama (JPG/PNG/WebP, maks 4MB)'" />
                        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                               class="input-glass mt-1.5 block w-full file:mr-3 file:rounded-xl file:border-0 file:bg-pine-700 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white">
                        @if (! empty($equipment?->image_path))
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($equipment->image_path) }}" alt="{{ $equipment->name }}"
                                 class="mt-2 h-24 w-24 rounded-xl object-cover ring-1 ring-white/40">
                        @endif
                        <x-input-error class="mt-2" :messages="$errors->get('image')" />
                    </div>
                    <div>
                        <x-input-label for="gallery" :value="'Galeri (maks 5 foto, boleh lebih dari satu)'" />
                        <input id="gallery" name="gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp"
                               class="input-glass mt-1.5 block w-full file:mr-3 file:rounded-xl file:border-0 file:bg-pine-700 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white">
                        @if (! empty($gallery) && $gallery->isNotEmpty())
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($gallery as $image)
                                    <span class="relative inline-flex">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="Galeri"
                                             class="h-16 w-16 rounded-lg object-cover ring-1 ring-white/40">
                                    </span>
                                    <form method="POST" action="{{ route('admin.equipment.image.destroy', [$equipment, $image->id]) }}"
                                          class="inline" onsubmit="return confirm('Hapus gambar ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-[11px] font-bold text-white"
                                                aria-label="Hapus gambar">Ã—</button>
                                    </form>
                                @endforeach
                            </div>
                        @endif
                        <x-input-error class="mt-2" :messages="$errors->get('gallery')" />
                    </div>
                </div>

                <label class="mt-5 flex items-center gap-2.5 text-sm font-semibold text-mountain-700 dark:text-mist-200">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-pine-600"
                           @checked(old('is_active', $equipment->is_active ?? true)) />
                    Tampilkan di katalog publik
                </label>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-btn type="submit" variant="primary" :disabled="$categories->isEmpty()">Simpan Alat</x-btn>
                    <x-btn :href="route('admin.equipment.index')" variant="ghost">Batal</x-btn>
                </div>
            </form>
        </div>
    </div>
</x-panel-layout>
