<?php
require_once __DIR__ . '/includes/db.php';

echo "Checking product images in database:\n\n";

$res = $conn->query("SELECT id, title, image FROM products LIMIT 10");
while($r = $res->fetch_assoc()) {
    echo "ID: " . $r['id'] . " - Image: " . $r['image'] . "\n";
    
    // Check if file exists
    $file_path = __DIR__ . '/assets/images/' . $r['image'];
    if(file_exists($file_path)) {
        echo "  ✓ File exists\n";
    } else {
        echo "  ✗ File NOT found at: " . $file_path . "\n";
    }
}

echo "\n\nFiles in assets/images directory:\n";
$files = scandir(__DIR__ . '/assets/images');
foreach($files as $file) {
    if($file != '.' && $file != '..') {
        echo "  - " . $file . "\n";
    }
}
?>
