<?php
try {
    $pdo1 = new PDO('mysql:host=127.0.0.1;port=3307;dbname=radius', 'euginebill', 'secret');
    echo "SUCCESS: radius db is on port 3307 with euginebill:secret\n";
} catch (\Exception $e) {
    echo "FAIL 3307 euginebill: " . $e->getMessage() . "\n";
}
try {
    $pdo2 = new PDO('mysql:host=127.0.0.1;port=3306;dbname=radius', 'root', '');
    echo "SUCCESS: radius db is on port 3306 with root:[empty]\n";
} catch (\Exception $e) {
    echo "FAIL 3306 root: " . $e->getMessage() . "\n";
}
