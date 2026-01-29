<?php
/**
 * FINAL Content Migration & Asset Pipeline
 * 
 * Handles:
 * TASK A - Article migration with slug generation
 * TASK B - Image migration with folder preservation
 * TASK C - Path normalization in HTML
 * TASK D - Content cleanup and isolation
 * 
 * Usage: php migrate-content.php [--dry-run] [--verbose]
 */

set_time_limit(300);
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuration
const SOURCE_ROOT = 'C:\\xampp\\htdocs\\hamiltonphysiorehab\\www.hamiltonphysiorehab.ca';
const SOURCE_INJURIES = SOURCE_ROOT . '\\Injuries-Conditions';
const SOURCE_MEDIA = SOURCE_ROOT . '\\media';

const DEST_ROOT = 'C:\\xampp\\htdocs\\wellspring-library';
const DEST_CONTENT = DEST_ROOT . '\\content-source';
const DEST_ASSETS = DEST_ROOT . '\\assets\\img';

// Global state
$stats = [
    'articles_migrated' => 0,
    'images_copied' => 0,
    'articles_skipped' => 0,
    'errors' => [],
];

$options = [
    'dry_run' => in_array('--dry-run', $argv),
    'verbose' => in_array('--verbose', $argv),
];

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "  WELLSPRING LIBRARY - FINAL CONTENT MIGRATION PIPELINE\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "Date: " . date('Y-m-d H:i:s') . "\n";
echo "Mode: " . ($options['dry_run'] ? "DRY RUN (no changes)" : "LIVE EXECUTION") . "\n";
echo "\n";

// ===================================================================
// PHASE 1: Article Migration & Path Normalization (TASK A + C)
// ===================================================================

echo "PHASE 1: Article Migration (scanning + copying + path normalization)\n";
echo "───────────────────────────────────────────────────────────────\n";

$articles = scanArticles();

if (empty($articles)) {
    echo "ERROR: No articles found!\n";
    exit(1);
}

echo "Found " . count($articles) . " articles to migrate.\n\n";

foreach ($articles as $article) {
    migrateArticle($article);
}

echo "\n✓ Article migration complete.\n";

// ===================================================================
// PHASE 2: Image Migration (TASK B)
// ===================================================================

echo "\nPHASE 2: Image Migration (copying media folder)\n";
echo "───────────────────────────────────────────────────────────────\n";

migrateImages();

echo "\n✓ Image migration complete.\n";

// ===================================================================
// FINAL REPORT
// ===================================================================

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "  MIGRATION COMPLETE - FINAL REPORT\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "Articles Migrated:  " . $stats['articles_migrated'] . "\n";
echo "Articles Skipped:   " . $stats['articles_skipped'] . "\n";
echo "Images Copied:      " . $stats['images_copied'] . "\n";

if (!empty($stats['errors'])) {
    echo "\nErrors (" . count($stats['errors']) . "):\n";
    foreach ($stats['errors'] as $error) {
        echo "  ✗ " . $error . "\n";
    }
}

echo "\nDestination Paths:\n";
echo "  Articles:  " . DEST_CONTENT . "\n";
echo "  Images:    " . DEST_ASSETS . "\n";
echo "\nNext Steps:\n";
echo "  1. Verify article count matches expected\n";
echo "  2. Check a sample article for proper content isolation\n";
echo "  3. Verify images render correctly in articles\n";
echo "  4. Run production deployment checklist\n";
echo "\n";

// ===================================================================
// HELPER FUNCTIONS
// ===================================================================

/**
 * Recursively scan Injuries-Conditions for a_* article folders
 */
