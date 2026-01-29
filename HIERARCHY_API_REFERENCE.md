# 3-Level Hierarchy: API Reference & Quick Start

**Version**: 1.0 | **Status**: ✅ Production-Ready  
**Created**: January 28, 2026

---

## Quick Start (2 Minutes)

### 1. Include the Configuration

```php
require_once 'hierarchy-config.php';
```

### 2. Parse a URL

```php
$hierarchy = parseHierarchyUrl('/injuries-conditions/ankle/anatomy/');

// Returns:
// [
//     'category' => 'injuries-conditions',
//     'subcategory' => 'ankle',
//     'section' => 'anatomy'
// ]
```

### 3. Extract Section from Article HTML

```php
$full_html = file_get_contents('content-source/ankle-article-123.html');

$section_html = extractArticleSection(
    $full_html,
    'anatomy',
    'injuries-conditions',
    'ankle'
);

echo $section_html;  // Just the Anatomy section
```

### 4. Build & Render Breadcrumbs

```php
$breadcrumbs = buildHierarchyBreadcrumbs('injuries-conditions', 'ankle', 'anatomy');
echo renderBreadcrumbs($breadcrumbs);

// Outputs: <nav class="breadcrumbs"><ol><li>...</li></ol></nav>
```

---

## API Functions

### URL & Routing

#### `parseHierarchyUrl($url)`
Parse a URL path into hierarchy components.

**Parameters:**
- `$url` (string) - URL path, e.g., `/injuries-conditions/ankle/anatomy/`

**Returns:** 
- `array` - Keys: `category`, `subcategory` (optional), `section` (optional)
- `false` - If URL is invalid

**Example:**
```php
$parsed = parseHierarchyUrl('/injuries-conditions/ankle/anatomy/');
if ($parsed) {
    echo $parsed['section'];  // 'anatomy'
}
```

---

### Content Extraction

#### `extractArticleSection($html, $sectionId, $category, $subcategory)`
Extract a specific section from article HTML based on heading patterns.

**Parameters:**
- `$html` (string) - Full article HTML
- `$sectionId` (string) - Section ID, e.g., `'anatomy'`
- `$category` (string) - Category slug
- `$subcategory` (string) - Subcategory slug

**Returns:**
- `string` - HTML of the section (from `<h2>` to next heading)
- `''` (empty string) - If section not found

**How It Works:**
1. Gets section patterns from hierarchy config
2. Searches for `<h2>` or `<h3>` matching any pattern (case-insensitive)
3. Extracts everything from that heading until next `<h2>`/`<h3>`
4. Returns the extracted HTML

**Example:**
```php
$html = file_get_contents('ankle-article-123.html');

$anatomy = extractArticleSection($html, 'anatomy', 'injuries-conditions', 'ankle');
$exercises = extractArticleSection($html, 'exercises', 'injuries-conditions', 'ankle');

echo $anatomy;  // <h2>Anatomy Involved</h2><p>The ankle consists of...</p>
```

---

### Configuration Access

#### `getHierarchySectionConfig($category, $subcategory, $section)`
Get metadata for a section.

**Parameters:**
- `$category` (string) - Category slug
- `$subcategory` (string) - Subcategory slug
- `$section` (string) - Section ID

**Returns:**
- `array` - Keys: `id`, `title`, `patterns`
- `false` - If not found

**Example:**
```php
$config = getHierarchySectionConfig('injuries-conditions', 'ankle', 'anatomy');
echo $config['title'];      // 'Anatomy'
echo count($config['patterns']);  // Number of matching patterns
```

---

#### `getSubcategorySections($category, $subcategory)`
Get all sections for a subcategory.

**Parameters:**
- `$category` (string) - Category slug
- `$subcategory` (string) - Subcategory slug

**Returns:**
- `array` - Array of section configs

**Example:**
```php
$sections = getSubcategorySections('injuries-conditions', 'ankle');

foreach ($sections as $section) {
    echo $section['id'] . " - " . $section['title'] . "\n";
}
// Output:
// overview - Overview
// anatomy - Anatomy
// issues - Symptoms & Issues
// ...
```

