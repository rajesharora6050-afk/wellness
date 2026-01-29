# Article Index Implementation Examples

## Quick Reference for Common Tasks

### Task 1: Load and Display a Single Article

```php
<?php
require_once 'article-index.php';

// Get the article from URL parameter
$slug = $_GET['id'] ?? 'ankle-sprain-grade-1';

// Retrieve article metadata
$article = getArticle($slug);

if (!$article) {
    http_response_code(404);
    echo "Article not found";
    exit;
}

// Load the content file
if (!file_exists($article['source_file'])) {
    http_response_code(500);
    echo "Content file missing";
    exit;
}

$content = file_get_contents($article['source_file']);

// Display
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($article['title']); ?></title>
</head>
<body>
    <h1><?php echo htmlspecialchars($article['title']); ?></h1>
    <p class="category">Category: <?php echo htmlspecialchars($article['category']); ?></p>
    <div class="content">
        <?php echo $content; ?>
    </div>
</body>
</html>
```

### Task 2: Generate a Category Sidebar

```php
<?php
require_once 'article-index.php';

$categories = getAllCategories();
$current_slug = $_GET['id'] ?? null;
?>

<nav class="sidebar">
    <?php foreach ($categories as $category): ?>
        <div class="category-group">
            <h3><?php echo htmlspecialchars($category); ?></h3>
            <ul>
                <?php 
                $articles = getArticlesByCategory($category);
                foreach ($articles as $article): 
                ?>
                    <li>
                        <a href="article.php?id=<?php echo urlencode($article['slug']); ?>"
                           class="<?php echo ($article['slug'] === $current_slug) ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($article['title']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</nav>
```

### Task 3: Generate a Searchable Article List

```php
<?php
require_once 'article-index.php';

$search = $_GET['search'] ?? '';
$results = [];

if ($search) {
    $search_lower = strtolower($search);
    
    foreach ($ARTICLE_INDEX as $article) {
        if (
            strpos(strtolower($article['title']), $search_lower) !== false ||
            strpos(strtolower($article['slug']), $search_lower) !== false ||
            strpos(strtolower($article['category']), $search_lower) !== false
        ) {
            $results[] = $article;
        }
    }
}

// Sort by category, then by title
usort($results, function($a, $b) {
    $category_cmp = strcmp($a['category'], $b['category']);
    if ($category_cmp !== 0) {
        return $category_cmp;
    }
    return strcmp($a['title'], $b['title']);
});
?>

<form>
    <input type="text" name="search" placeholder="Search articles..." 
           value="<?php echo htmlspecialchars($search); ?>">
    <button>Search</button>
</form>

<?php if ($search): ?>
    <p><?php echo count($results); ?> result<?php echo count($results) !== 1 ? 's' : ''; ?> found</p>
    
    <?php if (empty($results)): ?>
        <p>No articles found.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($results as $article): ?>
                <li>
                    <a href="article.php?id=<?php echo urlencode($article['slug']); ?>">
                        <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                        <small> - <?php echo htmlspecialchars($article['category']); ?></small>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif; ?>
```

### Task 4: Create an Article Sitemap (XML)

```php
<?php
require_once 'article-index.php';

header('Content-Type: application/xml');
?>
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php foreach ($ARTICLE_INDEX as $article): ?>
        <url>
            <loc>https://example.com/article.php?id=<?php echo urlencode($article['slug']); ?></loc>
            <lastmod><?php echo date('Y-m-d'); ?></lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    <?php endforeach; ?>
</urlset>
```

### Task 5: Export Article Data to JSON

```php
<?php
require_once 'article-index.php';

header('Content-Type: application/json');

// Create export structure
$export = [
    'total_articles' => getArticleCount(),
    'categories' => getAllCategories(),
    'articles' => $ARTICLE_INDEX
];

echo json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
```

### Task 6: Generate Category Statistics

```php
<?php
require_once 'article-index.php';

$stats = [];

foreach (getAllCategories() as $category) {
    $articles = getArticlesByCategory($category);
    $stats[$category] = count($articles);
}

// Display
echo "<h2>Article Statistics</h2>";
echo "<table border='1'>";
echo "<tr><th>Category</th><th>Count</th></tr>";

foreach ($stats as $category => $count) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($category) . "</td>";
    echo "<td>" . $count . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<p><strong>Total Articles:</strong> " . getArticleCount() . "</p>";
?>
```

### Task 7: Validate Article Index

