<x-panel-layout heading="Kelola Pengguna" :title="'Kelola Pengguna'">
    @php $canChangeRole = auth()->user()->hasAtLeast(\App\Enums\Role::Admin); @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Manajemen akun</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Pengguna Terdaftar</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
                {{ $canChangeRole ? 'Ubah role, aktifkan, atau nonaktifkan akun.' : 'Lihat daftar akun dan atur status aktifnya.' }}
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.user.index') }}" class="glass mt-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[13rem] flex-1">
            <x-input-label for="q" :value="'Cari nama / email'" />
            <x-text-input id="q" name="q" type="search" class="mt-1.5 block w-full" :value="$filters['q']" placeholder="mis. umar" />
        </div>
        <div class="min-w-[10rem]">
            <x-input-label for="role" :value="'Role'" />
            <select id="role" name="role" class="input-glass mt-1.5 w-full">
                <option value="">Semua role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected($filters['role'] === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <x-btn type="submit" variant="pine" size="sm">Terapkan</x-btn>
            <x-btn :href="route('admin.user.index')" variant="ghost" size="sm">Reset</x-btn>
        </div>
    </form>

    <div class="glass sheen mt-4 overflow-hidden">
        @if ($users->isEmpty())
            <x-empty-state title="Pengguna tidak ditemukan" message="Coba ubah kata kunci atau filter role-nya." icon="grup" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Pengguna</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Telepon</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Role</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-mountain-900 dark:text-white">
                                        {{ $user->name }}
                                        @if ($user->is(auth()->user()))
                                            <span class="ml-1 text-[10px] font-extrabold uppercase tracking-wider text-glacier-700 dark:text-glacier-400">(kamu)</span>
                                        @endif
                                    </p>
                                    <p class="mt-0.5 text-xs text-mountain-500 dark:text-mist-400">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-4 text-mountain-600 dark:text-mist-300">{{ $user->phone ?: '-' }}</td>
                                <td class="px-5 py-4">
                                    <x-role-badge :role="$user->role" />
                                </td>
                                <td class="px-5 py-4">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-pine-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-pine-800 ring-1 ring-inset ring-pine-500/30 dark:bg-pine-500/15 dark:text-pine-300 dark:ring-pine-400/40">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-mountain-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-mountain-700 ring-1 ring-inset ring-mountain-400/40 dark:bg-white/10 dark:text-mist-300 dark:ring-white/15">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-3">
                                        @if ($canChangeRole && ! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.user.role', $user) }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="input-glass w-32 py-1.5 text-xs">
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="text-xs font-bold text-glacier-700 hover:text-glacier-800 dark:text-glacier-400 dark:hover:text-glacier-300">Ubah</button>
                                            </form>
                                        @endif

                                        @unless ($user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.user.status', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="text-sm font-bold {{ $user->is_active ? 'text-rose-600 hover:text-rose-700 dark:text-rose-400' : 'text-pine-700 hover:text-pine-600 dark:text-pine-300' }}">
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/40 px-5 py-4 dark:border-white/10">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
