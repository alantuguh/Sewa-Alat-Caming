<x-panel-layout :heading="isset($article) ? 'Ubah Artikel' : 'Tulis Artikel'" :title="isset($article) ? 'Ubah Artikel' : 'Tulis Artikel'">
    <div class="mb-5">
        <a href="{{ route('admin.article.index') }}" class="link-forest text-sm font-semibold">← Kembali ke daftar artikel</a>
    </div>

    <div class="max-w-3xl">
        <div class="glass sheen p-6">
            <form method="POST" action="{{ isset($article) ? route('admin.article.update', $article) : route('admin.article.store') }}">
                @csrf
                @isset($article)
                    @method('PUT')
                @endisset

                <div>
                    <x-input-label for="title" :value="'Judul artikel'" />
                    <x-text-input id="title" name="title" type="text" class="mt-1.5 block w-full"
                                  :value="old('title', $article->title ?? '')" placeholder="mis. Tips Memilih Tenda untuk Pemula" required autofocus maxlength="150" />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    <p class="mt-2 text-xs text-mountain-500 dark:text-mist-400">Slug URL dibuat otomatis dari judul: {{ isset($article) ? '/'.$article->slug : '/artikel-dari-judul' }}</p>
                </div>

                <div class="mt-5">
                    <x-input-label for="excerpt" :value="'Ringkasan (opsional)'" />
                    <textarea id="excerpt" name="excerpt" rows="2" maxlength="300"
                              class="input-glass mt-1.5 block w-full"
                              placeholder="Satu dua kalimat yang muncul di daftar artikel.">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('excerpt')" />
                </div>

                <div class="mt-5">
                    <x-input-label for="content" :value="'Isi artikel'" />
                    <textarea id="content" name="content" rows="14" maxlength="50000"
                              class="input-glass mt-1.5 block w-full leading-relaxed"
                              placeholder="Tulis isi artikel di sini…">{{ old('content', $article->content ?? '') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('content')" />
                </div>

                <label class="mt-5 flex items-center gap-2.5 text-sm font-semibold text-mountain-700 dark:text-mist-200">
                    <input type="checkbox" name="is_published" value="1" class="h-4 w-4 rounded accent-pine-600"
                           @checked(old('is_published', $article->is_published ?? false)) />
                    Terbitkan langsung ke halaman publik
                </label>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-btn type="submit" variant="primary">Simpan Artikel</x-btn>
                    <x-btn :href="route('admin.article.index')" variant="ghost">Batal</x-btn>
                </div>
            </form>
        </div>
    </div>
</x-panel-layout>
