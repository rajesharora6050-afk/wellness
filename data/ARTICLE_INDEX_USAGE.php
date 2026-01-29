<?php
/**
 * Content Index Usage Guide - article-index.php
 * 
 * This file provides practical examples for working with the article index.
 * 
 * The article index is the single source of truth for all content organization.
 * It contains no presentation logic - only data structure.
 */

// ============================================================================
// BASIC USAGE
// ============================================================================

/**
 * Load the content index
 */
$index = require 'article-index.php';

// Access metadata
$meta = $index['meta'];
echo "Total Categories: " . $meta['total_categories'];
echo "Total Articles: " . $meta['total_articles'];

// Access all categories
$categories = $index['categories'];

// ============================================================================
// COMMON QUERIES
// ============================================================================

/**
 * 1. GET ALL ARTICLES IN A CATEGORY
 */
function getArticlesByCategory($index, $category_name) {
    if (isset($index['categories'][$category_name])) {
        return $index['categories'][$category_name]['articles'];
    }
    return [];
}

// Usage
$ankle_articles = getArticlesByCategory($index, 'Ankle');


/**
 * 2. FIND ARTICLE BY SLUG
 */
function findArticleBySlug($index, $slug) {
    foreach ($index['categories'] as $category) {
        foreach ($category['articles'] as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }
    }
    return null;
}

// Usage
$article = findArticleBySlug($index, 'ankle-article-1019845235');


/**
 * 3. GET CATEGORY INFO FOR ARTICLE
 */
function getCategoryForSlug($index, $slug) {
    foreach ($index['categories'] as $category_name => $category) {
        foreach ($category['articles'] as $article) {
            if ($article['slug'] === $slug) {
                return [
                    'name' => $category_name,
                    'display_name' => $category['display_name'],
                    'icon' => $category['icon'],
                ];
            }
        }
    }
    return null;
}

// Usage
$category_info = getCategoryForSlug($index, 'ankle-article-1019845235');


/**
 * 4. BUILD SIDEBAR NAVIGATION
 */
function buildSidebarNavigation($index) {
    $navigation = [];
    
    foreach ($index['categories'] as $category_name => $category) {
        $nav_item = [
            'name' => $category['display_name'],
            'icon' => $category['icon'],
            'articles' => [],
        ];
        
        foreach ($category['articles'] as $article) {
            $nav_item['articles'][] = [
                'slug' => $article['slug'],
                'title' => $article['title'],
                'url' => 'article.php?id=' . $article['slug'],
            ];
        }
        
        $navigation[] = $nav_item;
    }
    
    return $navigation;
}

// Usage
$sidebar = buildSidebarNavigation($index);


/**
 * 5. GET SOURCE FILE PATH
 */
function getSourceFilePath($index, $slug) {
    $article = findArticleBySlug($index, $slug);
    if ($article) {
        return 'content-source/' . $article['source_file'];
    }
    return null;
}

// Usage
$file_path = getSourceFilePath($index, 'ankle-article-1019845235');
// Returns: 'content-source/ankle-article-1019845235.html'


/**
 * 6. GET ALL CATEGORIES
 */
function getAllCategories($index) {
    return array_keys($index['categories']);
}

// Usage
$all_categories = getAllCategories($index);
// Returns: ['Ankle', 'Knee', 'Hip', 'Lower Back', ...]


/**
 * 7. COUNT ARTICLES IN CATEGORY
 */
function countArticles($index, $category_name) {
    if (isset($index['categories'][$category_name])) {
        return count($index['categories'][$category_name]['articles']);
    }
    return 0;
}

// Usage
$ankle_count = countArticles($index, 'Ankle');


/**
 * 8. GET ALL ARTICLES (FLAT LIST)
 */
function getAllArticles($index) {
    $all_articles = [];
    
    foreach ($index['categories'] as $category) {
        foreach ($category['articles'] as $article) {
            $all_articles[] = $article;
        }
    }
    
    return $all_articles;
}

// Usage
$all_articles = getAllArticles($index);


/**
 * 9. SEARCH ARTICLES BY TITLE
 */
function searchArticles($index, $search_term) {
    $results = [];
    $term_lower = strtolower($search_term);
    
    foreach ($index['categories'] as $category) {
        foreach ($category['articles'] as $article) {
            if (
                strpos(strtolower($article['title']), $term_lower) !== false ||
                strpos(strtolower($article['slug']), $term_lower) !== false
            ) {
                $results[] = $article;
            }
        }
    }
    
    return $results;
}

// Usage
$results = searchArticles($index, 'ankle');


/**
 * 10. VALIDATE ARTICLE EXISTS
 */
function articleExists($index, $slug) {
    return findArticleBySlug($index, $slug) !== null;
}

// Usage
if (articleExists($index, $article_slug)) {
    // Safe to process
}


// ============================================================================
// ADVANCED USAGE
// ============================================================================

/**
 * 11. BUILD CATEGORY STRUCTURE WITH ARTICLE URLS
 */
