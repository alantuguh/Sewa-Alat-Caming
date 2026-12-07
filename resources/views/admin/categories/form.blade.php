<x-panel-layout :heading="isset($category) ? 'Ubah Kategori' : 'Tambah Kategori'" :title="isset($category) ? 'Ubah Kategori' : 'Tambah Kategori'">
    <div class="mb-5">
        <a href="{{ route('admin.category.index') }}" class="link-forest text-sm font-semibold">← Kembali ke daftar kategori</a>
    </div>

    <div class="max-w-xl">
        <div class="glass sheen p-6">
            <form method="POST" action="{{ isset($category) ? route('admin.category.update', $category) : route('admin.category.store') }}">
                @csrf
                @isset($category)
                    @method('PUT')
                @endisset

                <div>
                    <x-input-label for="name" :value="'Nama kategori'" />
                    <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full"
                                  :value="old('name', $category->name ?? '')" placeholder="mis. Tenda" required autofocus maxlength="100" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    <p class="mt-2 text-xs text-mountain-500 dark:text-mist-400">Harus unik — tampil di halaman katalog publik.</p>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-btn type="submit" variant="primary">Simpan Kategori</x-btn>
                    <x-btn :href="route('admin.category.index')" variant="ghost">Batal</x-btn>
                </div>
            </form>
        </div>
    </div>
</x-panel-layout>
