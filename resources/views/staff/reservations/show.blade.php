<x-panel-layout heading="Detail Reservasi" :title="'Reservasi '.$detail->code">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('staff.reservation.index') }}" class="link-forest text-sm font-semibold">← Kembali ke daftar reservasi</a>

        <div class="flex flex-wrap gap-2">
            @if ($detail->status->value === 'pending')
                <form method="POST" action="{{ route('staff.reservation.confirm', $detail->code) }}">
                    @csrf
                    <x-btn type="submit" variant="primary" size="sm">Konfirmasi Booking</x-btn>
                </form>
                <form method="POST" action="{{ route('staff.reservation.reject', $detail->code) }}"
                      onsubmit="return confirm('Tolak booking {{ $detail->code }}? Status menjadi Dibatalkan.')">
                    @csrf
                    <x-btn type="submit" variant="danger" size="sm">Tolak</x-btn>
                </form>
            @elseif ($detail->status->value === 'confirmed')
                <a href="#laporan-kondisi" class="btn btn-pine btn-sm">Isi Laporan Kondisi &amp; Selesai</a>
            @endif
        </div>
    </div>

    {{-- Pengajuan pembatalan menunggu keputusan --}}
    @if ($detail->pendingCancellation)
        <div class="glass sheen mb-5 p-5 wash-summit">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Pengajuan Pembatalan</p>
                    <p class="mt-2 text-sm leading-relaxed text-mountain-700 dark:text-mist-200">
                        <span class="font-semibold">{{ $detail->pendingCancellation->user?->name ?? 'Peminjam' }}</span>
                        — {{ $detail->pendingCancellation->reason }}
                    </p>
                    @php
                        $deadlineDays = (int) \App\Models\Setting::get('cancellation_deadline_days', '2');
                        $deadline = $detail->start_date->copy()->subDays($deadlineDays);
                        $deadlinePassed = now()->startOfDay()->gt($deadline->copy()->startOfDay());
                    @endphp
                    <p class="mt-2 text-xs font-semibold {{ $deadlinePassed ? 'text-rose-600 dark:text-rose-400' : 'text-mountain-500 dark:text-mist-400' }}">
                        Batas pembatalan: {{ $deadline->translatedFormat('d M Y') }} (H-{{ $deadlineDays }}) —
                        {{ $deadlinePassed ? 'sudah terlewat' : 'masih dalam batas' }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('staff.reservation.cancel.approve', $detail->code) }}"
                          onsubmit="return confirm('Setujui pembatalan {{ $detail->code }}? Booking menjadi Dibatalkan.')">
                        @csrf
                        <input type="hidden" name="handled_note" value="Memenuhi batas pembatalan, disetujui.">
                        <x-btn type="submit" variant="pine" size="sm">Setujui</x-btn>
                    </form>
                    <form method="POST" action="{{ route('staff.reservation.cancel.reject', $detail->code) }}">
                        @csrf
                        <input type="hidden" name="handled_note" value="Pengajuan pembatalan tidak dapat disetujui.">
                        <x-btn type="submit" variant="danger" size="sm">Tolak</x-btn>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Verifikasi pembayaran menunggu --}}
    @php
        $pendingPayments = $detail->payments->where('status', 'pending');
    @endphp

    @if ($pendingPayments->isNotEmpty())
        <div class="glass sheen mb-5 p-5 wash-summit">
            <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Pembayaran Menunggu Verifikasi</p>

            @foreach ($pendingPayments as $payment)
                <div class="mt-3 flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-white/60 bg-white/50 p-4 dark:border-white/10 dark:bg-white/5">
                    <div class="min-w-0">
                        <p class="font-display font-bold text-mountain-900 dark:text-white">
                            {{ $payment->method->label() }} — Rp{{ number_format($payment->amount) }}
                        </p>
                        <p class="mt-1 text-xs text-mountain-500 dark:text-mist-400">
                            Dicatat {{ $payment->created_at->translatedFormat('d M Y H:i') }}
                            @if ($payment->notes) · {{ $payment->notes }} @endif
                        </p>
                        @if ($payment->proofUrl())
                            <img src="{{ $payment->proofUrl() }}" alt="Bukti transfer {{ $payment->id }}"
                                 class="mt-3 max-h-64 max-w-full rounded-xl border border-white/60 object-contain dark:border-white/10"
                                 loading="lazy">
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('staff.payment.verify', $payment->id) }}"
                              onsubmit="return confirm('Verifikasi pembayaran Rp{{ number_format($payment->amount) }} dan konfirmasi booking?')">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Verifikasi &amp; Konfirmasi</button>
                        </form>
                        <button type="button" class="btn btn-danger btn-sm"
                                x-data x-on:click="document.getElementById('reject-payment-{{ $payment->id }}').classList.toggle('hidden')">
                            Tolak
                        </button>
                    </div>
                </div>
                <form id="reject-payment-{{ $payment->id }}" method="POST" action="{{ route('staff.payment.reject', $payment->id) }}" class="hidden mt-2">
                    @csrf
                    <label class="block text-xs font-semibold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Alasan penolakan</label>
                    <input type="text" name="reason" required minlength="5" maxlength="500"
                           placeholder="Mis. nominal tidak sesuai, foto buram"
                           class="field mt-1">
                    <button type="submit" class="btn btn-danger btn-sm mt-2">Kirim Penolakan</button>
                </form>
            @endforeach
        </div>
    @endif

    {{-- Kode + status --}}
    <div class="glass sheen flex flex-wrap items-center justify-between gap-4 p-5 wash-pine">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kode booking</p>
            <p class="mt-1 font-mono text-2xl font-extrabold text-mountain-900 dark:text-white">{{ $detail->code }}</p>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
                Dibuat {{ $detail->created_at->translatedFormat('d M Y H:i') }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-badge-status :status="$detail->status->value" :label="$detail->status->label()" />
            <x-badge-status :status="$detail->payment_status->value" :label="$detail->payment_status->label()" />
        </div>
    </div>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.4fr_1fr]">
        <div class="space-y-5">
            {{-- Item alat --}}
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

            {{-- Laporan kondisi alat --}}
            @if ($detail->status->value === 'confirmed')
                <x-glass-card pad="p-5" id="laporan-kondisi">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Laporan Kondisi Alat saat Pengembalian</h3>
                    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
                        Pastikan kondisi tiap alat terisi sebelum menandai booking selesai.
                    </p>
                    <form method="POST" action="{{ route('staff.reservation.complete', $detail->code) }}" class="mt-4 space-y-4">
                        @csrf
                        @foreach ($detail->items as $item)
                            <div class="rounded-2xl border border-white/60 bg-white/50 p-4 dark:border-white/10 dark:bg-white/5">
                                <p class="text-sm font-bold text-mountain-900 dark:text-white">
                                    {{ $item->equipment?->name ?? 'Alat terhapus' }}
                                    <span class="font-medium text-mountain-500 dark:text-mist-400">({{ $item->qty }} unit)</span>
                                </p>
                                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                    <div>
                                        <label class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kondisi</label>
                                        <select name="reports[{{ $item->equipment_id }}][condition]"
                                                class="input-glass mt-1.5 w-full text-sm"
                                                onchange="var fee=document.getElementById('fee-{{ $item->equipment_id }}'); fee.value = this.value==='good' ? 0 : {{ (int) ($item->equipment?->replacement_cost ?? 0) }};">
                                            <option value="good">Baik</option>
                                            <option value="damaged">Rusak</option>
                                            <option value="lost">Hilang</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Jumlah terdampak</label>
                                        <input type="number" name="reports[{{ $item->equipment_id }}][qty]" min="1" max="{{ $item->qty }}" value="{{ $item->qty }}"
                                               class="input-glass mt-1.5 w-full text-sm">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Biaya ganti (Rp)</label>
                                        <input type="number" id="fee-{{ $item->equipment_id }}" name="reports[{{ $item->equipment_id }}][replacement_fee]" min="0" value="0"
                                               class="input-glass mt-1.5 w-full text-sm">
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Catatan (opsional)</label>
                                    <input type="text" name="reports[{{ $item->equipment_id }}][note]" maxlength="1000"
                                           placeholder="Mis. batang tenda patah satu."
                                           class="input-glass mt-1.5 w-full text-sm">
                                </div>
                            </div>
                        @endforeach
                        <div class="flex flex-wrap gap-2">
                            <x-btn type="submit" variant="pine"
                                   onclick="return confirm('Tandai booking {{ $detail->code }} sebagai selesai dengan laporan kondisi ini?')">
                                Simpan Laporan &amp; Tandai Selesai
                            </x-btn>
                        </div>
                    </form>
                </x-glass-card>
            @elseif ($detail->status->value === 'completed' && $detail->conditionReports->isNotEmpty())
                <x-glass-card pad="p-5">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Laporan Kondisi Alat</h3>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($detail->conditionReports as $report)
                            <li class="rounded-xl border border-white/50 bg-white/45 px-4 py-3 dark:border-white/10 dark:bg-white/5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-semibold text-mountain-900 dark:text-white">
                                        {{ $report->equipment?->name ?? 'Alat terhapus' }}
                                        <span class="font-medium text-mountain-500 dark:text-mist-400">({{ $report->qty }} unit)</span>
                                    </p>
                                    <x-badge-status :status="$report->equipment_condition->value === 'good' ? 'paid' : ($report->equipment_condition->value === 'damaged' ? 'pending' : 'cancelled')"
                                                    :label="$report->equipment_condition->label()" />
                                </div>
                                @if ($report->note)
                                    <p class="mt-1.5 text-xs text-mountain-600 dark:text-mist-300">{{ $report->note }}</p>
                                @endif
                                @if ($report->replacement_fee)
                                    <p class="mt-1 text-xs font-semibold text-rose-600 dark:text-rose-400">Biaya ganti: Rp{{ number_format($report->replacement_fee) }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </x-glass-card>
            @endif

            {{-- Checklist serah terima --}}
            @if ($detail->checklist)
                <x-glass-card pad="p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Checklist Serah Terima</h3>
                        <x-badge-status :status="$detail->checklist->checked_at ? 'paid' : 'pending'"
                                        :label="$detail->checklist->checked_at ? 'Diperiksa '.$detail->checklist->checked_at->translatedFormat('d M Y H:i') : 'Belum diperiksa'" />
                    </div>
                    <ul class="mt-4 space-y-2 text-sm text-mountain-700 dark:text-mist-200">
                        @foreach (\Illuminate\Support\Arr::wrap($detail->checklist->items) as $label)
                            <li class="flex items-start gap-2.5">
                                <x-outdoor-icon name="cek" class="mt-0.5 h-4 w-4 shrink-0 text-pine-600 dark:text-pine-400" />
                                <span>{{ $label }}</span>
                            </li>
                        @endforeach
                    </ul>
                </x-glass-card>
            @endif

            {{-- Pembayaran --}}
            <x-glass-card pad="p-5">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Riwayat Pembayaran</h3>
                @if ($detail->payments->isEmpty())
                    <p class="mt-3 text-sm text-mountain-600 dark:text-mist-300">Belum ada pembayaran tercatat.</p>
                @else
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($detail->payments as $payment)
                            <li class="rounded-xl border border-white/50 bg-white/45 px-4 py-3 dark:border-white/10 dark:bg-white/5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-mountain-900 dark:text-white">
                                            {{ $payment->provider_ref ?? '-' }} · {{ $payment->method->label() }}
                                        </p>
                                        <p class="text-xs text-mountain-500 dark:text-mist-400">{{ $payment->created_at->translatedFormat('d M Y H:i') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-display font-extrabold text-mountain-900 dark:text-white">Rp{{ number_format($payment->amount) }}</p>
                                        <x-badge-status :status="$payment->status->value" class="mt-1" />
                                    </div>
                                </div>
                                @if ($payment->proofUrl())
                                    <img src="{{ $payment->proofUrl() }}" alt="Bukti transfer {{ $payment->id }}"
                                         class="mt-3 max-h-64 max-w-full rounded-xl border border-white/60 object-contain dark:border-white/10"
                                         loading="lazy">
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-glass-card>
        </div>

        <div class="space-y-5">
            {{-- Ringkasan --}}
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
            </x-glass-card>

            {{-- Peminjam --}}
            <x-glass-card pad="p-5">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Data Peminjam</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex items-start gap-2.5">
                        <x-outdoor-icon name="pengguna" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                        <span>
                            <span class="block font-semibold text-mountain-900 dark:text-white">{{ $detail->contact_name }}</span>
                            <span class="block text-xs text-mountain-500 dark:text-mist-400">Akun: {{ $detail->user?->name ?? '-' }} ({{ $detail->user?->email ?? '-' }})</span>
                        </span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <x-outdoor-icon name="kartu" class="h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                        <span class="font-medium text-mountain-700 dark:text-mist-200">{{ $detail->contact_phone }}</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <x-outdoor-icon name="bukutamu" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                        <span class="break-all font-medium text-mountain-700 dark:text-mist-200">{{ $detail->contact_email }}</span>
                    </li>
                </ul>
            </x-glass-card>
        </div>
    </div>
</x-panel-layout>
