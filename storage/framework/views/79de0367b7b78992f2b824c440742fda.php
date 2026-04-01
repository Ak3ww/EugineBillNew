<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'action', // The URL to POST to with @method('DELETE')
    'itemName' => 'item ini', // Label for SweetAlert confirm text
    'id' => null, // Optional custom form ID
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
    'action', // The URL to POST to with @method('DELETE')
    'itemName' => 'item ini', // Label for SweetAlert confirm text
    'id' => null, // Optional custom form ID
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Generate a unique ID if none is provided
    $formId = $id ?? 'delete-form-' . uniqid();
?>

<form id="<?php echo e($formId); ?>" action="<?php echo e($action); ?>" method="POST" class="inline">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="button" 
            onclick="confirmDelete('<?php echo e($formId); ?>', '<?php echo e(addslashes($itemName)); ?>')" 
            <?php echo e($attributes->merge(['class' => 'text-red-500 hover:text-red-700 transition font-bold', 'title' => 'Delete'])); ?>>
        <i class="fas fa-trash <?php echo e($slot->isEmpty() ? '' : 'mr-1'); ?>"></i>
        <?php echo e($slot); ?>

    </button>
</form>
<?php /**PATH /var/www/resources/views/components/delete-button.blade.php ENDPATH**/ ?>