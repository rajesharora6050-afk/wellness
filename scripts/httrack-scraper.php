<?php
/**
 * HTTrack HTML Scraper Utility - One-Time Use
 * 
 * Scans HTTrack downloaded HTML files and generates PHP array
 * compatible with article-index.php
 * 
 * Usage:
 *   php scripts/httrack-scraper.php /path/to/httrack/folder
 * 
 * Output:
 *   Generates PHP code that can be pasted into article-index.php
 * 
 * @author Senior PHP Engineer
 * @date January 27, 2026
 */

// ============================================================================
// CONFIGURATION
// ============================================================================

// Keywords for category detection
$CATEGORY_KEYWORDS = [
    'ankle' => ['ankle'],
    'knee' => ['knee', 'acl', 'meniscus'],
    'hip' => ['hip', 'labral'],
    'lower back' => ['lower back', 'lumbar', 'sciatica', 'disc'],
    'mid back' => ['mid back', 'thoracic', 'mid-back'],
    'upper back & neck' => ['neck', 'cervical', 'whiplash', 'upper back', 'shoulder blade'],
    'shoulder' => ['shoulder', 'rotator cuff', 'frozen shoulder', 'impingement'],
    'elbow' => ['elbow', 'tennis elbow', 'golfer\'s elbow'],
    'wrist' => ['wrist', 'carpal tunnel'],
    'hand' => ['hand'],
    'foot' => ['foot', 'plantar', 'morton'],
];

// ============================================================================
// FUNCTIONS
// ============================================================================

/**
 * Extract title from HTML file
 * Tries <title> tag first, then first <h1>
 */
function extractTitle($html_content) {
    // Try title tag
    if (preg_match('/<title[^>]*>([^<]+)<\/title>/i', $html_content, $matches)) {
        $title = trim($matches[1]);
        if (!empty($title)) {
            return $title;
        }
    }
    
    // Try h1 tag
    if (preg_match('/<h1[^>]*>([^<]+)<\/h1>/i', $html_content, $matches)) {
        $title = trim($matches[1]);
        if (!empty($title)) {
            return $title;
        }
    }
    
    // Try h2 tag as fallback
    if (preg_match('/<h2[^>]*>([^<]+)<\/h2>/i', $html_content, $matches)) {
        $title = trim($matches[1]);
        if (!empty($title)) {
            return $title;
        }
    }
    
    return null;
}

/**
 * Generate URL-friendly slug from title
 * Converts to lowercase, removes special chars, hyphens spaces
 */
function generateSlug($title) {
    // Convert to lowercase
    $slug = strtolower($title);
    
    // Remove HTML entities
    $slug = html_entity_decode($slug);
    
    // Replace spaces and underscores with hyphens
    $slug = preg_replace('/[\s_]+/', '-', $slug);
    
    // Remove special characters, keep only alphanumeric and hyphens
    $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
    
    // Remove multiple consecutive hyphens
    $slug = preg_replace('/-+/', '-', $slug);
    
    // Trim hyphens from start and end
    $slug = trim($slug, '-');
    
    // Limit length
    $slug = substr($slug, 0, 100);
    
    return $slug;
}

/**
 * Detect category from title and filename
 * Returns category name or 'Uncategorized'
 */
function detectCategory($title, $filename, $category_keywords) {
    $search_text = strtolower($title . ' ' . $filename);
    
    foreach ($category_keywords as $category => $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($search_text, strtolower($keyword)) !== false) {
                return $category;
            }
        }
    }
    
    return 'Uncategorized';
}

/**
 * Extract base filename without extension
 */
function getBaseFilename($filepath) {
    return basename($filepath, '.html');
}

/**
 * Scan directory recursively for HTML files
 */
function scanForHtmlFiles($directory) {
    $files = [];
    
    if (!is_dir($directory)) {
        echo "Error: Directory does not exist: {$directory}\n";
        return $files;
    }
    
    $iterator = new RecursiveDirectoryIterator($directory);
    $iterator = new RecursiveIteratorIterator($iterator);
    $regex = new RegexIterator($iterator, '/^.+\.html$/i', RecursiveRegexIterator::GET_MATCH);
    
    foreach ($regex as $file) {
        $files[] = $file[0];
    }
    
    return $files;
}

/**
 * Process single HTML file and extract metadata
 */
function processHtmlFile($filepath, $category_keywords) {
    if (!file_exists($filepath)) {
        return null;
    }
    
    $content = file_get_contents($filepath);
    if ($content === false) {
        return null;
    }
    
    // Extract title
    $title = extractTitle($content);
    if (empty($title)) {
        return null;
    }
    
    // Generate slug
    $base_slug = generateSlug($title);
    $filename = getBaseFilename($filepath);
    
    // Detect category
    $category = detectCategory($title, $filename, $category_keywords);
    
    // Clean up title (remove extra whitespace)
    $title = preg_replace('/\s+/', ' ', $title);
    $title = trim($title);
    
    return [
        'title' => $title,
        'slug_base' => $base_slug,
        'filename' => $filename,
        'category' => $category,
        'source_file' => basename($filepath),
        'filepath' => $filepath,
    ];
}

/**
 * Group articles by category
 */
function groupByCategory($articles) {
    $grouped = [];
    
    foreach ($articles as $article) {
        $category = $article['category'];
        
        if (!isset($grouped[$category])) {
            $grouped[$category] = [];
        }
        
        $grouped[$category][] = $article;
    }
    
    return $grouped;
}

/**
 * Format article array for PHP output
 */
