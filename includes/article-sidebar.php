<?php
/**
 * Article Sidebar Component - Wellspring Wellness Library
 * 
 * Renders dynamic sidebar navigation from article-index.php
 * Uses helper functions to fetch categories and articles
 * No hardcoding - fully data-driven
 * 
 * Usage in article.php:
 *   $current_slug = 'ankle-sprain-grade-1';  // Set by calling code
 *   include 'includes/article-sidebar.php';
 * 
 * Requirements:
 *   - article-index.php must be included first
 *   - $current_slug variable must be set (can be empty string)
 * 
 * @author Senior PHP Developer
 * @date January 28, 2026
 */

// Verify prerequisites
if (!function_exists('getAllCategories')) {
    // Fallback if article-index.php wasn't loaded
    require_once dirname(__DIR__) . '/article-index.php';
}

// Initialize current slug if not provided
$current_slug = isset($current_slug) ? $current_slug : '';
?>

<!-- Article Sidebar Navigation -->
<aside class="sidebar-container" role="complementary" aria-label="Article Navigation">
    
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <i class="fas fa-book-medical" aria-hidden="true"></i>
        <h2>Library Directory</h2>
    </div>
    
    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav" aria-label="Article Categories">
        <?php
        // Fetch all categories dynamically
        $categories = getAllCategories();
        
        // Verify we have categories
        if (empty($categories)): 
        ?>
            <p class="sidebar-empty">No articles available.</p>
        <?php else: ?>
            
            <!-- Iterate through each category -->
            <?php foreach ($categories as $category): ?>
                <?php
                // Get articles for this category
                $articles = getArticlesByCategory($category);
                
                // Skip empty categories
                if (empty($articles)) {
                    continue;
                }
                ?>
                
                <!-- Category Section -->
                <div class="sidebar-category-section">
                    
                    <!-- Category Toggle Button -->
                    <button 
                        class="sidebar-category-btn" 
                        type="button"
                        onclick="toggleCategory(this)"
                        aria-expanded="true"
                        aria-controls="category-<?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $category))); ?>"
                    >
                        <span class="category-name">
                            <?php echo htmlspecialchars($category); ?>
                        </span>
                        <span class="category-toggle" aria-hidden="true">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </button>
                    
                    <!-- Articles List -->
                    <ul 
                        class="sidebar-articles"
                        id="category-<?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $category))); ?>"
                    >
                        <?php foreach ($articles as $article): ?>
                            <?php
                            // Determine if this is the active article
                            $is_active = ($article['slug'] === $current_slug);
                            
                            // Generate article URL
                            $article_url = 'article.php?article=' . urlencode($article['slug']);
                            ?>
                            
                            <li class="sidebar-article-item">
                                <a 
                                    href="<?php echo htmlspecialchars($article_url); ?>"
                                    class="sidebar-article-link<?php echo $is_active ? ' active' : ''; ?>"
                                    <?php echo $is_active ? 'aria-current="page"' : ''; ?>
                                    title="<?php echo htmlspecialchars($article['title']); ?>"
                                >
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
            
        <?php endif; ?>
    </nav>
    
    <!-- Sidebar CTA Section -->
    <div class="sidebar-cta-section">
        <div class="sidebar-cta-card">
            <h3 class="cta-title">Need Professional Help?</h3>
            <p class="cta-text">
                Unsure about your symptoms? Speak with our clinical specialists.
            </p>
            <button class="cta-button" type="button">
                <i class="fas fa-calendar-check" aria-hidden="true"></i>
                Book an Assessment
            </button>
        </div>
    </div>
    
</aside>

<!-- Category Toggle Script -->
<script>
/**
 * Toggle category visibility
 * @param {HTMLElement} btn - The category button element
 */
function toggleCategory(btn) {
    // Get the list element that follows the button
    const list = btn.nextElementSibling;
    
    if (!list) {
        return;
    }
    
    // Get the icon element
    const icon = btn.querySelector('.category-toggle i');
    
    // Check current visibility
    const isVisible = list.style.display !== 'none';
    
    // Toggle display
    list.style.display = isVisible ? 'none' : 'block';
    
    // Update aria-expanded attribute
    btn.setAttribute('aria-expanded', !isVisible);
    
    // Rotate icon
    if (icon) {
        icon.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(180deg)';
    }
}

/**
 * Handle Enter key on category buttons for accessibility
 */
document.addEventListener('DOMContentLoaded', function() {
    const categoryButtons = document.querySelectorAll('.sidebar-category-btn');
    
    categoryButtons.forEach(function(btn) {
        btn.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleCategory(btn);
            }
        });
    });
});
</script>

