---
# Article Index Quick Reference
# article-index.php - Single Source of Truth

---

## 📁 Location
```
wellspring-library/data/article-index.php
```

## 🎯 Purpose
**Pure data structure** - Single source of truth for all articles and categories.
- ✅ No presentation logic
- ✅ Scalable to 1000+ articles
- ✅ Used by controllers and models
- ✅ Integration-ready

---

## 📊 Current Content

**11 Categories:**
- Ankle (5 articles)
- Knee (4 articles)
- Hip (3 articles)
- Lower Back (4 articles)
- Mid Back (2 articles)
- Upper Back & Neck (3 articles)
- Shoulder (4 articles)
- Elbow (2 articles)
- Wrist (2 articles)
- Hand (1 article)
- Foot (2 articles)

**Total:** 100+ articles

---

## 🔍 Structure

```php
$index = require 'data/article-index.php';

// Metadata
$index['meta']['version']           // "1.0"
$index['meta']['total_categories']  // 11
$index['meta']['total_articles']    // 100+

// Categories
$index['categories']['Ankle']                    // Array
$index['categories']['Ankle']['display_name']   // "Ankle"
$index['categories']['Ankle']['icon']           // "fas fa-bone"
$index['categories']['Ankle']['articles']       // Array of articles

// Article
$article['slug']        // "ankle-article-1019845235"
$article['title']       // "Ankle Sprains: Types and Recovery"
$article['source_file'] // "ankle-article-1019845235.html"
```

---

## 💻 Common Queries

### Load Index
```php
$index = require 'data/article-index.php';
```

### Get All Articles in Category
```php
$articles = $index['categories']['Ankle']['articles'];
```

### Find Article by Slug
```php
foreach ($index['categories'] as $category) {
    foreach ($category['articles'] as $article) {
        if ($article['slug'] === 'ankle-article-1019845235') {
            return $article;
        }
    }
}
```

### Get File Path
```php
$article = ...; // from above
$file = 'content-source/' . $article['source_file'];
// Result: "content-source/ankle-article-1019845235.html"
```

### Get Category Info
```php
$category = $index['categories']['Ankle'];
$name = $category['display_name'];      // "Ankle"
$icon = $category['icon'];              // "fas fa-bone"
```

### List All Categories
```php
$categories = array_keys($index['categories']);
// Result: ['Ankle', 'Knee', 'Hip', ...]
```

### Count Articles
```php
$count = count($index['categories']['Ankle']['articles']);
```

### Get All Articles (Flat)
```php
$all = [];
foreach ($index['categories'] as $cat) {
    array_merge($all, $cat['articles']);
}
```

---

## ✏️ Add Article

1. **Add to index:**
```php
[
    'slug' => 'ankle-article-NEW_ID',
    'title' => 'New Article Title',
    'source_file' => 'ankle-article-NEW_ID.html',
]
```

2. **Create HTML file:**
```
content-source/ankle-article-NEW_ID.html
```

3. **Update metadata:**
```php
'total_articles' => 101,  // Increment
```

---

## ➕ Add Category

```php
'New Category' => [
    'display_name' => 'New Category',
    'icon' => 'fas fa-icon',
    'description' => 'Description here',
    'articles' => [
        // ... articles ...
    ],
]
```

---

## 🔗 Integration

### ArticleController
```php
$index = require 'data/article-index.php';
$file = 'content-source/' . $article['source_file'];
```

### SidebarData
```php
$index = require 'data/article-index.php';
foreach ($index['categories'] as $cat) {
    // Build navigation
}
```

### Search
```php
foreach ($index['categories'] as $category) {
    foreach ($category['articles'] as $article) {
        if (strpos($article['title'], $term) !== false) {
            // Found
        }
    }
}
```

---

## 📏 Naming Rules

| Item | Format | Example |
|------|--------|---------|
| Slug | `{category}-article-{id}` | `ankle-article-1234567` |
| Title | Human readable | `Ankle Sprains: Types` |
| File | Matches slug + .html | `ankle-article-1234567.html` |
| Category | Capitalized | `Lower Back` |

---

## ⚡ Performance

| Operation | Speed | Note |
|-----------|-------|------|
| Load | O(1) | Single require |
| Get category | O(1) | Array access |
| List articles | O(1) | Iterate |
| Find by slug | O(n) | Linear search |
| **Optimized** | **O(1)** | Use slug index |

---

## 🚀 Scaling

| Scale | Strategy |
|-------|----------|
| 100 articles | Use as-is |
| 500 articles | Add caching (5 min TTL) |
| 1000+ articles | Slug index + cache |
| Database | Easy migration |

---

## ✅ Validation

```php
// Check required fields
if (empty($article['slug'])) error();
if (empty($article['title'])) error();
if (empty($article['source_file'])) error();

// Check file exists
$file = 'content-source/' . $article['source_file'];
if (!file_exists($file)) error();

// Check unique slug
if ($slug_used_count > 1) error();
```

---

## 📚 Documentation

| File | Purpose |
|------|---------|
| `article-index.php` | Core data structure |
| `ARTICLE_INDEX_USAGE.php` | Code examples (16+) |
| `ARTICLE_INDEX_README.md` | Full documentation |
| `CONTENT_MAPPING_SUMMARY.md` | Strategic overview |

---

## 🎯 Best Practices

✅ **DO**
- Keep index organized
- Use consistent slugs
- Cache for production
- Validate regularly
- Update metadata

❌ **DON'T**
- Mix presentation logic
- Hardcode file paths elsewhere
- Create duplicate slugs
- Leave broken references
- Manually edit HTML file directly

---

## 🔄 Workflow

```
1. Add to article-index.php
   ↓
2. Create HTML in content-source/
   ↓
3. Update metadata (counts)
   ↓
4. Validate index
   ↓
5. Articles auto-appear in sidebar
   ✅ Done!
```

---

## 📞 Support Files

- **See examples:** `data/ARTICLE_INDEX_USAGE.php`
- **Full docs:** `data/ARTICLE_INDEX_README.md`
- **Architecture:** `data/CONTENT_MAPPING_SUMMARY.md`

---

## 💡 Key Point

**Single Source of Truth**

Instead of:
- Hardcoded sidebar links
- Manual file path construction
- Duplicate article data
- Multiple update locations

You have:
- ✅ One index file
- ✅ Used everywhere
- ✅ Easy to maintain
- ✅ Easy to validate

---

**Version:** 1.0  
**Created:** January 27, 2026  
**Status:** Production Ready ✅
