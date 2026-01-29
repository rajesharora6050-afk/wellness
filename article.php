<?php
/**
 * Article Display - Wellspring Wellness Library
 * 
 * Renders article content from article-index.php mapping
 * Loads HTML from content-source/ directory
 * Generates dynamic sidebar navigation
 * 
 * URL Parameter: ?article=slug
 * Example: article.php?article=ankle-sprain-grade-1
 * 
 * Refactored: January 28, 2026
 */

// ============================================================================
// LOAD ARTICLE INDEX AND HIERARCHY
// ============================================================================

require_once 'article-index.php';
require_once 'hierarchy-config.php';
require_once 'models/SidebarData.php';

// ============================================================================
// RETRIEVE AND VALIDATE ARTICLE
// ============================================================================

// Check if hierarchy URL is being used: /injuries-conditions/ankle/anatomy/
$parsed_hierarchy = parseHierarchyUrl($_SERVER['REQUEST_URI']);
$hierarchy_breadcrumbs = [];

// Get article slug from URL parameter (support both ?article= and ?id=)
$slug = isset($_GET['article']) ? trim($_GET['article']) : (isset($_GET['id']) ? trim($_GET['id']) : null);

// Initialize state variables
$article_data = null;
$content = '';
$title = '';
$is_success = false;
$error_message = '';
$current_slug = '';
$http_status = 404;
$is_hierarchy_view = false;  // Flag for hierarchy-specific rendering

// ============================================================================
// LOAD ARTICLE - HIERARCHY VIEW OR LEGACY VIEW
// ============================================================================

if ($parsed_hierarchy) {
    // HIERARCHY VIEW: /injuries-conditions/ankle/ or /injuries-conditions/ankle/anatomy/
    // This is a 3-level URL, need to determine which article to load
    
    $category = $parsed_hierarchy['category'];
    $subcategory = $parsed_hierarchy['subcategory'] ?? null;
    $section = $parsed_hierarchy['section'] ?? null;
    
    // Get article slug from query parameter
    $article_slug = $_GET['article'] ?? null;
    
    if ($article_slug) {
        $article_data = getArticle($article_slug);
        
        if ($article_data) {
            $current_slug = $article_data['slug'];
            $title = $article_data['title'];
            
            // Verify source file exists
            if (file_exists($article_data['source_file'])) {
                // Load full HTML content FIRST
                $content = @file_get_contents($article_data['source_file']);
                
                if ($content !== false) {
                    // If section is specified in URL, extract only that section
                    if ($section) {
                        $section_html = extractArticleSection(
                            $content,
                            $section,
                            $category,
                            $subcategory
                        );
                        
                        // Use extracted section if found, otherwise use full article
                        if (!empty($section_html)) {
                            $content = $section_html;
                        }
                        // Note: If section extraction returns empty, we fall back to full $content
                    }
                    
                    $is_success = true;
                    $http_status = 200;
                    $is_hierarchy_view = true;
                    
                    // Build breadcrumbs for hierarchy view
                    $hierarchy_breadcrumbs = buildHierarchyBreadcrumbs(
                        $category,
                        $subcategory,
                        $section
                    );
                } else {
                    $error_message = 'Unable to load article content.';
                    $http_status = 500;
                }
            } else {
                $error_message = 'Article content file not found.';
                $http_status = 500;
            }
        } else {
            $error_message = 'Article not found in library.';
            $http_status = 404;
        }
    } else {
        $error_message = 'Article not specified in URL.';
        $http_status = 400;
    }
} elseif (!empty($slug)) {
    // LEGACY VIEW: /article.php?article=ankle-sprain-grade-1
    // Traditional query parameter access
    // Sanitize slug (basic alphanumeric and hyphen check)
    if (preg_match('/^[a-z0-9-]+$/', $slug)) {
        $article_data = getArticle($slug);
        
        if ($article_data) {
            $current_slug = $article_data['slug'];
            $title = $article_data['title'];
            
            // Verify source file exists
            if (file_exists($article_data['source_file'])) {
                // Load HTML content
                $content = @file_get_contents($article_data['source_file']);
                
                if ($content !== false) {
                    $is_success = true;
                    $http_status = 200;
                } else {
                    $error_message = 'Unable to load article content.';
                    $http_status = 500;
                }
            } else {
                $error_message = 'Article content file not found.';
                $http_status = 500;
            }
        } else {
            $error_message = 'Article not found in library.';
            $http_status = 404;
        }
    } else {
        $error_message = 'Invalid article identifier.';
        $http_status = 400;
    }
} else {
    // No article slug provided - load first available article
    global $ARTICLE_INDEX;
    
    if (!empty($ARTICLE_INDEX)) {
        // Get first article from index
        $first_article = reset($ARTICLE_INDEX);
        
        if ($first_article) {
            $article_data = $first_article;
            $slug = $first_article['slug'];
            $current_slug = $article_data['slug'];
            $title = $article_data['title'];
            
            // Verify source file exists
            if (file_exists($article_data['source_file'])) {
                // Load HTML content
                $content = @file_get_contents($article_data['source_file']);
                
                if ($content !== false) {
                    $is_success = true;
                    $http_status = 200;
                } else {
                    $error_message = 'Unable to load article content.';
                    $http_status = 500;
                }
            } else {
                $error_message = 'Article content file not found.';
                $http_status = 500;
            }
        } else {
            $error_message = 'No articles available in library.';
            $http_status = 404;
        }
    } else {
        $error_message = 'No articles available in library.';
        $http_status = 404;
    }
}

