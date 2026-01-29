<?php
/**
 * Generate 20-file representative sample
 * Includes: smallest, largest, median, quartiles, and random files
 */

$source_dir = dirname(__DIR__) . '/content-source/';

// Get all HTML files
$files = glob($source_dir . '*.html');

if (count($files) < 20) {
    die("❌ Fewer than 20 files found. Cannot create representative sample.\n");
}

echo "📊 Total HTML files found: " . count($files) . "\n\n";

// Calculate sizes
$file_info = [];
foreach ($files as $file) {
    $file_info[] = [
        'path' => $file,
        'name' => basename($file),
        'size' => filesize($file),
    ];
}

// Sort by size
usort($file_info, function($a, $b) {
    return $a['size'] <=> $b['size'];
});

// Select sample: extremes + quartiles + random
$sample = [];

// Always include extremes
array_push($sample, $file_info[0]); // smallest
array_push($sample, end($file_info)); // largest

// Add quartile points
$q_indices = [
    intval(count($file_info) * 0.25),
    intval(count($file_info) * 0.50),
    intval(count($file_info) * 0.75),
];

foreach ($q_indices as $idx) {
    $sample[] = $file_info[$idx];
}

// Add 15 random files from remaining
$remaining = [];
for ($i = 0; $i < count($file_info); $i++) {
    // Skip if already in sample
    $skip = false;
    foreach ($sample as $s) {
        if ($s['name'] === $file_info[$i]['name']) {
            $skip = true;
            break;
        }
    }
    if (!$skip) {
        $remaining[] = $file_info[$i];
    }
}

// Shuffle and take 15
shuffle($remaining);
for ($i = 0; $i < 15 && $i < count($remaining); $i++) {
    $sample[] = $remaining[$i];
}

// Sort by size for display
usort($sample, function($a, $b) {
    return $a['size'] <=> $b['size'];
});

echo "📋 Selected 20 representative files:\n";
echo str_repeat('═', 60) . "\n";

foreach ($sample as $i => $file) {
    printf("%2d. %-40s %8s\n", $i + 1, $file['name'], formatBytes($file['size']));
}

// Calculate sample statistics
$sizes = array_map(function($f) { return $f['size']; }, $sample);
$total_size = array_sum($sizes);

echo "\n📈 Sample Statistics:\n";
echo "   Smallest:    " . formatBytes(min($sizes)) . "\n";
echo "   Largest:     " . formatBytes(max($sizes)) . "\n";
echo "   Average:     " . formatBytes($total_size / count($sample)) . "\n";
echo "   Total:       " . formatBytes($total_size) . "\n";

// Save sample list
$sample_txt = array_map(function($f) { return $f['name']; }, $sample);
$sample_file = dirname(__DIR__) . '/scripts/sample-20-files.txt';
file_put_contents($sample_file, implode("\n", $sample_txt) . "\n");

echo "\n✅ Sample list saved to: scripts/sample-20-files.txt\n";
echo "✨ Ready for Phase 1 dry-run\n";

function formatBytes($bytes) {
    $units = ['B', 'KB', 'MB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 1) . ' ' . $units[$pow];
}
?>
