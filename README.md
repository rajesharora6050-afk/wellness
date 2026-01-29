# Wellspring Wellness Library - Article System

> A clean, maintainable PHP-based article management system inspired by medical CMS patterns.

## 🎯 Project Overview

This is a production-ready article system featuring:

- **Clean Architecture** - Separated concerns (Controller, Model, View)
- **Security First** - Input validation, output sanitization, XSS prevention
- **Data-Driven** - Sidebar auto-generates from filesystem (no hardcoding)
- **CMS-Ready** - Easy migration path to database
- **Zero Dependencies** - Pure PHP, no frameworks or packages required
- **Fully Documented** - Comprehensive guides for developers and admins

## 📁 Project Structure

```
wellspring-library/
├── article.php                    # Main entry point
│
├── controllers/
│   └── ArticleController.php      # Business logic (validation, file loading, sanitization)
│
├── models/
│   └── SidebarData.php            # Data provider (builds sidebar navigation)
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php                (legacy, now replaced by SidebarData)
│
├── content-source/                # Article storage
│   ├── ankle-article-1019845235.html
│   ├── ankle-article-1028936239.html
│   ├── knee-article-*.html
│   └── ... (100+ articles)
│
├── css/
│   ├── wellspring-theme.css
│   └── pdf.css
│
├── assets/
│   └── (images, fonts, etc.)
│
├── 📖 DOCUMENTATION
│   ├── ARCHITECTURE.md             # Technical specification
│   ├── IMPLEMENTATION.md           # Setup & quick start
│   ├── REFACTORING_SUMMARY.md      # What was changed
│   ├── DEVELOPER_REFERENCE.md      # Developer quick ref
│   ├── config.example.php          # Configuration template
│   └── README.md                   # This file
│
└── .gitignore
```

## 🚀 Quick Start

### 1. Prerequisites

- PHP 7.0+ (tested with PHP 8.0+)
- Web server (Apache, Nginx, etc.)
- No database required (file-based system)

### 2. Installation

```bash
# Clone or download the project
cd wellspring-library

# Ensure directories exist
mkdir -p controllers models content-source

# Create symlink or copy include files
cp includes/header.php .
cp includes/footer.php .
```

### 3. Access Articles

```
http://localhost/article.php?id=ankle-article-1234567
```

### 4. Add New Article

Create file: `content-source/category-article-uniqueid.html`

```html
<main>
    <h1>Article Title</h1>
    <p>Article content goes here...</p>
</main>
```

Done! Appears in sidebar automatically.

## 🔧 Core Components

### ArticleController

Handles all article logic:

```php
$controller = new ArticleController('ankle-article-123');
$controller->load();

if ($controller->isSuccess()) {
    echo $controller->getTitle();       // "Article Title"
    echo $controller->getContent();     // Sanitized HTML
    echo $controller->getSlug();        // "ankle-article-123"
}
```

**Key Features:**
- Validates slug format (prevents `../../../` attacks)
- Loads HTML from disk safely
- Removes all `<script>` and `<style>` tags
- Extracts main content from various HTML structures
- Returns appropriate HTTP status codes

### SidebarData

Builds navigation dynamically:

```php
$navigation = SidebarData::getNavigation($current_slug);

// Automatically detects articles from filesystem
// Groups by category prefix: {category}-article-{id}
// Highlights current article
```

**Categories Built-in:**
- Injuries & Conditions: Ankle, Knee, Hip, Back, Shoulder, etc.
- Common Conditions: Arthritis, Tendonitis, Fibromyalgia, etc.
- Treatment Types: Sports, Work-Related, Post-Surgical, etc.

## 📖 Documentation

### For Developers
- **[DEVELOPER_REFERENCE.md](DEVELOPER_REFERENCE.md)** - API reference, code examples
- **[ARCHITECTURE.md](ARCHITECTURE.md)** - Technical deep dive, security considerations
- **[config.example.php](config.example.php)** - Configuration options

### For Administrators
- **[IMPLEMENTATION.md](IMPLEMENTATION.md)** - Setup and quick start guide
- **[REFACTORING_SUMMARY.md](REFACTORING_SUMMARY.md)** - What was changed and why

## 🔒 Security Features

✅ **Input Validation**
- Slug format validation: `[a-z0-9-]` only
- Directory traversal prevention (basename + regex)
- Max length enforcement

✅ **Output Protection**
- XSS prevention via `htmlspecialchars()`
- Automatic `<script>` and `<style>` tag removal
- HTML attribute escaping

✅ **Error Handling**
- No stack traces exposed
- Graceful 404 pages
- Appropriate HTTP status codes

## 📊 Usage Examples

### Access Article

```
GET /article.php?id=ankle-article-1234567
```

