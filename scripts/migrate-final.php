<?php
/**
 * FINAL Content Migration - Phase 1 Only (Fast Article Migration)
 * Handles direct copying with minimal processing
 */

set_time_limit(600);

const SOURCE_ROOT = 'C:\\xampp\\htdocs\\hamiltonphysiorehab\\www.hamiltonphysiorehab.ca';
const SOURCE_INJURIES = SOURCE_ROOT . '\\Injuries-Conditions';
const SOURCE_MEDIA = SOURCE_ROOT . '\\media';

const DEST_ROOT = 'C:\\xampp\\htdocs\\wellspring-library';
const DEST_CONTENT = DEST_ROOT . '\\content-source';
const DEST_ASSETS = DEST_ROOT . '\\assets\\img';

// Globals
$stats = ['articles' => 0, 'images' => 0, 'errors' => []];

// ===================================================================
// PHASE 1: Article Migration
// ===================================================================

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "  ARTICLE MIGRATION PHASE\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "Date: " . date('Y-m-d H:i:s') . "\n\n";

// Ensure dest exists
@mkdir(DEST_CONTENT, 0755, true);

// Scan for articles
$articles = scanArticles(SOURCE_INJURIES);
echo "Found " . count($articles) . " articles to migrate.\n\n";

// Process each article
$count = 0;
foreach ($articles as $sourcePath => $metadata) {
    if (++$count % 100 === 0) {
        echo "  Processed: $count / " . count($articles) . "\n";
        flush();
    }
    
    try {
        $slug = buildSlug($metadata);
        $destPath = DEST_CONTENT . '\\' . $slug . '.html';
        
        // Read HTML
        $html = file_get_contents($sourcePath);
        if ($html === false) throw new Exception("Cannot read file");
        
        // Extract body
        if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $html, $m)) {
            $html = $m[1];
        }
        
        // Remove scripts, styles, headers, footers
        $html = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $html);
        $html = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $html);
        $html = preg_replace('/<meta[^>]*>/i', '', $html);
        $html = preg_replace('/<link[^>]*>/i', '', $html);
        $html = preg_replace('/<(header|footer|nav)[^>]*>.*?<\/(header|footer|nav)>/is', '', $html);
        
        // Extract main content
        if (preg_match('/<main[^>]*site-body[^>]*>(.*?)<\/main>/is', $html, $m)) {
            $html = $m[1];
        } elseif (preg_match('/<main[^>]*>(.*?)<\/main>/is', $html, $m)) {
            $html = $m[1];
        } elseif (preg_match('/<div[^>]*site-body[^>]*>(.*?)<\/div>/is', $html, $m)) {
            $html = $m[1];
        } elseif (preg_match('/<section[^>]*>(.*?)<\/section>/is', $html, $m)) {
            $html = $m[1];
        }
        
        // Normalize paths
        $html = preg_replace('/src=["\']\/media\//', 'src="/assets/img/', $html);
        $html = preg_replace('/src=["\'](?:\.\.\/)*media\//', 'src="/assets/img/', $html);
        $html = preg_replace('/src=["\']https?:\/\/[^\/]*\/media\//', 'src="/assets/img/', $html);
        
        // Wrap
        if (stripos($html, '<article') === false) {
            $html = '<article class="ws-article">' . trim($html) . '</article>';
        }
        
        // Write
        file_put_contents($destPath, $html, LOCK_EX);
        $stats['articles']++;
        
    } catch (Exception $e) {
        $stats['errors'][] = $sourcePath . ': ' . $e->getMessage();
    }
}

echo "\n✓ Article migration complete: " . $stats['articles'] . " articles migrated\n";

// ===================================================================
// PHASE 2: Image Migration
// ===================================================================

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "  IMAGE MIGRATION PHASE\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

$sourceImg = SOURCE_MEDIA . '\\img';
if (is_dir($sourceImg)) {
    @mkdir(DEST_ASSETS, 0755, true);
    echo "Copying media folder...\n";
    $stats['images'] = copyTree($sourceImg, DEST_ASSETS);
    echo "✓ Image migration complete: " . $stats['images'] . " images copied\n";
} else {
    echo "WARNING: Source media not found\n";
}

// ===================================================================
// Report
// ===================================================================

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "  MIGRATION COMPLETE\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "Articles Migrated: " . $stats['articles'] . "\n";
echo "Images Copied:     " . $stats['images'] . "\n";
echo "Errors:            " . count($stats['errors']) . "\n";

if (!empty($stats['errors'])) {
    echo "\nFirst 5 Errors:\n";
    for ($i = 0; $i < min(5, count($stats['errors'])); $i++) {
        echo "  - " . $stats['errors'][$i] . "\n";
    }
}

echo "\nDestination paths:\n";
echo "  Articles: " . DEST_CONTENT . "\n";
echo "  Images:   " . DEST_ASSETS . "\n\n";

// ===================================================================
// Helper Functions
// ===================================================================

function scanArticles($path) {
    $articles = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($iterator as $file) {
        $name = $file->getFilename();
        $pathStr = str_replace('\\', '/', $file->getPathname());
        if ($name === 'article.html' && preg_match('#/a_\d+/article\.html$#', $pathStr)) {
            $fullPath = $file->getPathname();
            $relativePath = str_replace(SOURCE_INJURIES . '\\', '', $fullPath);
            $parts = explode('\\', $relativePath);
            
            $articles[$fullPath] = [
                'category' => $parts[0] ?? 'unknown',
                'subcategory' => $parts[1] ?? 'unknown',
                'article_id' => $parts[2] ?? 'a0',
            ];
        }
    }
    
    return $articles;
}

function buildSlug($meta) {
    $cat = slugify($meta['category'] ?? 'unknown');
    $subcat = slugify($meta['subcategory'] ?? 'unknown');
    $id = str_replace('a_', 'a', $meta['article_id'] ?? 'a0');
    return "$cat-$subcat-$id";
}

function slugify($text) {
    if (empty($text)) return 'unknown';
    $text = strtolower($text);
    $text = preg_replace('/[\s_]+/', '-', $text);
    $text = preg_replace('/[^a-z0-9\-]/', '', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

function copyTree($src, $dst) {
    $count = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($iterator as $path) {
        $rel = str_replace($src . '\\', '', $path->getPathname());
        $target = $dst . '\\' . $rel;
        
        if ($path->isDir()) {
            @mkdir($target, 0755, true);
        } else {
            @mkdir(dirname($target), 0755, true);
            copy($path->getPathname(), $target);
            $count++;
        }
    }
    
    return $count;
}
