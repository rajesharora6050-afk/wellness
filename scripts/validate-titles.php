<?php
/**
 * Article Title Validation Utility
 * 
 * Command-line tool to validate and report on article titles.
 * Useful for identifying placeholder titles and extraction issues.
 * 
 * Usage:
 *   php scripts/validate-titles.php           (full report)
 *   php scripts/validate-titles.php --fix     (show suggested fixes)
 *   php scripts/validate-titles.php --export  (save report to JSON)
 */

require_once __DIR__ . '/../article-index.php';

// Parse command line options
$full_report = true;
$fix_mode = in_array('--fix', $argv);
$export_mode = in_array('--export', $argv);
$json_only = in_array('--json', $argv);

// Get validation report
echo !$json_only ? "🔍 Validating all article titles...\n" : "";
$report = validateAllArticleTitles();

// If JSON mode, just output and exit
if ($json_only) {
    echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit(0);
}

// Display summary
echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "📊 Article Title Validation Report\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "Total Articles:        " . $report['total_articles'] . "\n";
echo "✅ Valid Titles:        " . $report['valid_titles'] . "\n";
echo "⚠️  Placeholder Titles:  " . $report['placeholder_titles'] . "\n";
echo "📝 Extracted Titles:    " . $report['extracted_titles'] . "\n";
echo "❌ Extraction Failed:   " . $report['extraction_failed'] . "\n";

// Show potential improvements
if (!empty($report['improvements'])) {
    echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "🔧 Potential Improvements (" . count($report['improvements']) . ")\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    foreach ($report['improvements'] as $index => $improvement) {
        echo ($index + 1) . ". " . $improvement['slug'] . "\n";
        echo "   Before: \"" . $improvement['before'] . "\"\n";
        echo "   After:  \"" . $improvement['after'] . "\"\n";
        echo "   Reason: " . $improvement['reason'] . "\n\n";
    }
    
    if ($fix_mode) {
        echo "\n💡 To apply these fixes, manually update the titles in article-index.php\n";
        echo "   or use: php scripts/validate-titles.php --export\n";
    }
}

// Show issues
if (!empty($report['issues'])) {
    echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "⚠️  Issues Found (" . count($report['issues']) . ")\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    foreach ($report['issues'] as $issue) {
        echo "• " . $issue['slug'] . "\n";
        echo "  Title: \"" . $issue['title'] . "\"\n";
        echo "  Issue: " . $issue['issue'] . "\n\n";
    }
}

// Export mode
if ($export_mode) {
    $export_file = __DIR__ . '/../title-validation-report.json';
    $json_data = json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    
    if (file_put_contents($export_file, $json_data)) {
        echo "\n✅ Report exported to: title-validation-report.json\n";
    } else {
        echo "\n❌ Failed to export report\n";
    }
}

// Summary
echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$improvement_pct = round(($report['extracted_titles'] + $report['placeholder_titles']) / $report['total_articles'] * 100, 1);

if ($report['placeholder_titles'] === 0 && empty($report['issues'])) {
    echo "✨ All titles look good!\n";
} else {
    echo "⚠️  Found " . count($report['improvements']) . " improvements available\n";
    echo "   (" . $improvement_pct . "% of articles)\n";
}

echo "\nCommands:\n";
echo "  --fix     Show fixes in detail\n";
echo "  --export  Save full report to JSON\n";
echo "  --json    Output raw JSON only\n";
echo "\n";
?>
