<x-app-layout :title="'Pembayaran'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-dusk-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-dusk-300">
            <x-outdoor-icon name="dompet" class="h-3.5 w-3.5" /> Langkah 2 dari 4
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Pembayaran</h2>
        <p class="mt-1.5 max-w-xl text-sm text-mountain-600 dark:text-mist-300">Pilih metode pembayaran. Transfer bank dan tunai diverifikasi staff.</p>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8">
        @if (! $hoursOpen)
            <div class="mb-4 rounded-2xl border border-amber-300/60 bg-amber-50/80 px-4 py-3 text-sm font-medium text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                Basecamp sedang tutup sesuai jam operasional. Pembayaran akan diproses saat jam operasional buka.
            </div>
        @endif

        <div class="glass sheen overflow-hidden shadow-glass-lg">
            <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 wash-glacier">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-pine-700 to-glacier-500 text-white shadow-lg">
                        <x-outdoor-icon name="kartu" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kode Booking</p>
                        <p class="font-display text-xl font-extrabold tracking-wide text-mountain-900 dark:text-white">{{ $booking->code }}</p>
                    </div>
                </div>
                <x-badge-status :status="$booking->status->value" :label="$booking->status->label()" />
            </div>

            <div class="ticket-tear mx-6">
                <div class="grid gap-y-2.5 text-sm sm:grid-cols-2">
                    <p class="text-mountain-600 dark:text-mist-300">Tanggal sewa</p>
                    <p class="font-semibold text-mountain-900 dark:text-white">{{ $booking->start_date->translatedFormat('d M Y') }} — {{ $booking->end_date->translatedFormat('d M Y') }}</p>
                    <p class="text-mountain-600 dark:text-mist-300">Nama / kontak</p>
                    <p class="font-semibold text-mountain-900 dark:text-white">{{ $booking->contact_name }} · {{ $booking->contact_phone }}</p>
                    <p class="text-mountain-600 dark:text-mist-300">Status pembayaran</p>
                    <p><x-badge-status :status="$booking->payment_status->value" :label="$booking->payment_status->label()" /></p>
                    @if ($booking->voucher)
                        <p class="text-mountain-600 dark:text-mist-300">Voucher</p>
                        <p class="font-semibold text-pine-700 dark:text-glacier-300">{{ $booking->voucher->code }} (−Rp{{ number_format($booking->discount_amount) }})</p>
                    @endif
                </div>
            </div>

            <div class="px-6 pb-4 pt-5">
                <h3 class="font-display font-bold text-mountain-900 dark:text-white">Rincian Alat</h3>
                <div class="mt-3 overflow-x-auto">
                    <table class="zebra w-full min-w-[26rem] rounded-xl text-sm">
                        <thead>
                            <tr class="text-left">
                                <th class="rounded-l-xl px-3 py-2.5">Alat</th>
                                <th class="px-3 py-2.5 text-center">Qty</th>
                                <th class="px-3 py-2.5 text-right">Tarif/hari</th>
                                <th class="rounded-r-xl px-3 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->items as $item)
                                <tr>
                                    <td class="px-3 py-2.5 font-medium text-mountain-900 dark:text-white">{{ $item->equipment->name }}</td>
                                    <td class="px-3 py-2.5 text-center">{{ $item->qty }}</td>
                                    <td class="px-3 py-2.5 text-right">Rp{{ number_format($item->unit_price) }}</td>
                                    <td class="px-3 py-2.5 text-right">Rp{{ number_format($item->unit_price * $item->qty) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            @php
                                $rentalDays = (int) $booking->start_date->diffInDays($booking->end_date) + 1;
                                $unitTotal = (int) $booking->items->sum(fn ($item) => $item->unit_price * $item->qty) * $rentalDays;
                                $packageSaving = $unitTotal - (int) $booking->total_price;
                            @endphp
                            @if ($packageSaving > 0)
                                <tr>
                                    <td colspan="3" class="px-3 py-1.5 text-right text-mountain-600 dark:text-mist-300">Total harga satuan × {{ $rentalDays }} hari</td>
                                    <td class="px-3 py-1.5 text-right text-mountain-700 dark:text-mist-200">Rp{{ number_format($unitTotal) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-3 py-1.5 text-right text-mountain-600 dark:text-mist-300">Hemat harga paket</td>
                                    <td class="px-3 py-1.5 text-right font-semibold text-pine-700 dark:text-glacier-300">−Rp{{ number_format($packageSaving) }}</td>
                                </tr>
                            @endif
                            @if ($booking->discount_amount > 0)
                                <tr>
                                    <td colspan="3" class="px-3 py-1.5 text-right text-mountain-600 dark:text-mist-300">Diskon voucher</td>
                                    <td class="px-3 py-1.5 text-right text-pine-700 dark:text-glacier-300">−Rp{{ number_format($booking->discount_amount) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="px-3 py-2.5 text-right font-semibold">Total sewa</td>
                                <td class="px-3 py-2.5 text-right font-display font-extrabold text-pine-800 dark:text-glacier-300">Rp{{ number_format($booking->payableTotal()) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-3 py-1.5 text-right text-mountain-600 dark:text-mist-300">Deposit (dikembalikan)</td>
                                <td class="px-3 py-1.5 text-right">Rp{{ number_format($booking->deposit_total) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if ($booking->status->value === 'pending' && $booking->payment_status->value !== 'paid')
                {{-- Voucher --}}
                <div class="border-t border-white/60 px-6 py-5 dark:border-white/10">
                    <h3 class="font-display font-bold text-mountain-900 dark:text-white">Punya voucher?</h3>
                    @if ($booking->voucher)
                        <div class="mt-2 flex items-center justify-between gap-3 rounded-xl border border-pine-300/60 bg-pine-50/70 px-4 py-3 dark:border-pine-500/30 dark:bg-pine-500/10">
                            <p class="text-sm font-semibold text-pine-800 dark:text-pine-200">
                                {{ $booking->voucher->code }} — {{ $booking->voucher->name }} (−Rp{{ number_format($booking->discount_amount) }})
                            </p>
                            <form method="POST" action="{{ route('user.reservation.voucher.remove', ['booking' => $booking->code]) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold uppercase tracking-wider text-rose-600 hover:text-rose-700 dark:text-rose-400">Lepas</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('user.reservation.voucher', ['booking' => $booking->code]) }}" class="mt-2 flex flex-wrap gap-2">
                            @csrf
                            <input type="text" name="voucher_code" value="{{ old('voucher_code') }}" placeholder="Kode voucher"
                                   class="field flex-1 min-w-[12rem]" required>
                            <button type="submit" class="btn btn-secondary">Pakai</button>
                        </form>
                        @error('voucher_code') <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    @endif
                </div>

                {{-- Metode bayar --}}
                <div class="border-t border-white/60 px-6 py-5 dark:border-white/10" x-data="{ method: 'sandbox' }">
                    <h3 class="font-display font-bold text-mountain-900 dark:text-white">Metode Pembayaran</h3>

                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                        <label class="cursor-pointer rounded-2xl border p-4 transition"
                               :class="method === 'sandbox' ? 'border-glacier-500 bg-glacier-50 dark:bg-glacier-500/10' : 'border-white/60 bg-white/40 dark:border-white/10 dark:bg-white/5'">
                            <input type="radio" name="method" value="sandbox" x-model="method" class="sr-only">
                            <span class="block font-display font-bold text-mountain-900 dark:text-white">Bayar Sekarang</span>
                            <span class="mt-1 block text-xs text-mountain-600 dark:text-mist-300">Simulasi instan, booking langsung lunas.</span>
                        </label>

                        <label class="cursor-pointer rounded-2xl border p-4 transition"
                               :class="method === 'transfer' ? 'border-glacier-500 bg-glacier-50 dark:bg-glacier-500/10' : 'border-white/60 bg-white/40 dark:border-white/10 dark:bg-white/5'">
                            <input type="radio" name="method" value="transfer" x-model="method" class="sr-only">
                            <span class="block font-display font-bold text-mountain-900 dark:text-white">Transfer Bank</span>
                            <span class="mt-1 block text-xs text-mountain-600 dark:text-mist-300">Upload bukti, diverifikasi staff.</span>
                        </label>

                        <label class="cursor-pointer rounded-2xl border p-4 transition"
                               :class="method === 'cash' ? 'border-glacier-500 bg-glacier-50 dark:bg-glacier-500/10' : 'border-white/60 bg-white/40 dark:border-white/10 dark:bg-white/5'">
                            <input type="radio" name="method" value="cash" x-model="method" class="sr-only">
                            <span class="block font-display font-bold text-mountain-900 dark:text-white">Bayar Tunai</span>
                            <span class="mt-1 block text-xs text-mountain-600 dark:text-mist-300">Bayar saat ambil alat.</span>
                        </label>
                    </div>

                    <form method="POST" action="{{ route('user.reservation.pay', ['booking' => $booking->code]) }}"
                          enctype="multipart/form-data" class="mt-4" x-ref="payForm">
                        @csrf
                        <input type="hidden" name="method" :value="method">

                        <div x-show="method === 'transfer'" x-cloak class="mt-2 rounded-2xl border border-white/60 bg-white/40 p-4 dark:border-white/10 dark:bg-white/5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Rekening Tujuan</p>
                            <p class="mt-1 font-display text-lg font-extrabold text-mountain-900 dark:text-white">BCA 1234567890 a.n. TendaKu Basecamp</p>
                            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Transfer sebesar <strong>Rp{{ number_format($booking->payableTotal()) }}</strong>, lalu unggah bukti.</p>

                            <label class="mt-3 block">
                                <span class="text-xs font-semibold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Bukti Transfer (JPG/PNG, maks 2MB)</span>
                                <input type="file" name="proof" accept="image/jpeg,image/png,image/webp" required
                                       class="mt-1 block w-full text-sm text-mountain-700 file:mr-3 file:rounded-xl file:border-0 file:bg-pine-700 file:px-4 file:py-2 file:font-bold file:text-white dark:text-mist-200">
                            </label>
                            @error('proof') <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div x-show="method === 'sandbox'" x-cloak class="mt-2 rounded-2xl border border-white/60 bg-white/40 p-4 text-sm text-mountain-600 dark:border-white/10 dark:bg-white/5 dark:text-mist-300">
                            Tidak ada uang nyata — mode sandbox menandai booking lunas secara instan.
                        </div>

                        <div x-show="method === 'cash'" x-cloak class="mt-2 rounded-2xl border border-white/60 bg-white/40 p-4 text-sm text-mountain-600 dark:border-white/10 dark:bg-white/5 dark:text-mist-300">
                            Catat niat bayar tunai sekarang. Staff akan mengonfirmasi saat Anda mengambil alat di basecamp.
                        </div>

                        <label class="mt-3 block">
                            <span class="text-xs font-semibold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Catatan (opsional)</span>
                            <input type="text" name="notes" maxlength="500" placeholder="Mis. an jam 3 sore"
                                   class="field mt-1">
                        </label>

                        <div class="mt-4 flex items-center justify-end gap-3">
                            <button type="submit" class="btn btn-primary" {{ $hoursOpen ? '' : 'disabled' }}>
                                <x-outdoor-icon name="dompet" class="h-4 w-4" /> Bayar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            @elseif ($booking->payment_status->value === 'pending' && $booking->payments->first()?->status->value === 'pending')
                <div class="border-t border-white/60 px-6 py-5 dark:border-white/10">
                    <div class="flex items-start gap-3 rounded-2xl border border-amber-300/60 bg-amber-50/80 p-4 dark:border-amber-500/30 dark:bg-amber-500/10">
                        <x-outdoor-icon name="jam" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-300" />
                        <div>
                            <p class="font-semibold text-amber-900 dark:text-amber-100">Menunggu verifikasi staff</p>
                            <p class="mt-0.5 text-sm text-amber-800 dark:text-amber-200">
                                {{ $booking->payments->first()?->method === 'transfer' ? 'Bukti transfer sudah terkirim. Staff akan memeriksa dalam 1×24 jam.' : 'Pembayaran tunai tercatat. Staff akan mengonfirmasi saat pengambilan.' }}
                            </p>
                            @if ($booking->payments->first()?->proof_path)
                                <img src="{{ Storage::url($booking->payments->first()->proof_path) }}" alt="Bukti pembayaran"
                                     class="mt-3 max-h-48 rounded-xl border border-white/60 dark:border-white/10">
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center justify-between gap-4 border-t border-white/60 bg-white/40 px-6 py-5 sm:flex-row dark:border-white/10 dark:bg-white/5">
                    <p class="flex items-start gap-2 text-sm font-medium text-pine-700 dark:text-pine-300">
                        <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-pine-600 text-white">
                            <x-outdoor-icon name="cek" class="h-3.5 w-3.5" :stroke-width="3" />
                        </span>
                        Pembayaran berhasil — reservasi dikonfirmasi. Tunjukkan kode booking saat pengambilan alat.
                    </p>
                </div>
            @endif
        </div>

        <div class="mt-5 flex flex-wrap justify-between gap-3">
            <x-btn href="{{ route('user.reservation.form') }}" variant="secondary" size="sm">
                <x-outdoor-icon name="panah" class="h-4 w-4 rotate-180" /> Buat reservasi lain
            </x-btn>
            <x-btn href="{{ route('user.dashboard') }}" variant="ghost" size="sm">
                Ke dashboard <x-outdoor-icon name="panah" class="h-4 w-4" />
            </x-btn>
        </div>
    </div>
</x-app-layout>