function formatArticleArray($article) {
    $slug = $article['slug_base'] . '-' . substr(md5($article['filename']), 0, 10);
    
    return sprintf(
        "                [\n" .
        "                    'slug' => '%s',\n" .
        "                    'title' => '%s',\n" .
        "                    'source_file' => '%s',\n" .
        "                ],",
        addslashes($slug),
        addslashes($article['title']),
        addslashes($article['source_file'])
    );
}

/**
 * Format category section for PHP output
 */
function formatCategorySection($category_name, $articles) {
    // Create display name from category name
    $display_name = ucwords($category_name);
    $icon = 'fas fa-bone';
    
    $output = "        '{$category_name}' => [\n";
    $output .= "            'display_name' => '{$display_name}',\n";
    $output .= "            'icon' => '{$icon}',\n";
    $output .= "            'description' => '{$display_name} articles',\n";
    $output .= "            'articles' => [\n";
    
    foreach ($articles as $article) {
        $output .= formatArticleArray($article) . "\n";
    }
    
    $output .= "            ],\n";
    $output .= "        ],\n";
    
    return $output;
}

/**
 * Generate PHP code for article-index.php
 */
function generatePhpCode($grouped_articles, $total_articles) {
    $php_code = "return [\n";
    $php_code .= "    'meta' => [\n";
    $php_code .= "        'version' => '1.0',\n";
    $php_code .= "        'last_updated' => '" . date('Y-m-d') . "',\n";
    $php_code .= "        'total_categories' => " . count($grouped_articles) . ",\n";
    $php_code .= "        'total_articles' => {$total_articles},\n";
    $php_code .= "    ],\n";
    $php_code .= "    \n";
    $php_code .= "    'categories' => [\n";
    
    // Sort categories by name (excluding Uncategorized)
    $sorted = [];
    foreach ($grouped_articles as $cat => $items) {
        if ($cat !== 'Uncategorized') {
            $sorted[$cat] = $items;
        }
    }
    ksort($sorted);
    
    // Add Uncategorized at the end if it exists
    if (isset($grouped_articles['Uncategorized'])) {
        $sorted['Uncategorized'] = $grouped_articles['Uncategorized'];
    }
    
    foreach ($sorted as $category => $articles) {
        $php_code .= formatCategorySection($category, $articles);
    }
    
    $php_code .= "    ],\n";
    $php_code .= "];\n";
    
    return $php_code;
}

// ============================================================================
// MAIN EXECUTION
// ============================================================================

// Get directory from command line argument
if ($argc < 2) {
    echo "Usage: php httrack-scraper.php /path/to/httrack/folder\n";
    echo "\nExample:\n";
    echo "  php httrack-scraper.php /home/user/website-mirror\n";
    exit(1);
}

$httrack_dir = $argv[1];

// Verify directory exists
if (!is_dir($httrack_dir)) {
    echo "Error: Directory not found: {$httrack_dir}\n";
    exit(1);
}

echo "Scanning for HTML files in: {$httrack_dir}\n";
echo str_repeat("-", 80) . "\n\n";

// Scan for HTML files
$html_files = scanForHtmlFiles($httrack_dir);

if (empty($html_files)) {
    echo "Error: No HTML files found in directory\n";
    exit(1);
}

echo "Found " . count($html_files) . " HTML files\n";
echo "Processing files...\n\n";

// Process each file
$articles = [];
$skipped = 0;

foreach ($html_files as $filepath) {
    $relative_path = str_replace($httrack_dir, '', $filepath);
    
    $article = processHtmlFile($filepath, $CATEGORY_KEYWORDS);
    
    if ($article === null) {
        $skipped++;
        echo "⚠ Skip: {$relative_path}\n";
        continue;
    }
    
    $articles[] = $article;
    echo "✓ " . sprintf("%-60s", substr($article['title'], 0, 60)) . 
         " [{$article['category']}]\n";
}

echo "\n" . str_repeat("-", 80) . "\n";
echo "Processed: " . count($articles) . " articles\n";
echo "Skipped: {$skipped} files\n";
echo str_repeat("-", 80) . "\n\n";

// Group by category
$grouped = groupByCategory($articles);

// Generate PHP code
$php_code = generatePhpCode($grouped, count($articles));

// Output results
echo "GENERATED PHP ARRAY FOR article-index.php:\n";
echo "=" . str_repeat("=", 79) . "\n\n";
echo $php_code;
echo "\n" . "=" . str_repeat("=", 79) . "\n\n";

// Summary
echo "SUMMARY:\n";
echo "--------\n";
foreach ($grouped as $category => $items) {
    echo sprintf("%-30s %3d articles\n", $category . ":", count($items));
}
echo "\n";
echo "Total articles: " . count($articles) . "\n";
echo "Total categories: " . count($grouped) . "\n";
echo "\n";

// Save to file
$output_file = 'httrack-article-index-' . date('Y-m-d-His') . '.php';
$generated_code = "<?php\n/**\n * Generated from HTTrack scraper\n * " . 
                 date('Y-m-d H:i:s') . "\n */\n\n" . $php_code;

if (file_put_contents($output_file, $generated_code)) {
    echo "✓ Output saved to: {$output_file}\n";
} else {
    echo "✗ Failed to save output file\n";
}

echo "\n";
echo "Next steps:\n";
echo "1. Review the generated PHP code above\n";
echo "2. Check for any categorization errors\n";
echo "3. Adjust slugs or titles as needed\n";
echo "4. Copy the array into article-index.php\n";
echo "5. Create corresponding HTML files in content-source/\n";
