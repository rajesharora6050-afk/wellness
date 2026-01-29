# Article System Refactoring - Technical Documentation

## Overview

The article system has been refactored from a monolithic view-controller into a clean, separation-of-concerns architecture. This makes the codebase maintainable, testable, and CMS-migration ready.

---

## Architecture

### File Structure

```
wellspring-library/
├── article.php                    # Entry point & view
├── controllers/
│   └── ArticleController.php      # Business logic
├── models/
│   └── SidebarData.php            # Data provider
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php                # (Legacy - now handled by SidebarData)
└── content-source/                # HTML article files
    ├── ankle-article-1234567.html
    ├── knee-article-2345678.html
    └── ...
```

---

## Components

### 1. **ArticleController** (`controllers/ArticleController.php`)

**Responsibilities:**
- Validate and sanitize article slug from URL
- Load article HTML safely from disk
- Sanitize HTML content (remove scripts, styles)
- Extract main article content from various HTML structures
- Generate page titles
- Handle errors gracefully

**Key Methods:**

```php
$controller = new ArticleController($slug);
$controller->load();           // Load and validate article

// Check success
if ($controller->isSuccess()) {
    $title = $controller->getTitle();        // Get formatted title
    $content = $controller->getContent();    // Get sanitized HTML
    $slug = $controller->getSlug();          // Get slug (for sidebar)
} else {
    $error = $controller->getError();        // Get error message
    $status = $controller->getStatusCode();  // Get HTTP status
}
```

**Security Features:**
- `basename()` to prevent directory traversal (`../../../` attacks)
- Regex validation: only `[a-z0-9-]` allowed in slugs
- Removes all `<script>` and `<style>` tags
- Sanitizes HTML attributes with `htmlspecialchars()`

**Content Extraction Patterns:**
- Tries multiple patterns to find main article content
- Supports: `<main class="site-body">`, `<main>`, `<div class="site-body">`, `<section>`
- Gracefully falls back to full content if no pattern matches

---

### 2. **SidebarData** (`models/SidebarData.php`)

**Responsibilities:**
- Provide data-driven sidebar navigation structure
- Dynamically scan `content-source/` for articles
- Organize articles by category prefix
- Generate readable titles
- Mark current article as active

**Key Methods:**

```php
$navigation = SidebarData::getNavigation($current_slug);

// Returns structure:
[
    [
        'title' => 'Injuries & Conditions',
        'icon' => 'fas fa-book-medical',
        'categories' => [
            [
                'name' => 'Ankle',
                'items' => [
                    [
                        'slug' => 'ankle-article-1234567',
                        'title' => 'Article #12',
                        'url' => 'article.php?id=ankle-article-1234567'
                    ]
                ]
            ]
        ]
    ]
]
```

**Naming Convention:**
- Files must follow pattern: `{category}-article-{number}.html`
- Example: `ankle-article-1234567.html` → Category: `ankle`, Article ID: `1234567`

**Sidebar Sections (Built-in):**
1. **Injuries & Conditions**: Ankle, Knee, Hip, Lower Back, Mid Back, Upper Back & Neck, Shoulder, Elbow, Wrist, Hand, Foot
2. **Common Conditions**: Arthritis, Tendonitis, Fibromyalgia, Osteoporosis, Muscle Injury, Hamstring
3. **Treatment Types**: Sports Injuries, Work-Related, Motor Vehicle Accident, Repetitive Strain, Post-Surgical

---

### 3. **article.php** (View Layer)

**Responsibilities:**
- Load controller and models
- Display article or 404 page
- Render sidebar with data-driven navigation
- Handle validation/error messages

**View Variables:**
```php
$title               // Article title (formatted)
$page_title          // Full page title for <title> tag
$content             // Sanitized HTML content
$current_slug        // Article slug (for sidebar highlighting)
$is_success          // Boolean: did article load successfully?
$error_message       // Error message (if any)
$sidebar_navigation  // Array of navigation data
```

---

## Usage

### Basic Article Access

```
http://example.com/article.php?id=ankle-article-1234567
```

### Safe URL Parameters

