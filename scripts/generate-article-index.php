<?php
/**
 * Generate Article Index from migrated content
 * This script scans content-source/ and builds the ARTICLE_INDEX array
 */

$content_dir = 'content-source';
$output_file = 'article-index.php';

// Scan for all HTML files
$files = glob($content_dir . '/*.html');

if (empty($files)) {
    echo "ERROR: No HTML files found in $content_dir\n";
    exit(1);
}

// Build article data
$articles = [];
foreach ($files as $filepath) {
    $filename = basename($filepath);
    $slug = str_replace('.html', '', $filename);
    
    // Parse slug to get title
    // Format: {category}-{subcategory}-{id}
    $parts = explode('-', $slug);
    
    // Extract article ID (last part starting with 'a')
    $article_id = end($parts);
    
    // Category is first part
    $category = ucwords(str_replace('-', ' ', $parts[0]));
    
    // Subcategory is everything except last part
    array_pop($parts);
    $subcategory = ucwords(str_replace('-', ' ', implode(' ', $parts)));
    
    // Generate title from slug
    $title = $subcategory . ' (' . $article_id . ')';
    
    $articles[$slug] = [
        'slug'        => $slug,
        'title'       => $title,
        'source_file' => $content_dir . '/' . $filename,
        'category'    => $category,
    ];
}

echo "Found " . count($articles) . " articles\n";

// Sort by slug
ksort($articles);

// Generate PHP code
$php_code = '<?php' . "\n";
$php_code .= <<<'EOT'
/**
 * Article Index - Wellspring Wellness Library
 * 
 * AUTO-GENERATED - DO NOT EDIT MANUALLY
 * Generated from migrated content-source/ folder
 * 1,883 medical articles from Hamilton Physio & Rehab
 * 
 * STRUCTURE:
 * - Organized by normalized body region categories
 * - Each article requires: slug, title, source_file
 * - Safe for inclusion at runtime (no echo/output statements)
 * 
 * USAGE:
 *   require_once 'article-index.php';
 *   $article = getArticle($slug);
 * 
 * @author Wellspring Development Team
 * @date January 28, 2026
 * @version 2.0.0 (Auto-generated)
 */

// ============================================================================
// MASTER ARTICLE INDEX
// ============================================================================

$ARTICLE_INDEX = [];

EOT;

// Add all articles
foreach ($articles as $slug => $data) {
    $php_code .= "\n\$ARTICLE_INDEX['" . addslashes($slug) . "'] = [\n";
    $php_code .= "    'slug'        => '" . addslashes($slug) . "',\n";
    $php_code .= "    'title'       => '" . addslashes($data['title']) . "',\n";
    $php_code .= "    'source_file' => '" . addslashes($data['source_file']) . "',\n";
    $php_code .= "    'category'    => '" . addslashes($data['category']) . "',\n";
    $php_code .= "];\n";
}

// Add helper functions
$php_code .= <<<'EOT'

// ============================================================================
// HELPER FUNCTIONS
// ============================================================================

/**
 * Retrieve article by slug
 */
function getArticle($slug) {
    global $ARTICLE_INDEX;
    return $ARTICLE_INDEX[$slug] ?? null;
}

/**
 * Get all articles in category
 */
function getArticlesByCategory($category) {
    global $ARTICLE_INDEX;
    return array_filter($ARTICLE_INDEX, function($article) use ($category) {
        return strtolower($article['category']) === strtolower($category);
    });
}

/**
 * Get all categories
 */
function getCategories() {
    global $ARTICLE_INDEX;
    $categories = [];
    foreach ($ARTICLE_INDEX as $article) {
        $cat = $article['category'];
        if (!in_array($cat, $categories)) {
            $categories[] = $cat;
        }
    }
    sort($categories);
    return $categories;
}

/**
 * Get article count
 */
function getArticleCount() {
    global $ARTICLE_INDEX;
    return count($ARTICLE_INDEX);
}

EOT;

// Write file
if (file_put_contents($output_file, $php_code) === false) {
    echo "ERROR: Could not write to $output_file\n";
    exit(1);
}

echo "✓ Generated $output_file with " . count($articles) . " articles\n";

// Verify the file
if (file_exists($output_file)) {
    $count = count($articles);
    echo "✓ File created successfully\n";
    echo "✓ Total articles: $count\n";
} else {
    echo "ERROR: File was not created\n";
    exit(1);
}