// Set HTTP status code
http_response_code($http_status);

// Prepare page title
$page_title = $is_success ? ($title . ' - Wellspring Library') : ('Not Found - Wellspring Library');

// Get sidebar data (passing current slug for highlighting)
$sidebar_navigation = SidebarData::getNavigation($current_slug);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUarbnLml2FOA+n4Zm9c65/W2cFZTQJ6dCNiVs2fqY9a5D5WIa5l" crossorigin="anonymous">
    
    <!-- Font Awesome 6 CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVJkEZSMUkrQ6usKu8zIvxIoMIkZDAzT+l6yKnlQGVQyn2fY4Z2eNK5O8xXwJ8+23ri2i9fragment" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Local Theme Stylesheet -->
    <link rel="stylesheet" href="css/wellspring-theme.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --wellspring-teal: #009688;
            --wellspring-dark-green: #004d40;
            --wellspring-slate: #f8fafc;
        }
        
        body {
            background-color: var(--wellspring-slate);
            color: #1e293b;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Header Styling */
        .site-header {
            background-color: white;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            width: 100%;
        }
        
        .header-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background-color: #0d9488;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }
        
        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: #134e4a;
            letter-spacing: -0.5px;
        }
        
        .logo-subtext {
            font-size: 12px;
            font-weight: 600;
            color: #0d9488;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        
        .nav-menu {
            display: none;
            gap: 2rem;
        }
        
        @media (min-width: 768px) {
            .nav-menu {
                display: flex;
            }
        }
        
        .nav-menu a {
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .nav-menu a:hover {
            color: var(--wellspring-teal);
        }
        
        .nav-menu a.active {
            color: var(--wellspring-teal);
            border-bottom: 2px solid var(--wellspring-teal);
            padding-bottom: 4px;
        }
        
        .btn-appointment {
            background-color: var(--wellspring-teal);
            color: white;
            padding: 12px 24px;
            border-radius: 9999px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-appointment:hover {
            background-color: #008070;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #004d40 0%, #009688 100%);
            color: white;
            padding: 48px 0;
            width: 100%;
        }
        
        .hero-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .breadcrumb a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            color: white;
        }
        
        .breadcrumb-separator {
            font-size: 8px;
        }
        
        .hero-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        @media (min-width: 768px) {
            .hero-title {
                font-size: 40px;
            }
        }
        
        .hero-subtitle {
            font-size: 18px;
            max-width: 600px;
            color: rgba(255, 255, 255, 0.8);
        }
        
        /* Main Content */
        .main-container {
            flex-grow: 1;
            padding: 48px 0;
            width: 100%;
        }
        
        @media (min-width: 768px) {
            .main-container {
                padding: 80px 0;
            }
        }
        
        .content-wrapper {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            flex-direction: column;
            gap: 48px;
            width: 100%;
            flex-wrap: nowrap;
        }
        
        @media (min-width: 768px) {
            .content-wrapper {
                flex-direction: row;
                gap: 48px;
                align-items: flex-start;
                flex-wrap: nowrap;
            }
        }
        
        .article-column {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
        }
        
        @media (min-width: 768px) {
            .article-column {
                flex: 1 1 65%;
                width: 65%;
                min-width: 0;
            }
        }
        
        .sidebar-column {
            flex: 0 0 100%;
            width: 100%;
            min-width: 0;
        }
        
        @media (min-width: 768px) {
            .sidebar-column {
                flex: 0 0 35%;
                width: 35%;
                min-width: 0;
            }
        }
        
        /* Article Content */
        .article-container {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        
        @media (min-width: 768px) {
            .article-container {
                padding: 48px;
            }
        }
        
        .article-header {
            margin-bottom: 40px;
        }
        
        .article-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 16px;
            line-height: 1.2;
        }
        
        @media (min-width: 768px) {
            .article-title {
                font-size: 40px;
            }
        }
        
        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
            border-top: 1px solid #e2e8f0;
            padding-top: 24px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .meta-item i {
            color: var(--wellspring-teal);
        }
        
        /* Article Prose */
        .article-content {
            font-size: 16px;
            line-height: 1.8;
            color: #334155;
        }
        
        .article-content h2 {
            font-size: 24px;
            font-weight: 700;
            color: #004d40;
            margin: 32px 0 16px 0;
            font-family: Georgia, serif;
        }
        
        .article-content h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--wellspring-teal);
            margin: 24px 0 12px 0;
        }
        
        .article-content p {
            margin-bottom: 16px;
        }
        
        .article-content ul, 
        .article-content ol {
            margin: 16px 0 16px 32px;
        }
        
        .article-content li {
            margin-bottom: 8px;
        }
        
        /* CTA Section */
        .cta-section {
            margin-top: 64px;
            background: #004d40;
            border-radius: 12px;
            padding: 32px;
            color: white;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }
        
        @media (min-width: 768px) {
            .cta-section {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }
        
        .cta-text h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
            font-family: Georgia, serif;
        }
        
        .cta-text p {
            color: rgba(255, 255, 255, 0.8);
            max-width: 400px;
        }
        
        .cta-buttons {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        @media (min-width: 640px) {
            .cta-buttons {
                flex-direction: row;
            }
        }
        
        .btn-primary {
            background-color: var(--wellspring-teal);
            color: white;
            padding: 12px 32px;
            border-radius: 9999px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary:hover {
            background-color: #008070;
        }
        
        .btn-secondary {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 12px 32px;
            border-radius: 9999px;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        /* Sidebar */
        .sidebar-container {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            background-color: var(--wellspring-dark-green);
            color: white;
            padding: 20px;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .sidebar-nav {
            max-height: calc(70vh);
            overflow-y: auto;
        }
        
        .sidebar-section {
            border-bottom: 1px solid #f1f5f9;
        }
        
        .sidebar-section-btn {
            width: 100%;
            background: #f8fafc;
            border: none;
            padding: 12px 20px;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s;
        }
        
        .sidebar-section-btn:hover {
            background-color: #f1f5f9;
        }
        
        .sidebar-category {
            padding: 12px 0;
        }
        
        .sidebar-category-btn {
            width: 100%;
            padding: 10px 20px;
            text-align: left;
            background: none;
            border: none;
            font-weight: 700;
            font-size: 14px;
            color: #475569;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: color 0.3s;
        }
        
        .sidebar-category-btn:hover {
            color: var(--wellspring-teal);
        }
        
        .sidebar-articles {
            background: #f8fafc;
            padding: 4px 0;
        }
        
        .sidebar-article-link {
            display: block;
            padding: 8px 40px;
            font-size: 12px;
            color: #64748b;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }
        
        .sidebar-article-link:hover {
            color: var(--wellspring-teal);
            background-color: rgba(0, 150, 136, 0.05);
        }
        
        .sidebar-article-link.active {
            background-color: rgba(0, 150, 136, 0.1);
            color: var(--wellspring-teal);
            font-weight: 700;
            border-left-color: var(--wellspring-teal);
        }
        
        /* Footer */
        footer {
            background-color: var(--wellspring-dark-green);
            color: white;
            padding: 60px 0 0;
            margin-top: 80px;
            border-top: 3px solid var(--wellspring-teal);
            width: 100%;
        }
        
        .footer-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        
        .footer-top {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 48px;
            padding: 48px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-section {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .footer-section-title {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--wellspring-teal);
            margin: 0;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        .footer-contact-items {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        
        .contact-item {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }
        
        .contact-item i {
            color: var(--wellspring-teal);
            font-size: 20px;
            margin-top: 4px;
            flex-shrink: 0;
        }
        
        .contact-item h6 {
            font-size: 14px;
            font-weight: 600;
            margin: 0 0 6px;
            color: white;
        }
        
        .contact-item p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .contact-item a {
            color: var(--wellspring-teal);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .contact-item a:hover {
            color: white;
        }
        
        .footer-hours {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .hour-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.8);
        }
        
        .hour-row span:first-child {
            font-weight: 500;
        }
        
        .hour-row span:last-child {
            color: var(--wellspring-teal);
        }
        
        .hour-row.closed span:last-child {
            color: #ff6b6b;
        }
        
        .footer-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
            display: inline-block;
        }
        
        .footer-links a:hover {
            color: var(--wellspring-teal);
        }
        
        .footer-social {
            display: flex;
            gap: 24px;
        }
        
        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--wellspring-teal);
            font-size: 20px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .footer-social a:hover {
            background-color: var(--wellspring-teal);
            color: var(--wellspring-dark-green);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 24px;
            text-align: center;
        }
        
        .footer-bottom p {
            margin: 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
        }
        
        /* Footer Responsive */
        @media (max-width: 768px) {
            .footer-top {
                grid-template-columns: 1fr;
                gap: 32px;
                padding: 32px 0;
            }
            
            .footer-section-title {
                font-size: 14px;
            }
            
            footer {
                padding: 40px 0 0;
            }
        }
        
        /* Hierarchy Breadcrumbs Styling */
        .hierarchy-breadcrumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #64748b;
        }
        
        .hierarchy-breadcrumbs a {
            color: #0d9488;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .hierarchy-breadcrumbs a:hover {
            color: #004d40;
            text-decoration: underline;
        }
        
        .hierarchy-breadcrumbs .breadcrumb-separator {
            color: #cbd5e1;
            margin: 0 4px;
        }
        
        .hierarchy-breadcrumbs .breadcrumb-current {
            color: #1e293b;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="header-content">
            <a href="/" class="logo">
                <div class="logo-icon">🍃</div>
                <div>
                    <div class="logo-text">WELLSPRING</div>
                    <div class="logo-subtext">Wellness</div>
                </div>
            </a>
            
            <nav class="nav-menu">
                <a href="#">Home</a>
                <a href="#">Services</a>
                <a href="#" class="active">Injury Library</a>
                <a href="#">Our Team</a>
                <a href="#">Contact</a>
            </nav>
            
            <button class="btn-appointment">Book Appointment</button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="breadcrumb">
                <a href="#">Home</a>
                <span class="breadcrumb-separator">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <span>Injury & Conditions Library</span>
            </div>
            <h2 class="hero-title">Education & Rehabilitation</h2>
            <p class="hero-subtitle">
                Empowering our patients with expert clinical information on common physical conditions and their treatments at Wellspring Wellness.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-container">
        <div class="content-wrapper">
            <!-- Article Content (Left) -->
            <div class="article-column">
                <div class="article-container">
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger" role="alert">
                            <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!$is_success): ?>
                        <!-- Article Not Found -->
                        <div class="article-header">
                            <h1 class="article-title">404 - Page Not Found</h1>
                        </div>
                        <p>Sorry, the content you are looking for does not exist.</p>
                        <p>
                            <a href="article.php?article=ankle-sprain-grade-1" class="btn-primary" style="display: inline-block; margin-top: 20px;">
                                View Sample Article
                            </a>
                        </p>
                    <?php else: ?>
                        <!-- Article Wrapper -->
                        <article class="wellspring-article" itemscope itemtype="https://schema.org/Article">
                            <!-- Hierarchy Breadcrumbs (if applicable) -->
                            <?php if ($is_hierarchy_view && !empty($hierarchy_breadcrumbs)): ?>
                                <nav class="hierarchy-breadcrumbs" aria-label="Breadcrumb">
                                    <?php foreach ($hierarchy_breadcrumbs as $index => $breadcrumb): ?>
                                        <?php if ($index > 0): ?>
                                            <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
                                        <?php endif; ?>
                                        <?php if ($breadcrumb['url']): ?>
                                            <a href="<?php echo htmlspecialchars($breadcrumb['url']); ?>">
                                                <?php echo htmlspecialchars($breadcrumb['label']); ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="breadcrumb-current">
                                                <?php echo htmlspecialchars($breadcrumb['label']); ?>
                                            </span>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </nav>
                            <?php endif; ?>
                            
                            <!-- Article Header -->
                            <header class="article-header">
                                <h1 class="article-title" itemprop="headline"><?php echo htmlspecialchars($title); ?></h1>
                                <div class="article-meta">
                                    <div class="meta-item"><i class="far fa-clock"></i>5 min read</div>
                                    <div class="meta-item"><i class="far fa-calendar"></i>January 2026</div>
                                    <div class="meta-item"><i class="fas fa-user-md"></i>Reviewed by Wellspring Team</div>
                                </div>
                            </header>
                            
                            <!-- Article Content -->
                            <section class="article-content" itemprop="articleBody">
                                <?php echo $content; ?>
                            </section>
                        </article>
                        
                        <!-- Call to Action Section -->
                        <div class="cta-section">
                            <div class="cta-text">
                                <h3>Speak to a Professional</h3>
                                <p>Our team at Wellspring Wellness is ready to help you develop a personalized recovery plan.</p>
                            </div>
                            <div class="cta-buttons">
                                <button class="btn-primary">Book Appointment</button>
                                <a href="tel:+15055550123" class="btn-secondary">(905) 529-0521</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Sidebar (Right) -->
            <div class="sidebar-column">
                <aside class="sidebar-container">
                    <div class="sidebar-header">
                        <i class="fas fa-book-medical"></i>
                        Library Directory
                    </div>
                    <nav class="sidebar-nav">
                        <?php foreach ($sidebar_navigation as $section): ?>
                            <!-- <?php echo htmlspecialchars($section['title']); ?> Section -->
                            <div class="sidebar-section">
                                <button class="sidebar-section-btn" onclick="toggleSection(this)">
                                    <span><?php echo htmlspecialchars($section['title']); ?></span>
                                    <i class="fas fa-caret-down"></i>
                                </button>
                                <div class="sidebar-section-content" style="display: block;">
                                    <?php foreach ($section['categories'] as $category): ?>
                                        <!-- <?php echo htmlspecialchars($category['name']); ?> Category -->
                                        <div class="sidebar-category">
                                            <button class="sidebar-category-btn" onclick="toggleCategory(this)">
                                                <span><?php echo htmlspecialchars($category['name']); ?></span>
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <?php if (!empty($category['items'])): ?>
                                                <ul class="sidebar-articles" style="display: block;">
                                                    <?php foreach ($category['items'] as $item): ?>
                                                        <li>
                                                            <a 
                                                                href="<?php echo htmlspecialchars($item['url']); ?>" 
                                                                class="sidebar-article-link <?php echo ($item['slug'] === $current_slug) ? 'active' : ''; ?>"
                                                            >
                                                                <?php echo htmlspecialchars($item['title']); ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </nav>
                    
                    <!-- Sidebar CTA Section -->
                    <div style="padding: 24px; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                        <div style="background-color: var(--wellspring-teal); padding: 20px; border-radius: 12px; color: white; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                            <h4 style="font-weight: 700; margin-bottom: 12px; margin-top: 0;">Need Help?</h4>
                            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.9); margin-bottom: 16px; margin-top: 0;">Unsure about your symptoms? Speak with our clinical specialists.</p>
                            <button class="btn-primary" style="width: 100%; background-color: white; color: var(--wellspring-teal); padding: 10px; border-radius: 8px;">Book an Assessment</button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <script>
        function toggleSection(btn) {
            const icon = btn.querySelector('i');
            const content = btn.nextElementSibling;
            const isVisible = content.style.display !== 'none';
            content.style.display = isVisible ? 'none' : 'block';
            icon.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(180deg)';
        }
        
        function toggleCategory(btn) {
            const icon = btn.querySelector('i');
            const list = btn.nextElementSibling;
            const isVisible = list.style.display !== 'none';
            list.style.display = isVisible ? 'none' : 'block';
            icon.style.transform = isVisible ? 'rotate(0deg)' : 'rotate(45deg)';
        }
    </script>

    <!-- Footer -->
    <footer>
        <?php include('includes/footer.php'); ?>
    </footer>
    
</body>
</html>