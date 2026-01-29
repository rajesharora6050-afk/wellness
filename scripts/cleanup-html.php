<?php
/**
 * HTML Content Cleanup Utility
 * 
 * Reads HTML files from content-source/
 * Extracts only the main article body
 * Removes bloat: style, script, nav, footer, header, etc.
 * Keeps only semantic content: h1-h4, p, ul, ol, li, etc.
 * Overwrites cleaned content back to original files
 * 
 * Usage: php scripts/cleanup-html.php
 * Usage (dry-run): php scripts/cleanup-html.php --dry-run
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check for dry-run mode
$dry_run = in_array('--dry-run', $argv);
$dry_run_msg = $dry_run ? " [DRY RUN - NO CHANGES]" : "";

$source_dir = __DIR__ . '/../content-source/';

// Only process non-backup HTML files
$files = array_filter(glob($source_dir . '*.html'), function($f) {
    return !preg_match('/\.(bak|orig|backup)$/', $f);
});

$files = array_values($files);

if (empty($files)) {
    die("❌ No HTML files found in {$source_dir}\n");
}

echo "🔍 Found " . count($files) . " HTML files{$dry_run_msg}\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$processed = 0;
$skipped = 0;
$errors = [];
$total_before = 0;
$total_after = 0;

foreach ($files as $file) {
    $filename = basename($file);
    
    try {
        // Read file
        $html = file_get_contents($file);
        if ($html === false) {
            throw new Exception("Failed to read file");
        }
        
        // Clean HTML
        $cleaned = cleanArticleContent($html);
        
        // Skip if no content extracted
        if (strlen(trim($cleaned)) < 50) {
            echo "⊘ {$filename} - No significant content found\n";
            $skipped++;
            continue;
        }
        
        // Write back to file (unless dry-run)
        if (!$dry_run) {
            if (file_put_contents($file, $cleaned) === false) {
                throw new Exception("Failed to write file");
            }
        }
        
        $size_before = strlen($html);
        $size_after = strlen($cleaned);
        $reduction = round((1 - $size_after / $size_before) * 100);
        
        $total_before += $size_before;
        $total_after += $size_after;
        
        echo "✅ {$filename}\n";
        echo "   Size: " . formatBytes($size_before) . " → " . formatBytes($size_after) . " ({$reduction}% smaller)\n";
        
        $processed++;
        
    } catch (Exception $e) {
        echo "❌ {$filename} - " . $e->getMessage() . "\n";
        $errors[] = ['file' => $filename, 'error' => $e->getMessage()];
        $skipped++;
    }
}

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ Processed: {$processed} files\n";
echo "⊘ Skipped: {$skipped} files\n";

if ($processed > 0) {
    echo "\n📊 Total Size Reduction:\n";
    echo "   Before: " . formatBytes($total_before) . "\n";
    echo "   After:  " . formatBytes($total_after) . "\n";
    echo "   Saved:  " . formatBytes($total_before - $total_after) . " (" . round((1 - $total_after / $total_before) * 100) . "%)\n";
}

if (!empty($errors)) {
    echo "\n⚠️  Errors:\n";
    foreach ($errors as $err) {
        echo "   • {$err['file']}: {$err['error']}\n";
    }
}

if ($dry_run) {
    echo "\n💡 Dry-run completed. Use without --dry-run to apply changes.\n";
} else {
    echo "\n✨ Done! All files processed and saved.\n";
}

/**
 * Extract and clean article content
 */