function scanArticles() {
    $articles = [];
    
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(SOURCE_INJURIES, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($iterator as $path => $fileInfo) {
        // Look for a_* folders
        if ($fileInfo->isDir() && preg_match('/\/a_\d+$/', str_replace('\\', '/', $path))) {
            $articlePath = $path . '\\article.html';
            
            if (file_exists($articlePath)) {
                // Extract category/subcategory path
                $relativePath = str_replace(SOURCE_INJURIES . '\\', '', $path);
                $parts = explode('\\', $relativePath);
                
                $articles[] = [
                    'full_path' => $articlePath,
                    'folder_path' => $path,
                    'category' => $parts[0] ?? null,
                    'subcategory' => $parts[1] ?? null,
                    'article_id' => $parts[2] ?? null,
                ];
            }
        }
    }
    
    return $articles;
}

/**
 * Migrate single article: copy, rename, sanitize, normalize paths
 */
function migrateArticle($article) {
    global $stats, $options;
    
    $source = $article['full_path'];
    
    // Generate slug
    $slug = generateSlug($article);
    $dest = DEST_CONTENT . '\\' . $slug . '.html';
    
    // Read HTML
    $html = file_get_contents($source);
    if ($html === false) {
        $stats['articles_skipped']++;
        $stats['errors'][] = "Failed to read: {$source}";
        return;
    }
    
    // Sanitize and extract main content
    $html = sanitizeArticle($html);
    
    // Normalize image paths: /media/ -> /assets/img/
    $html = normalizePaths($html);
    
    // Wrap in article tag
    $html = wrapInArticleTag($html);
    
    // Write to destination
    if (!$options['dry_run']) {
        if (file_put_contents($dest, $html) === false) {
            $stats['articles_skipped']++;
            $stats['errors'][] = "Failed to write: {$dest}";
            return;
        }
    }
    
    $stats['articles_migrated']++;
    
    if ($options['verbose']) {
        echo "  ✓ " . basename($slug) . ".html\n";
        echo "      Path: " . $article['category'] . " / " . $article['subcategory'] . "\n";
    }
}

/**
 * Generate clean, deterministic slug from article metadata
 * Format: category-subcategory-aID.html
 * Example: ankle-anatomy-a47.html
 */
function generateSlug($article) {
    $category = slugify($article['category'] ?? 'unknown');
    $subcategory = slugify($article['subcategory'] ?? 'unknown');
    $id = str_replace('a_', 'a', $article['article_id'] ?? 'a0');
    
    return $category . '-' . $subcategory . '-' . $id;
}

/**
 * Convert text to URL-safe slug
 */
function slugify($text) {
    // Handle null/empty
    if (empty($text)) {
        return 'unknown';
    }
    
    // Convert to lowercase
    $text = strtolower($text);
    
    // Replace spaces and underscores with hyphens
    $text = preg_replace('/[\s_]+/', '-', $text);
    
    // Remove non-alphanumeric characters except hyphens
    $text = preg_replace('/[^a-z0-9\-]/', '', $text);
    
    // Remove consecutive hyphens
    $text = preg_replace('/-+/', '-', $text);
    
    // Trim hyphens from edges
    $text = trim($text, '-');
    
    return $text;
}

/**
 * Sanitize article HTML: remove scripts, styles, headers, footers, nav
 */
function sanitizeArticle($html) {
    // Extract body content if present
    if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $html, $match)) {
        $html = $match[1];
    }
    
    // Remove dangerous content
    $html = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $html);
    $html = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $html);
    $html = preg_replace('/<meta[^>]*>/is', '', $html);
    $html = preg_replace('/<link[^>]*>/is', '', $html);
    $html = preg_replace('/<(header|footer|nav)[^>]*>.*?<\/(header|footer|nav)>/is', '', $html);
    
    // Extract main article content
    // Try multiple patterns
    if (preg_match('/<main[^>]*site-body[^>]*>(.*?)<\/main>/is', $html, $match)) {
        $html = $match[1];
    } elseif (preg_match('/<main[^>]*>(.*?)<\/main>/is', $html, $match)) {
        $html = $match[1];
    } elseif (preg_match('/<div[^>]*site-body[^>]*>(.*?)<\/div>/is', $html, $match)) {
        $html = $match[1];
    } elseif (preg_match('/<section[^>]*>(.*?)<\/section>/is', $html, $match)) {
        $html = $match[1];
    }
    
    return trim($html);
}

/**
 * Normalize image paths: /media/ -> /assets/img/
 * Also handles relative paths like ../media/
 */
function normalizePaths($html) {
    // Pattern 1: Absolute paths /media/
    $html = preg_replace(
        '/src=["\']\/media\//',
        'src="/assets/img/',
        $html
    );
    
    // Pattern 2: Relative paths ../../../media/
    $html = preg_replace(
        '/src=["\'](?:\.\.\/)*media\//',
        'src="/assets/img/',
        $html
    );
    
    // Pattern 3: HTTP(S) URLs pointing to media
    $html = preg_replace(
        '/src=["\']https?:\/\/[^\/]*\/media\//',
        'src="/assets/img/',
        $html
    );
    
    return $html;
}

/**
 * Wrap HTML content in <article class="ws-article">
 */
function wrapInArticleTag($html) {
    // Only wrap if not already wrapped
    if (stripos($html, '<article') === false) {
        $html = '<article class="ws-article">' . $html . '</article>';
    }
    
    return $html;
}

/**
 * Migrate images: copy media folder to assets/img
 */
function migrateImages() {
    global $stats, $options;
    
    if (!is_dir(SOURCE_MEDIA)) {
        echo "WARNING: Source media folder not found: " . SOURCE_MEDIA . "\n";
        return;
    }
    
    // Create destination if needed
    if (!$options['dry_run'] && !is_dir(DEST_ASSETS)) {
        mkdir(DEST_ASSETS, 0755, true);
    }
    
    // Copy recursively
    $count = copyDirectory(SOURCE_MEDIA . '\\img', DEST_ASSETS, $options);
    
    $stats['images_copied'] = $count;
    echo "Copied " . $count . " image files from " . SOURCE_MEDIA . "\\img to " . DEST_ASSETS . "\n";
}

/**
 * Recursively copy directory
 */
function copyDirectory($source, $dest, $options) {
    $count = 0;
    
    if (!is_dir($source)) {
        return $count;
    }
    
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($iterator as $path => $fileInfo) {
        $relative = str_replace($source . '\\', '', $path);
        $destPath = $dest . '\\' . $relative;
        
        if ($fileInfo->isDir()) {
            if (!$options['dry_run'] && !is_dir($destPath)) {
                mkdir($destPath, 0755, true);
            }
        } else {
            if (!$options['dry_run']) {
                // Create parent directory if needed
                $destDir = dirname($destPath);
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                copy($path, $destPath);
            }
            $count++;
        }
    }
    
    return $count;
}
