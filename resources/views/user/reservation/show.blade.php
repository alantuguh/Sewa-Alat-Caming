<x-app-layout :title="'Reservasi '.$detail->code">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-pine-800 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-pine-300">
            <x-outdoor-icon name="kartu" class="h-3.5 w-3.5" /> Detail reservasi
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">{{ $detail->code }}</h2>
        <p class="mt-1.5 max-w-xl text-sm text-mountain-600 dark:text-mist-300">
            Dibuat {{ $detail->created_at->translatedFormat('d M Y H:i') }}
        </p>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('user.reservation.history') }}" class="link-forest text-sm font-semibold">
                ← Kembali ke riwayat
            </a>
            <div class="flex flex-wrap gap-2">
                <x-badge-status :status="$detail->status->value" :label="$detail->status->label()" />
                <x-badge-status :status="$detail->payment_status->value" :label="$detail->payment_status->label()" />
            </div>
        </div>

        <div class="grid items-start gap-5 lg:grid-cols-[1.3fr_1fr]">
            <div class="space-y-5">
                {{-- Kartu pengambilan + QR --}}
                @if (in_array($detail->status->value, ['confirmed', 'completed'], true))
                    <div class="glass sheen overflow-hidden wash-pine">
                        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kartu Pengambilan</p>
                                <p class="mt-1 font-display text-lg font-extrabold text-mountain-900 dark:text-white">Tunjukkan ke staff saat ambil alat</p>
                            </div>
                            <x-outdoor-icon name="bendera" class="h-8 w-8 text-pine-600 dark:text-pine-400" />
                        </div>

                        <div class="ticket-tear mx-6"></div>

                        <div class="flex flex-col items-center gap-4 px-6 py-6 sm:flex-row">
                            <div class="rounded-2xl bg-white p-3 shadow-lg ring-1 ring-mountain-200/60 dark:ring-white/10">
                                <x-qr-dummy :value="$detail->code" :size="132" />
                            </div>
                            <div class="min-w-0 flex-1 text-center sm:text-left">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:text-mist-400">Kode booking</p>
                                <p class="font-mono text-3xl font-extrabold tracking-widest text-mountain-900 dark:text-white">{{ $detail->code }}</p>
                                <p class="mt-2 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                                    Alat diambil <strong>{{ $detail->start_date->translatedFormat('d M Y') }}</strong>
                                    dan dikembalikan maksimal <strong>{{ $detail->end_date->translatedFormat('d M Y') }}</strong>.
                                    Bawa KTP/identitas saat pengambilan.
                                </p>
                                <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                                    <x-btn href="javascript:window.print()" variant="secondary" size="sm">
                                        <x-outdoor-icon name="daftar" class="h-4 w-4" /> Cetak Kartu
                                    </x-btn>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Rincian alat --}}
                <x-glass-card pad="p-5">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Alat yang Dipesan</h3>
                    <div class="mt-4 overflow-x-auto">
                        <table class="zebra w-full text-left text-sm">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider">Alat</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider">Jumlah</th>
                                    <th class="px-4 py-3 text-right text-[11px] font-bold uppercase tracking-wider">Harga / Hari</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detail->items as $item)
                                    <tr>
                                        <td class="px-4 py-3.5">
                                            <p class="font-semibold text-mountain-900 dark:text-white">{{ $item->equipment?->name ?? 'Alat terhapus' }}</p>
                                            <p class="mt-0.5 text-xs text-mountain-500 dark:text-mist-400">{{ $item->equipment?->category?->name ?? '-' }}</p>
                                        </td>
                                        <td class="px-4 py-3.5 font-semibold text-mountain-700 dark:text-mist-200">{{ $item->qty }} unit</td>
                                        <td class="px-4 py-3.5 text-right font-semibold text-mountain-700 dark:text-mist-200">Rp{{ number_format($item->unit_price) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-glass-card>

                {{-- Status perjalanan --}}
                <x-glass-card pad="p-5">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Status Perjalanan</h3>
                    <div class="mt-4">
                        @php
                            $steps = [
                                ['label' => 'Reservasi diajukan', 'note' => $detail->created_at->translatedFormat('d M Y H:i'), 'state' => 'done'],
                                [
                                    'label' => 'Menunggu konfirmasi staff',
                                    'note' => $detail->status->value === 'pending' ? 'Biasanya diproses pada jam operasional.' : 'Dikonfirmasi staff.',
                                    'state' => $detail->status->value === 'pending' ? 'current' : 'done',
                                ],
                                [
                                    'label' => 'Pembayaran',
                                    'note' => $detail->payment_status->value === 'paid' ? 'Lunas (sandbox).' : 'Belum dibayar.',
                                    'state' => match (true) {
                                        $detail->payment_status->value === 'paid' => 'done',
                                        $detail->status->value === 'pending' => 'current',
                                        default => 'todo',
                                    },
                                ],
                                [
                                    'label' => 'Pengambilan alat',
                                    'note' => 'Ambil di basecamp, tunjukkan kartu pengambilan.',
                                    'state' => match ($detail->status->value) {
                                        'confirmed' => 'current',
                                        'completed' => 'done',
                                        default => 'todo',
                                    },
                                ],
                                [
                                    'label' => 'Selesai',
                                    'note' => $detail->status->value === 'completed' ? 'Alat sudah dikembalikan. Terima kasih!' : 'Menunggu pengembalian alat.',
                                    'state' => $detail->status->value === 'completed' ? 'done' : 'todo',
                                ],
                            ];
                            if ($detail->status->value === 'cancelled') {
                                $steps[] = [
                                    'label' => 'Dibatalkan',
                                    'note' => $detail->cancellationRequest?->handled_note ?? 'Reservasi dibatalkan.',
                                    'state' => 'current',
                                ];
                            }
                        @endphp
                        <x-timeline :steps="$steps" />
                    </div>
                </x-glass-card>
            </div>

            <div class="space-y-5">
                {{-- Ringkasan biaya --}}
                <x-glass-card pad="p-5">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Ringkasan Biaya</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-mountain-600 dark:text-mist-300">Total sewa</dt>
                            <dd class="font-display text-lg font-extrabold text-mountain-900 dark:text-white">Rp{{ number_format($detail->total_price) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-mountain-600 dark:text-mist-300">Deposit</dt>
                            <dd class="font-semibold text-mountain-800 dark:text-mist-100">Rp{{ number_format($detail->deposit_total) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-white/50 pt-3 dark:border-white/10">
                            <dt class="text-mountain-600 dark:text-mist-300">Periode</dt>
                            <dd class="text-right font-semibold text-mountain-800 dark:text-mist-100">
                                {{ $detail->start_date->format('d M Y') }}<br>→ {{ $detail->end_date->format('d M Y') }}
                            </dd>
                        </div>
                    </dl>

                    @if ($detail->status->value === 'pending' && $detail->payment_status->value === 'unpaid')
                        <div class="mt-4">
                            <x-btn :href="route('user.reservation.payment', ['booking' => $detail->code])" variant="primary" class="w-full">
                                Lanjut Pembayaran
                            </x-btn>
                        </div>
                    @endif
                </x-glass-card>

                {{-- Kontak --}}
                <x-glass-card pad="p-5">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Data Kontak</h3>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex items-center gap-2.5">
                            <x-outdoor-icon name="pengguna" class="h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                            <span class="font-medium text-mountain-700 dark:text-mist-200">{{ $detail->contact_name }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-outdoor-icon name="kartu" class="h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                            <span class="font-medium text-mountain-700 dark:text-mist-200">{{ $detail->contact_phone }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-outdoor-icon name="bukutamu" class="h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                            <span class="break-all font-medium text-mountain-700 dark:text-mist-200">{{ $detail->contact_email }}</span>
                        </li>
                    </ul>
                </x-glass-card>

                {{-- Pembatalan --}}
                @if ($detail->cancellationRequest)
                    <x-glass-card pad="p-5">
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Pengajuan Pembatalan</h3>
                        <div class="mt-3 flex items-center gap-2">
                            <x-badge-status :status="$detail->cancellationRequest->status->value === 'pending' ? 'pending' : ($detail->cancellationRequest->status->value === 'approved' ? 'paid' : 'cancelled')"
                                            :label="$detail->cancellationRequest->status->label()" />
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">{{ $detail->cancellationRequest->reason }}</p>
                        @if ($detail->cancellationRequest->handled_note)
                            <p class="mt-2 text-sm text-mountain-600 dark:text-mist-300">
                                <span class="font-semibold">Catatan staff:</span> {{ $detail->cancellationRequest->handled_note }}
                            </p>
                        @endif
                        @if ($detail->cancellationRequest->refund_amount)
                            <p class="mt-2 text-sm font-semibold text-pine-700 dark:text-pine-300">
                                Refund: Rp{{ number_format($detail->cancellationRequest->refund_amount) }}
                            </p>
                        @endif
                    </x-glass-card>
                @elseif (in_array($detail->status->value, ['pending', 'confirmed'], true))
                    <x-glass-card pad="p-5">
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Ajukan Pembatalan</h3>
                        @php
                            $deadlineDays = (int) \App\Models\Setting::get('cancellation_deadline_days', '2');
                            $deadline = $detail->start_date->copy()->subDays($deadlineDays);
                            $deadlinePassed = now()->startOfDay()->gt($deadline->copy()->startOfDay());
                        @endphp
                        @if ($deadlinePassed)
                            <p class="mt-3 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                                Batas pengajuan pembatalan ({{ $deadline->translatedFormat('d M Y') }}) sudah terlewat.
                            </p>
                        @else
                            <p class="mt-2 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                                Pengajuan maksimal {{ $deadline->translatedFormat('d M Y') }} (H-{{ $deadlineDays }} sebelum tanggal sewa).
                            </p>
                            <form method="POST" action="{{ route('user.reservation.cancel', $detail->code) }}" class="mt-4 space-y-3">
                                @csrf
                                <div>
                                    <label for="cancel-reason" class="text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Alasan pembatalan</label>
                                    <textarea id="cancel-reason" name="reason" rows="3" required minlength="10" maxlength="1000"
                                              placeholder="Ceritakan alasan Anda..."
                                              class="input-glass mt-1.5 w-full text-sm">{{ old('reason') }}</textarea>
                                    @error('reason')
                                        <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <x-btn type="submit" variant="danger" size="sm"
                                       onclick="return confirm('Ajukan pembatalan reservasi {{ $detail->code }}?')">
                                    Ajukan Pembatalan
                                </x-btn>
                            </form>
                        @endif
                    </x-glass-card>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