### Valid Slugs
```
article.php?id=ankle-article-1234567       ✓
article.php?id=knee-article-2345678        ✓
article.php?id=lower-back-article-999      ✓
```

### Invalid Slugs (Auto-rejected)
```
article.php?id=../../etc/passwd            ✗
article.php?id=UPPERCASE                   ✗
article.php?id=ankle%00.php                ✗
article.php?id=ankle article 123           ✗
```

## 🎨 Customization

### Add New Category

**File:** `models/SidebarData.php`

```php
[
    'name' => 'New Category',
    'items' => self::getArticlesByCategory('new-category')
]
```

### Change Sidebar Title

**File:** `article.php` (search for "Library Directory")

```php
<div class="sidebar-header">
    <i class="fas fa-book-medical"></i>
    Your Custom Title
</div>
```

### Customize Styling

All CSS is in `article.php` between `<style>` tags. 

CSS Variables:
```css
--wellspring-teal: #009688
--wellspring-dark-green: #004d40
--wellspring-slate: #f8fafc
```

## 🔄 Migration Path

### Current: File-based ✓

- Articles as HTML files
- Sidebar auto-scanned
- Simple, production-ready

### Future: Database-ready 📋

The architecture supports easy migration:

1. Create `ArticleRepository` class
2. Update `ArticleController` to use repository
3. Update `SidebarData::getNavigation()` to query database
4. No changes to `article.php` needed!

See [ARCHITECTURE.md](ARCHITECTURE.md#cms-migration-path) for details.

## 📋 Naming Convention

Articles must follow this naming pattern:

```
{category}-article-{unique-id}.html
```

**Examples:**
- `ankle-article-1234567.html` → "Ankle" category
- `knee-article-2345678.html` → "Knee" category
- `shoulder-article-3456789.html` → "Shoulder" category

**Why?**
- SidebarData uses filename prefix to determine category
- Auto-detects new articles on each page load
- Groups articles logically in sidebar

## ⚙️ Configuration

Copy and customize `config.example.php`:

```bash
cp config.example.php config.php
```

Available settings:
- Application name and version
- Content directory and file extension
- Security patterns and limits
- Cache settings
- Display options
- Feature flags

## 🧪 Testing

### Manual Testing

```
✓ Load valid article
✓ Handle invalid slug
✓ Show 404 for missing file
✓ Highlight current article in sidebar
✓ Check XSS prevention
✓ Verify link formatting
```

### Automated Testing

Example PHPUnit test:

```php
public function test_load_valid_article() {
    $controller = new ArticleController('ankle-article-123');
    $this->assertTrue($controller->load());
    $this->assertNotEmpty($controller->getContent());
}

public function test_reject_malicious_slug() {
    $controller = new ArticleController('../../etc/passwd');
    $this->assertFalse($controller->load());
}
```

## 📈 Performance

### Current Performance
- Filesystem scan on each page load
- Single file read per request
- No database queries

### Optimization Tips

1. **Cache sidebar** - Store navigation in JSON (5-min TTL)
2. **Static generation** - Pre-build sidebar once daily
3. **Database** - Migrate for sub-100ms queries
4. **CDN** - Serve static files from edge

## 🆘 Troubleshooting

### Article Not Showing

**Check:**
- Filename matches pattern: `category-article-number.html`
- File is in `content-source/` directory
- URL slug matches filename exactly
- File contains valid HTML

### Sidebar Missing Article

**Check:**
- Filename uses correct category prefix
- File has `.html` extension
- Directory scanner has read permissions
- Browser cache is cleared

### Security Warnings

All protected:
- ✓ Input validation
- ✓ Output escaping
- ✓ Script removal
- ✓ File operations validated

## 📝 Contributing

To contribute improvements:

1. Review [ARCHITECTURE.md](ARCHITECTURE.md) first
2. Follow existing code style
3. Maintain security standards
4. Add documentation
5. Test thoroughly

## 📄 License

[Specify your license here]

## 👥 Contact

**Wellspring Wellness**
- Phone: (905) 930-9993
- Email: info@wellspringwellness.ca
- Address: 975 Queenston Road, Stoney Creek, ON

## 📚 Related Documentation

- [ARCHITECTURE.md](ARCHITECTURE.md) - Full technical specification
- [IMPLEMENTATION.md](IMPLEMENTATION.md) - Implementation guide
- [DEVELOPER_REFERENCE.md](DEVELOPER_REFERENCE.md) - Developer API reference
- [REFACTORING_SUMMARY.md](REFACTORING_SUMMARY.md) - What changed and why

## 🎉 Credits

**Original Design:** Inspired by modern medical CMS systems
**Refactored:** January 27, 2026
**Version:** 1.0

---

**Last Updated:** January 27, 2026  
**Status:** Production Ready ✓