function cleanArticleContent($html) {
    // Step 1: Use regex to extract main content section first
    // This is faster than DOM parsing for these complex files
    
    // Remove all style and script tags with their content
    $html = preg_replace('/<style\b[^>]*>[\s\S]*?<\/style>/i', '', $html);
    $html = preg_replace('/<script\b[^>]*>[\s\S]*?<\/script>/i', '', $html);
    $html = preg_replace('/<noscript\b[^>]*>[\s\S]*?<\/noscript>/i', '', $html);
    
    // Remove common junk sections
    $html = preg_replace('/<header\b[^>]*>[\s\S]*?<\/header>/i', '', $html);
    $html = preg_replace('/<footer\b[^>]*>[\s\S]*?<\/footer>/i', '', $html);
    $html = preg_replace('/<nav\b[^>]*>[\s\S]*?<\/nav>/i', '', $html);
    
    // Remove elements with junk classes/ids
    $junk_patterns = [
        '/<[^>]*\s(?:class|id)=["\']?[^"\'>\s]*(?:sidebar|widget|ads|share|related|breadcrumb|menu|nav|comment)[^"\'>\s]*["\']?[^>]*>[\s\S]*?<\/[^>]*>/i',
    ];
    
    foreach ($junk_patterns as $pattern) {
        $html = preg_replace($pattern, '', $html);
    }
    
    // Extract article body - try multiple patterns
    $article_body = '';
    
    // Pattern 1: Look for id="ph_article_content" or similar
    if (preg_match('/<(?:div|article|section)[^>]*id=[\'"]*article[\'"]?[^>]*>([\s\S]*?)<\/(?:div|article|section)>/i', $html, $m)) {
        $article_body = $m[1];
    }
    // Pattern 2: Look for class="article-content" or "post-content"
    elseif (preg_match('/<(?:div|article|section)[^>]*class=[\'"]*(?:[^\'"]*)(?:article|post|entry)-content[^\'\"]*[\'"][^>]*>([\s\S]*?)<\/(?:div|article|section)>/i', $html, $m)) {
        $article_body = $m[1];
    }
    // Pattern 3: Look for id="content" or "main"
    elseif (preg_match('/<(?:main|div|section)[^>]*id=[\'"]*(?:main|content)[\'"]?[^>]*>([\s\S]*?)<\/(?:main|div|section)>/i', $html, $m)) {
        $article_body = $m[1];
    }
    // Pattern 4: Extract body if nothing else found
    elseif (preg_match('/<body[^>]*>([\s\S]*?)<\/body>/i', $html, $m)) {
        $article_body = $m[1];
    } else {
        $article_body = $html;
    }
    
    // Now parse with DOM to extract only semantic content
    $doc = new DOMDocument('1.0', 'UTF-8');
    @$doc->loadHTML('<?xml encoding="UTF-8">' . $article_body);
    $doc->encoding = 'UTF-8';
    
    // Extract only semantic content tags
    $allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'ul', 'ol', 'li', 'strong', 'em', 'b', 'i', 'br', 'span', 'a', 'img', 'blockquote', 'pre', 'code'];
    
    $cleaned_html = extractSemanticContent($doc->documentElement, $allowed_tags);
    
    // Remove inline styles
    $cleaned_html = preg_replace('/\s+style="[^"]*"/i', '', $cleaned_html);
    $cleaned_html = preg_replace('/\s+style=\'[^\']*\'/i', '', $cleaned_html);
    
    // Remove onclick, onerror, and other event handlers
    $cleaned_html = preg_replace('/\s+on\w+="[^"]*"/i', '', $cleaned_html);
    $cleaned_html = preg_replace('/\s+on\w+=\'[^\']*\'/i', '', $cleaned_html);
    
    // Remove empty or meaningless tags
    $cleaned_html = preg_replace('/<(?:div|section|article)[^>]*>\s*<\/(?:div|section|article)>/i', '', $cleaned_html);
    
    // Remove empty attributes
    $cleaned_html = preg_replace('/\s+class=""\s*/i', ' ', $cleaned_html);
    $cleaned_html = preg_replace('/\s+id=""\s*/i', ' ', $cleaned_html);
    
    // Clean up excessive whitespace between tags
    $cleaned_html = preg_replace('/>\s+</m', '><', $cleaned_html);
    
    // Add proper line breaks
    $cleaned_html = preg_replace('/></', ">\n<", $cleaned_html);
    $cleaned_html = preg_replace('/\n\s*\n+/', "\n", $cleaned_html);
    
    // Normalize line breaks
    $cleaned_html = trim($cleaned_html);
    
    return $cleaned_html;
}

/**
 * Recursively extract semantic content
 */
function extractSemanticContent($node, $allowed_tags) {
    $allowed_tags_lower = array_map('strtolower', $allowed_tags);
    $html = '';
    
    foreach ($node->childNodes as $child) {
        if ($child->nodeType === XML_TEXT_NODE) {
            $text = trim($child->nodeValue);
            if (!empty($text)) {
                $html .= htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        } elseif ($child->nodeType === XML_ELEMENT_NODE) {
            $tag = strtolower($child->nodeName);
            
            if (in_array($tag, $allowed_tags_lower)) {
                // Build opening tag with allowed attributes
                $html .= '<' . $tag;
                
                // Keep href for links, src for images, alt
                $keep_attrs = ['href', 'src', 'alt', 'title', 'target', 'rel', 'class'];
                
                if ($child->hasAttributes()) {
                    foreach ($child->attributes as $attr) {
                        if (in_array($attr->name, $keep_attrs)) {
                            // Sanitize URL
                            $value = $attr->value;
                            if ($attr->name === 'href' || $attr->name === 'src') {
                                $value = sanitizeUrl($value);
                            }
                            $html .= ' ' . $attr->name . '="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"';
                        }
                    }
                }
                
                $html .= '>';
                
                // Recursively process children
                $html .= extractSemanticContent($child, $allowed_tags);
                
                // Closing tag
                $html .= '</' . $tag . '>';
                
            } else {
                // Skip this tag but process its children
                $html .= extractSemanticContent($child, $allowed_tags);
            }
        }
    }
    
    return $html;
}

/**
 * Sanitize URLs (remove javascript:, data:, etc.)
 */
function sanitizeUrl($url) {
    $url = trim($url);
    
    // Remove dangerous protocols
    if (preg_match('/^(javascript|data|vbscript):/i', $url)) {
        return '#';
    }
    
    return $url;
}

/**
 * Format bytes for display
 */
function formatBytes($bytes) {
    $units = ['B', 'KB', 'MB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 1) . ' ' . $units[$pow];
}
?>
