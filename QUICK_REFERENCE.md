# Quick Reference Card - Wellspring Article System

## 📍 How It Works

```
User Request
    ↓
article.php?id=ankle-article-123
    ↓
ArticleController
├─ Validates slug ✓
├─ Loads file safely ✓
└─ Sanitizes HTML ✓
    ↓
SidebarData
├─ Scans content-source/ ✓
├─ Groups by category ✓
└─ Highlights current ✓
    ↓
Rendered HTML with article content + sidebar
```

---

## 🚀 Common Commands

### Add Article
```bash
# Create file: content-source/{category}-article-{id}.html
content-source/wrist-article-1555123456.html

# Add HTML content
<main>
    <h1>Your Title</h1>
    <p>Your content</p>
</main>

# Auto-appears in sidebar on next page load!
```

### View Article
```
http://localhost/article.php?id=wrist-article-1555123456
```

### Handle Error
```
http://localhost/article.php?id=nonexistent
→ Shows 404 page with link to library
```

---

## 📂 File Locations

| File | Purpose |
|------|---------|
| `article.php` | Main entry point |
| `controllers/ArticleController.php` | Validation, loading, sanitizing |
| `models/SidebarData.php` | Navigation structure |
| `content-source/*.html` | Articles (stored here) |

---

## 🔐 What's Validated

✅ **Slug Format**
- Only: `a-z`, `0-9`, `-`
- Rejects: UPPERCASE, `../`, spaces, special chars

✅ **File Operations**
- Prevents directory traversal
- Checks file exists before reading
- Returns 404 gracefully

✅ **HTML Sanitization**
- Removes `<script>` tags
- Removes `<style>` tags
- Escapes dangerous characters

---

## 🏗️ Architecture Pattern

```
View Layer (article.php)
    ↓ requires
Controller (ArticleController)
    ↓ uses
Model (SidebarData)
    ↓ reads from
Filesystem (content-source/)
```

**Benefit:** Each layer has single responsibility → Easy to test, maintain, and extend

---

## 🔗 Naming Pattern

```
{category}-article-{unique-id}.html
     ↑              ↑
  Required      Required
  
Examples:
ankle-article-1234567.html         ✓
lower-back-article-9999999.html    ✓
invalid_article.html               ✗ (underscore)
article.html                       ✗ (no category)
```

---

## 📊 Sidebar Structure

```
Navigation
├─ Section 1: Injuries & Conditions
│  ├─ Category: Ankle
│  │  ├─ Article #1
│  │  ├─ Article #2
│  │  └─ Article #3
│  ├─ Category: Knee
│  └─ Category: Hip
├─ Section 2: Common Conditions
│  ├─ Category: Arthritis
│  └─ Category: Tendonitis
└─ Section 3: Treatment Types
   ├─ Category: Sports Injuries
   └─ Category: Work-Related
```

**Auto-populated** from filesystem filenames

---

## 🆘 Debugging Checklist

| Issue | Check |
|-------|-------|
| Article not found | Filename matches pattern? File exists? |
| Sidebar empty | Category prefix correct? Files in right dir? |
| Content broken | HTML wrapped in `<main>` or `<section>`? |
| Links wrong | URL slug matches filename? |
| Security warning | All output escaped with `htmlspecialchars()`? |

---

## 💡 Tips & Tricks

### Faster Development
```bash
# Use consistent naming
ankle-article-{timestamp}.html
```

### Better Content
```html
<!-- Always wrap content in semantic tags -->
<main>
    <h1>Title</h1>
    <p>Introduction...</p>
    <h2>Subheading</h2>
    <p>Content...</p>
</main>
```

### Mobile Friendly
```php
<!-- Already included via Bootstrap 5 CDN -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

---

## 📱 Responsive Design

✓ Mobile: Single column
✓ Tablet: Flexible layout
✓ Desktop: 2-column (article + sidebar)

All CSS built-in, no extra files needed.

---

## 🔑 Key Variables (View Layer)

```php
$title               // Article title
$content             // Article HTML (sanitized)
$current_slug        // Current article ID
$is_success          // Boolean: loaded?
$error_message       // Error text (if failed)
$sidebar_navigation  // Array of nav data
```

---

## 🌍 URL Examples

### Valid
```
/article.php?id=ankle-article-1234567
/article.php?id=lower-back-article-9999
/article.php?id=shoulder-article-5555555
```

### Invalid
```
/article.php?id=../../etc/passwd          → 404
/article.php?id=ANKLE-ARTICLE-1234        → 404
/article.php?id=ankle%20article%201234    → 404
/article.php?id=nonexistent-9999999       → 404
```

---

## 🔄 Migration to Database

**When ready to migrate:**

1. Create `ArticleRepository` class
2. Update `ArticleController` constructor
3. Update `SidebarData::getNavigation()`
4. Change nothing in `article.php`

See [ARCHITECTURE.md](ARCHITECTURE.md) for detailed steps.

---

## 📞 Support

**Questions?**
- Check [README.md](README.md)
- Review [DEVELOPER_REFERENCE.md](DEVELOPER_REFERENCE.md)
- Read [ARCHITECTURE.md](ARCHITECTURE.md)

**Found a bug?**
- Check [Troubleshooting](README.md#-troubleshooting)
- Enable debug mode in `config.php`
- Check error logs

---

## ✅ Pre-Deployment Checklist

- [ ] All articles in `content-source/` named correctly
- [ ] `article.php` loads without errors
- [ ] Sample article displays correctly
- [ ] 404 page shows for missing articles
- [ ] Sidebar appears with correct categories
- [ ] Links between articles work
- [ ] Mobile view looks good
- [ ] No console JavaScript errors
- [ ] Security validation working (test with `../../` URL)
- [ ] PHP error logging configured

---

**Version:** 1.0  
**Last Updated:** January 27, 2026  
**Status:** Ready for Production 🚀
