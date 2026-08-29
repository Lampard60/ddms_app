@props(['label', 'value', 'icon', 'accent' => 'slate'])

@php
    $accents = [
        'slate' => 'bg-slate-100 text-slate-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'blue' => 'bg-blue-100 text-blue-700',
        'green' => 'bg-emerald-100 text-emerald-700',
    ];
@endphp

<div class="rounded-xl border border-slate-200 bg-white p-5">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $value }}</p>
        </div>
        <span @class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-lg', $accents[$accent] ?? $accents['slate']])>
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
</div>