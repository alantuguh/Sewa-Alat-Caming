<x-app-layout :title="'Dashboard'">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Banner sambutan --}}
        <div class="glass sheen relative overflow-hidden p-5 sm:p-6 wash-summit">
            <span class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-glacier-400/25 blur-2xl" aria-hidden="true"></span>
            <span class="pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-dusk-400/20 blur-2xl" aria-hidden="true"></span>

            <div class="relative flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-glacier-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-glacier-300">
                            <x-outdoor-icon name="kompas" class="h-3.5 w-3.5" /> {{ __('Basecamp pribadi') }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-mountain-600 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-mist-300">
                            <x-outdoor-icon name="kalender" class="h-3.5 w-3.5" /> {{ now()->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-mountain-900 sm:text-3xl dark:text-white">
                        {{ __('Selamat Datang,') }} {{ $user->name }}
                    </h2>
                    <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                        {{ __('Ringkasan penyewaanmu — reservasi, alat yang sedang di tangan, dan jejak petualangan semuanya tercatat di sini.') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <x-btn href="{{ route('user.reservation.form') }}" variant="primary" size="sm">
                        <x-outdoor-icon name="kalender" class="h-4 w-4" /> {{ __('Buat Reservasi') }}
                    </x-btn>
                    <x-btn href="{{ route('user.reservation.history') }}" variant="secondary" size="sm">
                        <x-outdoor-icon name="daftar" class="h-4 w-4" /> {{ __('Riwayat Sewa') }}
                    </x-btn>
                </div>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card title="Total Penyewaan" :value="$stats['total']" icon="kartu" tone="glacier" hint="Sepanjang waktu" />
            <x-stat-card title="Sewa Mendatang" :value="$stats['upcoming']" icon="kalender" tone="dusk" hint="Siap berangkat" />
            <x-stat-card title="Sedang Berjalan" :value="$stats['ongoing']" icon="tenda" tone="pine" hint="Alat sedang di tangan" />
            <x-stat-card title="Selesai" :value="$stats['completed']" icon="puncak" tone="summit" hint="Jejak tuntas" />
        </div>

        {{-- Tabel aktivitas + rail kanan --}}
        <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.7fr_1fr]">
            <x-glass-card pad="p-0" x-data="{ q: '', filter: 'semua' }">
                <div class="px-5 pt-5">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Aktivitas Terbaru') }}</h3>
                            <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">{{ __('Reservasi terakhir yang kamu buat') }}</p>
                        </div>
                        <a href="{{ route('user.reservation.history') }}" class="link-forest text-xs font-bold">{{ __('Lihat semua') }}</a>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2.5 pb-4">
                        <div class="relative w-full shrink-0 sm:w-56">
                            <x-outdoor-icon name="kompas" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-mountain-400 dark:text-mist-500" />
                            <input type="search" x-model="q" placeholder="Cari reservasi..."
                                   class="input-glass !py-2 !pl-9 !text-sm" aria-label="Cari reservasi">
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ([
                                'semua' => 'Semua',
                                'pending' => 'Menunggu',
                                'confirmed' => 'Dikonfirmasi',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ] as $key => $label)
                                <button type="button" class="chip" :class="filter === '{{ $key }}' && 'is-active'" @click="filter = '{{ $key }}'">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead>
                            <tr class="border-t border-white/60 text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:border-white/10 dark:text-mist-400">
                                <th class="px-5 py-3">{{ __('Kode') }}</th>
                                <th class="px-5 py-3">{{ __('Periode') }}</th>
                                <th class="px-5 py-3">{{ __('Total') }}</th>
                                <th class="px-5 py-3">{{ __('Status') }}</th>
                                <th class="px-5 py-3 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/60 dark:divide-white/10">
                            @forelse ($recentBookings as $booking)
                                <tr class="transition hover:bg-white/50 dark:hover:bg-white/5"
                                    data-status="{{ $booking->status->value }}"
                                    data-search="{{ strtolower($booking->code . ' ' . $booking->start_date->format('d M Y') . ' ' . $booking->end_date->format('d M Y') . ' ' . $booking->status->label()) }}"
                                    x-show="(filter === 'semua' || $el.dataset.status === filter) && $el.dataset.search.includes(q.trim().toLowerCase())">
                                    <td class="px-5 py-3.5">
                                        <span class="font-mono text-sm font-bold text-mountain-900 dark:text-white">{{ $booking->code }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-mountain-700 dark:text-mist-200">
                                        {{ $booking->start_date->format('d M Y') }}
                                        <span class="mx-1 text-mountain-400 dark:text-mist-500">→</span>
                                        {{ $booking->end_date->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-mountain-800 dark:text-mist-100">
                                        Rp{{ number_format($booking->total_price) }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <x-badge-status :status="$booking->status->value" />
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('user.reservation.show', $booking) }}"
                                           class="btn btn-secondary btn-sm">{{ __('Detail') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-sm text-mountain-600 dark:text-mist-300">
                                        <x-outdoor-icon name="kalender" class="mx-auto h-6 w-6 text-pine-600 dark:text-pine-400" />
                                        <p class="mt-2 font-semibold">{{ __('Belum ada reservasi — mulai rencanakan pendakianmu.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-glass-card>

            <div class="space-y-5">
                {{-- Reservasi mendatang --}}
                <x-glass-card pad="p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Reservasi Mendatang') }}</h3>
                        @if ($nextBooking)
                            <span class="rounded-full bg-pine-100 px-2.5 py-0.5 text-[11px] font-extrabold text-pine-800 dark:bg-pine-500/15 dark:text-pine-300">
                                {{ (int) now()->startOfDay()->diffInDays($nextBooking->start_date->copy()->startOfDay()) }} hari lagi
                            </span>
                        @endif
                    </div>

                    @if ($nextBooking)
                        <div class="mt-4 rounded-xl border border-white/50 bg-white/45 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-sm font-bold text-mountain-900 dark:text-white">{{ $nextBooking->code }}</span>
                                <x-badge-status :status="$nextBooking->status->value" />
                            </div>
                            <p class="mt-2 text-sm text-mountain-700 dark:text-mist-200">
                                <x-outdoor-icon name="kalender" class="mr-1 inline h-3.5 w-3.5 text-glacier-600 dark:text-glacier-400" />
                                {{ $nextBooking->start_date->format('d M Y') }} → {{ $nextBooking->end_date->format('d M Y') }}
                            </p>
                            <p class="mt-1 text-sm font-semibold text-mountain-800 dark:text-mist-100">
                                Rp{{ number_format($nextBooking->total_price) }}
                            </p>
                            <a href="{{ route('user.reservation.show', $nextBooking) }}" class="btn btn-secondary btn-sm mt-3 w-full">
                                {{ __('Lihat Detail') }}
                            </a>
                        </div>
                    @else
                        <div class="mt-4 rounded-xl border border-dashed border-white/60 bg-white/40 px-4 py-6 text-center text-sm text-mountain-600 dark:border-white/10 dark:bg-white/5 dark:text-mist-300">
                            <x-outdoor-icon name="gunung" class="mx-auto h-6 w-6 text-pine-600 dark:text-pine-400" />
                            <p class="mt-2 font-semibold">{{ __('Belum ada rencana berikutnya.') }}</p>
                            <a href="{{ route('user.reservation.form') }}" class="btn btn-primary btn-sm mt-3">
                                {{ __('Buat Reservasi') }}
                            </a>
                        </div>
                    @endif
                </x-glass-card>

                {{-- Tips jalur --}}
                <x-glass-card pad="p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">{{ __('Tips jalur') }}</p>
                    <ul class="mt-3 space-y-3 text-sm text-mountain-700 dark:text-mist-200">
                        @foreach ([
                            ['icon' => 'kalender', 'text' => 'Pesan H-2 supaya alat tidak dipakai orang lain.'],
                            ['icon' => 'dompet', 'text' => 'Deposit kembali penuh kalau alat dikembalikan mulus.'],
                            ['icon' => 'lampu', 'text' => 'Ambil alat pagi hari, lebih lega di basecamp.'],
                        ] as ['icon' => $icon, 'text' => $text])
                            <li class="flex items-start gap-2.5">
                                <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-dusk-500/15 text-dusk-600 dark:text-dusk-400">
                                    <x-outdoor-icon :name="$icon" class="h-3.5 w-3.5" />
                                </span>
                                {{ $text }}
                            </li>
                        @endforeach
                    </ul>
                </x-glass-card>
            </div>
        </div>
    </div>
</x-app-layout>
