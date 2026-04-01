<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'headers' => [], // ['Name', 'Status', 'Action'] OR ['field' => 'Label'] OR [['label' => 'Name', 'sort' => 'name']]
    'rows' => null,
    'emptyMessage' => 'Tidak ada data ditemukan.',
    'density' => 'default', // compact, default, loose
    'sticky' => false,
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
    'headers' => [], // ['Name', 'Status', 'Action'] OR ['field' => 'Label'] OR [['label' => 'Name', 'sort' => 'name']]
    'rows' => null,
    'emptyMessage' => 'Tidak ada data ditemukan.',
    'density' => 'default', // compact, default, loose
    'sticky' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $paddings = [
        'compact' => 'px-4 py-2 text-[10px]',
        'default' => 'px-6 py-4 text-sm',
        'loose' => 'px-8 py-5 text-base',
    ];
    $headerPadding = $paddings[$density] ?? $paddings['default'];
?>

<div class="w-full bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden animate-in fade-in duration-500 <?php if($sticky): ?> flex flex-col flex-1 <?php endif; ?>">
    <div class="overflow-x-auto custom-scrollbar <?php if($sticky): ?> flex-1 overflow-y-auto <?php endif; ?>">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead class="<?php if($sticky): ?> sticky top-0 z-30 <?php endif; ?>">
                <tr class="bg-slate-50/90 backdrop-blur-md border-b border-slate-100">
                    <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $label = is_array($header) ? ($header['label'] ?? '') : $header;
                            $sortKey = is_array($header) ? ($header['sort'] ?? null) : (is_string($key) ? $key : null);
                            $align = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                            $isSorted = $sortKey && request('sort') === $sortKey;
                            $currentDir = request('direction', 'asc');
                            $nextDir = ($isSorted && $currentDir === 'asc') ? 'desc' : 'asc';
                            
                            $alignmentClass = match($align) {
                                'right' => 'text-right pr-12',
                                'center' => 'text-center',
                                default => 'text-left'
                            };
                        ?>
                        <th class="<?php echo e($headerPadding); ?> <?php echo e($alignmentClass); ?> font-montserrat font-black text-slate-500 uppercase tracking-[0.2em]">
                            <?php if($sortKey): ?>
                                <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => $sortKey, 'direction' => $nextDir])); ?>" class="flex items-center <?php echo e($align === 'right' ? 'justify-end' : ''); ?> gap-2 group/sort hover:text-brand-indigo transition-all">
                                    <?php echo e($label); ?>

                                    <span class="flex flex-col -space-y-1.5 opacity-40 group-hover/sort:opacity-100 transition-all <?php if($isSorted): ?> opacity-100 <?php endif; ?> shrink-0">
                                        <i data-lucide="chevron-up" class="w-2.5 h-2.5 <?php if($isSorted && $currentDir === 'asc'): ?> text-brand-indigo <?php endif; ?>" style="stroke-width: 3.5"></i>
                                        <i data-lucide="chevron-down" class="w-2.5 h-2.5 <?php if($isSorted && $currentDir === 'desc'): ?> text-brand-indigo <?php endif; ?>" style="stroke-width: 3.5"></i>
                                    </span>
                                </a>
                            <?php else: ?>
                                <?php echo e($label); ?>

                            <?php endif; ?>
                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50">
                <?php if($slot->isNotEmpty()): ?>
                    <?php echo e($slot); ?>

                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo e(count($headers)); ?>" class="px-6 py-24 text-center text-slate-400 italic">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-20 h-20 rounded-[2rem] bg-slate-50 flex items-center justify-center border border-slate-100 shadow-inner">
                                    <i data-lucide="database-zap" class="w-10 h-10 text-slate-200" style="stroke-width: 2.5"></i>
                                </div>
                                <div class="space-y-1">
                                    <p class="font-montserrat font-black text-sm text-saas-text-heading uppercase tracking-tighter"><?php echo e($emptyMessage); ?></p>
                                    <p class="text-[9px] uppercase tracking-[0.3em] opacity-40 font-bold font-geist">Protocol EOF / No Records Found</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 20px; border: 1px solid transparent; background-clip: content-box; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
<?php /**PATH /var/www/resources/views/components/enterprise/data-table.blade.php ENDPATH**/ ?>