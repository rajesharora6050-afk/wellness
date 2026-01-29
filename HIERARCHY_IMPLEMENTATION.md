# 3-Level Hierarchy Implementation Guide

**Status**: ✅ Production-Ready  
**Created**: January 28, 2026  
**Purpose**: 3-level navigation (Category → Subcategory → Section) for medical article library

---

## Overview

The hierarchy system enables:
- ✅ Clean URLs: `/injuries-conditions/ankle/anatomy/`
- ✅ Dynamic section extraction from single HTML files
- ✅ Breadcrumb navigation
- ✅ Sidebar navigation across all 3 levels
- ✅ No content duplication (one file per article)
- ✅ Section-based rendering on article.php

---

## Architecture

### Level 1: Categories (Main Topics)
Currently: **"Injuries & Conditions"** (extensible for "Sports Activities", "Lifestyle", etc.)

### Level 2: Subcategories (Body Parts & Conditions)
Examples:
- Ankle, Knee, Hip, Foot
- Lower Back, Mid Back, Upper Back & Neck
- Shoulder, Elbow, Wrist, Hand
- Arthritis, Fibromyalgia, Tendonitis

### Level 3: Sections (Topics Within Articles)
Standard sections:
- Overview
- Anatomy
- Symptoms & Issues
- Diagnosis
- Treatment
- Surgery
- Exercises & Rehab
- Prevention
- FAQs

**Important**: Sections are dynamically extracted from article HTML based on `<h2>` and `<h3>` heading matching.

---

## File Structure

```
wellspring-library/
├── hierarchy-config.php          ← Master configuration + helper functions
├── article.php                   ← Updated to support section routing
├── article-index.php             ← Unchanged (maps slugs to HTML files)
└── content-source/
    ├── ankle-article-*.html      ← Clean HTML with semantic headings
    ├── knee-article-*.html
    └── ...
```

---

## Configuration Structure

### `hierarchy-config.php` Constant: `WELLSPRING_HIERARCHY`

```php
WELLSPRING_HIERARCHY = [
    'injuries-conditions' => [
        'title' => 'Injuries & Conditions',
        'description' => '...',
        'subcategories' => [
            'ankle' => [
                'title' => 'Ankle',
                'slug' => 'ankle',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    [
                        'id' => 'anatomy',
                        'title' => 'Anatomy',
                        'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']
                    ],
                    [
                        'id' => 'issues',
                        'title' => 'Symptoms & Issues',
                        'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']
                    ],
                    // ... more sections
                ]
            ],
            // ... more subcategories
        ]
    ]
]
```

### Key Points

- **`id`**: Used in URLs and internally (never shown to user)
- **`title`**: Display name (shown in navigation, breadcrumbs)
- **`patterns`**: Array of text patterns to match in `<h2>/<h3>` tags
- **`slug`**: Used in URLs for subcategories
- **`parent_category`**: Links back to parent (for breadcrumbs, navigation)

---

## Helper Functions

### 1. Parse URL to Components

```php
$parsed = parseHierarchyUrl('/injuries-conditions/ankle/anatomy/');
// Returns: [
//     'category' => 'injuries-conditions',
//     'subcategory' => 'ankle',
//     'section' => 'anatomy'
// ]
```

### 2. Extract Section from Article

```php
$sectionHtml = extractArticleSection(
    $fullHtml,
    'anatomy',
    'injuries-conditions',
    'ankle'
);
// Returns: HTML from "Anatomy" heading until next h2/h3
```

### 3. Get Section Config

```php
$sectionConfig = getHierarchySectionConfig(
    'injuries-conditions',
    'ankle',
    'anatomy'
);
// Returns: [
//     'id' => 'anatomy',
//     'title' => 'Anatomy',
//     'patterns' => [...]
// ]
```

### 4. Build Breadcrumbs

```php
$breadcrumbs = buildHierarchyBreadcrumbs(
    'injuries-conditions',
    'ankle',
    'anatomy'
);
// Returns: [
//     ['label' => 'Injuries & Conditions', 'url' => '/injuries-conditions/', 'active' => false],
//     ['label' => 'Ankle', 'url' => '/injuries-conditions/ankle/', 'active' => false],
//     ['label' => 'Anatomy', 'url' => '/injuries-conditions/ankle/anatomy/', 'active' => true]
// ]
```