---

#### `getCategorySubcategories($category)`
Get all subcategories for a category.

**Parameters:**
- `$category` (string) - Category slug

**Returns:**
- `array` - Array of subcategories with metadata

**Example:**
```php
$subcats = getCategorySubcategories('injuries-conditions');
echo count($subcats);  // Total subcategories

foreach ($subcats as $slug => $data) {
    echo $slug . ": " . $data['title'] . "\n";
}
// ankle: Ankle
// knee: Knee
// hip: Hip
// ...
```

---

#### `getCategoryInfo($category)`
Get metadata for a category.

**Parameters:**
- `$category` (string) - Category slug

**Returns:**
- `array` - Keys: `title`, `description`, `subcategories`
- `false` - If not found

**Example:**
```php
$info = getCategoryInfo('injuries-conditions');
echo $info['title'];        // 'Injuries & Conditions'
echo count($info['subcategories']);  // 16
```

---

### Navigation

#### `buildHierarchyBreadcrumbs($category, $subcategory, $section)`
Build breadcrumb navigation data.

**Parameters:**
- `$category` (string) - Category slug
- `$subcategory` (string, optional) - Subcategory slug
- `$section` (string, optional) - Section ID

**Returns:**
- `array` - Array of breadcrumb items, each with:
  - `label` (string) - Display text
  - `url` (string) - Link URL
  - `active` (boolean) - Is this the current page?

**Example:**
```php
$crumbs = buildHierarchyBreadcrumbs('injuries-conditions', 'ankle', 'anatomy');

// Returns:
// [
//     ['label' => 'Injuries & Conditions', 'url' => '/injuries-conditions/', 'active' => false],
//     ['label' => 'Ankle', 'url' => '/injuries-conditions/ankle/', 'active' => false],
//     ['label' => 'Anatomy', 'url' => '/injuries-conditions/ankle/anatomy/', 'active' => true]
// ]

foreach ($crumbs as $crumb) {
    if ($crumb['active']) {
        echo "<li class='active'>" . htmlspecialchars($crumb['label']) . "</li>";
    } else {
        echo "<li><a href='" . htmlspecialchars($crumb['url']) . "'>" . htmlspecialchars($crumb['label']) . "</a></li>";
    }
}
```

---

#### `renderBreadcrumbs($breadcrumbs)`
Render breadcrumbs as HTML.

**Parameters:**
- `$breadcrumbs` (array) - From `buildHierarchyBreadcrumbs()`

**Returns:**
- `string` - HTML: `<nav class="breadcrumbs"><ol>...</ol></nav>`

**Example:**
```php
$crumbs = buildHierarchyBreadcrumbs('injuries-conditions', 'ankle');
echo renderBreadcrumbs($crumbs);

// Outputs:
// <nav class="breadcrumbs"><ol>
//   <li><a href="/injuries-conditions/">Injuries & Conditions</a></li>
//   <li><a href="/injuries-conditions/ankle/">Ankle</a></li>
// </ol></nav>
```

---

## Configuration Constant

### `WELLSPRING_HIERARCHY`
Master configuration array with all categories, subcategories, and sections.

**Structure:**
```php
[
    'category_slug' => [
        'title' => string,              // Display name
        'description' => string,        // Description
        'icon' => string (optional),    // Emoji icon
        'subcategories' => [
            'subcategory_slug' => [
                'title' => string,
                'slug' => string,
                'description' => string,
                'parent_category' => string,
                'sections' => [
                    [
                        'id' => string,           // URL-safe ID
                        'title' => string,        // Display name
                        'patterns' => [...],      // Heading text to match
                    ],
                    ...
                ]
            ],
            ...
        ]
    ],
    ...
]
```

**Example Usage:**
```php
// Iterate all categories and sections
foreach (WELLSPRING_HIERARCHY as $cat_slug => $category) {
    echo $category['title'];
    
    foreach ($category['subcategories'] as $subcat_slug => $subcategory) {
        echo "  " . $subcategory['title'];
        
        foreach ($subcategory['sections'] as $section) {
            echo "    " . $section['title'] . " (" . $section['id'] . ")";
        }
    }
}
```

