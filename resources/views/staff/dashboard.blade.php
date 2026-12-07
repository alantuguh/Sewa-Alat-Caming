<x-panel-layout heading="Dashboard Staff" :title="'Dashboard Staff'">
    @php $todayLabel = now()->translatedFormat('l, d F Y'); @endphp

    {{-- Banner sambutan --}}
    <div class="glass sheen relative overflow-hidden p-5 sm:p-6 wash-pine">
        <span class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-pine-400/25 blur-2xl" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-glacier-400/20 blur-2xl" aria-hidden="true"></span>

        <div class="relative flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-pine-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-pine-300">
                        <x-outdoor-icon name="carrier" class="h-3.5 w-3.5" /> {{ __('Operasional hari ini') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-mountain-600 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-mist-300">
                        <x-outdoor-icon name="kalender" class="h-3.5 w-3.5" /> {{ $todayLabel }}
                    </span>
                </div>

                <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-mountain-900 sm:text-3xl dark:text-white">
                    {{ __('Selamat Datang,') }} {{ auth()->user()->name }}
                </h2>
                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                    {{ __('Pantau booking masuk, konfirmasi penyewa, dan jadwal serah terima alat hari ini.') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <x-btn href="{{ route('staff.reservation.index') }}" variant="primary" size="sm">
                    <x-outdoor-icon name="kalender" class="h-4 w-4" /> {{ __('Lihat Reservasi') }}
                </x-btn>
                <x-btn href="{{ route('staff.reservation.index', ['status' => 'pending']) }}" variant="secondary" size="sm">
                    <x-outdoor-icon name="lampu" class="h-4 w-4" /> {{ __('Perlu Konfirmasi') }}
                </x-btn>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card title="Mulai Hari Ini" :value="$stats['start_today']" icon="kalender" tone="pine" hint="Booking mulai sewa" />
        <x-stat-card title="Menunggu" :value="$stats['pending']" icon="lampu" tone="dusk" hint="Perlu konfirmasi" />
        <x-stat-card title="Ambil Hari Ini" :value="$stats['pickups']" icon="kartu" tone="glacier" hint="Serah terima" />
        <x-stat-card title="Kembali Hari Ini" :value="$stats['returns']" icon="panah" tone="summit" hint="Pengembalian alat" />
    </div>

    {{-- Tabel aktivitas + rail kanan --}}
    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.7fr_1fr]">
        <x-glass-card pad="p-0" x-data="{ q: '', filter: 'semua' }">
            <div class="px-5 pt-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Aktivitas Terbaru') }}</h3>
                        <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">{{ __('Booking masuk beserta status konfirmasinya') }}</p>
                    </div>
                    <a href="{{ route('staff.reservation.index') }}" class="link-forest text-xs font-bold">{{ __('Lihat semua') }}</a>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2.5 pb-4">
                    <div class="relative w-full shrink-0 sm:w-56">
                        <x-outdoor-icon name="kompas" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-mountain-400 dark:text-mist-500" />
                        <input type="search" x-model="q" placeholder="Cari booking..."
                               class="input-glass !py-2 !pl-9 !text-sm" aria-label="Cari booking">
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
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead>
                        <tr class="border-t border-white/60 text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:border-white/10 dark:text-mist-400">
                            <th class="px-5 py-3">{{ __('Penyewa') }}</th>
                            <th class="px-5 py-3">{{ __('Kode') }}</th>
                            <th class="px-5 py-3">{{ __('Periode') }}</th>
                            <th class="px-5 py-3">{{ __('Status') }}</th>
                            <th class="px-5 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/60 dark:divide-white/10">
                        @forelse ($recentBookings as $booking)
                            <tr class="transition hover:bg-white/50 dark:hover:bg-white/5"
                                data-status="{{ $booking->status->value }}"
                                data-search="{{ strtolower($booking->code . ' ' . $booking->user?->name . ' ' . $booking->user?->email . ' ' . $booking->start_date->format('d M Y') . ' ' . $booking->end_date->format('d M Y') . ' ' . $booking->status->label()) }}"
                                x-show="(filter === 'semua' || $el.dataset.status === filter) && $el.dataset.search.includes(q.trim().toLowerCase())">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-pine-600 to-glacier-500 text-xs font-extrabold text-white shadow-md">
                                            {{ strtoupper(substr($booking->user?->name ?? '?', 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-mountain-900 dark:text-white">{{ $booking->user?->name ?? '-' }}</p>
                                            <p class="truncate text-xs text-mountain-500 dark:text-mist-400">{{ $booking->contact_phone ?: ($booking->user?->email ?? '-') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-mono text-sm font-bold text-mountain-900 dark:text-white">{{ $booking->code }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-mountain-700 dark:text-mist-200">
                                    {{ $booking->start_date->format('d M') }}
                                    <span class="mx-1 text-mountain-400 dark:text-mist-500">→</span>
                                    {{ $booking->end_date->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-badge-status :status="$booking->status->value" />
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('staff.reservation.show', $booking) }}"
                                       class="btn btn-secondary btn-sm">{{ __('Detail') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-mountain-600 dark:text-mist-300">
                                    Belum ada booking masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-glass-card>

        <div class="space-y-5">
            {{-- Menunggu konfirmasi --}}
            <x-glass-card pad="p-5">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Menunggu Konfirmasi') }}</h3>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('staff.reservation.index', ['status' => 'pending']) }}" class="link-forest text-xs font-bold">{{ __('Lihat semua') }}</a>
                        <span class="rounded-full bg-dusk-100 px-2.5 py-0.5 text-[11px] font-extrabold text-dusk-800 dark:bg-dusk-500/15 dark:text-dusk-300">
                            {{ $pendingBookings->count() }}
                        </span>
                    </div>
                </div>

                @if ($pendingBookings->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-white/60 bg-white/40 px-4 py-6 text-center text-sm text-mountain-600 dark:border-white/10 dark:bg-white/5 dark:text-mist-300">
                        <x-outdoor-icon name="cek" class="mx-auto h-6 w-6 text-pine-600 dark:text-pine-400" />
                        <p class="mt-2 font-semibold">{{ __('Antrean kosong — semua beres!') }}</p>
                    </div>
                @else
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($pendingBookings as $booking)
                            <li>
                                <a href="{{ route('staff.reservation.show', $booking) }}"
                                   class="block rounded-xl border border-white/50 bg-white/45 px-3.5 py-3 transition hover:bg-white/70 dark:border-white/10 dark:bg-white/5 dark:hover:bg-white/10">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-sm font-bold text-mountain-900 dark:text-white">{{ $booking->code }}</span>
                                        <x-badge-status :status="$booking->status->value" />
                                    </div>
                                    <p class="mt-1 truncate text-xs text-mountain-600 dark:text-mist-300">
                                        {{ $booking->user?->name ?? '-' }} · {{ $booking->start_date->format('d M') }} → {{ $booking->end_date->format('d M') }}
                                    </p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-glass-card>

            {{-- Jadwal hari ini --}}
            <x-glass-card pad="p-5" wash="wash-glacier">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Jadwal Hari Ini') }}</h3>
                <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">{{ $todayLabel }}</p>

                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ([
                        ['icon' => 'kartu', 'label' => 'Ambil alat', 'value' => $stats['pickups'], 'tone' => 'bg-pine-500/15 text-pine-700 dark:text-pine-300'],
                        ['icon' => 'panah', 'label' => 'Kembali alat', 'value' => $stats['returns'], 'tone' => 'bg-glacier-500/15 text-glacier-700 dark:text-glacier-300'],
                        ['icon' => 'kalender', 'label' => 'Mulai sewa', 'value' => $stats['start_today'], 'tone' => 'bg-dusk-500/15 text-dusk-700 dark:text-dusk-300'],
                    ] as ['icon' => $icon, 'label' => $label, 'value' => $value, 'tone' => $tone])
                        <li class="flex items-center justify-between gap-3 rounded-xl border border-white/50 bg-white/45 px-3.5 py-2.5 dark:border-white/10 dark:bg-white/5">
                            <span class="flex items-center gap-2.5 font-semibold text-mountain-800 dark:text-mist-100">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg {{ $tone }}">
                                    <x-outdoor-icon :name="$icon" class="h-3.5 w-3.5" />
                                </span>
                                {{ $label }}
                            </span>
                            <span class="font-display text-lg font-extrabold text-mountain-900 dark:text-white">{{ $value }}</span>
                        </li>
                    @endforeach
                </ul>
            </x-glass-card>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="mt-5">
        <x-chart-card
            title="Booking masuk"
            note="Jumlah booking yang mulai sewa, 7 hari terakhir"
            type="bar"
            :labels="$chart['labels']"
            :data="$chart['data']"
            label="Booking"
            :config="['color' => '#1F7A4D']"
        />
    </div>
</x-panel-layout>
