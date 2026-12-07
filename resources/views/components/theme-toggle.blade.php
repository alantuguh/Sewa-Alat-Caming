<button type="button"
        x-data="{ dark: document.documentElement.classList.contains('dark') }"
        @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('tendaku-theme', dark ? 'dark' : 'light'); document.dispatchEvent(new CustomEvent('tendaku:theme-change'))"
        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/50 bg-white/55 text-mountain-700 backdrop-blur-md transition duration-200 hover:bg-white/85 dark:border-white/15 dark:bg-white/10 dark:text-mist-200 dark:hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glacier-500"
        aria-label="Ganti mode terang/gelap" title="Ganti mode terang/gelap">
    <svg class="h-5 w-5" x-show="!dark" x-cloak fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
    </svg>
    <svg class="h-5 w-5" x-show="dark" x-cloak fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
    </svg>
</button>
