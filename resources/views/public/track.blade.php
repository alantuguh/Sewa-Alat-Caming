<x-app-layout :title="'Cek Reservasi'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-dusk-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-dusk-300">
            <x-outdoor-icon name="kompas" class="h-3.5 w-3.5" /> Lacak booking
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Cek Reservasi</h2>
        <p class="mt-1.5 max-w-xl text-sm text-mountain-600 dark:text-mist-300">Masukkan kode booking (contoh: TK-ABC123) untuk melihat status reservasimu.</p>
    </x-slot>

    <div class="mx-auto max-w-2xl px-4 py-6 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('public.track.show') }}" class="glass sheen p-6">
            @csrf
            <label for="code" class="text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kode Booking</label>
            <div class="mt-2 flex flex-col gap-3 sm:flex-row">
                <input id="code" name="code" type="text" value="{{ old('code', $code) }}" placeholder="TK-ABC123"
                       required autofocus autocomplete="off"
                       class="input-glass flex-1 font-mono uppercase tracking-widest"
                       aria-invalid="@if ($errors->has('code')) true @else false @endif">
                <x-btn type="submit" variant="primary">Cek Status</x-btn>
            </div>
            @if ($errors->has('code'))
                <p class="mt-2 text-sm font-medium text-rose-600 dark:text-rose-400">{{ $errors->first('code') }}</p>
            @endif
            <p class="mt-3 text-xs leading-relaxed text-mountain-500 dark:text-mist-400">
                Kode booking dikirim ke emailmu setelah reservasi dibuat. Tidak perlu masuk akun.
            </p>
        </form>

        @if ($code && ! $errors->has('code'))
            @if ($booking)
                <div class="glass sheen mt-5 overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 wash-glacier">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kode booking</p>
                            <p class="font-mono text-2xl font-extrabold tracking-widest text-mountain-900 dark:text-white">{{ $booking->code }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <x-badge-status :status="$booking->status->value" :label="$booking->status->label()" />
                            <x-badge-status :status="$booking->payment_status->value" :label="$booking->payment_status->label()" />
                        </div>
                    </div>

                    <div class="ticket-tear mx-6"></div>

                    <div class="grid gap-y-2.5 px-6 py-5 text-sm sm:grid-cols-2">
                        <p class="text-mountain-600 dark:text-mist-300">Tanggal sewa</p>
                        <p class="font-semibold text-mountain-900 dark:text-white">
                            {{ $booking->start_date->translatedFormat('d M Y') }} — {{ $booking->end_date->translatedFormat('d M Y') }}
                        </p>
                        <p class="text-mountain-600 dark:text-mist-300">Nama peminjam</p>
                        <p class="font-semibold text-mountain-900 dark:text-white">{{ $booking->contact_name }}</p>
                        <p class="text-mountain-600 dark:text-mist-300">Total sewa</p>
                        <p class="font-semibold text-mountain-900 dark:text-white">Rp{{ number_format($booking->total_price) }}</p>
                    </div>

                    <div class="border-t border-white/40 px-6 py-5 dark:border-white/10">
                        <h3 class="font-display text-sm font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Rincian Alat</h3>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($booking->items as $item)
                                <li class="flex items-center justify-between gap-3 rounded-xl border border-white/50 bg-white/40 px-4 py-2.5 dark:border-white/10 dark:bg-white/5">
                                    <span class="min-w-0 truncate font-medium text-mountain-800 dark:text-mist-100">
                                        {{ $item->equipment?->name ?? 'Alat terhapus' }}
                                    </span>
                                    <span class="shrink-0 text-xs font-semibold text-mountain-500 dark:text-mist-400">{{ $item->qty }} unit</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($booking->status->value === 'confirmed')
                        <div class="border-t border-white/40 bg-pine-50/70 px-6 py-4 text-sm text-pine-800 dark:border-white/10 dark:bg-pine-500/10 dark:text-pine-300">
                            <strong>Siap diambil!</strong> Tunjukkan kode booking ini kepada staff di basecamp.
                        </div>
                    @elseif ($booking->status->value === 'pending')
                        <div class="border-t border-white/40 bg-dusk-50/70 px-6 py-4 text-sm text-dusk-800 dark:border-white/10 dark:bg-dusk-500/10 dark:text-dusk-300">
                            Reservasimu masih menunggu konfirmasi staff. Sabar ya — biasanya diproses pada jam operasional.
                        </div>
                    @elseif ($booking->status->value === 'cancelled')
                        <div class="border-t border-white/40 bg-mountain-50 px-6 py-4 text-sm text-mountain-600 dark:border-white/10 dark:bg-white/5 dark:text-mist-300">
                            Reservasi ini sudah dibatalkan.
                        </div>
                    @endif
                </div>
            @else
                <div class="glass mt-5 px-6 py-8 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-mountain-500 to-mountain-700 text-white">
                        <x-outdoor-icon name="perisai" class="w-7 h-7" />
                    </span>
                    <h3 class="mt-4 font-display text-lg font-bold text-mountain-900 dark:text-white">Kode tidak ditemukan</h3>
                    <p class="mx-auto mt-1.5 max-w-sm text-sm text-mountain-600 dark:text-mist-300">
                        Periksa lagi kode bookingmu — formatnya seperti <span class="font-mono font-bold">TK-ABC123</span>.
                    </p>
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
