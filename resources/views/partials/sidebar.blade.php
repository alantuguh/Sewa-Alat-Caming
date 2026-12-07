@php
    $user = auth()->user();
    $accent = \App\Support\Theme::accent($user->role);

    $sections = [
        [
            'heading' => 'Operasional',
            'items' => [
                [
                    'href' => match (true) {
                        $user->hasAtLeast(\App\Enums\Role::Admin) => route('admin.dashboard'),
                        default => route('staff.dashboard'),
                    },
                    'label' => 'Dashboard',
                    'icon' => 'grafik',
                    'active' => request()->routeIs(['staff.dashboard', 'admin.dashboard']),
                ],
            ],
        ],
    ];

    if ($user->hasAtLeast(\App\Enums\Role::Staff)) {
        $sections[0]['items'][] = [
            'href' => route('staff.reservation.index'),
            'label' => 'Reservasi',
            'icon' => 'kalender',
            'active' => request()->routeIs('staff.reservation.*'),
        ];
    }

    if ($user->hasAtLeast(\App\Enums\Role::Admin)) {
        $sections[] = [
            'heading' => 'Katalog',
            'items' => [
                [
                    'href' => route('admin.category.index'),
                    'label' => 'Kategori',
                    'icon' => 'daftar',
                    'active' => request()->routeIs('admin.category.*'),
                ],
                [
                    'href' => route('admin.equipment.index'),
                    'label' => 'Alat',
                    'icon' => 'carrier',
                    'active' => request()->routeIs('admin.equipment.*'),
                ],
                [
                    'href' => route('admin.package.index'),
                    'label' => 'Paket',
                    'icon' => 'kartu',
                    'active' => request()->routeIs('admin.package.*'),
                ],
                [
                    'href' => route('admin.voucher.index'),
                    'label' => 'Voucher',
                    'icon' => 'bendera',
                    'active' => request()->routeIs('admin.voucher.*'),
                ],
            ],
        ];

        $sections[] = [
            'heading' => 'Konten & Akun',
            'items' => [
                [
                    'href' => route('admin.article.index'),
                    'label' => 'Artikel',
                    'icon' => 'bukutamu',
                    'active' => request()->routeIs('admin.article.*'),
                ],
                [
                    'href' => route('admin.user.index'),
                    'label' => 'Pengguna',
                    'icon' => 'grup',
                    'active' => request()->routeIs('admin.user.*'),
                ],
            ],
        ];
    }

    $sections[] = [
        'heading' => 'Akun Saya',
        'items' => [
            [
                'href' => route('notifications.index'),
                'label' => 'Notifikasi',
                'icon' => 'lonceng',
                'active' => request()->routeIs('notifications.*'),
            ],
            [
                'href' => route('user.review.index'),
                'label' => 'Ulasan Alat',
                'icon' => 'bintang',
                'active' => request()->routeIs('user.review.*'),
            ],
        ],
    ];

    $sections[] = [
        'heading' => 'Pratinjau Situs',
        'items' => [
            [
                'href' => route('public.catalog'),
                'label' => 'Katalog',
                'icon' => 'carrier',
                'active' => request()->routeIs('public.catalog'),
            ],
            [
                'href' => route('public.articles'),
                'label' => 'Artikel',
                'icon' => 'bukutamu',
                'active' => request()->routeIs('public.*'),
            ],
        ],
    ];

    if ($user->hasAtLeast(\App\Enums\Role::Admin)) {
        $sections[] = [
            'heading' => 'Sistem',
            'items' => [
                [
                    'href' => route('admin.log.index'),
                    'label' => 'Log Aktivitas',
                    'icon' => 'perisai',
                    'active' => request()->routeIs('admin.log.*'),
                ],
                [
                    'href' => route('admin.settings.edit'),
                    'label' => 'Pengaturan',
                    'icon' => 'kursi',
                    'active' => request()->routeIs('admin.settings.*'),
                ],
                [
                    'href' => route('admin.export.index'),
                    'label' => 'Ekspor & PDF',
                    'icon' => 'panah',
                    'active' => request()->routeIs('admin.export.*'),
                ],
                [
                    'href' => route('admin.backup.index'),
                    'label' => 'Backup',
                    'icon' => 'unduh',
                    'active' => request()->routeIs('admin.backup.*'),
                ],
                [
                    'href' => route('admin.system.dashboard'),
                    'label' => 'Dashboard Sistem',
                    'icon' => 'grafik',
                    'active' => request()->routeIs('admin.system.*'),
                ],
            ],
        ];
    }
@endphp

@foreach ($sections as $section)
    <div>
        <div class="px-3 pb-1.5 pt-2 text-[10px] font-bold uppercase tracking-[0.14em] text-glacier-300/80">
            {{ $section['heading'] }}
        </div>
        <div class="space-y-1">
            @foreach ($section['items'] as $item)
                <a href="{{ $item['href'] }}"
                   @class([
                       'flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold transition duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glacier-400',
                       $accent['active'] => $item['active'],
                       'text-mist-200 hover:bg-white/10 hover:text-white' => ! $item['active'],
                   ])>
                    <x-outdoor-icon :name="$item['icon']" class="h-[1.1rem] w-[1.1rem] shrink-0" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endforeach
