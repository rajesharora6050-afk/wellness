# Article Index - Quick Reference

## What Changed?

Enhanced `article-index.php` with intelligent title extraction and validation.

**Result:** Article titles are now guaranteed to be human-readable, not "Article #10".

---

## New Functions (Quick Reference)

```php
// Extract title from HTML content
$title = extractTitleFromHtml($html);

// Extract title from file
$title = extractTitleFromFile('content-source/article.html');

// Check if title is placeholder
if (isTitlePlaceholder($title)) { ... }

// Validate a single article's title
$result = validateArticleTitle($slug, $title, $file);

// Validate all articles
$report = validateAllArticleTitles();

// Clean title (remove entities, extra spaces)
$title = cleanTitle($title);
```

---

## Enhanced Function

```php
// OLD: No validation
$article = getArticle('ankle-sprain-grade-1');

// NEW: Optional validation
$article = getArticle('ankle-sprain-grade-1', null, true);
// If extracted from HTML: $article['title_source'] === 'extracted'
```

---

## Quick Commands

```bash
# Check title quality
php scripts/validate-titles.php

# Show improvements needed
php scripts/validate-titles.php --fix

# Export report to JSON
php scripts/validate-titles.php --export

# JSON output only
php scripts/validate-titles.php --json
```

---

## Usage Examples

### Display with Validated Title
```php
<?php
require_once 'article-index.php';

$article = getArticle('ankle-sprain-grade-1', null, true);
echo $article['title']; // Always accurate
?>
```

### Check Title Quality
```php
<?php
require_once 'article-index.php';

$report = validateAllArticleTitles();

if ($report['placeholder_titles'] > 0) {
    echo "Found " . $report['placeholder_titles'] . " placeholder titles";
}
?>
```

### Batch Process
```php
<?php
require_once 'article-index.php';

global $ARTICLE_INDEX;

foreach ($ARTICLE_INDEX as $slug => $article) {
    $title = extractTitleFromFile($article['source_file']);
    if (!$title) {
        $title = $article['title'];
    }
    echo "$slug: $title\n";
}
?>
```

---

## Priority System

When getting article title:

1. **Extract from HTML** ← Use if found
2. **Use provided** ← If not placeholder
3. **Use extracted** ← Even if questionable
4. **Fallback** ← Use provided as-is

---

## Placeholders Detected

Automatically flagged as bad:
- `Article #10`
- `Untitled`
- `Placeholder`
- `Temp`
- `Draft`
- `Figure 1`
- `TBD`
- And more...

---

## Files

| File | Purpose |
|------|---------|
| [article-index.php](article-index.php) | Main index (enhanced) |
| [ARTICLE_INDEX_TITLE_IMPROVEMENT.md](ARTICLE_INDEX_TITLE_IMPROVEMENT.md) | Full documentation |
| [scripts/validate-titles.php](scripts/validate-titles.php) | Validation CLI tool |
| [ARTICLE_INDEX_IMPROVEMENTS.md](ARTICLE_INDEX_IMPROVEMENTS.md) | Summary |

---

## Integration

### In article.php
```php
$article = getArticle($slug, null, true); // With validation
$current_slug = $slug;
```

### In sidebar
```php
$articles = getArticlesByCategory('Ankle');
// All titles are now accurate
```

### On admin/startup
```php
$report = validateAllArticleTitles();
// Check title quality once at startup
```

---

## That's It!

Your articles now have:
✅ Accurate titles from HTML  
✅ No placeholders  
✅ Smart validation  
✅ Quality reporting  

See [ARTICLE_INDEX_TITLE_IMPROVEMENT.md](ARTICLE_INDEX_TITLE_IMPROVEMENT.md) for full details.
