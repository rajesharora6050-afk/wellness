<?php
/**
 * Sidebar Data Provider - Wellspring Wellness Library
 * 
 * Data-driven sidebar structure for article navigation.
 * Separates content from presentation layer.
 * 
 * CMS-migration ready: Easy to replace with database queries.
 * 
 * @author Wellspring Team
 * @version 1.0
 */

class SidebarData {
    
    /**
     * Get sidebar navigation structure
     * 
     * @param string $currentSlug Current article slug for highlighting
     * @return array Structured navigation data
     */
    public static function getNavigation($currentSlug = null) {
        return [
            [
                'title' => 'Injuries & Conditions',
                'icon' => 'fas fa-book-medical',
                'categories' => [
                    [
                        'name' => 'Ankle',
                        'items' => self::getArticlesByCategory('ankle')
                    ],
                    [
                        'name' => 'Knee',
                        'items' => self::getArticlesByCategory('knee')
                    ],
                    [
                        'name' => 'Hip',
                        'items' => self::getArticlesByCategory('hip')
                    ],
                    [
                        'name' => 'Lower Back',
                        'items' => self::getArticlesByCategory('lower-back')
                    ],
                    [
                        'name' => 'Mid Back',
                        'items' => self::getArticlesByCategory('mid-back')
                    ],
                    [
                        'name' => 'Upper Back & Neck',
                        'items' => self::getArticlesByCategory('upper-back-and-neck')
                    ],
                    [
                        'name' => 'Shoulder',
                        'items' => self::getArticlesByCategory('shoulder')
                    ],
                    [
                        'name' => 'Elbow',
                        'items' => self::getArticlesByCategory('elbow')
                    ],
                    [
                        'name' => 'Wrist',
                        'items' => self::getArticlesByCategory('wrist')
                    ],
                    [
                        'name' => 'Hand',
                        'items' => self::getArticlesByCategory('hand')
                    ],
                    [
                        'name' => 'Foot',
                        'items' => self::getArticlesByCategory('foot')
                    ],
                ]
            ],
            [
                'title' => 'Common Conditions',
                'icon' => 'fas fa-stethoscope',
                'categories' => [
                    [
                        'name' => 'Arthritis',
                        'items' => self::getArticlesByCategory('arthritis')
                    ],
                    [
                        'name' => 'Tendonitis',
                        'items' => self::getArticlesByCategory('tendonitis')
                    ],
                    [
                        'name' => 'Fibromyalgia',
                        'items' => self::getArticlesByCategory('fibromyalgia')
                    ],
                    [
                        'name' => 'Osteoporosis',
                        'items' => self::getArticlesByCategory('osteoporosis')
                    ],
                    [
                        'name' => 'Muscle Injury',
                        'items' => self::getArticlesByCategory('muscle-injury')
                    ],
                    [
                        'name' => 'Hamstring',
                        'items' => self::getArticlesByCategory('hamstring')
                    ],
                ]
            ],
            [
                'title' => 'Treatment Types',
                'icon' => 'fas fa-heartbeat',
                'categories' => [
                    [
                        'name' => 'Sports Injuries',
                        'items' => self::getArticlesByCategory('sports-injuries')
                    ],
                    [
                        'name' => 'Work-Related',
                        'items' => self::getArticlesByCategory('work-injuries')
                    ],
                    [
                        'name' => 'Motor Vehicle Accident',
                        'items' => self::getArticlesByCategory('motor-vehicle-accident')
                    ],
                    [
                        'name' => 'Repetitive Strain',
                        'items' => self::getArticlesByCategory('repetitive-strain')
                    ],
                    [
                        'name' => 'Post-Surgical',
                        'items' => self::getArticlesByCategory('post-surgical')
                    ],
                ]
            ]
        ];
    }
    
    /**
     * Get articles for a specific category
     * 
     * Scans content-source/ directory for files matching category prefix
     * 
     * @param string $category Category slug
     * @return array Array of article items
     */
    private static function getArticlesByCategory($category) {
        $items = [];
        $dir = 'content-source/';
        $prefix = $category . '-article-';
        
        // Only scan if directory exists
        if (!is_dir($dir)) {
            return $items;
        }
        
        $files = scandir($dir);
        
        foreach ($files as $file) {
            // Check if file matches category pattern
            if (strpos($file, $prefix) === 0 && substr($file, -5) === '.html') {
                // Remove .html extension to get slug
                $slug = substr($file, 0, -5);
                
                // Generate readable title from slug
                $title = self::generateTitle($slug);
                
                $items[] = [
                    'slug' => $slug,
                    'title' => $title,
                    'url' => 'article.php?id=' . urlencode($slug)
                ];
            }
        }
        
        // Sort by slug for consistency
        usort($items, function($a, $b) {
            return strcmp($a['slug'], $b['slug']);
        });
        
        return $items;
    }
    
    /**
     * Generate readable article title from slug
     * 
     * Converts 'ankle-article-123456' to 'Article 1' format
     * 
     * @param string $slug Article slug
     * @return string Readable title
     */
    private static function generateTitle($slug) {
        // Extract article number from slug
        // Format: category-article-NUMBER
        if (preg_match('/article-(\d+)$/', $slug, $match)) {
            // Simple numbering based on article count in category
            return 'Article #' . substr($match[1], 0, 2);
        }
        
        return ucwords(str_replace('-', ' ', $slug));
    }
}
