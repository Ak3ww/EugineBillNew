@props([
    'icon' => 'search-x',
    'title' => __('messages.no_data'),
    'subtitle' => null,
    'action' => null, // ['label' => 'Add New', 'route' => '...', 'icon' => 'plus']
])

<div {{ $attributes->merge(['class' => "flex flex-col items-center justify-center p-12 text-center bg-white border-2 border-dashed border-slate-200 rounded-[3rem]"]) }}>
    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 mb-6 shadow-sm border border-slate-100">
        <i data-lucide="{{ $icon }}" class="w-8 h-8"></i>
    </div>
    <h3 class="text-lg font-headings font-black text-saas-text-heading tracking-tight uppercase">{{ $title }}</h3>
    @if($subtitle)
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-2 max-w-xs leading-relaxed">{{ $subtitle }}</p>
    @endif

    @if($action)
        <div class="mt-8">
            <x-enterprise.button 
                :route="$action['route'] ?? null" 
                :href="$action['href'] ?? null"
                variant="primary" 
                size="sm" 
                class="shadow-glow-indigo px-6"
                onclick="{{ $action['onclick'] ?? '' }}"
            >
                @if($action['icon'] ?? null)
                    <i data-lucide="{{ $action['icon'] }}" class="w-4 h-4 mr-2"></i>
                @endif
                {{ $action['label'] }}
            </x-enterprise.button>
        </div>
    @endif
</div>
