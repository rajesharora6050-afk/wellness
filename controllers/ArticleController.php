<?php
/**
 * Article Controller - Wellspring Wellness Library
 * 
 * Handles article slug validation, file loading, and error management.
 * All business logic separated from presentation.
 * 
 * CMS-migration ready: Easy to adapt to database-driven content.
 * 
 * @author Wellspring Team
 * @version 1.0
 */

class ArticleController {
    
    private const CONTENT_DIR = 'content-source/';
    private const FILE_EXTENSION = '.html';
    private const SLUG_PATTERN = '/^[a-z0-9-]+$/';
    
    private $slug;
    private $article;
    private $error;
    
    /**
     * Initialize controller with optional slug from GET parameter
     * 
     * @param string|null $slug Optional article slug
     */
    public function __construct($slug = null) {
        $this->slug = $slug ?? $_GET['id'] ?? 'ankle';
        $this->article = null;
        $this->error = null;
    }
    
    /**
     * Validate and load article
     * 
     * @return bool True if article loaded successfully
     */
    public function load() {
        // Validate slug format
        if (!$this->validateSlug()) {
            $this->error = 'Invalid article ID format.';
            return false;
        }
        
        // Check if file exists
        if (!$this->fileExists()) {
            $this->error = 'Article not found.';
            return false;
        }
        
        // Load file safely
        $this->article = $this->loadFile();
        
        return $this->article !== null;
    }
    
    /**
     * Validate slug against security pattern
     * 
     * - Only lowercase letters, numbers, hyphens allowed
     * - Prevents directory traversal and injection attacks
     * 
     * @return bool True if slug is valid
     */
    private function validateSlug() {
        // Reject empty slugs
        if (empty($this->slug)) {
            return false;
        }
        
        // Use basename to prevent directory traversal (../../../ attacks)
        $safe_slug = basename($this->slug);
        
        // Match against allowed pattern
        if (!preg_match(self::SLUG_PATTERN, $safe_slug)) {
            return false;
        }
        
        // Update slug to sanitized version
        $this->slug = $safe_slug;
        
        return true;
    }
    
    /**
     * Check if article file exists
     * 
     * @return bool True if file exists
     */
    private function fileExists() {
        $filepath = self::CONTENT_DIR . $this->slug . self::FILE_EXTENSION;
        return file_exists($filepath);
    }
    
    /**
     * Load and sanitize article HTML
     * 
     * Removes script tags, style tags, and dangerous elements
     * Extracts main content from various HTML structures
     * 
     * @return string|null Sanitized article HTML or null on failure
     */
    private function loadFile() {
        $filepath = self::CONTENT_DIR . $this->slug . self::FILE_EXTENSION;
        
        $content = file_get_contents($filepath);
        
        if ($content === false) {
            return null;
        }
        
        // Extract body content if present
        if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $content, $match)) {
            $content = $match[1];
        }
        
        // Remove dangerous content
        $content = $this->sanitize($content);
        
        // Extract main article content
        $content = $this->extractMainContent($content);
        
        return $content;
    }
    
    /**
     * Sanitize HTML by removing scripts and styles
     * 
     * @param string $html Raw HTML content
     * @return string Sanitized HTML
     */
    private function sanitize($html) {
        // Remove style tags and content
        $html = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $html);
        
        // Remove script tags and content
        $html = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $html);
        
        // Remove meta tags
        $html = preg_replace('/<meta[^>]*>/is', '', $html);
        
        // Remove link tags
        $html = preg_replace('/<link[^>]*>/is', '', $html);
        
        // Remove header, footer, nav elements
        $html = preg_replace('/<(header|footer|nav)[^>]*>.*?<\/(header|footer|nav)>/is', '', $html);
        
        return $html;
    }
    
    /**
     * Extract main article content from various HTML structures
     * 
     * Tries multiple patterns to find the primary content:
     * - <main class="site-body">
     * - <main>
     * - <div class="site-body">
     * - <section>
     * - Falls back to entire content
     * 
     * @param string $html Sanitized HTML
     * @return string Main article content
     */
    private function extractMainContent($html) {
        // Pattern 1: Main with site-body class
        if (preg_match('/<main[^>]*site-body[^>]*>(.*?)<\/main>/is', $html, $match)) {
            return $match[1];
        }
        
        // Pattern 2: Any main tag
        if (preg_match('/<main[^>]*>(.*?)<\/main>/is', $html, $match)) {
            return $match[1];
        }
        
        // Pattern 3: Div with site-body class
        if (preg_match('/<div[^>]*site-body[^>]*>(.*?)<\/div>/is', $html, $match)) {
            return $match[1];
        }
        
        // Pattern 4: Section tag
        if (preg_match('/<section[^>]*>(.*?)<\/section>/is', $html, $match)) {
            return $match[1];
        }
        
        // Pattern 5: Fallback - use everything
        return $html;
    }
    
    /**
     * Extract article title from content
     * 
     * Looks for h1 tags, especially with specific IDs
     * Falls back to formatted slug
     * 
     * @return string Article title
     */
    public function getTitle() {
        $content = $this->article ?? '';
        $title = 'Article';
        
        // Try to find h1 with specific ID
        if (preg_match('/<h1[^>]*id=["\']ph_article_subheader["\'][^>]*>(.*?)<\/h1>/is', $content, $match)) {
            $title = strip_tags($match[1]);
        }
        // Try any h1
        elseif (preg_match('/<h1[^>]*>(.*?)<\/h1>/is', $content, $match)) {
            $title = strip_tags($match[1]);
        }
        // Format slug as fallback
        else {
            $title = ucwords(str_replace('-', ' ', $this->slug));
        }
        
        return htmlspecialchars(trim($title));
    }
    
    /**
     * Get article content HTML
     * 
     * @return string Article content (already sanitized)
     */
    public function getContent() {
        return $this->article ?? '';
    }
    
    /**
     * Get current article slug
     * 
     * @return string Article slug
     */
    public function getSlug() {
        return $this->slug;
    }
    
    /**
     * Check if article loaded successfully
     * 
     * @return bool True if no errors
     */
    public function isSuccess() {
        return $this->error === null && $this->article !== null;
    }
    
    /**
     * Get error message (if any)
     * 
     * @return string|null Error message or null if no error
     */
    public function getError() {
        return $this->error;
    }
    
    /**
     * Get HTTP status code based on load result
     * 
     * @return int HTTP status code (200 or 404)
     */
    public function getStatusCode() {
        return $this->isSuccess() ? 200 : 404;
    }
}