```php
<?php
require_once 'article-index.php';

// Validation function
function validateArticleIndex() {
    global $ARTICLE_INDEX;
    $errors = [];
    
    foreach ($ARTICLE_INDEX as $slug => $article) {
        // Check required fields
        if (!isset($article['slug']) || !isset($article['title']) || 
            !isset($article['source_file']) || !isset($article['category'])) {
            $errors[] = "Article '$slug' missing required fields";
        }
        
        // Check slug format
        if (!preg_match('/^[a-z0-9-]+$/', $article['slug'])) {
            $errors[] = "Article '$slug' has invalid slug format";
        }
        
        // Check if source file exists
        if (!file_exists($article['source_file'])) {
            $errors[] = "Article '$slug' source file missing: " . $article['source_file'];
        }
        
        // Check for duplicate slugs
        $matches = array_keys($ARTICLE_INDEX, $article);
        if (count($matches) > 1) {
            $errors[] = "Duplicate slug: '$slug'";
        }
    }
    
    return $errors;
}

// Run validation
$errors = validateArticleIndex();

if (empty($errors)) {
    echo "<p style='color: green;'>✓ Article index is valid</p>";
} else {
    echo "<p style='color: red;'>✗ Article index has errors:</p>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul>";
}
?>
```

### Task 8: API Endpoint - Get Article by ID

```php
<?php
// api/article.php
header('Content-Type: application/json');
require_once '../article-index.php';

$slug = $_GET['id'] ?? null;

if (!$slug) {
    http_response_code(400);
    echo json_encode(['error' => 'ID parameter required']);
    exit;
}

$article = getArticle($slug);

if (!$article) {
    http_response_code(404);
    echo json_encode(['error' => 'Article not found']);
    exit;
}

// Check if content file exists
if (!file_exists($article['source_file'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Content file missing']);
    exit;
}

// Return article metadata and content
echo json_encode([
    'success' => true,
    'article' => $article,
    'content_size' => filesize($article['source_file']),
    'url' => 'article.php?id=' . urlencode($slug)
]);
?>
```

### Task 9: API Endpoint - Get Category Articles

```php
<?php
// api/category.php
header('Content-Type: application/json');
require_once '../article-index.php';

$category = $_GET['category'] ?? null;

if (!$category) {
    http_response_code(400);
    echo json_encode(['error' => 'Category parameter required']);
    exit;
}

$articles = getArticlesByCategory($category);

if (empty($articles)) {
    http_response_code(404);
    echo json_encode(['error' => 'Category not found']);
    exit;
}

echo json_encode([
    'success' => true,
    'category' => $category,
    'count' => count($articles),
    'articles' => $articles
]);
?>
```

### Task 10: Bulk Article Importer

```php
<?php
// admin/import-articles.php
require_once '../article-index.php';

// Function to add bulk articles from array
function bulkAddArticles($articles_data) {
    global $ARTICLE_INDEX;
    
    $added = 0;
    $errors = [];
    
    foreach ($articles_data as $data) {
        // Validate
        if (!isset($data['slug']) || !isset($data['title']) || 
            !isset($data['source_file']) || !isset($data['category'])) {
            $errors[] = "Article missing required fields";
            continue;
        }
        
        // Check for duplicates
        if (articleExists($data['slug'])) {
            $errors[] = "Article '$data[slug]' already exists";
            continue;
        }
        
        // Add to index
        $ARTICLE_INDEX[$data['slug']] = [
            'slug'        => $data['slug'],
            'title'       => $data['title'],
            'source_file' => $data['source_file'],
            'category'    => $data['category']
        ];
        
        $added++;
    }
    
    return [
        'added' => $added,
        'errors' => $errors
    ];
}

// Example usage
$new_articles = [
    [
        'slug' => 'example-article-1',
        'title' => 'Example Article',
        'source_file' => 'content-source/example-article-1.html',
        'category' => 'Ankle'
    ]
];

$result = bulkAddArticles($new_articles);
echo "Added: " . $result['added'] . " articles\n";
if (!empty($result['errors'])) {
    foreach ($result['errors'] as $error) {
        echo "Error: " . $error . "\n";
    }
}
?>
```

## Integration Checklist

- [ ] Include article-index.php in all files that need article data
- [ ] Replace hardcoded file paths with getArticle() calls
- [ ] Update sidebar generation to use getAllCategories()
- [ ] Add search functionality using $ARTICLE_INDEX
- [ ] Create API endpoints for frontend consumption
- [ ] Test all helper functions
- [ ] Deploy to production
- [ ] Monitor for missing source files

## Notes

- All examples are production-ready
- Remember to sanitize output with htmlspecialchars()
- Always check if article exists before accessing
- Use helper functions rather than direct array access
- Keep the index file synchronized with source files
