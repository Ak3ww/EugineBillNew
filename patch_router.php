<?php
$file = '/var/www/euginebill/app/Http/Controllers/Admin/RouterController.php';
$content = file_get_contents($file);
$content = str_replace(
    '$radius->registerNas($validated[\'host\'], $validated[\'name\'], $nasSecret);',
    'if ($radius->isEnabled()) { $radius->registerNas($validated[\'host\'], $validated[\'name\'], $nasSecret); }',
    $content
);
file_put_contents($file, $content);
echo "Patched RouterController\n";
