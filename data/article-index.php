<?php
/**
 * Article Content Index - Wellspring Wellness Library
 * 
 * Single source of truth for all articles and categories.
 * Structured associative array mapping categories to articles.
 * Pure data layer with no presentation logic.
 * 
 * Scalable architecture supports 1000+ articles.
 * Each article includes: slug, title, source_file reference.
 * 
 * Usage:
 *   $index = require 'data/article-index.php';
 *   $articles = $index['categories']['Ankle']['articles'];
 * 
 * @return array Structured article index
 */

return [
    'meta' => [
        'version' => '1.0',
        'last_updated' => '2026-01-27',
        'total_categories' => 11,
        'total_articles' => 100,  // Update as articles grow
    ],
    
    'categories' => [
        
        // ========================================
        // INJURIES & CONDITIONS
        // ========================================
        
        'Ankle' => [
            'display_name' => 'Ankle',
            'icon' => 'fas fa-bone',
            'description' => 'Ankle injuries and conditions',
            'articles' => [
                [
                    'slug' => 'ankle-article-1019845235',
                    'title' => 'Ankle Sprains: Types and Recovery',
                    'source_file' => 'ankle-article-1019845235.html',
                ],
                [
                    'slug' => 'ankle-article-1028936239',
                    'title' => 'Chronic Ankle Instability: What to Know',
                    'source_file' => 'ankle-article-1028936239.html',
                ],
                [
                    'slug' => 'ankle-article-1032651419',
                    'title' => 'Ankle Pain Management Strategies',
                    'source_file' => 'ankle-article-1032651419.html',
                ],
                [
                    'slug' => 'ankle-article-1051956305',
                    'title' => 'Rehabilitation Exercises for Ankle Recovery',
                    'source_file' => 'ankle-article-1051956305.html',
                ],
                [
                    'slug' => 'ankle-article-1054457553',
                    'title' => 'Ankle Fractures: Diagnosis and Treatment',
                    'source_file' => 'ankle-article-1054457553.html',
                ],
            ],
        ],
        
        'Knee' => [
            'display_name' => 'Knee',
            'icon' => 'fas fa-bone',
            'description' => 'Knee injuries and conditions',
            'articles' => [
                [
                    'slug' => 'knee-article-1077293724',
                    'title' => 'ACL Injury: Understanding Your Options',
                    'source_file' => 'knee-article-1077293724.html',
                ],
                [
                    'slug' => 'knee-article-1090813692',
                    'title' => 'Meniscus Tears and Recovery',
                    'source_file' => 'knee-article-1090813692.html',
                ],
                [
                    'slug' => 'knee-article-1095582451',
                    'title' => 'Knee Pain: Common Causes',
                    'source_file' => 'knee-article-1095582451.html',
                ],
                [
                    'slug' => 'knee-article-1103521643',
                    'title' => 'Physical Therapy for Knee Injuries',
                    'source_file' => 'knee-article-1103521643.html',
                ],
            ],
        ],
        
        'Hip' => [
            'display_name' => 'Hip',
            'icon' => 'fas fa-bone',
            'description' => 'Hip injuries and conditions',
            'articles' => [
                [
                    'slug' => 'hip-article-1116548178',
                    'title' => 'Hip Flexor Tightness and Pain',
                    'source_file' => 'hip-article-1116548178.html',
                ],
                [
                    'slug' => 'hip-article-1121554021',
                    'title' => 'Hip Labral Tears: Symptoms and Treatment',
                    'source_file' => 'hip-article-1121554021.html',
                ],
                [
                    'slug' => 'hip-article-1127597409',
                    'title' => 'Hip Osteoarthritis Management',
                    'source_file' => 'hip-article-1127597409.html',
                ],
            ],
        ],
        
        'Lower Back' => [
            'display_name' => 'Lower Back',
            'icon' => 'fas fa-bone',
            'description' => 'Lower back pain and conditions',
            'articles' => [
                [
                    'slug' => 'lower-back-article-1129336266',
                    'title' => 'Lower Back Pain: Causes and Relief',
                    'source_file' => 'lower-back-article-1129336266.html',
                ],
                [
                    'slug' => 'lower-back-article-1140006333',
                    'title' => 'Disc Herniation: Treatment Options',
                    'source_file' => 'lower-back-article-1140006333.html',
                ],
                [
                    'slug' => 'lower-back-article-1141169011',
                    'title' => 'Sciatica: Diagnosis and Management',
                    'source_file' => 'lower-back-article-1141169011.html',
                ],
                [
                    'slug' => 'lower-back-article-1144437352',
                    'title' => 'Strengthening Exercises for Back Health',
                    'source_file' => 'lower-back-article-1144437352.html',
                ],
            ],
        ],
        
        'Mid Back' => [
            'display_name' => 'Mid Back',
            'icon' => 'fas fa-bone',
            'description' => 'Mid back pain and conditions',
            'articles' => [
                [
                    'slug' => 'mid-back-article-1149104756',
                    'title' => 'Mid Back Pain: Common Causes',
                    'source_file' => 'mid-back-article-1149104756.html',
                ],
                [
                    'slug' => 'mid-back-article-1150850554',
                    'title' => 'Thoracic Outlet Syndrome',
                    'source_file' => 'mid-back-article-1150850554.html',
                ],
            ],
        ],
        
        'Upper Back & Neck' => [
            'display_name' => 'Upper Back & Neck',
            'icon' => 'fas fa-bone',
            'description' => 'Upper back and neck issues',
            'articles' => [
                [
                    'slug' => 'neck-article-1155882019',
                    'title' => 'Neck Pain: Causes and Remedies',
                    'source_file' => 'neck-article-1155882019.html',
                ],
                [
                    'slug' => 'neck-article-1163443299',
                    'title' => 'Cervical Radiculopathy Explained',
                    'source_file' => 'neck-article-1163443299.html',
                ],
                [
                    'slug' => 'neck-article-1164506760',
                    'title' => 'Whiplash Injury Recovery Guide',
                    'source_file' => 'neck-article-1164506760.html',
                ],
            ],
        ],
        
        'Shoulder' => [
            'display_name' => 'Shoulder',
            'icon' => 'fas fa-bone',
            'description' => 'Shoulder injuries and conditions',
            'articles' => [
                [
                    'slug' => 'shoulder-article-1174207132',
                    'title' => 'Rotator Cuff Injuries Explained',
                    'source_file' => 'shoulder-article-1174207132.html',
                ],
                [
                    'slug' => 'shoulder-article-1175999257',
                    'title' => 'Frozen Shoulder: Causes and Treatment',
                    'source_file' => 'shoulder-article-1175999257.html',
                ],
                [
                    'slug' => 'shoulder-article-118488132',
                    'title' => 'Shoulder Impingement Syndrome',
                    'source_file' => 'shoulder-article-118488132.html',
                ],
                [
                    'slug' => 'shoulder-article-1187211588',
                    'title' => 'Labral Tears: Diagnosis and Options',
                    'source_file' => 'shoulder-article-1187211588.html',
                ],
            ],
        ],
        
        'Elbow' => [
            'display_name' => 'Elbow',
            'icon' => 'fas fa-bone',
            'description' => 'Elbow injuries and conditions',
            'articles' => [
                [
                    'slug' => 'elbow-article-1197917445',
                    'title' => 'Tennis Elbow: Treatment Guide',
                    'source_file' => 'elbow-article-1197917445.html',
                ],
                [
                    'slug' => 'elbow-article-1201834922',
                    'title' => 'Golfer\'s Elbow: Recovery Strategies',
                    'source_file' => 'elbow-article-1201834922.html',
                ],
            ],
        ],
        
        'Wrist' => [
            'display_name' => 'Wrist',
            'icon' => 'fas fa-bone',
            'description' => 'Wrist injuries and conditions',
            'articles' => [
                [
                    'slug' => 'wrist-article-1204105494',
                    'title' => 'Carpal Tunnel Syndrome: What You Need to Know',
                    'source_file' => 'wrist-article-1204105494.html',
                ],
                [
                    'slug' => 'wrist-article-1208612557',
                    'title' => 'Wrist Sprains and Fractures',
                    'source_file' => 'wrist-article-1208612557.html',
                ],
            ],
        ],
        
        'Hand' => [
            'display_name' => 'Hand',
            'icon' => 'fas fa-bone',
            'description' => 'Hand injuries and conditions',
            'articles' => [
                [
                    'slug' => 'hand-article-1213511415',
                    'title' => 'Hand Arthritis: Management Approaches',
                    'source_file' => 'hand-article-1213511415.html',
                ],
            ],
        ],
        
        'Foot' => [
            'display_name' => 'Foot',
            'icon' => 'fas fa-bone',
            'description' => 'Foot injuries and conditions',
            'articles' => [
                [
                    'slug' => 'foot-article-1253715784',
                    'title' => 'Plantar Fasciitis: Relief Strategies',
                    'source_file' => 'foot-article-1253715784.html',
                ],
                [
                    'slug' => 'foot-article-1267702607',
                    'title' => 'Morton\'s Neuroma: Diagnosis and Treatment',
                    'source_file' => 'foot-article-1267702607.html',
                ],
            ],
        ],
    ],
];
