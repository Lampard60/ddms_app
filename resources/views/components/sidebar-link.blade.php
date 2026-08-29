
    href="{{ $href }}"
    @class([
        'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
        'bg-white/10 text-white' => $active,
        'text-slate-300 hover:bg-white/5 hover:text-white' => ! $active,
    ])
>
    <x-icon :name="$icon" @class([
        'h-5 w-5 shrink-0',
        'text-amber-400' => $active,
        'text-slate-400 group-hover:text-slate-200' => ! $active,
    ]) />
    <span>{{ $slot }}</span>
</a>