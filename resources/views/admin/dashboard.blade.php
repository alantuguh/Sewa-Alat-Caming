<x-panel-layout heading="Dashboard Admin" :title="'Dashboard Admin'">
    @php
        $roleLabels = [
            \App\Enums\Role::User->value => 'Pengguna',
            \App\Enums\Role::Staff->value => 'Staff',
            \App\Enums\Role::Admin->value => 'Admin',
        ];
        $roleTotal = max(1, $roles->sum());
    @endphp

    {{-- Banner sambutan --}}
    <div class="glass sheen relative overflow-hidden p-5 sm:p-6 wash-dusk">
        <span class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-dusk-400/25 blur-2xl" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-glacier-400/20 blur-2xl" aria-hidden="true"></span>

        <div class="relative flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-dusk-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-dusk-300">
                        <x-outdoor-icon name="perisai" class="h-3.5 w-3.5" /> {{ __('Manajemen basecamp') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-mountain-600 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-mist-300">
                        <x-outdoor-icon name="kalender" class="h-3.5 w-3.5" /> {{ __('Bulan Ini') }} ({{ now()->translatedFormat('F Y') }})
                    </span>
                </div>

                <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-mountain-900 sm:text-3xl dark:text-white">
                    {{ __('Selamat Datang,') }} {{ auth()->user()->name }}
                </h2>
                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                    {{ __('Kelola akun, pantau booking, dan arus pendapatan basecamp dalam satu tempat.') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <x-btn href="{{ route('admin.equipment.index') }}" variant="primary" size="sm">
                    <x-outdoor-icon name="carrier" class="h-4 w-4" /> {{ __('Kelola Alat') }}
                </x-btn>
                <x-btn href="{{ route('admin.user.index') }}" variant="secondary" size="sm">
                    <x-outdoor-icon name="grup" class="h-4 w-4" /> {{ __('Pengguna') }}
                </x-btn>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card title="Total Pengguna" :value="$stats['users']" icon="grup" tone="dusk" hint="Semua terdaftar" />
        <x-stat-card title="Staf Aktif" :value="$stats['staff']" icon="carrier" tone="pine" hint="Staff + manajemen" />
        <x-stat-card title="Total Booking" :value="$stats['bookings']" icon="kalender" tone="glacier" hint="Sepanjang waktu" />
        <x-stat-card title="Pendapatan" :value="'Rp' . number_format($stats['revenue'])" icon="dompet" tone="summit" hint="Pembayaran berhasil" />
    </div>

    {{-- Tabel aktivitas --}}
    <div class="mt-5">
        <x-glass-card pad="p-0" x-data="{ q: '', filter: 'semua' }">
            <div class="px-5 pt-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Booking Terbaru') }}</h3>
                        <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">{{ __('Transaksi sewa terakhir beserta statusnya') }}</p>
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
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-dusk-500 to-dusk-400 text-xs font-extrabold text-mountain-900 shadow-md">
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
                                    Belum ada booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-glass-card>
    </div>

    {{-- Rail bawah: sebaran akun + akses cepat --}}
    <div class="mt-5 grid items-start gap-5 sm:grid-cols-2">
        {{-- Sebaran akun --}}
        <x-glass-card pad="p-5">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Sebaran Akun</h3>
                <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">Berdasarkan total pengguna terdaftar</p>

                <ul class="mt-4 space-y-4">
                    @foreach ($roles as $role => $total)
                        @php
                            $percent = round(($total / $roleTotal) * 100);
                            $barColor = match ($role) {
                                \App\Enums\Role::Admin->value => 'from-dusk-500 to-dusk-400',
                                \App\Enums\Role::Staff->value => 'from-pine-700 to-pine-500',
                                default => 'from-glacier-400 to-glacier-600',
                            };
                        @endphp
                        <li>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-semibold text-mountain-800 dark:text-mist-100">{{ $roleLabels[$role] ?? ucfirst($role) }}</span>
                                <span class="font-display font-extrabold text-mountain-900 dark:text-white">{{ $total }} <span class="text-xs font-medium text-mountain-500 dark:text-mist-400">({{ $percent }}%)</span></span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white/60 dark:bg-white/10">
                                <div class="h-full rounded-full bg-gradient-to-r {{ $barColor }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-glass-card>

            {{-- Akses cepat --}}
            <x-glass-card pad="p-5" wash="wash-glacier">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Akses Cepat') }}</h3>
                <div class="mt-4 grid grid-cols-2 gap-2.5">
                    @foreach ([
                        ['href' => route('admin.category.index'), 'icon' => 'daftar', 'label' => 'Kategori'],
                        ['href' => route('admin.equipment.index'), 'icon' => 'carrier', 'label' => 'Alat'],
                        ['href' => route('admin.package.index'), 'icon' => 'kartu', 'label' => 'Paket'],
                        ['href' => route('admin.article.index'), 'icon' => 'bukutamu', 'label' => 'Artikel'],
                    ] as ['href' => $href, 'icon' => $icon, 'label' => $label])
                        <a href="{{ $href }}" class="group flex items-center gap-2 rounded-xl border border-white/50 bg-white/45 px-3 py-2.5 text-sm font-semibold text-mountain-800 transition hover:bg-white/75 dark:border-white/10 dark:bg-white/5 dark:text-mist-100 dark:hover:bg-white/10">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-pine-600/15 text-pine-700 dark:text-pine-300">
                                <x-outdoor-icon :name="$icon" class="h-3.5 w-3.5" />
                            </span>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </x-glass-card>
    </div>

    {{-- Grafik --}}
    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.7fr_1fr]">
        <x-chart-card
            title="Pendapatan harian"
            note="Pembayaran berhasil, 7 hari terakhir"
            type="line"
            :labels="$chart['labels']"
            :data="$chart['data']"
            label="Pendapatan"
            :config="['format' => 'currency', 'borderColor' => '#F59E0B']"
        />

        <x-glass-card pad="p-5">
            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Ringkasan Cepat</h3>
            <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">Angka utama bulan berjalan</p>

            <ul class="mt-4 space-y-3 text-sm">
                @foreach ([
                    ['icon' => 'grup', 'label' => 'Total pengguna', 'value' => $stats['users'], 'tone' => 'bg-dusk-500/15 text-dusk-700 dark:text-dusk-300'],
                    ['icon' => 'kalender', 'label' => 'Total booking', 'value' => $stats['bookings'], 'tone' => 'bg-glacier-500/15 text-glacier-700 dark:text-glacier-300'],
                    ['icon' => 'dompet', 'label' => 'Pendapatan', 'value' => 'Rp' . number_format($stats['revenue']), 'tone' => 'bg-pine-500/15 text-pine-700 dark:text-pine-300'],
                ] as ['icon' => $icon, 'label' => $label, 'value' => $value, 'tone' => $tone])
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-white/50 bg-white/45 px-3.5 py-2.5 dark:border-white/10 dark:bg-white/5">
                        <span class="flex items-center gap-2.5 font-semibold text-mountain-800 dark:text-mist-100">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg {{ $tone }}">
                                <x-outdoor-icon :name="$icon" class="h-3.5 w-3.5" />
                            </span>
                            {{ $label }}
                        </span>
                        <span class="font-display font-extrabold text-mountain-900 dark:text-white">{{ $value }}</span>
                    </li>
                @endforeach
            </ul>
        </x-glass-card>
    </div>
</x-panel-layout>
