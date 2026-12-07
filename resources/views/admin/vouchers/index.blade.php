<x-panel-layout heading="Kelola Voucher" title="Voucher">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.voucher.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari kode/nama voucher…" class="field w-64">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
        </form>
        <a href="{{ route('admin.voucher.create') }}" class="btn btn-primary btn-sm">+ Voucher Baru</a>
    </div>

    <div class="glass sheen overflow-hidden">
        <div class="overflow-x-auto">
            <table class="zebra w-full text-left text-sm">
                <thead>
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:text-mist-400">
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Diskon</th>
                        <th class="px-4 py-3">Pakai</th>
                        <th class="px-4 py-3">Masa Berlaku</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold">{{ $voucher->code }}</td>
                            <td class="px-4 py-3">{{ $voucher->name }}</td>
                            <td class="px-4 py-3">
                                @if ($voucher->type === 'percentage')
                                    {{ $voucher->value }}%
                                @else
                                    Rp{{ number_format($voucher->value) }}
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $voucher->used_count }}/{{ $voucher->max_uses ?? '∞' }}</td>
                            <td class="px-4 py-3 text-xs">
                                {{ $voucher->starts_at?->translatedFormat('d M Y') ?? '—' }} — {{ $voucher->expires_at?->translatedFormat('d M Y') ?? 'tanpa batas' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.voucher.edit', $voucher) }}" class="link-forest text-xs font-bold uppercase">Edit</a>
                                    <form method="POST" action="{{ route('admin.voucher.destroy', $voucher) }}"
                                          onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-bold uppercase text-rose-600 hover:text-rose-700 dark:text-rose-400">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-mountain-500 dark:text-mist-400">Belum ada voucher.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $vouchers->links() }}</div>
</x-panel-layout>
