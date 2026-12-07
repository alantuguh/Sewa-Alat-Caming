<x-app-layout :title="'Reservasi'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-pine-800 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-pine-300">
            <x-outdoor-icon name="kalender" class="h-3.5 w-3.5" /> Rencana berangkat
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Buat Reservasi</h2>
        <p class="mt-1.5 max-w-2xl text-sm text-mountain-600 dark:text-mist-300">Atur tanggal, cek stok &amp; harga, lalu ajukan — alat pilihanmu sudah di keranjang.</p>
    </x-slot>

    <script type="application/json" id="reservation-initial">
        @json(['items' => $initialItems, 'package_id' => $initialPackageId])
    </script>

    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8"
         x-data="reservationForm({
            checkUrl: '{{ route('user.reservation.check') }}',
            submitUrl: '{{ route('user.reservation.store') }}',
         })"
         x-on:error.window="showError($event.detail)">

        <div x-show="flashError" x-text="flashError" x-cloak
             class="glass mb-4 flex items-start gap-2.5 px-4 py-3 text-sm font-medium text-rose-700 ring-1 ring-inset ring-rose-500/30 dark:text-rose-300 dark:ring-rose-400/40"></div>

        {{-- Pilih mode (hanya saat picker terbuka) --}}
        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Mode reservasi" x-show="showPicker" x-cloak>
            <button type="button" role="tab" @click="mode = 'items'; clearQuote()" :class="mode === 'items' ? 'btn-mode btn-mode-active' : 'btn-mode'" :aria-selected="mode === 'items'" class="whitespace-nowrap">
                <x-outdoor-icon name="carrier" class="h-4 w-4 shrink-0" /> Pilih Alat Satuan
            </button>
            <button type="button" role="tab" @click="mode = 'package'; clearQuote()" :class="mode === 'package' ? 'btn-mode btn-mode-active' : 'btn-mode'" :aria-selected="mode === 'package'" class="whitespace-nowrap">
                <x-outdoor-icon name="mahkota" class="h-4 w-4 shrink-0" /> Pilih Paket
            </button>
        </div>

        <form @submit.prevent="submit()" class="mt-5 grid grid-cols-[minmax(0,1fr)] items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            {{-- Kolom pilihan / keranjang --}}
            <div class="space-y-4">
                {{-- Ringkasan keranjang (alat/paket sudah dipilih, tanpa pilih ulang) --}}
                <div x-show="! showPicker" x-cloak class="glass sheen p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="flex items-center gap-2 font-display text-sm font-bold uppercase tracking-wider text-pine-800 dark:text-pine-300">
                            <span class="h-2 w-2 rounded-full bg-gradient-to-br from-dusk-500 to-dusk-400" aria-hidden="true"></span>
                            Keranjang
                        </h3>
                        <button type="button" @click="showPicker = true; clearQuote()" class="text-xs font-bold uppercase tracking-wider text-pine-700 hover:text-pine-800 dark:text-glacier-300 dark:hover:text-glacier-200">
                            + Tambah alat / paket
                        </button>
                    </div>

                    {{-- Isi keranjang: alat satuan --}}
                    <div x-show="mode === 'items'" class="mt-4 space-y-2">
                        <div x-show="items.length === 0" class="rounded-xl border border-dashed border-white/60 px-4 py-6 text-center text-sm text-mountain-600 dark:border-white/15 dark:text-mist-300">
                            Keranjang kosong. Klik <strong>Tambah alat</strong> untuk memilih peralatan.
                        </div>

                        @foreach ($categories as $category)
                            @foreach ($category->equipment as $item)
                                <div x-show="isSelected({{ $item->id }})" x-cloak
                                     class="flex items-center gap-3 rounded-xl border border-glacier-400/70 bg-glacier-50/70 px-3 py-2.5 ring-1 ring-glacier-400/50 dark:border-glacier-400/30 dark:bg-glacier-500/10">
                                    <span class="h-11 w-11 shrink-0 overflow-hidden rounded-lg ring-1 ring-white/60 dark:ring-white/10">
                                        @if ($item->image_path)
                                            <img src="{{ asset($item->image_path) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center bg-gradient-to-br from-glacier-100 to-pine-100 dark:from-mountain-800 dark:to-pine-950">
                                                <x-outdoor-icon name="carrier" class="h-5 w-5 text-pine-700 dark:text-glacier-300" />
                                            </span>
                                        @endif
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-mountain-900 dark:text-white">{{ $item->name }}</span>
                                        <span class="mt-0.5 block text-xs text-mountain-500 dark:text-mist-400">
                                            Rp{{ number_format($item->daily_rate) }}/hari · stok {{ $item->total_stock }}
                                        </span>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-0.5 rounded-full border border-white/60 bg-white/70 p-0.5 shadow-sm dark:border-white/10 dark:bg-white/10">
                                        <button type="button" @click="decQty({{ $item->id }})"
                                                class="flex h-7 w-7 items-center justify-center rounded-full text-base font-bold leading-none text-mountain-600 transition hover:bg-white/80 dark:text-mist-300 dark:hover:bg-white/10"
                                                aria-label="Kurangi jumlah {{ $item->name }}">−</button>
                                        <span class="w-6 text-center text-sm font-extrabold text-mountain-900 dark:text-white"
                                              x-text="qtyOf({{ $item->id }})"></span>
                                        <button type="button" @click="incQty({{ $item->id }}, {{ $item->total_stock }})"
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-pine-600 text-base font-bold leading-none text-white transition hover:bg-pine-700 active:scale-95"
                                                aria-label="Tambah jumlah {{ $item->name }}">+</button>
                                    </div>

                                    <button type="button" @click="removeItem({{ $item->id }})"
                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-mountain-400 transition hover:bg-white/80 hover:text-rose-600 dark:text-mist-500 dark:hover:bg-white/10 dark:hover:text-rose-400"
                                            aria-label="Hapus {{ $item->name }} dari keranjang">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            @endforeach
                        @endforeach
                    </div>

                    {{-- Isi keranjang: paket --}}
                    <div x-show="mode === 'package'" x-cloak class="mt-4">
                        <div x-show="! packageId" class="rounded-xl border border-dashed border-white/60 px-4 py-6 text-center text-sm text-mountain-600 dark:border-white/15 dark:text-mist-300">
                            Belum ada paket dipilih. Klik <strong>Tambah alat / paket</strong> untuk memilih.
                        </div>

                        @foreach ($packages as $package)
                            <div x-show="packageId === {{ $package->id }}" x-cloak class="rounded-xl border border-glacier-400/70 bg-glacier-50/70 p-4 ring-1 ring-glacier-400/50 dark:border-glacier-400/30 dark:bg-glacier-500/10">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-display font-bold text-mountain-900 dark:text-white">{{ $package->name }}</p>
                                        <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">{{ Str::limit($package->description, 100) }}</p>
                                    </div>
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-gradient-to-r from-dusk-500 to-dusk-400 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-mountain-900 shadow">
                                        <x-outdoor-icon name="mahkota" class="h-3 w-3" /> Paket
                                    </span>
                                </div>
                                <ul class="mt-3 space-y-1 text-xs text-mountain-600 dark:text-mist-300">
                                    @foreach ($package->items as $item)
                                        <li class="flex items-center gap-1.5">
                                            <x-outdoor-icon name="cek" class="h-3 w-3 text-pine-600 dark:text-pine-400" :stroke-width="3" />
                                            {{ $item->qty }}× {{ $item->equipment->name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="mt-3 font-display font-extrabold text-pine-700 dark:text-glacier-300">
                                    Rp{{ number_format($package->daily_rate) }}<span class="text-xs font-medium text-mountain-500 dark:text-mist-400">/hari</span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Daftar pilihan (picker) --}}
                <div x-show="showPicker" x-cloak class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-sm text-mountain-600 dark:text-mist-300">Pilih yang mau disewa, atau kembali ke keranjang.</p>
                        <button type="button" x-show="items.length > 0 || packageId" @click="showPicker = false; clearQuote()"
                                class="text-xs font-bold uppercase tracking-wider text-pine-700 hover:text-pine-800 dark:text-glacier-300 dark:hover:text-glacier-200">
                            ← Lihat keranjang
                        </button>
                    </div>

                    <div x-show="mode === 'items'">
                        @foreach ($categories as $category)
                            @if ($category->equipment->isNotEmpty())
                                <div class="glass sheen p-4 sm:p-5">
                                    <h3 class="flex items-center gap-2 font-display text-sm font-bold uppercase tracking-wider text-pine-800 dark:text-pine-300">
                                        <span class="h-2 w-2 rounded-full bg-gradient-to-br from-dusk-500 to-dusk-400" aria-hidden="true"></span>
                                        {{ $category->name }}
                                    </h3>
                                    <div class="mt-3 space-y-2">
                                        @foreach ($category->equipment as $item)
                                            <div class="flex items-center gap-3 rounded-xl border px-3 py-2.5 transition"
                                                 :class="isSelected({{ $item->id }})
                                                     ? 'border-glacier-400/70 bg-glacier-50/70 ring-1 ring-glacier-400/50 dark:border-glacier-400/30 dark:bg-glacier-500/10'
                                                     : 'border-white/50 bg-white/40 hover:bg-white/60 dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10'">
                                                <input type="checkbox" id="eq-{{ $item->id }}" value="{{ $item->id }}"
                                                       class="h-4 w-4 shrink-0 rounded border-white/70 bg-white/60 text-pine-600 shadow-sm focus:ring-glacier-400 dark:border-white/20 dark:bg-white/10"
                                                       :checked="isSelected({{ $item->id }})"
                                                       @change="toggleItem({{ $item->id }})">

                                                <span class="h-11 w-11 shrink-0 overflow-hidden rounded-lg ring-1 ring-white/60 dark:ring-white/10">
                                                    @if ($item->image_path)
                                                        <img src="{{ asset($item->image_path) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                                    @else
                                                        <span class="flex h-full w-full items-center justify-center bg-gradient-to-br from-glacier-100 to-pine-100 dark:from-mountain-800 dark:to-pine-950">
                                                            <x-outdoor-icon name="carrier" class="h-5 w-5 text-pine-700 dark:text-glacier-300" />
                                                        </span>
                                                    @endif
                                                </span>

                                                <label for="eq-{{ $item->id }}" class="min-w-0 flex-1 cursor-pointer">
                                                    <span class="block truncate text-sm font-semibold text-mountain-900 dark:text-white">{{ $item->name }}</span>
                                                    <span class="mt-0.5 block text-xs text-mountain-500 dark:text-mist-400">
                                                        Rp{{ number_format($item->daily_rate) }}/hari · stok {{ $item->total_stock }}
                                                    </span>
                                                </label>

                                                <div class="flex shrink-0 items-center gap-0.5 rounded-full border border-white/60 bg-white/70 p-0.5 shadow-sm dark:border-white/10 dark:bg-white/10">
                                                    <button type="button" @click="decQty({{ $item->id }})" :disabled="! isSelected({{ $item->id }})"
                                                            class="flex h-7 w-7 items-center justify-center rounded-full text-base font-bold leading-none text-mountain-600 transition hover:bg-white/80 disabled:opacity-30 dark:text-mist-300 dark:hover:bg-white/10"
                                                            aria-label="Kurangi jumlah {{ $item->name }}">−</button>
                                                    <span class="w-6 text-center text-sm font-extrabold text-mountain-900 dark:text-white"
                                                          x-text="qtyOf({{ $item->id }})"></span>
                                                    <button type="button" @click="incQty({{ $item->id }}, {{ $item->total_stock }})"
                                                            class="flex h-7 w-7 items-center justify-center rounded-full bg-pine-600 text-base font-bold leading-none text-white transition hover:bg-pine-700 active:scale-95"
                                                            aria-label="Tambah jumlah {{ $item->name }}">+</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div x-show="mode === 'package'" class="grid gap-4 sm:grid-cols-2">
                        @foreach ($packages as $package)
                            <label class="glass sheen lift relative cursor-pointer p-5"
                                   :class="packageId === {{ $package->id }} ? '!border-glacier-500 ring-2 ring-glacier-400/60 wash-glacier' : ''">
                                <input type="radio" name="package_id" value="{{ $package->id }}" class="sr-only" @change="packageId = {{ $package->id }}; clearQuote()">
                                <span class="absolute right-4 top-4 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-dusk-500 to-dusk-400 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-mountain-900 shadow">
                                    <x-outdoor-icon name="mahkota" class="h-3 w-3" /> Paket Hemat
                                </span>
                                <h3 class="pr-24 font-display font-bold text-mountain-900 dark:text-white">{{ $package->name }}</h3>
                                <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">{{ Str::limit($package->description, 80) }}</p>
                                <ul class="mt-3 space-y-1 text-xs text-mountain-600 dark:text-mist-300">
                                    @foreach ($package->items as $item)
                                        <li class="flex items-center gap-1.5">
                                            <x-outdoor-icon name="cek" class="h-3 w-3 text-pine-600 dark:text-pine-400" :stroke-width="3" />
                                            {{ $item->qty }}× {{ $item->equipment->name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="mt-3 font-display font-extrabold text-pine-700 dark:text-glacier-300">
                                    Rp{{ number_format($package->daily_rate) }}<span class="text-xs font-medium text-mountain-500 dark:text-mist-400">/hari</span>
                                </p>
                            </label>
                        @endforeach
                    </div>

                    <button type="button" x-show="items.length > 0 || packageId" @click="showPicker = false; clearQuote()"
                            class="btn btn-primary w-full sm:w-auto">
                        Selesai memilih — lihat keranjang
                    </button>
                </div>
            </div>

            {{-- Panel perkiraan --}}
            <aside class="glass sheen space-y-4 p-5 lg:sticky lg:top-24">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-glacier-400 to-glacier-600 text-white shadow">
                        <x-outdoor-icon name="dompet" class="h-4 w-4" />
                    </span>
                    <h3 class="font-display font-bold text-mountain-900 dark:text-white">Perkiraan Biaya</h3>
                </div>

                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-3">
                    <div>
                        <label for="res-start" class="text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Mulai</label>
                        <input id="res-start" type="date" x-model="startDate" @change="clearQuote()" min="{{ now()->toDateString() }}"
                               class="input-glass mt-1.5">
                    </div>
                    <div>
                        <label for="res-end" class="text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Selesai</label>
                        <input id="res-end" type="date" x-model="endDate" @change="clearQuote()" min="{{ now()->toDateString() }}"
                               class="input-glass mt-1.5">
                    </div>
                </div>

                <dl class="space-y-1.5 border-t border-white/60 pt-3 text-sm dark:border-white/10">
                    <div class="flex justify-between"><dt class="text-mountain-600 dark:text-mist-300">Durasi</dt><dd class="font-semibold" x-text="quote ? quote.days + ' hari' : '—'"></dd></div>
                    <div class="flex justify-between font-semibold"><dt class="text-mountain-600 dark:text-mist-300">Sewa</dt><dd x-text="quote ? rupiah(quote.total_price) : '—'"></dd></div>
                    <div class="flex justify-between"><dt class="text-mountain-600 dark:text-mist-300">Deposit</dt><dd x-text="quote ? rupiah(quote.deposit_total) : '—'"></dd></div>
                    <div class="mt-1 flex justify-between border-t border-white/60 pt-2 font-display font-extrabold text-pine-800 dark:border-white/10 dark:text-glacier-300">
                        <dt>Total + deposit</dt><dd x-text="quote ? rupiah(quote.grand_total) : '—'"></dd>
                    </div>
                </dl>

                <div x-show="quote && quote.warnings?.length" x-cloak
                     class="rounded-xl border border-dusk-500/40 bg-dusk-100/70 px-3 py-2 text-xs font-medium text-dusk-800 dark:bg-dusk-500/10 dark:text-dusk-300 space-y-1">
                    <template x-for="w in (quote?.warnings || [])" :key="w"><p x-text="w"></p></template>
                </div>

                <button type="button" @click="check()" :disabled="checking"
                        class="btn btn-secondary w-full">
                    <span x-text="checking ? 'Mengecek...' : 'Cek Stok & Harga'"></span>
                </button>

                @auth
                    <script type="application/json" id="reservation-defaults">
                        @json(['contact_name' => auth()->user()->name, 'contact_email' => auth()->user()->email, 'contact_phone' => auth()->user()->phone ?? ''])
                    </script>
                @endauth

                <button type="submit" :disabled="checking || busy"
                        class="btn btn-primary w-full">
                    <span x-text="busy ? 'Membuat booking...' : 'Ajukan Reservasi'"></span>
                </button>

                <p class="text-center text-[11px] leading-relaxed text-mountain-500 dark:text-mist-400">
                    <x-outdoor-icon name="perisai" class="mr-1 inline h-3 w-3 align-[-2px]" />
                    Belum ada uang yang berpindah — pembayaran masih mode sandbox.
                </p>
            </aside>
        </form>
    </div>
</x-app-layout>
