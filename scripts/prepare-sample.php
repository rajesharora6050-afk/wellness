<?php
/**
 * Prepare a representative 20-file sample for dry-run testing
 * Selects files of varying sizes and characteristics
 */

$source_dir = __DIR__ . '/../content-source/';
$files = glob($source_dir . '*.html');

if (empty($files)) {
    die("❌ No HTML files found\n");
}

// Get file sizes
$file_info = [];
foreach ($files as $file) {
    $size = filesize($file);
    $file_info[] = [
        'path' => $file,
        'name' => basename($file),
        'size' => $size,
    ];
}

echo "📊 Total HTML files: " . count($file_info) . "\n";

// Calculate size statistics
$sizes = array_map(function($f) { return $f['size']; }, $file_info);
$min = min($sizes);
$max = max($sizes);
$avg = array_sum($sizes) / count($sizes);
$median = $sizes[intval(count($sizes) / 2)];

sort($file_info, SORT_REGULAR);
usort($file_info, function($a, $b) { return $a['size'] <=> $b['size']; });

echo "\n📈 Size Distribution:\n";
echo "   Min:    " . formatBytes($min) . "\n";
echo "   Max:    " . formatBytes($max) . "\n";
echo "   Avg:    " . formatBytes($avg) . "\n";
echo "   Median: " . formatBytes($median) . "\n";

// Select representative sample
$sample = [];

// Add extremes: smallest and largest
$sample[] = array_shift($file_info);  // smallest
$sample[] = array_pop($file_info);    // largest

// Add median
$median_idx = intval(count($file_info) / 2);
$sample[] = array_splice($file_info, $median_idx, 1)[0];

// Add files near quartiles
$q1_idx = intval(count($file_info) * 0.25);
$q3_idx = intval(count($file_info) * 0.75);
$sample[] = $file_info[$q1_idx];
$sample[] = $file_info[$q3_idx];

// Add 15 more random selections
while (count($sample) < 20 && !empty($file_info)) {
    $idx = rand(0, count($file_info) - 1);
    $sample[] = array_splice($file_info, $idx, 1)[0];
}

usort($sample, function($a, $b) { return $a['size'] <=> $b['size']; });

echo "\n✅ Selected 20-file representative sample:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

foreach ($sample as $i => $file) {
    echo ($i + 1) . ". " . $file['name'] . " (" . formatBytes($file['size']) . ")\n";
}

echo "\n💾 Sample characteristics:\n";
$sizes = array_map(function($f) { return $f['size']; }, $sample);
echo "   Min:    " . formatBytes(min($sizes)) . "\n";
echo "   Max:    " . formatBytes(max($sizes)) . "\n";
echo "   Avg:    " . formatBytes(array_sum($sizes) / count($sizes)) . "\n";
echo "   Total:  " . formatBytes(array_sum($sizes)) . "\n";

// Save sample list to file for later reference
$sample_list = array_map(function($f) { return $f['name']; }, $sample);
file_put_contents(__DIR__ . '/sample-20-files.txt', implode("\n", $sample_list));

echo "\n✨ Sample list saved to: scripts/sample-20-files.txt\n";

function formatBytes($bytes) {
    $units = ['B', 'KB', 'MB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 1) . ' ' . $units[$pow];
}
?>
