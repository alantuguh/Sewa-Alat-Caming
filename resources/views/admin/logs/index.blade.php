<x-panel-layout heading="Log Aktivitas" :title="'Log Aktivitas'">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Sistem</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Log Aktivitas</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Jejak aksi penting di panel: CRUD, perubahan akun, dan status booking.</p>
        </div>
    </div>

    <div class="glass sheen mt-5 overflow-hidden">
        @if ($logs->isEmpty())
            <x-empty-state title="Belum ada aktivitas" message="Log akan terisi otomatis saat ada aksi di panel." icon="daftar" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Waktu</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Aktor</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Objek</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Detail</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-mountain-600 dark:text-mist-300">
                                    {{ $log->created_at?->translatedFormat('d M Y H:i') ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-mountain-900 dark:text-white">{{ $log->actor?->name ?? 'Sistem' }}</p>
                                    <p class="mt-0.5 text-xs text-mountain-500 dark:text-mist-400">{{ $log->actorRole()?->label() ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <code class="rounded-lg bg-mountain-900/5 px-2 py-1 text-[11px] font-bold text-mountain-700 dark:bg-white/10 dark:text-glacier-300">{{ $log->action }}</code>
                                </td>
                                <td class="px-5 py-4 text-mountain-600 dark:text-mist-300">
                                    {{ $log->entity }}{{ $log->entity_id ? ' #'.$log->entity_id : '' }}
                                </td>
                                <td class="max-w-[18rem] px-5 py-4 text-xs text-mountain-600 dark:text-mist-300">
                                    @if ($log->detail)
                                        <span class="line-clamp-2">{{ collect($log->detail)->map(fn ($value, $key) => $key.': '.(is_scalar($value) ? $value : json_encode($value)))->implode(' · ') }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-mountain-500 dark:text-mist-400">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/40 px-5 py-4 dark:border-white/10">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