function buildCategoryStructure($index, $current_slug = null) {
    $structure = [];
    
    foreach ($index['categories'] as $category_name => $category) {
        $structure[] = [
            'name' => $category['display_name'],
            'icon' => $category['icon'],
            'articles' => array_map(function($article) use ($current_slug) {
                return [
                    'slug' => $article['slug'],
                    'title' => $article['title'],
                    'url' => 'article.php?id=' . $article['slug'],
                    'is_current' => ($article['slug'] === $current_slug),
                ];
            }, $category['articles']),
        ];
    }
    
    return $structure;
}

// Usage
$structure = buildCategoryStructure($index, 'ankle-article-1019845235');


/**
 * 12. GET NEXT/PREVIOUS ARTICLE
 */
function getAdjacentArticles($index, $current_slug) {
    $article = findArticleBySlug($index, $current_slug);
    if (!$article) {
        return ['prev' => null, 'next' => null];
    }
    
    $all_articles = getAllArticles($index);
    $current_index = array_search($article, $all_articles, true);
    
    return [
        'prev' => ($current_index > 0) ? $all_articles[$current_index - 1] : null,
        'next' => ($current_index < count($all_articles) - 1) ? $all_articles[$current_index + 1] : null,
    ];
}

// Usage
$adjacent = getAdjacentArticles($index, 'ankle-article-1019845235');


/**
 * 13. EXPORT FOR API
 */
function exportAsJSON($index) {
    return json_encode($index, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}

// Usage
$json = exportAsJSON($index);


/**
 * 14. VALIDATE INDEX INTEGRITY
 */
function validateIndex($index) {
    $errors = [];
    
    // Check meta
    if (!isset($index['meta'])) {
        $errors[] = "Missing 'meta' key";
    }
    
    if (!isset($index['categories'])) {
        $errors[] = "Missing 'categories' key";
    }
    
    // Check each category
    foreach ($index['categories'] as $cat_name => $category) {
        if (!isset($category['display_name'])) {
            $errors[] = "Category '{$cat_name}' missing 'display_name'";
        }
        
        if (!isset($category['articles'])) {
            $errors[] = "Category '{$cat_name}' missing 'articles'";
            continue;
        }
        
        // Check each article
        foreach ($category['articles'] as $idx => $article) {
            if (!isset($article['slug'])) {
                $errors[] = "Article {$idx} in '{$cat_name}' missing 'slug'";
            }
            if (!isset($article['title'])) {
                $errors[] = "Article {$idx} in '{$cat_name}' missing 'title'";
            }
            if (!isset($article['source_file'])) {
                $errors[] = "Article {$idx} in '{$cat_name}' missing 'source_file'";
            }
        }
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors,
    ];
}

// Usage
$validation = validateIndex($index);


// ============================================================================
// INTEGRATION EXAMPLES
// ============================================================================

/**
 * 15. INTEGRATION WITH ARTICLE CONTROLLER
 */
class ArticleControllerWithIndex {
    private $index;
    
    public function __construct($index) {
        $this->index = $index;
    }
    
    public function getArticleBySlug($slug) {
        return findArticleBySlug($this->index, $slug);
    }
    
    public function getSourceFile($slug) {
        return getSourceFilePath($this->index, $slug);
    }
}


/**
 * 16. INTEGRATION WITH SIDEBAR DATA
 */
class SidebarDataWithIndex {
    private $index;
    
    public function __construct($index) {
        $this->index = $index;
    }
    
    public function getNavigation($current_slug = null) {
        return buildCategoryStructure($this->index, $current_slug);
    }
}


// ============================================================================
// PERFORMANCE NOTES
// ============================================================================

/**
 * CACHING STRATEGY
 * 
 * Since the index doesn't change frequently, consider caching the parsed result:
 */
function getCachedIndex($cache_ttl = 3600) {
    $cache_key = 'article_index';
    $cache_file = sys_get_temp_dir() . '/' . $cache_key . '.cache';
    
    // Check cache
    if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_ttl)) {
        return unserialize(file_get_contents($cache_file));
    }
    
    // Load and cache
    $index = require 'article-index.php';
    file_put_contents($cache_file, serialize($index));
    
    return $index;
}


/**
 * MEMORY OPTIMIZATION
 * 
 * For 1000+ articles, consider:
 * 1. Lazy-load categories
 * 2. Index by slug for O(1) lookup
 * 3. Cache in Redis/Memcached
 * 4. Split into multiple files per category
 */
function buildSlugIndex($index) {
    $slug_map = [];
    
    foreach ($index['categories'] as $category_name => $category) {
        foreach ($category['articles'] as $article) {
            $slug_map[$article['slug']] = [
                'article' => $article,
                'category' => $category_name,
            ];
        }
    }
    
    return $slug_map;
}


// ============================================================================
// END OF USAGE GUIDE
// ============================================================================

/**
 * SUMMARY
 * 
 * The article-index.php file provides:
 * 
 * ✓ Single source of truth for all content
 * ✓ No presentation logic (pure data)
 * ✓ Scalable to 1000+ articles
 * ✓ Easy to query and filter
 * ✓ Simple to integrate with controllers/models
 * ✓ Validation-friendly structure
 * ✓ API-export ready
 * ✓ Cache-friendly
 * 
 * Use the query functions above as a starting point for your application needs.
 */