<!-- Sidebar Styles -->
<style>
/* Sidebar Container */
.sidebar-container {
    background-color: white;
    border-left: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    height: 100%;
    max-height: calc(100vh - 200px);
    overflow-y: auto;
    position: sticky;
    top: 100px;
}

/* Sidebar Header */
.sidebar-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px;
    border-bottom: 2px solid #009688;
    background-color: #f8fafc;
}

.sidebar-header i {
    font-size: 20px;
    color: #009688;
}

.sidebar-header h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #134e4a;
}

/* Sidebar Navigation */
.sidebar-nav {
    flex: 1;
    overflow-y: auto;
    padding: 0;
    margin: 0;
    list-style: none;
}

/* Category Section */
.sidebar-category-section {
    border-bottom: 1px solid #e2e8f0;
}

.sidebar-category-section:last-child {
    border-bottom: none;
}

/* Category Button */
.sidebar-category-btn {
    width: 100%;
    padding: 14px 20px;
    background-color: transparent;
    border: none;
    border-left: 3px solid transparent;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
    transition: all 0.2s ease;
    text-align: left;
}

.sidebar-category-btn:hover {
    background-color: #f1f5f9;
    color: #009688;
    border-left-color: #009688;
}

.sidebar-category-btn:focus {
    outline: 2px solid #009688;
    outline-offset: -2px;
}

.category-name {
    display: flex;
    align-items: center;
    flex: 1;
}

.category-toggle {
    display: flex;
    align-items: center;
    color: #94a3b8;
    transition: transform 0.3s ease;
    margin-left: 8px;
}

.category-toggle i {
    font-size: 12px;
}

/* Articles List */
.sidebar-articles {
    display: block;
    margin: 0;
    padding: 0;
    list-style: none;
    background-color: #f8fafc;
}

.sidebar-article-item {
    margin: 0;
}

.sidebar-article-link {
    display: block;
    padding: 10px 20px;
    padding-left: 40px;
    font-size: 13px;
    color: #475569;
    text-decoration: none;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
    position: relative;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sidebar-article-link:hover {
    background-color: #e2e8f0;
    color: #009688;
    border-left-color: #009688;
    padding-left: 38px;
}

.sidebar-article-link:focus {
    outline: 2px solid #009688;
    outline-offset: -2px;
    background-color: #e2e8f0;
}

/* Active Article Link */
.sidebar-article-link.active {
    background-color: #ecfdf5;
    color: #009688;
    font-weight: 600;
    border-left-color: #009688;
    padding-left: 38px;
}

.sidebar-article-link.active:before {
    content: '';
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    width: 8px;
    height: 8px;
    background-color: #009688;
    border-radius: 50%;
}

/* Empty State */
.sidebar-empty {
    padding: 20px;
    text-align: center;
    color: #94a3b8;
    font-size: 13px;
}

/* CTA Section */
.sidebar-cta-section {
    padding: 16px;
    background-color: white;
    border-top: 1px solid #e2e8f0;
}

.sidebar-cta-card {
    background: linear-gradient(135deg, #009688 0%, #00796b 100%);
    padding: 16px;
    border-radius: 8px;
    color: white;
    box-shadow: 0 4px 6px rgba(0, 150, 136, 0.15);
}

.cta-title {
    margin: 0 0 8px 0;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.cta-text {
    margin: 0 0 12px 0;
    font-size: 12px;
    line-height: 1.4;
    color: rgba(255, 255, 255, 0.9);
}

.cta-button {
    width: 100%;
    padding: 10px;
    background-color: white;
    color: #009688;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.cta-button:hover {
    background-color: #f0fffe;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.cta-button:focus {
    outline: 2px solid #f0fffe;
    outline-offset: 2px;
}

/* Scrollbar Styling */
.sidebar-container::-webkit-scrollbar {
    width: 6px;
}

.sidebar-container::-webkit-scrollbar-track {
    background-color: #f1f5f9;
}

.sidebar-container::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
    border-radius: 3px;
}

.sidebar-container::-webkit-scrollbar-thumb:hover {
    background-color: #94a3b8;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .sidebar-container {
        max-height: none;
        position: relative;
        top: auto;
        border-left: none;
        border-top: 1px solid #e2e8f0;
        margin-top: 20px;
    }
}

@media (max-width: 768px) {
    .sidebar-category-btn {
        padding: 12px 16px;
    }
    
    .sidebar-article-link {
        padding: 10px 16px;
        padding-left: 36px;
    }
    
    .sidebar-article-link:hover {
        padding-left: 34px;
    }
    
    .sidebar-cta-section {
        padding: 12px;
    }
    
    .sidebar-cta-card {
        padding: 12px;
    }
}
</style>
