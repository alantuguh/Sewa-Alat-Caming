<x-app-layout :title="'Notifikasi'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-dusk-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-dusk-300">
            <x-outdoor-icon name="lonceng" class="h-3.5 w-3.5" /> Pusat Notifikasi
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Notifikasi</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8">
        @if ($notifications->where('read_at')->count() > 0 || $notifications->whereNull('read_at')->isNotEmpty())
            <form method="POST" action="{{ route('notifications.read') }}" class="mb-4 flex justify-end">
                @csrf
                <button type="submit" class="text-xs font-bold uppercase tracking-wider link-forest">Tandai semua dibaca</button>
            </form>
        @endif

        <div class="space-y-3">
            @forelse ($notifications as $notification)
                <div class="glass sheen flex items-start gap-3 p-4 {{ $notification->read_at ? 'opacity-75' : 'wash-glacier' }}">
                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-pine-700 to-glacier-500 text-white">
                        <x-outdoor-icon name="lonceng" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-mountain-900 dark:text-white">
                            {{ $notification->data['title'] ?? 'Notifikasi' }}
                        </p>
                        <p class="mt-0.5 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">
                            {{ $notification->data['message'] ?? '' }}
                        </p>
                        @if (! empty($notification->data['url']))
                            <a href="{{ $notification->data['url'] }}" class="link-forest mt-1.5 inline-block text-xs font-bold uppercase tracking-wider">Lihat detail →</a>
                        @endif
                        <p class="mt-1.5 text-[11px] font-medium text-mountain-400 dark:text-mist-500">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @if (! $notification->read_at)
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-glacier-500" aria-label="Belum dibaca"></span>
                    @endif
                </div>
            @empty
                <div class="glass sheen p-8 text-center">
                    <p class="font-display font-bold text-mountain-900 dark:text-white">Belum ada notifikasi</p>
                    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Update reservasi dan pembayaran akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6 flex justify-center">
            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>
