<x-app-layout :title="'Ulasan Alat'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-dusk-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-dusk-300">
            <x-outdoor-icon name="bintang" class="h-3.5 w-3.5" /> Ulasan
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Ulasan Alat</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8 space-y-8">
        @if ($eligible->isNotEmpty())
            <section>
                <h3 class="font-display text-lg font-bold text-mountain-900 dark:text-white">Booking Siap Diulas</h3>
                <div class="mt-3 space-y-4">
                    @foreach ($eligible as $booking)
                        @foreach ($booking->items as $item)
                            <div class="glass sheen p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="font-semibold text-mountain-900 dark:text-white">{{ $item->equipment?->name }}</p>
                                        <p class="text-xs text-mountain-500 dark:text-mist-400">Booking {{ $booking->code }} · {{ $booking->end_date->translatedFormat('d M Y') }}</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('user.review.store') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                    <input type="hidden" name="equipment_id" value="{{ $item->equipment_id }}">
                                    <div class="flex items-center gap-3">
                                        <label class="text-xs font-semibold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Rating</label>
                                        <select name="rating" class="field w-28" required>
                                            @for ($i = 5; $i >= 1; $i--)
                                                <option value="{{ $i }}">{{ $i }} ★</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <textarea name="comment" rows="2" maxlength="1000" placeholder="Ceritakan pengalaman Anda (opsional)"
                                              class="field mt-2"></textarea>
                                    <button type="submit" class="btn btn-primary btn-sm mt-2">Kirim Ulasan</button>
                                </form>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </section>
        @endif

        <section>
            <h3 class="font-display text-lg font-bold text-mountain-900 dark:text-white">Ulasan Saya</h3>
            <div class="mt-3 space-y-3">
                @forelse ($myReviews as $review)
                    <div class="glass sheen p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-semibold text-mountain-900 dark:text-white">{{ $review->equipment?->name }}</p>
                            <p class="text-sm font-bold text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                        </div>
                        @if ($review->comment)
                            <p class="mt-2 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">{{ $review->comment }}</p>
                        @endif
                        <p class="mt-1.5 text-[11px] font-medium text-mountain-400 dark:text-mist-500">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                @empty
                    <div class="glass sheen p-6 text-center text-sm text-mountain-600 dark:text-mist-300">
                        Belum ada ulasan.
                    </div>
                @endforelse
            </div>
            <div class="mt-4 flex justify-center">{{ $myReviews->links() }}</div>
        </section>
    </div>
</x-app-layout>
