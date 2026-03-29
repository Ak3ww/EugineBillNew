@props(['icon', 'label', 'route', 'active' => false, 'collapsed' => 'sidebarCollapsed'])

<a href="{{ Route::has($route) ? route($route) : '#' }}" 
   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-300 group relative {{ $active ? 'bg-brand-indigo/5 text-brand-indigo shadow-sm ring-1 ring-brand-indigo/10' : 'text-saas-text-muted hover:bg-slate-50 hover:text-saas-text-heading' }}">
    
    <!-- Active Indicator Dot (Left) -->
    @if($active)
        <div class="absolute left-0 w-1 h-5 bg-brand-indigo rounded-r-full shadow-glow-indigo"></div>
    @endif

    <div class="shrink-0 transition-transform duration-300 {{ $active ? 'scale-110' : 'group-hover:scale-110' }}">
        <i data-lucide="{{ $icon }}" class="w-4.5 h-4.5 {{ $active ? 'stroke-[2px]' : 'stroke-[1.5px]' }}"></i>
    </div>

    <!-- Label with Alpine Sidebar Support -->
    <span x-cloak
          x-show="!{{ $collapsed }}"
          x-transition:enter="transition ease-out duration-200"
          x-transition:enter-start="opacity-0 -translate-x-2"
          x-transition:enter-end="opacity-100 translate-x-0"
          class="text-[13px] font-outfit font-semibold whitespace-nowrap">
        {{ $label }}
    </span>

    <!-- Tooltip (Optional, for collapsed state) -->
    <div x-show="{{ $collapsed }}" class="absolute left-full ml-4 px-2 py-1 bg-saas-text-heading text-white text-[10px] rounded font-outfit opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 whitespace-nowrap">
        {{ $label }}
    </div>
</a>
