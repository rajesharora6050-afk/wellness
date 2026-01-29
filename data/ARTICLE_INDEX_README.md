# Article Index Documentation

## Overview

`article-index.php` is the **single source of truth** for all article content organization in the Wellspring Wellness Library. It contains:

- Pure data structure (no presentation logic)
- Category organization
- Article metadata (slug, title, source file)
- Scalable architecture for 1000+ articles

## File Location

```
wellspring-library/
└── data/
    ├── article-index.php              ← Content mapping (this file)
    └── ARTICLE_INDEX_USAGE.php        ← Usage examples
```

## Structure Overview

```php
return [
    'meta' => [
        'version' => '1.0',
        'last_updated' => '2026-01-27',
        'total_categories' => 11,
        'total_articles' => 100,
    ],
    
    'categories' => [
        'Ankle' => [
            'display_name' => 'Ankle',
            'icon' => 'fas fa-bone',
            'description' => 'Ankle injuries...',
            'articles' => [
                [
                    'slug' => 'ankle-article-1234567',
                    'title' => 'Article Title',
                    'source_file' => 'ankle-article-1234567.html',
                ],
                // ... more articles
            ],
        ],
        // ... more categories
    ],
];
```

## Data Structure Details

### Meta Information

```php
'meta' => [
    'version' => '1.0',              // Index version
    'last_updated' => '2026-01-27',  // Last modification date
    'total_categories' => 11,        // Number of categories
    'total_articles' => 100,         // Total article count
]
```

**Use for:**
- Version tracking
- Cache invalidation
- Monitoring article growth

### Categories

Each category contains:

| Key | Type | Purpose |
|-----|------|---------|
| `display_name` | string | Human-readable category name |
| `icon` | string | Font Awesome icon class |
| `description` | string | Category description (optional) |
| `articles` | array | Array of articles in this category |

### Articles

Each article contains:

| Key | Type | Purpose | Example |
|-----|------|---------|---------|
| `slug` | string | SEO-friendly URL identifier | `ankle-article-1234567` |
| `title` | string | Human-readable title | `Ankle Sprains: Types and Recovery` |
| `source_file` | string | HTML filename | `ankle-article-1234567.html` |

## Usage Patterns

### Load the Index

```php
$index = require 'data/article-index.php';
```

### Get Articles by Category

```php
$ankle_articles = $index['categories']['Ankle']['articles'];

foreach ($ankle_articles as $article) {
    echo $article['title'];        // Article Title
    echo $article['slug'];         // ankle-article-1234567
    echo $article['source_file'];  // ankle-article-1234567.html
}
```

### Find Article by Slug

```php
function findBySlug($index, $slug) {
    foreach ($index['categories'] as $category) {
        foreach ($category['articles'] as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }
    }
    return null;
}

$article = findBySlug($index, 'ankle-article-1019845235');
```

### Build Sidebar Navigation

```php
$navigation = [];

foreach ($index['categories'] as $name => $category) {
    $navigation[] = [
        'name' => $category['display_name'],
        'icon' => $category['icon'],
        'articles' => $category['articles'],
    ];
}
```

### Get File Path

```php
$article = findBySlug($index, 'ankle-article-1234567');
$file_path = 'content-source/' . $article['source_file'];

// Result: content-source/ankle-article-1234567.html
```

## Naming Conventions

### Category Names

- **Capitalized**: `Ankle`, `Knee`, `Shoulder`
- **Spaced**: `Lower Back`, `Upper Back & Neck`
- **Consistent**: Use exact same name throughout

### Article Slugs

- **Format**: `{category}-article-{unique-id}`
- **Examples**:
  - `ankle-article-1019845235`
  - `knee-article-1028936239`
  - `shoulder-article-1174207132`
- **Rules**:
  - Lowercase only
  - Hyphens for separation
  - Unique identifier (preferably timestamp)

### Source Files

- **Format**: Matches slug with `.html` extension
- **Example**: `ankle-article-1019845235.html`
- **Location**: Must exist in `content-source/` directory

## Integration Points

### With ArticleController

```php
class ArticleController {
    private $index;
    
    public function __construct() {
        $this->index = require 'data/article-index.php';
    }
    
    public function getSourceFile($slug) {
        foreach ($this->index['categories'] as $category) {
            foreach ($category['articles'] as $article) {
                if ($article['slug'] === $slug) {
                    return 'content-source/' . $article['source_file'];
                }
            }
        }
        return null;
    }
}
```

### With SidebarData

```php
class SidebarData {
    private $index;
    
    public function __construct() {
        $this->index = require 'data/article-index.php';
    }
    
    public function getNavigation($current_slug = null) {
        $nav = [];
        
        foreach ($this->index['categories'] as $cat_name => $category) {
            $nav[] = [
                'title' => $category['display_name'],
                'icon' => $category['icon'],
                'categories' => [[
                    'name' => $cat_name,
                    'items' => array_map(function($a) {
                        return [
                            'slug' => $a['slug'],
                            'title' => $a['title'],
                            'url' => 'article.php?id=' . $a['slug'],
                        ];
                    }, $category['articles']),
                ]],
            ];
        }
        
        return $nav;
    }
}
```

