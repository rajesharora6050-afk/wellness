<?php
/**
 * INTEGRATION EXAMPLES
 * 
 * Shows how to integrate the 3-level hierarchy into article.php and sidebar
 * Do not run this file - copy code snippets to your implementation
 */

// ============================================================================
// EXAMPLE 1: Updated article.php Structure
// ============================================================================

/*
// At top of article.php:

<?php
require_once 'article-index.php';
require_once 'hierarchy-config.php';

// Check if hierarchy URL is being used
$parsed_hierarchy = parseHierarchyUrl($_SERVER['REQUEST_URI']);

if ($parsed_hierarchy) {
    // LEVEL 3: Specific section view
    // URL: /injuries-conditions/ankle/anatomy/
    
    $category = $parsed_hierarchy['category'];
    $subcategory = $parsed_hierarchy['subcategory'] ?? null;
    $section = $parsed_hierarchy['section'] ?? null;
    
    // Get article (how you determine which article to load depends on your routing)
    // For now, assume article slug comes from query param or mapping
    $article_slug = $_GET['article'] ?? null;
    $article_data = getArticle($article_slug);
    
    if (!$article_data) {
        http_response_code(404);
        exit('Article not found');
    }
    
    $article_html = @file_get_contents($article_data['source_file']);
    
    if ($article_html === false) {
        http_response_code(500);
        exit('Error loading article');
    }
    
    // If section specified, extract only that section
    if ($section) {
        $section_html = extractArticleSection($article_html, $section, $category, $subcategory);
        
        if (empty($section_html)) {
            http_response_code(404);
            exit('Section not found in article');
        }
        
        $article_html = $section_html;
    }
    
    // Build breadcrumbs
    $breadcrumbs = buildHierarchyBreadcrumbs($category, $subcategory, $section);
    
} else {
    // LEGACY: Traditional ?article=slug view
    // URL: /article.php?article=ankle-sprain-grade-1
    
    $slug = isset($_GET['article']) ? trim($_GET['article']) : null;
    
    if (!$slug || !preg_match('/^[a-z0-9-]+$/', $slug)) {
        http_response_code(400);
        exit('Invalid article format');
    }
    
    $article_data = getArticle($slug);
    
    if (!$article_data) {
        http_response_code(404);
        exit('Article not found');
    }
    
    $article_html = @file_get_contents($article_data['source_file']);
    
    if ($article_html === false) {
        http_response_code(500);
        exit('Error loading article');
    }
    
    $breadcrumbs = [];
}

?>

<!-- In HTML template: -->
<?php if (!empty($breadcrumbs)): ?>
    <?php echo renderBreadcrumbs($breadcrumbs); ?>
<?php endif; ?>

<article class="article-content">
    <?php echo $article_html; ?>
</article>

*/

// ============================================================================
// EXAMPLE 2: 3-Level Sidebar Navigation
// ============================================================================

/*
// In includes/article-sidebar.php or new file:

<?php

require_once __DIR__ . '/../article-index.php';
require_once __DIR__ . '/../hierarchy-config.php';

// Get current hierarchy location (if applicable)
$current_category = $_GET['category'] ?? null;
$current_subcategory = $_GET['subcategory'] ?? null;
$current_section = $_GET['section'] ?? null;

?>

<nav class="article-sidebar">
    <ul class="hierarchy-nav">
    
    <?php foreach (WELLSPRING_HIERARCHY as $category_slug => $category): ?>
        
        <li class="category-item <?php echo ($current_category === $category_slug) ? 'active' : ''; ?>">
            <a href="/?category=<?php echo urlencode($category_slug); ?>" class="category-title">
                <?php echo htmlspecialchars($category['title']); ?>
            </a>
            
            <?php if ($current_category === $category_slug): ?>
                <ul class="subcategory-list">
                
                <?php foreach ($category['subcategories'] as $subcat_slug => $subcategory): ?>
                    
                    <li class="subcategory-item <?php echo ($current_subcategory === $subcat_slug) ? 'active' : ''; ?>">
                        <a href="/?category=<?php echo urlencode($category_slug); ?>&subcategory=<?php echo urlencode($subcat_slug); ?>" 
                           class="subcategory-title">
                            <?php echo htmlspecialchars($subcategory['title']); ?>
                        </a>
                        
                        <?php if ($current_subcategory === $subcat_slug): ?>
                            <ul class="section-list">
                            
                            <?php foreach ($subcategory['sections'] as $section): ?>
                                <li class="section-item <?php echo ($current_section === $section['id']) ? 'active' : ''; ?>">
                                    <a href="/?category=<?php echo urlencode($category_slug); ?>&subcategory=<?php echo urlencode($subcat_slug); ?>&section=<?php echo urlencode($section['id']); ?>" 
                                       class="section-link">
                                        <?php echo htmlspecialchars($section['title']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            
                            </ul>
                        <?php endif; ?>
                    </li>
                    
                <?php endforeach; ?>
                
                </ul>
            <?php endif; ?>
        </li>
        
    <?php endforeach; ?>
    
    </ul>
</nav>

<style>
.hierarchy-nav { list-style: none; margin: 0; padding: 0; }
.hierarchy-nav li { margin: 0; }

.category-item > a {
    display: block;
    padding: 12px 15px;
    font-weight: 600;
    color: #00796b;
    text-decoration: none;
    border-bottom: 1px solid #e0e0e0;
}

.category-item.active > a {
    background: #ecfdf5;
    color: #00796b;
}

.subcategory-list { list-style: none; margin: 0; padding: 0; background: #fafafa; }
.subcategory-item > a {
    display: block;
    padding: 10px 15px 10px 30px;
    color: #333;
    text-decoration: none;
    font-size: 0.95em;
}

.subcategory-item.active > a {
    background: #ecfdf5;
    color: #00796b;
    font-weight: 500;
}

.section-list { list-style: none; margin: 0; padding: 0; background: #fff; }
.section-item > a {
    display: block;
    padding: 8px 15px 8px 45px;
    color: #666;
    text-decoration: none;
    font-size: 0.9em;
}

.section-item.active > a {
    background: #e0f2f1;
    color: #00796b;
    font-weight: 500;
}
</style>

?>
*/

