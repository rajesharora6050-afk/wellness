<?php
/**
 * HTML Cleanup Dry-Run on 20-file Sample
 * 
 * This script:
 * 1. Reads the sample file list
 * 2. Copies sample files to a test directory
 * 3. Runs cleanup on test copies (non-destructive)
 * 4. Creates BEFORE/AFTER comparison reports
 * 5. Generates QA checklist for manual review
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

$source_dir = __DIR__ . '/../content-source/';
$test_dir = __DIR__ . '/../content-test/';
$report_dir = __DIR__ . '/../cleanup-report/';

// Create directories
@mkdir($test_dir, 0755, true);
@mkdir($report_dir, 0755, true);

// Read sample list
$sample_file = __DIR__ . '/sample-20-files.txt';
if (!file_exists($sample_file)) {
    die("❌ Sample file not found. Run prepare-sample.php first.\n");
}

$sample_files = array_filter(array_map('trim', file($sample_file)));

if (empty($sample_files)) {
    die("❌ Sample list is empty.\n");
}

echo "🔍 HTML Cleanup Dry-Run on Sample\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Copy sample files to test directory
echo "📋 Copying " . count($sample_files) . " sample files to test directory...\n";

$copied = 0;
foreach ($sample_files as $filename) {
    $source = $source_dir . $filename;
    $dest = $test_dir . $filename;
    
    if (file_exists($source)) {
        copy($source, $dest);
        $copied++;
    }
}

echo "✅ Copied $copied files\n\n";

// Now run cleanup on test copies
echo "🧹 Running cleanup on test copies...\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$test_files = glob($test_dir . '*.html');
$processed = 0;
$total_before = 0;
$total_after = 0;
$qa_report = [];

foreach ($test_files as $file) {
    $filename = basename($file);
    $source_file = $source_dir . $filename;
    
    try {
        // Read original
        $original = file_get_contents($source_file);
        if ($original === false) {
            throw new Exception("Failed to read original");
        }
        
        // Clean copy
        $cleaned = cleanArticleContent(file_get_contents($file));
        
        if (strlen(trim($cleaned)) < 50) {
            echo "⊘ $filename - No significant content extracted\n";
            continue;
        }
        
        // Write cleaned back to test copy
        file_put_contents($file, $cleaned);
        
        $size_before = strlen($original);
        $size_after = strlen($cleaned);
        $reduction = round((1 - $size_after / $size_before) * 100);
        
        $total_before += $size_before;
        $total_after += $size_after;
        
        echo "✅ $filename\n";
        echo "   " . formatBytes($size_before) . " → " . formatBytes($size_after) . " ({$reduction}% reduction)\n";
        
        // Collect QA info
        $qa_report[$filename] = [
            'size_before' => $size_before,
            'size_after' => $size_after,
            'reduction' => $reduction,
            'original' => $original,
            'cleaned' => $cleaned,
        ];
        
        $processed++;
        
    } catch (Exception $e) {
        echo "❌ $filename - " . $e->getMessage() . "\n";
    }
}

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ Processed: $processed files\n";
echo "📊 Total size reduction: " . formatBytes($total_before - $total_after) . 
     " (" . round((1 - $total_after / $total_before) * 100) . "%)\n\n";

// Generate QA report
echo "📝 Generating QA reports...\n";

foreach ($qa_report as $filename => $data) {
    $report = "===========================================================\n";
    $report .= "FILE: $filename\n";
    $report .= "===========================================================\n\n";
    
    $report .= "SIZE METRICS:\n";
    $report .= "  Before:    " . formatBytes($data['size_before']) . "\n";
    $report .= "  After:     " . formatBytes($data['size_after']) . "\n";
    $report .= "  Reduction: " . $data['reduction'] . "%\n\n";
    
    $report .= "------- BEFORE (Original) -------\n";
    $report .= substr($data['original'], 0, 2000);
    $report .= "\n... [truncated] ...\n\n";
    
    $report .= "------- AFTER (Cleaned) -------\n";
    $report .= $data['cleaned'];
    $report .= "\n\n";
    
    $report .= "QA CHECKLIST:\n";
    $report .= "☐ Contains exactly one <h1> tag\n";
    $report .= "☐ Section headings (<h2>/<h3>) are preserved\n";
    $report .= "☐ Lists (<ul>/<ol>) are intact\n";
    $report .= "☐ No junk HTML (style, script, font, center, etc.)\n";
    $report .= "☐ No excessive <br> tags\n";
    $report .= "☐ No inline styles (style=\"...\")\n";
    $report .= "☐ No empty tags or divs\n";
    $report .= "☐ Medical content is meaningful and complete\n";
    $report .= "☐ Links have href attributes\n";
    $report .= "☐ Images have src and alt attributes\n";
    $report .= "☐ No suspicious content removal\n";
    $report .= "☐ HTML is valid and well-formed\n";
    
    file_put_contents($report_dir . $filename . '.txt', $report);
}

echo "✅ QA reports generated in: cleanup-report/\n\n";

echo "📂 Test files remain in: content-test/\n";
echo "   (These are COPIES - safe to review and delete)\n\n";

echo "✨ Dry-run complete!\n\n";

echo "NEXT STEPS:\n";
echo "1. Review QA reports in cleanup-report/ folder\n";
echo "2. Check test copies in content-test/ folder\n";
echo "3. Verify BEFORE/AFTER samples look correct\n";
echo "4. If satisfied, run: cleanup-html.php (without --dry-run)\n\n";

/**
 * Include cleanup functions
 */
include __DIR__ . '/cleanup-html.php';

function formatBytes($bytes) {
    $units = ['B', 'KB', 'MB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 1) . ' ' . $units[$pow];
}
?>