The controller automatically:
1. Accepts: `a-z`, `0-9`, `-` only
2. Rejects: `..`, `/`, `\`, uppercase, special chars
3. Prevents: directory traversal, injection attacks

### Error Handling

**Invalid Slug:**
```
article.php?id=../../etc/passwd   → 404, defaults to safe state
article.php?id=UPPERCASE          → 404 (doesn't match pattern)
article.php?id=ankle%00.php       → 404 (null byte rejected)
```

**Missing File:**
```
article.php?id=ankle-article-9999999   → 404 page displayed, HTTP 404 sent
```

---

## CMS Migration Path

### Current Architecture (File-based)

```
User Request → article.php → ArticleController
                ├── Validates slug
                ├── Reads from disk (content-source/)
                └── Sanitizes HTML
            → SidebarData
                ├── Scans directory
                └── Builds navigation
            → Renders view
```

### Future Architecture (Database-ready)

Simply extend the classes:

```php
// Option 1: Keep static method, add database fallback
class SidebarData {
    public static function getNavigation($slug = null) {
        // Try database first
        $cache = Database::getNavigationCache();
        if ($cache) return $cache;
        
        // Fall back to filesystem scan
        return self::scanFilesystem();
    }
}

// Option 2: Create new ArticleRepository
class ArticleRepository {
    public function find($slug) {
        return DB::table('articles')
            ->where('slug', $slug)
            ->first();
    }
}

// Controller stays almost the same
$article = new ArticleController(new ArticleRepository());
```

---

## Adding New Articles

### File Structure

1. Create HTML file in `content-source/`:
   ```
   content-source/{category}-article-{unique-id}.html
   ```

2. Example: Wrist strain guide
   ```
   content-source/wrist-article-1555123456.html
   ```

3. File must contain:
   - Valid HTML
   - Main content in one of these containers:
     - `<main class="site-body">...</main>`
     - `<main>...</main>`
     - `<div class="site-body">...</div>`
     - `<section>...</section>`
     - Or just raw content (auto-extracted)

4. The sidebar automatically appears:
   - File is scanned on each page load
   - Article appears under "Wrist" category
   - Title auto-generated from slug

### HTML Template Example

```html
<!DOCTYPE html>
<html>
<head>
    <title>Wrist Strain Guide</title>
</head>
<body>
    <main class="site-body">
        <h1>Understanding Wrist Strain</h1>
        <p>Wrist strain is a common injury...</p>
        <h2>Treatment Options</h2>
        <p>Several approaches can help recovery...</p>
    </main>
</body>
</html>
```

---

## Security Considerations

### Input Validation

✅ **Protected:**
- Slug validation (regex + basename)
- Directory traversal prevention
- XSS prevention (htmlspecialchars on output)
- Script/style tag removal

### Not Protected (By Design)

⚠️ **Note:** These require separate implementations:
- CSRF (use in forms with tokens)
- Authentication (protect admin endpoints)
- Rate limiting (use web server or middleware)
- HTTPS (configure server)

### Best Practices

1. **Always sanitize output**: Use `htmlspecialchars()` or escape functions
2. **Validate input format**: Use regex patterns before processing
3. **Handle errors gracefully**: Return 404, not stack traces
4. **Log security events**: Track failed validations
5. **Regular updates**: Keep framework/libs current

---

## Testing

### Unit Test Example (PHPUnit)

```php
<?php

class ArticleControllerTest extends TestCase {
    
    public function test_load_valid_article() {
        $controller = new ArticleController('ankle-article-123');
        $result = $controller->load();
        
        $this->assertTrue($result);
        $this->assertNotEmpty($controller->getContent());
    }
    
    public function test_reject_invalid_slug() {
        $controller = new ArticleController('../../etc/passwd');
        $result = $controller->load();
        
        $this->assertFalse($result);
        $this->assertNotNull($controller->getError());
    }
    
    public function test_404_missing_file() {
        $controller = new ArticleController('nonexistent-9999999');
        $result = $controller->load();
        
        $this->assertFalse($result);
        $this->assertEquals(404, $controller->getStatusCode());
    }
    
    public function test_sidebar_contains_article() {
        $navigation = SidebarData::getNavigation();
        $found = false;
        
        foreach ($navigation as $section) {
            foreach ($section['categories'] as $category) {
                if (count($category['items']) > 0) {
                    $found = true;
                    break;
                }
            }
        }
        
        $this->assertTrue($found);
    }
}
```

---

## Performance Notes

### Current Behavior

- **Filesystem scans**: Happens on every page load (SidebarData)
- **File reads**: One per requested article
- **Regex parsing**: Content extraction uses multiple patterns

### Optimization Opportunities

1. **Cache sidebar navigation**: Store in static file or Redis
   ```php
   $cache = new Cache('sidebar');
   if ($cache->exists()) {
       return $cache->get();
   }
   ```

2. **Database indexing**: Once migrated to database
   ```sql
   CREATE INDEX idx_articles_slug ON articles(slug);
   CREATE INDEX idx_articles_category ON articles(category);
   ```

3. **Static file generation**: Pre-render sidebar as JSON
   ```php
   file_put_contents('cache/sidebar.json', json_encode($data));
   ```

---

## Migration Checklist

- [x] Separated controller logic from view
- [x] Created data provider for sidebar
- [x] Implemented input validation
- [x] Added security measures (XSS, directory traversal)
- [x] Graceful error handling
- [x] Documented code thoroughly
- [ ] Add unit tests
- [ ] Add caching layer
- [ ] Add database integration
- [ ] Add admin interface for content management
- [ ] Add search functionality
- [ ] Add article metadata (author, date, tags)

---

## Contact & Support

For questions or improvements, contact the Wellspring Team.

Generated: January 27, 2026