---

## Common Patterns

### Pattern 1: Full URL to Rendered Section

```php
// Step 1: Parse URL
$hierarchy = parseHierarchyUrl($_SERVER['REQUEST_URI']);

// Step 2: Get article
$article = getArticle($article_slug);
$html = file_get_contents($article['source_file']);

// Step 3: Extract section (if specified)
if ($hierarchy && $hierarchy['section']) {
    $content = extractArticleSection(
        $html,
        $hierarchy['section'],
        $hierarchy['category'],
        $hierarchy['subcategory']
    );
} else {
    $content = $html;  // Full article
}

// Step 4: Build breadcrumbs
$category = $hierarchy['category'] ?? null;
$subcategory = $hierarchy['subcategory'] ?? null;
$section = $hierarchy['section'] ?? null;
$breadcrumbs = buildHierarchyBreadcrumbs($category, $subcategory, $section);

// Step 5: Render
?>
<?php echo renderBreadcrumbs($breadcrumbs); ?>
<?php echo $content; ?>
```

### Pattern 2: List All Sections in Subcategory

```php
$sections = getSubcategorySections('injuries-conditions', 'ankle');

foreach ($sections as $section) {
    $url = "/injuries-conditions/ankle/" . $section['id'] . "/";
    echo "<a href='$url'>" . htmlspecialchars($section['title']) . "</a>";
}
```

### Pattern 3: Dynamic Section Menu

```php
$category = 'injuries-conditions';
$subcategory = 'ankle';

echo "<select onchange=\"location.href = this.value;\">";
echo "<option value=\"\">-- Select Section --</option>";

foreach (getSubcategorySections($category, $subcategory) as $section) {
    $url = "/{$category}/{$subcategory}/{$section['id']}/";
    echo "<option value=\"" . htmlspecialchars($url) . "\">";
    echo htmlspecialchars($section['title']);
    echo "</option>";
}

echo "</select>";
```

---

## URLs Generated

The system supports these URL patterns:

| URL | Parsed As |
|-----|-----------|
| `/injuries-conditions/` | Category overview |
| `/injuries-conditions/ankle/` | Subcategory listing |
| `/injuries-conditions/ankle/anatomy/` | Specific section |
| `/injuries-conditions/ankle/exercises/` | Specific section |

---

## Error Handling

### URL Not Found
```php
$result = parseHierarchyUrl('/invalid/path/');
if ($result === false) {
    http_response_code(404);
    exit('Page not found');
}
```

### Section Not in Article
```php
$section_html = extractArticleSection($html, 'anatomy', $category, $subcategory);
if (empty($section_html)) {
    echo "Section not found in this article";
}
```

### Invalid Category/Section Config
```php
$config = getHierarchySectionConfig('injuries-conditions', 'ankle', 'invalid');
if ($config === false) {
    echo "Invalid configuration";
}
```

---

## Performance Notes

- ✅ No database queries - config is PHP array (fast)
- ✅ Pattern matching is regex on headings only (fast)
- ✅ No HTML parsing beyond extraction (efficient)
- ✅ All functions stateless (cacheable)

---

## File Reference

| File | Purpose |
|------|---------|
| `hierarchy-config.php` | Master configuration + all functions |
| `HIERARCHY_IMPLEMENTATION.md` | Architecture & detailed guide |
| `HIERARCHY_INTEGRATION_EXAMPLES.php` | Code examples (don't execute) |
| `HIERARCHY_API_REFERENCE.md` | This file |

---

## Next Steps

1. ✅ Include `hierarchy-config.php` in your files
2. ⏳ Update `article.php` to use `parseHierarchyUrl()` and `extractArticleSection()`
3. ⏳ Add breadcrumb navigation using `buildHierarchyBreadcrumbs()`
4. ⏳ Update sidebar to use `getSubcategorySections()` for 3-level menu
5. ⏳ Test with real article URLs

---

**Need Help?**
- Configuration questions → `HIERARCHY_IMPLEMENTATION.md`
- Code examples → `HIERARCHY_INTEGRATION_EXAMPLES.php`
- API details → This file
