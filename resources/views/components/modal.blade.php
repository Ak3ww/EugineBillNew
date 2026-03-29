@props([
    'id', 
    'title' => 'Modal Title', 
    'maxWidth' => 'md', 
    'icon' => null, // e.g. 'fas fa-info-circle text-blue-500'
])

@php
    $maxWidthClass = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth] ?? 'sm:max-w-md';
@endphp

<div x-data="{ open: false }"
     x-on:open-modal.window="if ($event.detail === '{{ $id }}') { open = true; document.body.classList.add('overflow-hidden'); }"
     x-on:close-modal.window="if ($event.detail === '{{ $id }}') { open = false; document.body.classList.remove('overflow-hidden'); }"
     x-on:keydown.escape.window="open = false; document.body.classList.remove('overflow-hidden');"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" role="dialog" aria-modal="true"
     x-show="open" style="display: none;">

    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm"
             aria-hidden="true" x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle {{ $maxWidthClass }} w-full"
             x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.away="open = false; document.body.classList.remove('overflow-hidden');">
            
            <!-- Modal Header -->
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    @if($icon)
                        <i class="{{ $icon }} text-xl"></i>
                    @endif
                    <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">
                        {{ $title }}
                    </h3>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-600 transition" @click="open = false; document.body.classList.remove('overflow-hidden');">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="px-6 py-5">
                {{ $slot }}
            </div>
            
            <!-- Modal Footer (Optional) -->
            @isset($footer)
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3 rounded-b-xl border-t border-gray-100">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
