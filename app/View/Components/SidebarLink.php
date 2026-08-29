<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Item menu sidebar. $active dihitung otomatis dari nama route yang
 * sedang aktif (mendukung wildcard, mis. "dokumen.*").
 */
class SidebarLink extends Component
{
    public bool $active;

    public function __construct(
        public string $href,
        public string $icon,
        string|array $routePattern = '',
    ) {
        $patterns = is_array($routePattern) ? $routePattern : [$routePattern];
        $this->active = collect($patterns)->filter()->contains(fn ($p) => request()->routeIs($p));
    }

    public function render(): View
    {
        return view('components.sidebar-link');
    }
}