// ============================================================================
// EXAMPLE 3: Direct Section Access (Programmatic)
// ============================================================================

/*
// Get a specific section's HTML:

$category = 'injuries-conditions';
$subcategory = 'ankle';
$section_id = 'anatomy';

// Get article (from your article-index)
$article = getArticle('ankle-sprain-grade-1');
$html = file_get_contents($article['source_file']);

// Extract section
$section_html = extractArticleSection($html, $section_id, $category, $subcategory);

// Get section metadata
$section_info = getHierarchySectionConfig($category, $subcategory, $section_id);

echo $section_info['title'];   // "Anatomy"
echo $section_html;            // <h2>Anatomy Involved</h2><p>The ankle consists of...</p>
*/

// ============================================================================
// EXAMPLE 4: Building a Section Index (Search Feature)
// ============================================================================

/*
// Generate a full index of all sections for search/sitemap:

function generateSectionIndex() {
    $index = [];
    
    foreach (WELLSPRING_HIERARCHY as $cat_slug => $category) {
        foreach ($category['subcategories'] as $subcat_slug => $subcategory) {
            foreach ($subcategory['sections'] as $section) {
                $index[] = [
                    'url' => "/{$cat_slug}/{$subcat_slug}/{$section['id']}/",
                    'category' => $category['title'],
                    'subcategory' => $subcategory['title'],
                    'section_title' => $section['title'],
                    'section_id' => $section['id'],
                ];
            }
        }
    }
    
    return $index;
}

// Use for sitemap.xml, search indexing, etc.
*/

// ============================================================================
// EXAMPLE 5: Backwards Compatibility (Article Listing)
// ============================================================================

/*
// Show all articles for a subcategory without section filtering:

<?php

require_once 'article-index.php';
require_once 'hierarchy-config.php';

$subcategory_slug = $_GET['subcategory'] ?? 'ankle';

// Get all articles in this subcategory
$articles = getArticlesByCategory($subcategory_slug);

?>

<h1><?php echo htmlspecialchars($subcategory_slug); ?></h1>

<?php foreach ($articles as $article): ?>
    <div class="article-card">
        <h2><a href="/article.php?article=<?php echo urlencode($article['slug']); ?>">
            <?php echo htmlspecialchars($article['title']); ?>
        </a></h2>
        <p><?php echo htmlspecialchars($article['category']); ?></p>
    </div>
<?php endforeach; ?>

*/

// ============================================================================
// EXAMPLE 6: Testing Hierarchy Functions
// ============================================================================

/*
function testHierarchy() {
    echo "=== Testing Hierarchy Functions ===\n\n";
    
    // Test 1: URL Parsing
    echo "Test 1: parseHierarchyUrl()\n";
    $urls = [
        '/injuries-conditions/',
        '/injuries-conditions/ankle/',
        '/injuries-conditions/ankle/anatomy/',
        '/injuries-conditions/invalid/',
    ];
    
    foreach ($urls as $url) {
        $result = parseHierarchyUrl($url);
        echo "  $url → " . ($result ? json_encode($result) : 'FALSE') . "\n";
    }
    
    echo "\n";
    
    // Test 2: Get category info
    echo "Test 2: getCategoryInfo()\n";
    $cat = getCategoryInfo('injuries-conditions');
    echo "  Title: " . $cat['title'] . "\n";
    echo "  Subcategories: " . count($cat['subcategories']) . "\n";
    
    echo "\n";
    
    // Test 3: Get sections
    echo "Test 3: getSubcategorySections()\n";
    $sections = getSubcategorySections('injuries-conditions', 'ankle');
    foreach ($sections as $sec) {
        echo "  - " . $sec['id'] . " (" . $sec['title'] . ")\n";
    }
    
    echo "\n";
    
    // Test 4: Breadcrumbs
    echo "Test 4: buildHierarchyBreadcrumbs()\n";
    $crumbs = buildHierarchyBreadcrumbs('injuries-conditions', 'ankle', 'anatomy');
    foreach ($crumbs as $crumb) {
        echo "  " . ($crumb['active'] ? '[ACTIVE] ' : '') . $crumb['label'] . " → " . $crumb['url'] . "\n";
    }
}

// testHierarchy();
*/

?>