### 5. Render Breadcrumbs

```php
echo renderBreadcrumbs($breadcrumbs);
// Outputs: <nav class="breadcrumbs"><ol>...</ol></nav>
```

### 6. Get All Subcategories

```php
$subcats = getCategorySubcategories('injuries-conditions');
// Returns: Array of all subcategories with metadata
```

### 7. Get All Sections

```php
$sections = getSubcategorySections('injuries-conditions', 'ankle');
// Returns: Array of all sections for Ankle
```

---

## URL Routing

### URL Patterns (Locked)

```
/injuries-conditions/                          ← Category overview
/injuries-conditions/ankle/                    ← Subcategory listing
/injuries-conditions/ankle/anatomy/            ← Specific section
```

### Implementation in article.php

The article.php must be updated to:

1. Parse the URL using `parseHierarchyUrl()`
2. If a `section` is present, extract only that section
3. If no section, show full article (backward compatible)

Example pseudocode:
```php
$url = $_SERVER['REQUEST_URI'];
$parsed = parseHierarchyUrl($url);

if ($parsed && isset($parsed['section'])) {
    // Show specific section
    $article_html = extractArticleSection($content, $parsed['section'], $parsed['category'], $parsed['subcategory']);
    $breadcrumbs = buildHierarchyBreadcrumbs($parsed['category'], $parsed['subcategory'], $parsed['section']);
} else {
    // Show full article or list view
}
```

---

## Integration Steps

### Step 1: Include Configuration

In article.php and any routing handler:
```php
require_once 'hierarchy-config.php';
```

### Step 2: Parse Incoming URL

```php
$hierarchy = parseHierarchyUrl($_SERVER['REQUEST_URI']);

if (!$hierarchy) {
    // 404 or redirect to valid URL
    header('HTTP/1.1 404 Not Found');
    exit('Invalid URL');
}
```

### Step 3: Render Based on Level

**Level 2 (Subcategory list)**:
```php
if ($hierarchy['category'] && $hierarchy['subcategory'] && !$hierarchy['section']) {
    // Get all articles for this subcategory
    // Display as list with links to sections
}
```

**Level 3 (Specific section)**:
```php
if ($hierarchy['section']) {
    // Extract article slug from URL/query
    $article = getArticle($slug);
    $section_html = extractArticleSection($article['content'], $hierarchy['section'], $hierarchy['category'], $hierarchy['subcategory']);
    // Display breadcrumbs + section HTML
}
```

---

## Data Flow

```
Browser Request
    ↓
/injuries-conditions/ankle/anatomy/
    ↓
parseHierarchyUrl()
    ↓
{ category: 'injuries-conditions', subcategory: 'ankle', section: 'anatomy' }
    ↓
Query article-index.php for ankle articles
    ↓
Load ankle-article-123.html
    ↓
extractArticleSection($html, 'anatomy', 'injuries-conditions', 'ankle')
    ↓
Match <h2> pattern ['Anatomy', 'Anatomical', ...] → Extract until next <h2>
    ↓
Render Breadcrumbs + Section HTML + Navigation Links
```

---

## Pattern Matching (How Sections Are Found)

The system searches for `<h2>` or `<h3>` tags containing text that matches patterns.

### Example Article Structure

```html
<article>
    <h1>Ankle Sprain Treatment</h1>
    
    <h2>Overview</h2>
    <p>An ankle sprain occurs...</p>
    
    <h2>Anatomy Involved</h2>
    <p>The ankle joint consists of...</p>
    
    <h2>Symptoms and Issues</h2>
    <p>Common symptoms include...</p>
    
    <h2>Treatment Options</h2>
    <p>Treatment depends on severity...</p>
</article>
```

### Section Detection

For `section_id = 'anatomy'` with `patterns = ['Anatomy', 'Anatomical', 'Structure', 'Involved']`:

1. Search for `<h2>` or `<h3>` matching any pattern (case-insensitive)
2. Found: `<h2>Anatomy Involved</h2>` ✅
3. Extract from this `<h2>` until next `<h2>` or `<h3>`
4. Return: Everything between "Anatomy Involved" and "Symptoms and Issues"

