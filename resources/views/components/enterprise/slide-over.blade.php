@props([
    'id' => 'slide-over',
    'title' => 'Details',
    'subtitle' => null,
    'width' => 'max-w-md',
])

<div x-data="{ 
        show: false,
        open() { this.show = true; },
        close() { this.show = false; }
    }"
    x-on:open-slide-over-{{ $id }}.window="open()"
    x-on:close-slide-over-{{ $id }}.window="close()"
    x-show="show"
    class="fixed inset-0 z-[10000] overflow-hidden"
    style="display: none;"
>
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="ease-in-out duration-500"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in-out duration-500"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"
         @click="close()"
    ></div>

    <div class="fixed inset-y-0 right-0 flex pl-10">
        <!-- Panel -->
        <div x-show="show" 
             x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="relative w-screen {{ $width }}"
        >
            <div class="flex h-full flex-col bg-white shadow-layered rounded-l-3xl overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-8 border-b border-slate-100 bg-slate-50/50">
                    <div class="flex items-start justify-between">
                        <div class="space-y-1">
                            <h2 class="text-xl font-outfit font-extrabold text-saas-text-heading tracking-tight italic">
                                {{ $title }}
                            </h2>
                            @if($subtitle)
                                <p class="text-[11px] font-bold text-saas-text-muted uppercase tracking-[0.2em]">
                                    {{ $subtitle }}
                                </p>
                            @endif
                        </div>
                        <div class="ml-3 flex h-7 items-center">
                            <button @click="close()" class="rounded-lg bg-white p-2 text-slate-400 hover:text-saas-text-heading ring-1 ring-slate-200 shadow-sm transition-all hover:scale-110 active:scale-95">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="relative flex-1 p-6 overflow-y-auto custom-scrollbar">
                    {{ $slot }}
                </div>

                <!-- Footer (Optional) -->
                @if(isset($footer))
                    <div class="px-6 py-6 border-t border-slate-100 bg-slate-50/30">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
