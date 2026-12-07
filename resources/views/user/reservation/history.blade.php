<x-app-layout :title="'Riwayat Sewa'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-glacier-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-glacier-300">
            <x-outdoor-icon name="daftar" class="h-3.5 w-3.5" /> Jejak penyewaan
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Riwayat Sewa</h2>
        <p class="mt-1.5 max-w-xl text-sm text-mountain-600 dark:text-mist-300">Semua reservasi yang pernah kamu ajukan, dari menunggu sampai selesai.</p>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Tab status --}}
        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $tab)
                <a href="{{ route('user.reservation.history', array_filter(['status' => $tab['value']])) }}"
                   @class([
                       'rounded-full px-4 py-2 text-sm font-bold transition',
                       'bg-gradient-to-br from-pine-700 to-pine-500 text-white shadow-md' => $tab['active'],
                       'border border-white/50 bg-white/55 text-mountain-700 hover:bg-white/85 dark:border-white/15 dark:bg-white/10 dark:text-mist-200 dark:hover:bg-white/20' => ! $tab['active'],
                   ])>
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>

        <div class="mt-5 space-y-4">
            @forelse ($bookings as $booking)
                <div class="glass sheen lift p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-mono text-lg font-extrabold tracking-wide text-mountain-900 dark:text-white">{{ $booking->code }}</p>
                                <x-badge-status :status="$booking->status->value" :label="$booking->status->label()" />
                                <x-badge-status :status="$booking->payment_status->value" :label="$booking->payment_status->label()" />
                                @if ($booking->cancellationRequest)
                                    <x-badge-status status="cancelled" :label="'Pembatalan: '.$booking->cancellationRequest->status->label()" />
                                @endif
                            </div>
                            <p class="mt-2 text-sm text-mountain-600 dark:text-mist-300">
                                <x-outdoor-icon name="kalender" class="mr-1 inline h-3.5 w-3.5 align-[-2px] text-glacier-600 dark:text-glacier-400" />
                                {{ $booking->start_date->translatedFormat('d M Y') }} — {{ $booking->end_date->translatedFormat('d M Y') }}
                            </p>
                            <p class="mt-1 truncate text-sm text-mountain-600 dark:text-mist-300">
                                {{ $booking->items->sum('qty') }} unit ·
                                {{ $booking->items->map(fn ($item) => $item->equipment?->name ?? 'Alat terhapus')->take(3)->join(', ') }}{{ $booking->items->count() > 3 ? ', …' : '' }}
                            </p>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            <p class="font-display text-lg font-extrabold text-pine-800 dark:text-glacier-300">Rp{{ number_format($booking->total_price) }}</p>
                            <div class="flex flex-wrap justify-end gap-2">
                                @if ($booking->status->value === 'pending' && $booking->payment_status->value === 'unpaid')
                                    <x-btn :href="route('user.reservation.payment', ['booking' => $booking->code])" variant="primary" size="sm">
                                        Bayar
                                    </x-btn>
                                @endif
                                @if (in_array($booking->status->value, ['confirmed', 'completed'], true))
                                    <x-btn :href="route('user.reservation.show', ['booking' => $booking->code])" variant="pine" size="sm">
                                        Kartu Pengambilan
                                    </x-btn>
                                @else
                                    <x-btn :href="route('user.reservation.show', ['booking' => $booking->code])" variant="secondary" size="sm">
                                        Detail
                                    </x-btn>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state title="Belum ada riwayat sewa"
                               message="Reservasi yang kamu ajukan akan tercatat di sini. Yuk, mulai dari katalog alat."
                               icon="carrier"
                               :href="route('public.catalog')"
                               label="Buka Katalog" />
            @endforelse
        </div>

        @if (method_exists($bookings, 'links'))
            <div class="mt-6">{{ $bookings->links() }}</div>
        @endif
    </div>
</x-app-layout>