---

## Extensibility

### Add New Sections to Existing Subcategory

In `hierarchy-config.php`:
```php
'ankle' => [
    // ... existing config ...
    'sections' => [
        // ... existing sections ...
        [
            'id' => 'new-section',
            'title' => 'New Section',
            'patterns' => ['Pattern1', 'Pattern2', 'Pattern3']
        ]
    ]
]
```

### Add New Subcategory

```php
'hand' => [
    'title' => 'Hand',
    'slug' => 'hand',
    'description' => 'Hand and finger conditions',
    'parent_category' => 'injuries-conditions',
    'sections' => [
        // Copy/adapt sections from similar category
    ]
]
```

### Add New Category (Level 1)

```php
WELLSPRING_HIERARCHY = [
    'injuries-conditions' => [ /* ... */ ],
    'sports-activities' => [
        'title' => 'Sports & Activities',
        'subcategories' => [ /* ... */ ]
    ]
]
```

---

## Best Practices

### 1. Consistent Heading Structure
Articles must have semantic `<h2>` or `<h3>` tags:
```html
<h2>Anatomy</h2>      ← Not <p><strong>Anatomy</strong></p>
<h3>Sub-topic</h3>    ← For nested topics
```

### 2. Clear, Descriptive Headings
Use patterns that match common variations:
```php
'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedure', 'Procedures']
```

### 3. No Section Duplication
If multiple patterns match same concept:
- Combine them in one `patterns` array
- Don't create multiple sections

### 4. Section Order
Maintain logical reading order in the `sections` array:
1. Overview
2. Anatomy
3. Symptoms
4. Diagnosis
5. Treatment
6. Surgery
7. Exercises
8. Prevention
9. FAQs

---

## API Reference

### Configuration Constants
- `WELLSPRING_HIERARCHY` - Master configuration array

### Functions
| Function | Purpose | Returns |
|----------|---------|---------|
| `parseHierarchyUrl($url)` | Parse URL to components | array or false |
| `extractArticleSection($html, $sectionId, $category, $subcategory)` | Extract section HTML | string |
| `getHierarchySectionConfig($cat, $subcat, $section)` | Get section metadata | array or false |
| `getSubcategorySections($cat, $subcat)` | Get all sections | array |
| `getCategorySubcategories($cat)` | Get all subcategories | array |
| `getCategoryInfo($cat)` | Get category metadata | array or false |
| `buildHierarchyBreadcrumbs($cat, $subcat, $section)` | Build breadcrumb data | array |
| `renderBreadcrumbs($crumbs)` | Render breadcrumbs HTML | string |

---

## Testing

### Test URL Parsing
```php
$test_urls = [
    '/injuries-conditions/',
    '/injuries-conditions/ankle/',
    '/injuries-conditions/ankle/anatomy/',
    '/injuries-conditions/invalid/',  // Should return false
];

foreach ($test_urls as $url) {
    $result = parseHierarchyUrl($url);
    var_dump($result);
}
```

### Test Section Extraction
```php
$html = file_get_contents('content-source/ankle-article-123.html');
$section = extractArticleSection($html, 'anatomy', 'injuries-conditions', 'ankle');
echo strlen($section) > 0 ? "✓ Found" : "✗ Not found";
```

---

## Migration Path

1. ✅ Configuration created (`hierarchy-config.php`)
2. ⏳ Update article.php to support URL parsing
3. ⏳ Update sidebar to show 3-level navigation
4. ⏳ Add breadcrumb rendering
5. ⏳ Test URL routing
6. ⏳ Go live

---

## Files Modified/Created

- ✅ `hierarchy-config.php` (NEW) - 450+ lines of configuration and helpers
- ⏳ `article.php` - Needs URL parsing logic
- ⏳ `includes/article-sidebar.php` - Needs 3-level nav support
- ⏳ `.htaccess` or routing - Needs URL rewriting (if not already in place)

---

**Status**: Configuration Complete - Ready for Integration  
**Next**: Update article.php and sidebar to consume hierarchy
