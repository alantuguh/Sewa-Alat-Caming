@props([
    'name' => 'gunung',
    'strokeWidth' => 1.8,
])

<svg {{ $attributes->merge(['class' => 'w-5 h-5']) }} fill="none" stroke="currentColor"
     stroke-width="{{ $strokeWidth }}" stroke-linecap="round" stroke-linejoin="round"
     viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('tenda')
            <path d="M3.5 21 14 3" /><path d="M20.5 21 10 3" /><path d="M15.5 21 12 15l-3.5 6" /><path d="M2 21h20" />
            @break
        @case('gunung')
            <path d="m8 3 4 8 5-5 5 15H2L8 3z" />
            @break
        @case('puncak')
            <path d="m8 3 4 8 5-5 5 15H2L8 3z" /><path d="M14.5 8h4l-1.5 2.5L18.5 13h-4" />
            @break
        @case('kompas')
            <circle cx="12" cy="12" r="10" /><path d="m16.24 7.76-2.12 6.36-6.36 2.12 2.12-6.36 6.36-2.12z" />
            @break
        @case('carrier')
            <path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8Z" />
            <path d="M8 10h8" /><path d="M8 18h8" /><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
            @break
        @case('lampu')
            <path d="M8 2h8" /><path d="M9 2v3.5L7 9.5V17a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9.5L15 5.5V2" />
            <path d="M7.5 13h9" /><path d="M12 19v2" />
            @break
        @case('api')
            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.3 1-3a2.5 2.5 0 0 0 2.5 2.5z" />
            <path d="m3.5 20.5 5-3.5" /><path d="m20.5 20.5-5-3.5" />
            @break
        @case('tidur')
            <path d="M2 4v16" /><path d="M2 8h18a2 2 0 0 1 2 2v10" /><path d="M2 17h20" /><path d="M6 8v9" />
            @break
        @case('kompor')
            <path d="M5 11h14" /><path d="M18 8V7a3 3 0 0 0-3-3H9a3 3 0 0 0-3 3v1" />
            <path d="M4 11v6a4 4 0 0 0 4 4h8a4 4 0 0 0 4-4v-6" /><path d="M9 4V2.5" /><path d="M15 4V2.5" />
            @break
        @case('kalender')
            <rect x="3" y="4" width="18" height="18" rx="2" /><path d="M8 2v4" /><path d="M16 2v4" /><path d="M3 10h18" />
            @break
        @case('cek')
            <path d="M20 6 9 17l-5-5" />
            @break
        @case('jam')
            <circle cx="12" cy="12" r="10" /><path d="M12 6v6l4 2" />
            @break
        @case('pengguna')
            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" />
            @break
        @case('grup')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" />
            @break
        @case('kartu')
            <path d="M2 9V7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2a2 2 0 0 0 0 6v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-6Z" />
            <path d="M13 5v14" />
            @break
        @case('qr')
            <rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" /><path d="M14 14h3v3h-3z" /><path d="M18 18h3v3h-3z" />
            @break
        @case('peta')
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" />
            @break
        @case('bendera')
            <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" /><path d="M4 22v-7" />
            @break
        @case('daftar')
            <path d="M8 6h13" /><path d="M8 12h13" /><path d="M8 18h13" />
            <path d="M3 6h.01" /><path d="M3 12h.01" /><path d="M3 18h.01" />
            @break
        @case('mahkota')
            <path d="M2 8.5 6 13l6-8 6 8 4-4.5-2 11.5H4L2 8.5z" /><path d="M4.5 20h15" />
            @break
        @case('grafik')
            <path d="M3 3v18h18" /><path d="M7 16v-5" /><path d="M12 16V7" /><path d="M17 16v-3" />
            @break
        @case('dompet')
            <path d="M3 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2" /><rect x="3" y="7" width="18" height="13" rx="2" />
            <path d="M16 13.5h2.5" />
            @break
        @case('panah')
            <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
            @break
        @case('keluar')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><path d="m16 17 5-5-5-5" /><path d="M21 12H9" />
            @break
        @case('menu')
            <path d="M4 6h16" /><path d="M4 12h16" /><path d="M4 18h16" />
            @break
        @case('matahari')
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
            @break
        @case('bulan')
            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
            @break
        @case('perisai')
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /><path d="m9 12 2 2 4-4" />
            @break
        @case('kursi')
            <path d="M5 12V7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v5" /><path d="M4 12h16" />
            <path d="M6 12v7" /><path d="M18 12v7" /><path d="M8 19v2" /><path d="M16 19v2" />
            @break
        @case('bukutamu')
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
            @break
        @case('lonceng')
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" /><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
            @break
        @case('bintang')
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
            @break
        @case('unduh')
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" /><polyline points="7 10 12 15 17 10" /><line x1="12" x2="12" y1="15" y2="3" />
            @break
        @case('cari')
            <circle cx="11" cy="11" r="8" /><line x1="21" x2="16.65" y1="21" y2="16.65" />
            @break
        @case('foto')
            <rect width="18" height="18" x="3" y="3" rx="2" /><circle cx="9" cy="9" r="2" /><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
            @break
        @default
            <path d="m8 3 4 8 5-5 5 15H2L8 3z" />
    @endswitch
</svg>
