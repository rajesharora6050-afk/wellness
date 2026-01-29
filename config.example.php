<?php
/**
 * Configuration & Constants - Wellspring Wellness Library
 * 
 * Optional: Copy this file and customize for your environment.
 * Usage: require_once 'config.php'; in article.php
 * 
 * Current values work with default installation.
 */

// Application Settings
define('APP_NAME', 'Wellspring Wellness Library');
define('APP_VERSION', '1.0');
define('APP_DEBUG', false);  // Set to true for development

// Content Settings
define('CONTENT_SOURCE_DIR', 'content-source/');
define('CONTENT_FILE_EXTENSION', '.html');

// Security Settings
define('ALLOWED_SLUG_PATTERN', '/^[a-z0-9-]+$/');
define('MAX_SLUG_LENGTH', 255);
define('ENABLE_CACHING', false);  // Set to true for production

// Sidebar Settings
define('SIDEBAR_SECTIONS', [
    [
        'title' => 'Injuries & Conditions',
        'icon' => 'fas fa-book-medical',
        'categories' => [
            'Ankle', 'Knee', 'Hip', 'Lower Back', 'Mid Back',
            'Upper Back & Neck', 'Shoulder', 'Elbow', 'Wrist', 'Hand', 'Foot'
        ]
    ],
    [
        'title' => 'Common Conditions',
        'icon' => 'fas fa-stethoscope',
        'categories' => [
            'Arthritis', 'Tendonitis', 'Fibromyalgia',
            'Osteoporosis', 'Muscle Injury', 'Hamstring'
        ]
    ],
    [
        'title' => 'Treatment Types',
        'icon' => 'fas fa-heartbeat',
        'categories' => [
            'Sports Injuries', 'Work-Related', 'Motor Vehicle Accident',
            'Repetitive Strain', 'Post-Surgical'
        ]
    ]
]);

// Display Settings
define('DEFAULT_READ_TIME', '5 min');
define('ARTICLE_AUTHOR', 'Wellspring Team');
define('CURRENT_YEAR', date('Y'));

// HTTP Settings
define('HTTP_STATUS_SUCCESS', 200);
define('HTTP_STATUS_NOT_FOUND', 404);

// Cache Settings (if enabled)
define('CACHE_TTL', 300);  // 5 minutes
define('CACHE_KEY_PREFIX', 'wellspring_');

// Error Settings
define('SHOW_ERROR_MESSAGES', !APP_DEBUG);
define('LOG_ERRORS', true);
define('ERROR_LOG_FILE', 'logs/errors.log');

// Metadata
define('SITE_TITLE', 'Wellspring Wellness Library');
define('SITE_DESCRIPTION', 'Comprehensive injury and condition information from Wellspring Wellness');
define('CONTACT_PHONE', '(905) 930-9993');
define('CONTACT_EMAIL', 'info@wellspringwellness.ca');

// Feature Flags
define('FEATURE_SEARCH', false);        // Search functionality
define('FEATURE_PRINT', true);          // Print article
define('FEATURE_SHARE', false);         // Social sharing
define('FEATURE_COMMENTS', false);      // User comments
define('FEATURE_RATINGS', false);       // Article ratings

// Analytics (optional)
define('GOOGLE_ANALYTICS_ID', '');      // e.g., 'G-XXXXXXX'
define('ENABLE_ANALYTICS', false);
