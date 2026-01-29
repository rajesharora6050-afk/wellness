# Article Sidebar Code Examples

## Example 1: Basic Sidebar Integration

**File: article.php (simplified)**

```php
<?php
/**
 * Display article with dynamic sidebar
 */

require_once 'article-index.php';

// Get article slug from URL
$slug = isset($_GET['article']) ? trim($_GET['article']) : null;

// Validate slug format
if (!$slug || !preg_match('/^[a-z0-9-]+$/', $slug)) {
    http_response_code(400);
    die('Invalid article format.');
}

// Check if article exists in index
if (!articleExists($slug)) {
    http_response_code(404);
    die('Article not found.');
}

// Get article metadata
$article_data = getArticle($slug);

// Load article content
$content = @file_get_contents($article_data['source_file']);
if ($content === false) {
    http_response_code(500);
    die('Failed to load article.');
}

// ✅ Set current slug for sidebar highlighting
$current_slug = $slug;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo htmlspecialchars($article_data['title']); ?> - Wellspring</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            
            <!-- Main Article Column -->
            <main class="col-lg-9">
                <article itemscope itemtype="https://schema.org/Article">
                    <header>
                        <h1 itemprop="headline">
                            <?php echo htmlspecialchars($article_data['title']); ?>
                        </h1>
                    </header>
                    
                    <section itemprop="articleBody">
                        <?php echo $content; ?>
                    </section>
                </article>
            </main>
            
            <!-- ✅ Sidebar Column (dynamic) -->
            <aside class="col-lg-3">
                <?php include 'includes/article-sidebar.php'; ?>
            </aside>
            
        </div>
    </div>
</body>
</html>
```

---

## Example 2: Using getArticlesByCategory()

**Render category manually (without sidebar component):**

```php
<?php
require_once 'article-index.php';

// Get all articles in Knee category
$knee_articles = getArticlesByCategory('Knee');

if (empty($knee_articles)) {
    echo '<p>No knee articles found.</p>';
} else {
    echo '<ul>';
    foreach ($knee_articles as $article) {
        $url = 'article.php?article=' . urlencode($article['slug']);
        echo '<li>';
        echo '<a href="' . htmlspecialchars($url) . '">';
        echo htmlspecialchars($article['title']);
        echo '</a>';
        echo '</li>';
    }
    echo '</ul>';
}
?>
```

---

## Example 3: Using getAllCategories()

**Render all categories with article counts:**

```php
<?php
require_once 'article-index.php';

$categories = getAllCategories();

echo '<h2>Article Library</h2>';
echo '<ul>';

foreach ($categories as $category) {
    $articles = getArticlesByCategory($category);
    $count = count($articles);
    
    echo '<li>';
    echo htmlspecialchars($category);
    echo ' (' . $count . ' articles)';
    echo '</li>';
}

echo '</ul>';

echo '<p>Total Articles: ' . getArticleCount() . '</p>';
?>
```

Output:
```
Article Library
- Ankle (10 articles)
- Elbow (6 articles)
- Foot (4 articles)
- Hand (2 articles)
- Hip (5 articles)
- Knee (10 articles)
- Lower Back (7 articles)
- Mid Back (3 articles)
- Shoulder (7 articles)
- Upper Back & Neck (4 articles)
- Wrist (3 articles)

Total Articles: 61
```

---

## Example 4: Building a Search Results Page

**Find articles by keyword:**

```php
<?php
require_once 'article-index.php';

$search_term = isset($_GET['q']) ? trim($_GET['q']) : '';

// Convert to lowercase for comparison
$search_lower = strtolower($search_term);

// Find matching articles across all categories
$results = array();

foreach (getAllCategories() as $category) {
    $articles = getArticlesByCategory($category);
    
    foreach ($articles as $article) {
        $title_lower = strtolower($article['title']);
        
        // Simple keyword search
        if (strpos($title_lower, $search_lower) !== false) {
            $results[] = $article;
        }
    }
}

// Display results
if (empty($results)) {
    echo '<p>No articles found matching "' . htmlspecialchars($search_term) . '"</p>';
} else {
    echo '<h2>Search Results (' . count($results) . ' found)</h2>';
    echo '<ul>';
    
    foreach ($results as $article) {
        $url = 'article.php?article=' . urlencode($article['slug']);
        echo '<li>';
        echo '<a href="' . htmlspecialchars($url) . '">';
        echo htmlspecialchars($article['title']);
        echo '</a>';
        echo ' <small>(' . htmlspecialchars($article['category']) . ')</small>';
        echo '</li>';
    }
    
    echo '</ul>';
}
?>
```

