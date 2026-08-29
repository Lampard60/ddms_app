<header class="sticky top-0 z-20 flex h-20 items-center gap-4 border-b border-slate-200 bg-white px-4 sm:px-6">
    {{-- Toggle sidebar (mobile) --}}
    <button
        @click="sidebarOpen = ! sidebarOpen"
        class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
        aria-label="Buka menu"
    >
        <x-icon name="menu" class="h-6 w-6" />
    </button>

    {{-- Judul halaman --}}
    <div class="min-w-0 flex-1">
        @isset($header)
            {{ $header }}
        @endisset
    </div>

    {{-- Search bar singkat (shortcut ke pencarian dokumen) --}}
    <form action="{{ route('dokumen.index') }}" method="GET" class="hidden w-72 md:block">
        <label for="topbar-search" class="sr-only">Cari dokumen</label>
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input
                id="topbar-search"
                type="search"
                name="q"
                placeholder="Cari dokumen, nomor, perihal..."
                class="w-full rounded-lg border-slate-200 bg-slate-50 py-2 pl-9 text-sm placeholder:text-slate-400 focus:border-amber-500 focus:bg-white focus:ring-amber-500"
            >
        </div>
    </form>

    {{-- Notifikasi --}}
    <button type="button" class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Notifikasi">
        <x-icon name="bell" class="h-6 w-6" />
    </button>

    {{-- Profil pengguna --}}
    <x-dropdown align="right" width="56">
        <x-slot name="trigger">
            <button class="flex items-center gap-3 rounded-lg py-1.5 pl-1.5 pr-3 hover:bg-slate-100">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#5C2016] text-sm font-semibold text-white">
                    {{ Str::of(auth()->user()->name)->substr(0, 1)->upper() }}
                </span>
                <span class="hidden text-left sm:block">
                    <span class="block text-sm font-medium text-slate-800">{{ auth()->user()->name }}</span>
                    <span class="block text-xs capitalize text-slate-500">{{ auth()->user()->role }}</span>
                </span>
            </button>
        </x-slot>

        <x-slot name="content">
            <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profil Saya') }}
            </x-dropdown-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Keluar') }}
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
</header>