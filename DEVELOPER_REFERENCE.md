# Developer Quick Reference

## File Organization

```
wellspring-library/
├── article.php              ← Entry point (view layer)
├── controllers/
│   └── ArticleController    ← Business logic
├── models/
│   └── SidebarData          ← Data provider
└── content-source/          ← Article storage
    ├── ankle-article-*.html
    ├── knee-article-*.html
    └── ...
```

---

## Common Tasks

### 1. Add New Article

**File:** `content-source/wrist-article-1555123456.html`

```html
<main>
    <h1>Wrist Pain Management</h1>
    <p>Wrist pain can affect your daily activities...</p>
</main>
```

**Result:** Automatically appears in sidebar under "Wrist" category

---

### 2. Add New Category

**File:** `models/SidebarData.php`, line ~80

```php
[
    'name' => 'Lumbar Spine',
    'items' => self::getArticlesByCategory('lumbar-spine')
]
```

**Then create:** `content-source/lumbar-spine-article-123.html`

---

### 3. Handle Missing File

**Automatic:** Returns 404 page with link to library

No code changes needed!

---

### 4. Validate Slug Format

**Allowed:** `a-z`, `0-9`, `-`
**Blocked:** uppercase, spaces, special chars, `../`

```php
// Valid
article.php?id=ankle-article-1234567       ✓
article.php?id=lower-back-article-9999     ✓

// Invalid
article.php?id=../../etc/passwd            ✗
article.php?id=ANKLE-ARTICLE-123           ✗
article.php?id=ankle article 123           ✗
```

---

## API Reference

### ArticleController

```php
$controller = new ArticleController($slug);

// Load article from disk
$success = $controller->load();

// Get results
$title = $controller->getTitle();           // string
$content = $controller->getContent();       // string (HTML)
$slug = $controller->getSlug();             // string
$error = $controller->getError();           // string|null
$status = $controller->getStatusCode();     // int (200 or 404)

// Check status
if ($controller->isSuccess()) {
    // Article loaded successfully
} else {
    // Article not found
}
```

---

### SidebarData

```php
$navigation = SidebarData::getNavigation($current_slug);

// Returns array structure
[
    [
        'title' => 'Section Name',
        'icon' => 'fas fa-icon-name',
        'categories' => [
            [
                'name' => 'Category Name',
                'items' => [
                    [
                        'slug' => 'ankle-article-123',
                        'title' => 'Article #12',
                        'url' => 'article.php?id=ankle-article-123'
                    ]
                ]
            ]
        ]
    ]
]
```

---

## View Variables in article.php

```php
// Available in template:
$title              // Article title (formatted)
$page_title         // Full page title
$content            // Article HTML (sanitized)
$current_slug       // Current article ID
$is_success         // Boolean: did load succeed?
$error_message      // Error message (if any)
$sidebar_navigation // Array of sidebar data
```

---

## Rendering Sidebar

```php
<?php foreach ($sidebar_navigation as $section): ?>
    <div class="section">
        <h3><?php echo $section['title']; ?></h3>
        
        <?php foreach ($section['categories'] as $category): ?>
            <div class="category">
                <h4><?php echo $category['name']; ?></h4>
                
                <?php foreach ($category['items'] as $item): ?>
                    <a href="<?php echo $item['url']; ?>">
                        <?php echo $item['title']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
```

---

## Highlighting Current Article

```php
<?php foreach ($category['items'] as $item): ?>
    <a 
        href="<?php echo $item['url']; ?>" 
        class="<?php echo ($item['slug'] === $current_slug) ? 'active' : ''; ?>"
    >
        <?php echo $item['title']; ?>
    </a>
<?php endforeach; ?>
```

---

## Error Handling

### User sees 404 page when:
- File doesn't exist
- Slug format is invalid
- Server error occurs

### No error messages exposed:
- No stack traces
- No file paths
- No SQL errors (future-proof)

---

## Security Quick Tips

✅ **DO:**
- Use `htmlspecialchars()` for all output
- Validate input before using it
- Check file exists before reading
- Remove dangerous tags (`<script>`, `<style>`)

❌ **DON'T:**
- Use user input in eval()
- Display error messages to users
- Trust file extensions
- Allow arbitrary file paths

---

## Testing Checklist

```
□ Valid article loads
□ Invalid slug rejected
□ Missing file returns 404
□ Title extracted correctly
□ Content displayed properly
□ Sidebar appears
□ Current article highlighted
□ Links work correctly
□ No JavaScript errors
□ No console warnings
```

---

## Debugging

### Article not showing

1. Check filename: `category-article-number.html`
2. Check file in `content-source/` directory
3. Check slug in URL matches filename
4. Check file has readable HTML content

### Sidebar not showing article

1. Check filename pattern matches category
2. Check file is in correct directory
3. Refresh page (clear browser cache)
4. Check for PHP errors (look at server logs)

### Security warnings

1. All user input sanitized ✓
2. All output escaped ✓
3. No external includes ✓
4. File operations validated ✓

---

## Performance Tips

1. **Cache sidebar** - Add 5-minute TTL to avoid directory scans
2. **Compress content** - Gzip HTML responses
3. **Browser cache** - Set Cache-Control headers
4. **Database** - Migrate to DB when scaling

---

## Code Examples

### Extend ArticleController

```php
class ArticleControllerWithCache extends ArticleController {
    public function load() {
        $cached = apcu_fetch('article_' . $this->slug);
        if ($cached) {
            $this->article = $cached;
            return true;
        }
        
        $result = parent::load();
        if ($result) {
            apcu_store('article_' . $this->slug, $this->article, 300);
        }
        return $result;
    }
}
```

### Add Search

```php
class SearchArticles {
    public static function search($query) {
        $dir = 'content-source/';
        $results = [];
        
        foreach (scandir($dir) as $file) {
            if (substr($file, -5) === '.html') {
                $content = file_get_contents($dir . $file);
                if (stripos($content, $query) !== false) {
                    $results[] = substr($file, 0, -5);
                }
            }
        }
        
        return $results;
    }
}
```

---

## Related Files

- [ARCHITECTURE.md](ARCHITECTURE.md) - Full technical docs
- [IMPLEMENTATION.md](IMPLEMENTATION.md) - Setup guide
- [REFACTORING_SUMMARY.md](REFACTORING_SUMMARY.md) - What changed

---

## Support

For issues, create an issue or contact: dev@wellspring.local

Generated: January 27, 2026