---

## Example 5: Building a Breadcrumb

**Show category path:**

```php
<?php
require_once 'article-index.php';

$slug = isset($_GET['article']) ? trim($_GET['article']) : null;

if ($slug && articleExists($slug)) {
    $article = getArticle($slug);
    $category = $article['category'];
    
    echo '<nav aria-label="Breadcrumb">';
    echo '<ul class="breadcrumb">';
    echo '<li><a href="index.php">Home</a></li>';
    echo '<li><a href="library.php">Library</a></li>';
    echo '<li>' . htmlspecialchars($category) . '</li>';
    echo '<li class="active">' . htmlspecialchars($article['title']) . '</li>';
    echo '</ul>';
    echo '</nav>';
}
?>
```

Output:
```
Home > Library > Ankle > Ankle Sprain - Grade 1
```

---

## Example 6: Conditional Sidebar

**Show sidebar only for valid articles:**

```php
<?php
require_once 'article-index.php';

$slug = isset($_GET['article']) ? trim($_GET['article']) : null;

$article_found = false;
if ($slug && preg_match('/^[a-z0-9-]+$/', $slug) && articleExists($slug)) {
    $article_data = getArticle($slug);
    $current_slug = $slug;
    $article_found = true;
}
?>

<div class="row">
    
    <!-- Main content -->
    <main class="col-lg-<?php echo $article_found ? '9' : '12'; ?>">
        <?php if ($article_found): ?>
            <article itemscope itemtype="https://schema.org/Article">
                <h1 itemprop="headline"><?php echo htmlspecialchars($article_data['title']); ?></h1>
            </article>
        <?php else: ?>
            <h1>Welcome to the Wellness Library</h1>
            <p>Select an article from the sidebar or search above.</p>
        <?php endif; ?>
    </main>
    
    <!-- Sidebar (always show) -->
    <aside class="col-lg-<?php echo $article_found ? '3' : '12'; ?>">
        <?php include 'includes/article-sidebar.php'; ?>
    </aside>
    
</div>
```

---

## Example 7: Building a Category Landing Page

**Show all articles in a category:**

```php
<?php
require_once 'article-index.php';

$category = isset($_GET['cat']) ? trim($_GET['cat']) : null;

// Validate category exists
$all_categories = getAllCategories();
if (!$category || !in_array($category, $all_categories)) {
    http_response_code(404);
    die('Category not found.');
}

$articles = getArticlesByCategory($category);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo htmlspecialchars($category); ?> Articles - Wellspring</title>
</head>
<body>
    <h1><?php echo htmlspecialchars($category); ?> Wellness Guides</h1>
    <p><?php echo count($articles); ?> articles available</p>
    
    <ul class="article-list">
    <?php foreach ($articles as $article): ?>
        <?php $url = 'article.php?article=' . urlencode($article['slug']); ?>
        <li>
            <a href="<?php echo htmlspecialchars($url); ?>">
                <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                <small>Category: <?php echo htmlspecialchars($article['category']); ?></small>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
    
    <!-- Sidebar for navigation -->
    <?php 
    $current_slug = '';
    include 'includes/article-sidebar.php'; 
    ?>
</body>
</html>
```

---

## Example 8: Building a Sitemap (SEO)

**Generate XML sitemap:**

