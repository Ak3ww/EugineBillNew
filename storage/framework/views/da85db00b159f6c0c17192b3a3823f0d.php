<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sortable' => false,
    'field' => '',
    'align' => 'left'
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
    'sortable' => false,
    'field' => '',
    'align' => 'left'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$currentSort = request('sort');
$currentDir = request('direction', 'asc');
$isSorted = $currentSort === $field;
$nextDir = $isSorted && $currentDir === 'asc' ? 'desc' : 'asc';
$alignClass = $align === 'center' ? 'text-center' : ($align === 'right' ? 'text-right' : 'text-left');
?>

<th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider <?php echo e($alignClass); ?>">
    <?php if($sortable && $field): ?>
        <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => $field, 'direction' => $nextDir])); ?>" class="group inline-flex items-center space-x-1 hover:text-gray-900 transition">
            <span><?php echo e($slot); ?></span>
            <span class="relative flex items-center ml-1">
                <?php if($isSorted): ?>
                    <?php if($currentDir === 'asc'): ?>
                        <i class="fas fa-sort-up text-blue-600 font-bold"></i>
                    <?php else: ?>
                        <i class="fas fa-sort-down text-blue-600 font-bold"></i>
                    <?php endif; ?>
                <?php else: ?>
                    <i class="fas fa-sort text-gray-300 hover:text-gray-500 transition"></i>
                <?php endif; ?>
            </span>
        </a>
    <?php else: ?>
        <span><?php echo e($slot); ?></span>
    <?php endif; ?>
</th>
<?php /**PATH /var/www/resources/views/components/table-th.blade.php ENDPATH**/ ?>