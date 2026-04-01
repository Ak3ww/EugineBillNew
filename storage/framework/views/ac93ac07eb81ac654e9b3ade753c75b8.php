<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'command-palette',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'id' => 'command-palette',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ 
        show: false,
        search: '',
        open() { this.show = true; this.$nextTick(() => this.$refs.searchInput.focus()); },
        close() { this.show = false; this.search = ''; }
    }"
    x-on:toggle-command-palette.window="show ? close() : open()"
    x-on:keydown.window.cmd.k.prevent="open()"
    x-on:keydown.window.ctrl.k.prevent="open()"
    x-show="show"
    class="fixed inset-0 z-[10001] overflow-y-auto p-4 sm:p-6 md:p-20"
    style="display: none;"
    @keydown.escape.window="close()"
>
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-md"
         @click="close()"
    ></div>

    <!-- Palette Container -->
    <div x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4"
         class="mx-auto max-w-2xl transform divide-y divide-slate-100 overflow-hidden rounded-2xl bg-white shadow-layered ring-1 ring-slate-200 transition-all"
    >
        <!-- Search Header -->
        <div class="relative px-4">
            <i data-lucide="search" class="pointer-events-none absolute left-6 top-5 h-5 w-5 text-slate-400"></i>
            <input 
                x-ref="searchInput"
                x-model="search"
                type="text" 
                class="h-14 w-full border-0 bg-transparent pl-11 pr-4 text-saas-text-heading placeholder-slate-400 focus:ring-0 sm:text-sm font-outfit" 
                placeholder="Search menus, customers, or actions... (Cmd+K)"
            >
        </div>

        <!-- Results / Actions Area -->
        <div class="max-h-96 overflow-y-auto p-2 custom-scrollbar">
            <!-- Example Static Actions (Will be dynamic in Phase 4) -->
            <div class="px-3 py-2 text-[10px] font-bold text-saas-text-muted uppercase tracking-widest">Quick Navigation</div>
            
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors group">
                <div class="w-8 h-8 rounded-lg bg-brand-indigo/5 text-brand-indigo flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                </div>
                <div class="flex-grow">
                    <p class="text-[13px] font-outfit font-semibold text-saas-text-heading">Admin Dashboard</p>
                    <p class="text-[10px] text-saas-text-muted italic">Central Hub</p>
                </div>
                <kbd class="hidden sm:inline-flex h-5 items-center rounded border border-slate-200 px-1.5 font-sans text-[10px] font-medium text-slate-400">G D</kbd>
            </a>

            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 transition-colors group mt-1">
                <div class="w-8 h-8 rounded-lg bg-success-emerald/5 text-success-emerald flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
                <div class="flex-grow">
                    <p class="text-[13px] font-outfit font-semibold text-saas-text-heading">Manajemen Pelanggan</p>
                    <p class="text-[10px] text-saas-text-muted italic">Database & Billing</p>
                </div>
            </a>
        </div>

        <!-- Footer / Shortcuts Hint -->
        <div class="flex flex-wrap items-center bg-slate-50/50 px-4 py-2.5 text-[10px] text-slate-500 gap-4">
            <div class="flex items-center gap-1.5">
                <kbd class="h-4 px-1 rounded border border-slate-300 bg-white font-sans font-bold">ESC</kbd> <span>to close</span>
            </div>
            <div class="flex items-center gap-1.5">
                <kbd class="h-4 px-1 rounded border border-slate-300 bg-white font-sans font-bold">↑↓</kbd> <span>to navigate</span>
            </div>
            <div class="flex items-center gap-1.5">
                <kbd class="h-4 px-1 rounded border border-slate-300 bg-white font-sans font-bold">ENTER</kbd> <span>to select</span>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>
<?php /**PATH /var/www/resources/views/components/enterprise/command-palette.blade.php ENDPATH**/ ?>