```php
<?php
require_once 'article-index.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Add main pages
echo '<url><loc>https://example.com/</loc></url>' . "\n";
echo '<url><loc>https://example.com/library.php</loc></url>' . "\n";

// Add each article
foreach (getAllCategories() as $category) {
    $articles = getArticlesByCategory($category);
    
    foreach ($articles as $article) {
        $url = 'https://example.com/article.php?article=' . urlencode($article['slug']);
        echo '<url><loc>' . htmlspecialchars($url) . '</loc></url>' . "\n";
    }
}

echo '</urlset>' . "\n";
?>
```

---

## Example 9: Building an API Response

**Return JSON with article data:**

```php
<?php
require_once 'article-index.php';

header('Content-Type: application/json; charset=utf-8');

$response = array();

foreach (getAllCategories() as $category) {
    $response[$category] = getArticlesByCategory($category);
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
```

Output:
```json
{
  "Ankle": [
    {
      "slug": "ankle-sprain-grade-1",
      "title": "Ankle Sprain - Grade 1",
      "source_file": "content-source/ankle-article-1019845235.html",
      "category": "Ankle"
    },
    ...
  ],
  "Elbow": [
    ...
  ]
}
```

---

## Example 10: Error Handling with Sidebar

**Show sidebar even on error pages:**

```php
<?php
require_once 'article-index.php';

$slug = isset($_GET['article']) ? trim($_GET['article']) : null;
$error = null;

// Validation
if (!$slug) {
    $error = 'Please select an article.';
} elseif (!preg_match('/^[a-z0-9-]+$/', $slug)) {
    $error = 'Invalid article format.';
    http_response_code(400);
} elseif (!articleExists($slug)) {
    $error = 'Article not found.';
    http_response_code(404);
} else {
    $article_data = getArticle($slug);
    $current_slug = $slug;
    
    $content = @file_get_contents($article_data['source_file']);
    if ($content === false) {
        $error = 'Could not load article content.';
        http_response_code(500);
    }
}
?>

<div class="row">
    <main class="col-lg-9">
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <h2>Error</h2>
                <p><?php echo htmlspecialchars($error); ?></p>
                <p>Try selecting an article from the sidebar.</p>
            </div>
        <?php else: ?>
            <article itemscope itemtype="https://schema.org/Article">
                <h1><?php echo htmlspecialchars($article_data['title']); ?></h1>
                <section itemprop="articleBody"><?php echo $content; ?></section>
            </article>
        <?php endif; ?>
    </main>
    
    <!-- Sidebar shows even on error pages -->
    <aside class="col-lg-3">
        <?php 
        if (!isset($current_slug)) {
            $current_slug = '';
        }
        include 'includes/article-sidebar.php'; 
        ?>
    </aside>
</div>
```

---

## Helper Function Reference

### `getAllCategories()`

```php
$categories = getAllCategories();
// Returns: array of strings
// Example: ['Ankle', 'Elbow', 'Foot', ...]
```

### `getArticlesByCategory($category)`

```php
$articles = getArticlesByCategory('Ankle');
// Returns: array of article arrays, sorted by title
// Example: [
//   ['slug' => 'ankle-sprain-grade-1', 'title' => '...', ...],
//   ['slug' => 'ankle-fracture-types', 'title' => '...', ...],
//   ...
// ]
```

### `getArticle($slug)`

```php
$article = getArticle('ankle-sprain-grade-1');
// Returns: array with keys: slug, title, source_file, category
// Returns: null if article not found
```

### `articleExists($slug)`

```php
if (articleExists('ankle-sprain-grade-1')) {
    // Article exists
} else {
    // Article does not exist
}
```

### `getArticleCount()`

```php
$total = getArticleCount();
// Returns: 61 (current number)
```

---

## Tips & Best Practices

✅ **Always escape output** with `htmlspecialchars()`  
✅ **Always encode URLs** with `urlencode()`  
✅ **Always validate input** with regex check  
✅ **Always check existence** before loading  
✅ **Always set $current_slug** for highlighting  
✅ **Always handle errors** with try-catch or checks  
✅ **Always use semantic HTML** (`<nav>`, `<article>`, etc.)  

---

**Status**: ✅ Code Examples Complete  
**Date**: January 28, 2026