## Scaling to 1000+ Articles

### Strategy 1: Lazy Loading

```php
function loadCategoryArticles($index, $category_name) {
    // Only load articles when needed
    if (isset($index['categories'][$category_name])) {
        return $index['categories'][$category_name]['articles'];
    }
    return [];
}
```

### Strategy 2: Index by Slug

```php
function buildSlugIndex($index) {
    $slugs = [];
    foreach ($index['categories'] as $cat => $category) {
        foreach ($category['articles'] as $article) {
            $slugs[$article['slug']] = [
                'article' => $article,
                'category' => $cat,
            ];
        }
    }
    return $slugs;
}

// O(1) lookup instead of O(n)
$article = $slug_index['ankle-article-1234567'];
```

### Strategy 3: Caching

```php
$cache_file = '/tmp/article_index.cache';

if (file_exists($cache_file) && time() - filemtime($cache_file) < 3600) {
    $index = unserialize(file_get_contents($cache_file));
} else {
    $index = require 'data/article-index.php';
    file_put_contents($cache_file, serialize($index));
}
```

### Strategy 4: File Splitting

For 1000+ articles, split by category:

```
data/
├── article-index.php                      ← Master index
├── categories/
│   ├── ankle-articles.php
│   ├── knee-articles.php
│   ├── shoulder-articles.php
│   └── ... (per-category files)
```

## Adding New Articles

1. **Add to index**:
```php
[
    'slug' => 'ankle-article-NEW_ID',
    'title' => 'New Article Title',
    'source_file' => 'ankle-article-NEW_ID.html',
]
```

2. **Create source file**:
```
content-source/ankle-article-NEW_ID.html
```

3. **Update metadata**:
```php
'meta' => [
    'total_articles' => 101,  // Increment count
]
```

## Adding New Categories

1. **Add to categories**:
```php
'Lumbar Spine' => [
    'display_name' => 'Lumbar Spine',
    'icon' => 'fas fa-bone',
    'description' => 'Lumbar spine conditions',
    'articles' => [
        // ... articles
    ],
]
```

2. **Update metadata**:
```php
'meta' => [
    'total_categories' => 12,  // Increment count
]
```

## Validation

### Check Index Integrity

```php
function validateIndex($index) {
    $errors = [];
    
    // Check required keys
    if (!isset($index['meta'])) $errors[] = "Missing 'meta'";
    if (!isset($index['categories'])) $errors[] = "Missing 'categories'";
    
    // Check articles
    foreach ($index['categories'] as $cat => $category) {
        foreach ($category['articles'] as $article) {
            if (!isset($article['slug'])) 
                $errors[] = "Missing slug in {$cat}";
            if (!isset($article['title'])) 
                $errors[] = "Missing title in {$cat}";
            if (!isset($article['source_file'])) 
                $errors[] = "Missing source_file in {$cat}";
        }
    }
    
    return empty($errors);
}
```

## Performance Characteristics

| Operation | Complexity | Notes |
|-----------|-----------|-------|
| Load index | O(1) | Single require() call |
| Find by category | O(1) | Direct array access |
| Find by slug | O(n) | Linear search (see caching) |
| Get all articles | O(1) | Flatten array |
| Count articles | O(1) | Count array |

**Optimization**: Use slug index for O(1) lookup on large datasets.

## Best Practices

✅ **DO:**
- Keep index clean and organized
- Update metadata when articles change
- Use consistent slug format
- Document new categories
- Cache for large datasets
- Validate index regularly

❌ **DON'T:**
- Mix presentation logic into index
- Use special characters in slugs
- Create duplicate slugs
- Leave broken source file references
- Manually construct file paths (use index)

## Migration Notes

### When Migrating to Database

The index structure can be directly converted to a database:

```sql
CREATE TABLE articles (
    id INT PRIMARY KEY,
    slug VARCHAR(255) UNIQUE,
    title VARCHAR(255),
    source_file VARCHAR(255),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE categories (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    display_name VARCHAR(100),
    icon VARCHAR(100),
    description TEXT
);
```

**No changes needed to code using the index** if you maintain the same interface!

## Examples

See [ARTICLE_INDEX_USAGE.php](ARTICLE_INDEX_USAGE.php) for:
- 16+ practical examples
- Common queries
- Integration patterns
- Performance tips
- Caching strategies
- Validation code

## FAQ

**Q: Can I modify the index at runtime?**  
A: Yes, it's just an array. Push new articles as needed.

**Q: Should I cache this?**  
A: Yes, recommended for production (5-30 min TTL).

**Q: Can I split into multiple files?**  
A: Yes, load and merge as needed for large datasets.

**Q: Is the slug unique?**  
A: Must be. Used as primary identifier.

**Q: Can I use this with a database?**  
A: Yes, same interface. Just query DB instead of array.

---

**File:** `data/article-index.php`  
**Version:** 1.0  
**Last Updated:** January 27, 2026
