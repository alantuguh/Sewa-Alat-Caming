<x-panel-layout heading="Dashboard Sistem" :title="'Dashboard Sistem'">
    {{-- Banner sambutan --}}
    <div class="glass sheen relative overflow-hidden p-5 sm:p-6 wash-summit">
        <span class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-glacier-400/25 blur-2xl" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-16 left-1/3 h-36 w-36 rounded-full bg-pine-400/20 blur-2xl" aria-hidden="true"></span>

        <div class="relative flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-glacier-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-glacier-300">
                        <x-outdoor-icon name="mahkota" class="h-3.5 w-3.5" /> {{ __('Kontrol puncak sistem') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-mountain-600 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-mist-300">
                        <x-outdoor-icon name="kalender" class="h-3.5 w-3.5" /> {{ now()->translatedFormat('d F Y') }}
                    </span>
                </div>

                <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-mountain-900 sm:text-3xl dark:text-white">
                    {{ __('Selamat Datang,') }} {{ auth()->user()->name }}
                </h2>
                <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                    {{ __('Pantau seluruh akun, booking, keuangan, dan jejak log aktivitas sistem.') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <x-btn href="{{ route('admin.log.index') }}" variant="primary" size="sm">
                    <x-outdoor-icon name="daftar" class="h-4 w-4" /> {{ __('Log Aktivitas') }}
                </x-btn>
                <x-btn href="{{ route('admin.settings.edit') }}" variant="secondary" size="sm">
                    <x-outdoor-icon name="kursi" class="h-4 w-4" /> {{ __('Pengaturan') }}
                </x-btn>
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card title="Total Akun" :value="$stats['accounts']" icon="grup" tone="summit" hint="Semua role" />
        <x-stat-card title="Total Booking" :value="$stats['bookings']" icon="kalender" tone="pine" hint="Seluruh transaksi sewa" />
        <x-stat-card title="Pendapatan" :value="'Rp' . number_format($stats['revenue'])" icon="dompet" tone="dusk" hint="Pembayaran berhasil" />
        <x-stat-card title="Log Aktivitas" :value="$stats['logs']" icon="daftar" tone="glacier" hint="Jejak sistem" />
    </div>

    {{-- Tabel log + rail kanan --}}
    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.7fr_1fr]">
        <x-glass-card pad="p-0" x-data="{ q: '', filter: 'semua' }">
            <div class="px-5 pt-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Aktivitas Terbaru') }}</h3>
                        <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">{{ __('Jejak aksi penting di seluruh sistem') }}</p>
                    </div>
                    <a href="{{ route('admin.log.index') }}" class="link-forest text-xs font-bold">{{ __('Lihat semua') }}</a>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2.5 pb-4">
                <div class="relative w-full shrink-0 sm:w-56">
                    <x-outdoor-icon name="kompas" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-mountain-400 dark:text-mist-500" />
                    <input type="search" x-model="q" placeholder="Cari aktivitas..."
                           class="input-glass !py-2 !pl-9 !text-sm" aria-label="Cari aktivitas">
                </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ([
                            'semua' => 'Semua',
                            'user' => 'Pengguna',
                            'staff' => 'Staff',
                            'admin' => 'Admin',
                            'sistem' => 'Sistem',
                        ] as $key => $label)
                            <button type="button" class="chip" :class="filter === '{{ $key }}' && 'is-active'" @click="filter = '{{ $key }}'">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead>
                        <tr class="border-t border-white/60 text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:border-white/10 dark:text-mist-400">
                            <th class="px-5 py-3">{{ __('Aktor') }}</th>
                            <th class="px-5 py-3">{{ __('Aksi') }}</th>
                            <th class="px-5 py-3">{{ __('Waktu') }}</th>
                            <th class="px-5 py-3 text-right">{{ __('Peran') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/60 dark:divide-white/10">
                        @forelse ($logs as $log)
                            @php $roleKey = $log->actorRole()?->value ?? 'sistem'; @endphp
                            <tr class="transition hover:bg-white/50 dark:hover:bg-white/5"
                                data-status="{{ $roleKey }}"
                                data-search="{{ strtolower(($log->actor?->name ?? 'sistem') . ' ' . $log->action . ' ' . $log->entity . ' ' . ($log->actorRole()?->label() ?? 'sistem')) }}"
                                x-show="(filter === 'semua' || $el.dataset.status === filter) && $el.dataset.search.includes(q.trim().toLowerCase())">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-pine-700 to-glacier-500 text-xs font-extrabold text-white shadow-md">
                                            {{ strtoupper(substr($log->actor?->name ?? 'S', 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-mountain-900 dark:text-white">{{ $log->actor?->name ?? 'Sistem' }}</p>
                                            <p class="truncate text-xs text-mountain-500 dark:text-mist-400">IP {{ $log->ip_address }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-semibold text-mountain-800 dark:text-mist-100">{{ $log->action }}</p>
                                    <p class="text-xs text-mountain-500 dark:text-mist-400">{{ $log->entity }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-mountain-700 dark:text-mist-200">
                                    {{ $log->created_at?->diffForHumans() }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-flex items-center rounded-full bg-white/60 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-mountain-700 ring-1 ring-inset ring-white/50 dark:bg-white/10 dark:text-mist-200 dark:ring-white/10">
                                        {{ $log->actorRole()?->label() ?? 'Sistem' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-mountain-600 dark:text-mist-300">
                                    Belum ada aktivitas tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-glass-card>

        <div class="space-y-5">
            {{-- Kesehatan sistem --}}
            <x-glass-card pad="p-5" wash="wash-summit">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Kesehatan Sistem</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ([
                        ['icon' => 'perisai', 'text' => 'Sesi & akses dikendalikan middleware role hierarki.'],
                        ['icon' => 'dompet', 'text' => 'Pembayaran masih mode sandbox.'],
                        ['icon' => 'bukutamu', 'text' => 'Semua aksi penting tercatat di log aktivitas.'],
                    ] as ['icon' => $icon, 'text' => $text])
                        <li class="flex items-start gap-2.5 text-mountain-700 dark:text-mist-200">
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-white/60 text-pine-700 dark:bg-white/10 dark:text-pine-300">
                                <x-outdoor-icon :name="$icon" class="h-3.5 w-3.5" />
                            </span>
                            {{ $text }}
                        </li>
                    @endforeach
                </ul>
            </x-glass-card>

            {{-- Akses cepat --}}
            <x-glass-card pad="p-5">
                <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ __('Akses Cepat') }}</h3>
                <div class="mt-4 grid grid-cols-2 gap-2.5">
                    @foreach ([
                        ['href' => route('admin.log.index'), 'icon' => 'daftar', 'label' => 'Log Aktivitas'],
                        ['href' => route('admin.settings.edit'), 'icon' => 'kursi', 'label' => 'Pengaturan'],
                        ['href' => route('admin.export.index'), 'icon' => 'panah', 'label' => 'Ekspor CSV'],
                        ['href' => route('admin.user.index'), 'icon' => 'grup', 'label' => 'Pengguna'],
                    ] as ['href' => $href, 'icon' => $icon, 'label' => $label])
                        <a href="{{ $href }}" class="group flex items-center gap-2 rounded-xl border border-white/50 bg-white/45 px-3 py-2.5 text-sm font-semibold text-mountain-800 transition hover:bg-white/75 dark:border-white/10 dark:bg-white/5 dark:text-mist-100 dark:hover:bg-white/10">
                            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-glacier-600/15 text-glacier-700 dark:text-glacier-300">
                                <x-outdoor-icon :name="$icon" class="h-3.5 w-3.5" />
                            </span>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </x-glass-card>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="mt-5 grid items-start gap-5 lg:grid-cols-2">
        <x-chart-card
            title="Akun per Role"
            note="Distribusi pengguna berdasarkan peran"
            type="doughnut"
            :labels="$roleChart['labels']"
            :data="$roleChart['data']"
            :config="['colors' => $roleChart['colors']]"
            height="h-64"
        />

        <x-chart-card
            title="Booking baru"
            note="Booking dibuat, 7 hari terakhir"
            type="line"
            :labels="$bookingChart['labels']"
            :data="$bookingChart['data']"
            label="Booking"
            :config="['borderColor' => '#0EA5E9']"
            height="h-64"
        />
    </div>
</x-panel-layout>
