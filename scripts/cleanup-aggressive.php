<?php
/**
 * Aggressive Content Cleanup - Remove all wrapper divs and navigation
 */

set_time_limit(600);

const CONTENT_DIR = 'C:\\xampp\\htdocs\\wellspring-library\\content-source';

$stats = ['cleaned' => 0];
$count = 0;

echo "\n═══════════════════════════════════════════════════════════════\n";
echo "  AGGRESSIVE CONTENT CLEANUP\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

$files = glob(CONTENT_DIR . '\\*.html');

foreach ($files as $filepath) {
    if (++$count % 300 === 0) {
        echo "  Cleaned: $count / " . count($files) . "\n";
        flush();
    }
    
    try {
        $html = file_get_contents($filepath);
        if ($html === false) continue;
        
        // Extract content from article tag
        if (preg_match('/<article[^>]*>(.*)<\/article>/is', $html, $m)) {
            $html = $m[1];
        }
        
        // Remove all wrapper divs starting with site-, content-, or ph_
        $html = preg_replace('/<div[^>]*(?:class|id)=["\'](?:site-|content-|ph_)[^"\']*["\'][^>]*>/i', '', $html);
        
        // Remove div.item elements (navigation items)
        $html = preg_replace('/<div[^>]*class=["\']item["\'][^>]*>.*?<\/div>/is', '', $html);
        
        // Remove breadcrumb navigation structure
        $html = preg_replace('/<div[^>]*id=["\']ph_article_categs["\'][^>]*>.*?<\/div>/is', '', $html);
        
        // Remove topshare and share sections
        $html = preg_replace('/<div[^>]*id=["\'](?:topshare|share)["\'][^>]*>.*?<\/div>/is', '', $html);
        
        // Remove chapter menu sections
        $html = preg_replace('/<section[^>]*class=["\'][^"\']*menu[^"\']*["\'][^>]*>.*?<\/section>/is', '', $html);
        
        // Remove related/sidebar widgets
        $html = preg_replace('/<(?:div|aside)[^>]*psacp[^>]*>.*?<\/(?:div|aside)>/is', '', $html);
        
        // Remove anchor tags that aren't actual content links
        $html = preg_replace('/<a[^>]*id=["\'](?:chaptop|ch[0-9])["\'][^>]*><\/a>/i', '', $html);
        
        // Remove empty divs
        $html = preg_replace('/<div[^>]*>\s*<\/div>/i', '', $html);
        
        // Clean up excess closing divs (common after removals)
        while (preg_match('/<\/div>\s*<\/div>/is', $html)) {
            $html = preg_replace('/<\/div>\s*<\/div>/is', '</div>', $html);
        }
        
        // Cleanup multiple newlines
        $html = preg_replace('/\n\s*\n/', "\n", $html);
        $html = trim($html);
        
        // Re-wrap
        if (stripos($html, '<article') === false) {
            $html = '<article class="ws-article">' . $html . '</article>';
        }
        
        file_put_contents($filepath, $html, LOCK_EX);
        $stats['cleaned']++;
        
    } catch (Exception $e) {
        // Silent continue
    }
}

echo "\n✓ Aggressive cleanup complete: " . $stats['cleaned'] . " articles processed\n\n";
