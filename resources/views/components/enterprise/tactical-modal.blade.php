@props([
    'id', 
    'title' => 'Modal Title', 
    'subtitle' => null, 
    'icon' => 'shield', 
    'maxWidth' => 'sm',
    'onClose' => null
])

<div id="{{ $id }}" 
     x-data="{ show: false }" 
     x-show="show"
     x-on:open-modal-{{ str_replace('_', '-', $id) }}.window="show = true"
     x-on:close-modal-{{ str_replace('_', '-', $id) }}.window="show = false; {{ $onClose }}"
     class="fixed inset-0 z-[9999] flex items-center justify-center p-6"
     x-cloak>
    
    <!-- Backdrop (Premium Glass) -->
    <div x-show="show" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="show = false; {{ $onClose }}"
         class="absolute inset-0 bg-slate-900/80 backdrop-blur-xl"></div>

    <!-- Modal Container -->
    <div x-show="show"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="relative w-full {{ $maxWidth === 'lg' ? 'max-w-lg' : ($maxWidth === 'md' ? 'max-w-md' : 'max-w-sm') }} bg-white rounded-3xl shadow-layered border border-slate-200 overflow-y-auto max-h-[95vh] custom-scrollbar mb-4">
        
        <div class="p-5 space-y-4">
            <!-- Header Section -->
            <div class="text-center space-y-1">
                <div class="w-12 h-12 bg-brand-indigo/5 text-brand-indigo rounded-2xl flex items-center justify-center mx-auto mb-2 border border-brand-indigo/10 shadow-sm">
                    <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
                </div>
                <h3 class="text-base font-headings font-black text-saas-text-heading uppercase tracking-tighter italic leading-none">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-[9px] font-headings font-bold text-slate-400 uppercase tracking-widest truncate px-4 mt-1">{{ $subtitle }}</p>
                @endif
                {{ $header ?? '' }}
            </div>

            <!-- Body Content -->
            <div class="space-y-3">
                {{ $slot }}
            </div>

            <!-- Footer Actions -->
            <div class="space-y-2 pt-2 border-t border-slate-100/60">
                {{ $footer ?? '' }}
                <button @click="show = false; {{ $onClose }}" class="w-full py-3 text-slate-400 hover:text-saas-text-heading text-[10px] font-headings font-black uppercase tracking-widest transition-all">
                    {{ __('messages.close') }}
                </button>
            </div>
        </div>
    </div>
</div>
