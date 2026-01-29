<?php
// Simple 20-file sample selection - no complex logic
$source_dir = dirname(__DIR__) . '/content-source/';
$files = glob($source_dir . '*.html');
shuffle($files);
$sample = array_slice($files, 0, 20);

$names = array_map('basename', $sample);
file_put_contents(dirname(__DIR__) . '/scripts/sample-20-files.txt', implode("\n", $names) . "\n");

echo "✅ Selected 20-file sample\n";
foreach ($names as $i => $name) {
    echo ($i + 1) . ". $name\n";
}
?>
