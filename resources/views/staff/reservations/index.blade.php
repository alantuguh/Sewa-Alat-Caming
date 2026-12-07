<x-panel-layout heading="Reservasi" :title="'Manajemen Reservasi'">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Operasional</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Manajemen Reservasi</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Konfirmasi, tolak, atau tandai selesai booking yang masuk.</p>
        </div>
    </div>

    {{-- Tab status --}}
    <div class="mt-5 flex flex-wrap gap-2">
        @foreach ($tabs as $tab)
            <a href="{{ route('staff.reservation.index', array_filter(['status' => $tab['value'], 'q' => $q])) }}"
               @class([
                   'rounded-full px-4 py-2 text-sm font-bold transition',
                   'bg-gradient-to-br from-pine-700 to-pine-500 text-white shadow-md' => $tab['active'],
                   'border border-white/50 bg-white/55 text-mountain-700 hover:bg-white/85 dark:border-white/15 dark:bg-white/10 dark:text-mist-200 dark:hover:bg-white/20' => ! $tab['active'],
               ])>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('staff.reservation.index') }}" class="glass mt-4 flex flex-wrap items-end gap-3 p-4">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="min-w-[14rem] flex-1">
            <x-input-label for="q" :value="'Cari kode / nama peminjam'" />
            <x-text-input id="q" name="q" type="search" class="mt-1.5 block w-full" :value="$q" placeholder="mis. TK-ABC123" />
        </div>
        <div class="flex gap-2">
            <x-btn type="submit" variant="pine" size="sm">Cari</x-btn>
            <x-btn :href="route('staff.reservation.index')" variant="ghost" size="sm">Reset</x-btn>
        </div>
    </form>

    <div class="glass sheen mt-4 overflow-hidden">
        @if ($bookings->isEmpty())
            <x-empty-state title="Tidak ada reservasi" message="Belum ada booking yang cocok dengan filter ini." icon="kalender" :href="route('staff.reservation.index')" label="Lihat Semua" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Kode</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Peminjam</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Periode</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Total</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Bayar</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="px-5 py-4 font-mono text-sm font-bold text-mountain-900 dark:text-white">{{ $booking->code }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-mountain-800 dark:text-mist-100">{{ $booking->contact_name }}</p>
                                    <p class="mt-0.5 text-xs text-mountain-500 dark:text-mist-400">{{ $booking->user?->name ?? '-' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-mountain-600 dark:text-mist-300">
                                    {{ $booking->start_date->format('d M Y') }} → {{ $booking->end_date->format('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-mountain-700 dark:text-mist-200">Rp{{ number_format($booking->total_price) }}</td>
                                <td class="px-5 py-4"><x-badge-status :status="$booking->status->value" :label="$booking->status->label()" /></td>
                                <td class="px-5 py-4"><x-badge-status :status="$booking->payment_status->value" :label="$booking->payment_status->label()" /></td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('staff.reservation.show', $booking->code) }}" class="link-forest text-sm font-bold">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/40 px-5 py-4 dark:border-white/10">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
