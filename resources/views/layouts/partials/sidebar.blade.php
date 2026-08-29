@php
    $role = auth()->user()->role;
@endphp

{{-- Overlay untuk mobile --}}
<div
    x-show="sidebarOpen"
    x-transition.opacity
    class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
    @click="sidebarOpen = false"
    style="display: none;"
></div>

<aside
    x-cloak
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-[#5C2016] transition-transform duration-200 ease-in-out lg:static lg:translate-x-0"
>
    {{-- Brand --}}
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <x-application-logo class="h-9 w-9 text-amber-400" />
        <div class="leading-tight">
            <p class="text-base font-semibold text-white">DDMS</p>
            <p class="text-[11px] text-slate-400">Divisi Sekretaris</p>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
        <x-sidebar-link :href="route('dashboard')" icon="dashboard" route-pattern="dashboard">
            Dashboard
        </x-sidebar-link>

        <x-sidebar-link :href="route('dokumen.index')" icon="document" route-pattern="dokumen.*">
            Dokumen
        </x-sidebar-link>

        @if (in_array($role, ['admin', 'pengguna']))
            <x-sidebar-link :href="route('surat-masuk.index')" icon="inbox" route-pattern="surat-masuk.*">
                Surat Masuk
            </x-sidebar-link>

            <x-sidebar-link :href="route('surat-keluar.index')" icon="paper-airplane" route-pattern="surat-keluar.*">
                Surat Keluar
            </x-sidebar-link>
        @endif

        @if (in_array($role, ['admin', 'approver']))
            <x-sidebar-link :href="route('approval.index')" icon="check-badge" route-pattern="approval.*">
                Approval
            </x-sidebar-link>
        @endif

        <x-sidebar-link :href="route('riwayat.index')" icon="clock" route-pattern="riwayat.*">
            Riwayat
        </x-sidebar-link>

        @if ($role === 'admin')
            <p class="px-3 pt-5 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Administrasi
            </p>

            <x-sidebar-link :href="route('pengguna.index')" icon="users" route-pattern="pengguna.*">
                Pengguna
            </x-sidebar-link>

            <x-sidebar-link :href="route('jenis-dokumen.index')" icon="tag" route-pattern="jenis-dokumen.*">
                Jenis Dokumen
            </x-sidebar-link>
        @endif

        <x-sidebar-link :href="route('profile.edit')" icon="user-circle" route-pattern="profile.edit">
            Profil
        </x-sidebar-link>
    </nav>

    {{-- Info perusahaan --}}
    <div class="border-t border-white/10 px-6 py-4">
        <p class="flex items-center gap-2 text-xs text-slate-400">
            <x-icon name="building" class="h-4 w-4 shrink-0" />
            PT Asana Bintang Red Root Java
        </p>
    </div>
</aside>