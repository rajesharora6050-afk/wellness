/**
 * ARTICLE INDEX INTEGRATION GUIDE
 * ================================
 * 
 * This document explains the production-ready article-index.php file
 * and how to integrate it into your application.
 */

// ============================================================================
// QUICK START - BASIC USAGE
// ============================================================================

// Include the index in your controller:
require_once 'article-index.php';

// Get a single article by slug:
$article = $ARTICLE_INDEX['ankle-sprain-grade-1'];
// Returns: [
//   'slug'        => 'ankle-sprain-grade-1',
//   'title'       => 'Ankle Sprain - Grade 1',
//   'source_file' => 'content-source/ankle-article-1019845235.html',
//   'category'    => 'Ankle',
// ]

// Check if article exists before using it:
if (isset($ARTICLE_INDEX[$slug])) {
    $article = $ARTICLE_INDEX[$slug];
}

// ============================================================================
// HELPER FUNCTIONS - RECOMMENDED APPROACH
// ============================================================================

// 1. Retrieve article safely:
$article = getArticle('ankle-sprain-grade-1');
if ($article) {
    echo $article['title'];  // "Ankle Sprain - Grade 1"
    echo $article['source_file'];  // "content-source/ankle-article-1019845235.html"
}

// 2. Check if article exists:
if (articleExists('ankle-sprain-grade-1')) {
    // Safe to use article
}

// 3. Get all articles in a category:
$ankle_articles = getArticlesByCategory('Ankle');
// Returns array of articles with category = 'Ankle'

// 4. Get all categories:
$categories = getAllCategories();
// Returns: ['Ankle', 'Elbow', 'Foot', 'Hand', 'Hip', 'Knee', ...]

// 5. Get total article count:
$total = getArticleCount();
// Returns: (int) number of articles

// ============================================================================
// INDEX STRUCTURE DETAILS
// ============================================================================

GLOBAL ARRAY: $ARTICLE_INDEX
├── Keys: article slugs (lowercase, hyphenated, unique)
└── Values: associative arrays with:
    ├── 'slug'        (string) URL-friendly identifier
    ├── 'title'       (string) Human-readable title
    ├── 'source_file' (string) Path to HTML content file
    └── 'category'    (string) Normalized category name

CATEGORIES (Normalized, Human-Readable):
├── Ankle
├── Knee
├── Hip
├── Lower Back
├── Mid Back
├── Upper Back & Neck
├── Shoulder
├── Elbow
├── Wrist
├── Hand
└── Foot

// ============================================================================
// ARTICLECONTROLLER INTEGRATION
// ============================================================================

// In controllers/ArticleController.php:

require_once 'article-index.php';

class ArticleController {
    private $slug;
    private $article;
    
    public function load() {
        // Get article from index
        $this->article = getArticle($this->slug);
        
        if (!$this->article) {
            $this->is_success = false;
            $this->error_message = 'Article not found';
            http_response_code(404);
            return;
        }
        
        // Load content from file
        if (file_exists($this->article['source_file'])) {
            $this->content = file_get_contents($this->article['source_file']);
            $this->is_success = true;
            http_response_code(200);
        } else {
            $this->is_success = false;
            $this->error_message = 'Content file missing';
            http_response_code(500);
        }
    }
    
    public function getTitle() {
        return $this->article['title'] ?? 'Untitled';
    }
    
    public function getCategory() {
        return $this->article['category'] ?? 'Uncategorized';
    }
}

// ============================================================================
// SIDEBAR GENERATION INTEGRATION
// ============================================================================

// In models/SidebarData.php:

class SidebarData {
    public static function getNavigation($currentSlug = null) {
        $categories = getAllCategories();
        $navigation = [];
        
        foreach ($categories as $category) {
            $articles = getArticlesByCategory($category);
            $items = [];
            
            foreach ($articles as $article) {
                $items[] = [
                    'slug'  => $article['slug'],
                    'title' => $article['title'],
                    'url'   => 'article.php?id=' . urlencode($article['slug']),
                    'active' => ($article['slug'] === $currentSlug)
                ];
            }
            
            $navigation[] = [
                'name'  => $category,
                'items' => $items
            ];
        }
        
        return $navigation;
    }
}

// ============================================================================
// DATABASE MIGRATION PATH
// ============================================================================

// This index is CMS-migration ready. Future database structure:

CREATE TABLE articles (
    slug VARCHAR(100) PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    source_file VARCHAR(255),
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE INDEX idx_category ON articles(category);
CREATE INDEX idx_created_at ON articles(created_at);

// Migration from index to database would be one-time:
foreach ($ARTICLE_INDEX as $slug => $article) {
    $db->insert('articles', [
        'slug' => $article['slug'],
        'title' => $article['title'],
        'source_file' => $article['source_file'],
        'category' => $article['category']
    ]);
}

// ============================================================================
// KEY DESIGN PRINCIPLES
// ============================================================================

1. NO OUTPUT: This file contains only data and helper functions.
   - Safe to include in any PHP context
   - No echo/print statements
   - No direct file writes

2. NORMALIZED CATEGORIES: Human-readable, standardized names
   - 'Ankle' not 'ANKLE' or 'ankle-category'
   - 'Lower Back' not 'low-back' or 'lumbar'
   - Easy to group related articles

3. PRODUCTION-READY SLUGS: URL-safe, unique identifiers
   - Lowercase only
   - Hyphens for word separation
   - No special characters
   - Example: 'ankle-sprain-grade-1' ✓

4. REQUIRED FIELDS: Every article has all three
   - slug: Unique URL identifier
   - title: User-facing display text
   - source_file: Location of HTML content

5. CMS-MIGRATION READY: Can easily move to database
   - No hardcoded file paths in logic
   - Consistent structure
   - Helper functions abstract data source

// ============================================================================
// VALIDATION CHECKLIST
// ============================================================================

✓ All slugs are lowercase
✓ All slugs contain only [a-z0-9-]
✓ All slugs are unique (no duplicates)
✓ All categories are normalized (human-readable)
✓ Every article has slug, title, source_file, category
✓ No console.log or debug output
✓ File is safe to include at runtime
✓ Source files exist in content-source/
✓ Helper functions have proper error handling
✓ Index is organized by category with section comments

// ============================================================================
// TROUBLESHOOTING
// ============================================================================

ISSUE: "Article not found" error
SOLUTION: Verify slug exists in $ARTICLE_INDEX using articleExists()

ISSUE: Content file missing (500 error)
SOLUTION: Check source_file path - must be relative to web root

ISSUE: Categories don't appear in sidebar
SOLUTION: Run getAllCategories() to see available categories

ISSUE: Need to add a new article
SOLUTION: Add entry to appropriate category section in this file:
    $ARTICLE_INDEX['slug-name'] = [
        'slug'        => 'slug-name',
        'title'       => 'Human Readable Title',
        'source_file' => 'content-source/category-article-number.html',
        'category'    => 'Category Name',
    ];

// ============================================================================
// PERFORMANCE NOTES
// ============================================================================

• Index loads into memory on each include (< 100KB typically)
• Helper functions use O(n) lookup - acceptable for current size
• For 10,000+ articles, consider database migration
• Current structure supports lazy loading if needed
• Helper functions cache results in production if needed

// ============================================================================
// END OF INTEGRATION GUIDE
// ============================================================================
