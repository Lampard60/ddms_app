@props(['status'])

@php
    $map = [
        'draft' => ['bg-slate-100 text-slate-600', 'Draft'],
        'aktif' => ['bg-blue-100 text-blue-700', 'Aktif'],
        'menunggu_approval' => ['bg-amber-100 text-amber-700', 'Menunggu Approval'],
        'menunggu' => ['bg-amber-100 text-amber-700', 'Menunggu'],
        'disetujui' => ['bg-emerald-100 text-emerald-700', 'Disetujui'],
        'ditolak' => ['bg-red-100 text-red-700', 'Ditolak'],
        'belum_selesai' => ['bg-amber-100 text-amber-700', 'Belum Selesai'],
        'selesai' => ['bg-emerald-100 text-emerald-700', 'Selesai'],
        'aktif_akun' => ['bg-emerald-100 text-emerald-700', 'Aktif'],
        'nonaktif' => ['bg-slate-100 text-slate-500', 'Nonaktif'],
    ];
    [$classes, $text] = $map[$status] ?? ['bg-slate-100 text-slate-600', ucfirst($status)];
@endphp

<span @class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium', $classes])>
    {{ $text }}
</span>