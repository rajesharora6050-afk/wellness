<?php
/**
 * Wellspring Library: 3-Level Hierarchy Configuration
 * 
 * Information Architecture:
 * Level 1: Main Category (e.g., Injuries & Conditions)
 * Level 2: Subcategory (e.g., Ankle, Knee, Shoulder)
 * Level 3: Section/Topic (e.g., Anatomy, Issues, Surgery, Exercises)
 * 
 * URL Structure:
 * /injuries-conditions/ankle/
 * /injuries-conditions/ankle/anatomy/
 * /injuries-conditions/ankle/issues/
 * 
 * Usage:
 * $hierarchy = WELLSPRING_HIERARCHY;
 * $path_info = parseHierarchyUrl('/injuries-conditions/ankle/anatomy/');
 * $section = extractArticleSection($html, $path_info['section']);
 */

/**
 * MASTER HIERARCHY CONFIGURATION
 * 
 * Structure:
 * [category_slug] => [
 *     'title' => 'Display Name',
 *     'description' => 'Category description',
 *     'subcategories' => [
 *         [subcategory_slug] => [
 *             'title' => 'Display Name',
 *             'description' => 'Subcategory description',
 *             'articles' => [...],  // Links to article-index entries
 *             'sections' => [       // Level 3 sections
 *                 [
 *                     'id' => 'anatomy',
 *                     'title' => 'Anatomy',
 *                     'heading_patterns' => ['Anatomy', 'Anatomical', 'Structure'],
 *                     'description' => 'Anatomical overview'
 *                 ],
 *                 ...
 *             ]
 *         ]
 *     ]
 * ]
 */
const WELLSPRING_HIERARCHY = [
    
    // ============================================================================
    // CATEGORY 1: INJURIES & CONDITIONS
    // ============================================================================
    'injuries-conditions' => [
        'title' => 'Injuries & Conditions',
        'description' => 'Comprehensive guide to common injuries and medical conditions',
        'icon' => '🏥',
        'subcategories' => [
            
            // ────────────────────────────────────────────────────────────────────
            // LOWER EXTREMITY
            // ────────────────────────────────────────────────────────────────────
            
            'ankle' => [
                'title' => 'Ankle',
                'slug' => 'ankle',
                'description' => 'Ankle injuries and conditions',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'knee' => [
                'title' => 'Knee',
                'slug' => 'knee',
                'description' => 'Knee injuries and arthritis',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'hip' => [
                'title' => 'Hip',
                'slug' => 'hip',
                'description' => 'Hip injuries and disorders',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'foot' => [
                'title' => 'Foot',
                'slug' => 'foot',
                'description' => 'Foot problems and conditions',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            // ────────────────────────────────────────────────────────────────────
            // SPINE & BACK
            // ────────────────────────────────────────────────────────────────────
            
            'lower-back' => [
                'title' => 'Lower Back',
                'slug' => 'lower-back',
                'description' => 'Lower back pain and lumbar conditions',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved', 'Lumbar']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs', 'Pain']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'mid-back' => [
                'title' => 'Mid Back',
                'slug' => 'mid-back',
                'description' => 'Thoracic spine and mid-back conditions',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved', 'Thoracic']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'upper-back-neck' => [
                'title' => 'Upper Back & Neck',
                'slug' => 'upper-back-neck',
                'description' => 'Cervical spine, upper back, and neck conditions',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved', 'Cervical']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            // ────────────────────────────────────────────────────────────────────
            // UPPER EXTREMITY
            // ────────────────────────────────────────────────────────────────────
            
            'shoulder' => [
                'title' => 'Shoulder',
                'slug' => 'shoulder',
                'description' => 'Shoulder injuries and disorders',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'elbow' => [
                'title' => 'Elbow',
                'slug' => 'elbow',
                'description' => 'Elbow injuries and disorders',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'wrist' => [
                'title' => 'Wrist',
                'slug' => 'wrist',
                'description' => 'Wrist and hand disorders',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'hand' => [
                'title' => 'Hand',
                'slug' => 'hand',
                'description' => 'Hand and finger conditions',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Involved']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            // ────────────────────────────────────────────────────────────────────
            // SYSTEMIC CONDITIONS
            // ────────────────────────────────────────────────────────────────────
            
            'arthritis' => [
                'title' => 'Arthritis',
                'slug' => 'arthritis',
                'description' => 'Types and management of arthritis',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'types', 'title' => 'Types', 'patterns' => ['Types', 'Classification', 'Categories', 'Forms']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Mechanism']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'medication', 'title' => 'Medication', 'patterns' => ['Medication', 'Medications', 'Drugs', 'Pharmaceutical']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'fibromyalgia' => [
                'title' => 'Fibromyalgia',
                'slug' => 'fibromyalgia',
                'description' => 'Fibromyalgia syndrome and management',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'How It Works', 'patterns' => ['How It Works', 'Mechanism', 'Pathophysiology']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'medication', 'title' => 'Medication', 'patterns' => ['Medication', 'Medications', 'Drugs', 'Pharmaceutical']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
            'tendonitis' => [
                'title' => 'Tendonitis',
                'slug' => 'tendonitis',
                'description' => 'Tendon inflammation and management',
                'parent_category' => 'injuries-conditions',
                'sections' => [
                    ['id' => 'overview', 'title' => 'Overview', 'patterns' => ['Overview', 'Introduction', 'About']],
                    ['id' => 'anatomy', 'title' => 'Anatomy', 'patterns' => ['Anatomy', 'Anatomical', 'Structure', 'Tendon']],
                    ['id' => 'issues', 'title' => 'Symptoms & Issues', 'patterns' => ['Symptoms', 'Issues', 'Conditions', 'Problems', 'Signs']],
                    ['id' => 'diagnosis', 'title' => 'Diagnosis', 'patterns' => ['Diagnosis', 'Diagnostic', 'Testing', 'Tests']],
                    ['id' => 'treatment', 'title' => 'Treatment', 'patterns' => ['Treatment', 'Treatments', 'Management', 'Care']],
                    ['id' => 'surgery', 'title' => 'Surgery', 'patterns' => ['Surgery', 'Surgical', 'Operation', 'Procedures']],
                    ['id' => 'exercises', 'title' => 'Exercises & Rehab', 'patterns' => ['Exercises', 'Exercise', 'Rehabilitation', 'Rehab', 'Recovery']],
                    ['id' => 'prevention', 'title' => 'Prevention', 'patterns' => ['Prevention', 'Prevent', 'Preventive']],
                    ['id' => 'faqs', 'title' => 'FAQs', 'patterns' => ['FAQ', 'Frequently Asked', 'Questions']],
                ]
            ],
            
        ] // end subcategories
    ] // end injuries-conditions
    
];

/**
 * ============================================================================
 * HELPER FUNCTIONS FOR HIERARCHY ROUTING & EXTRACTION
 * ============================================================================
 */

/**
 * Parse a hierarchy URL into components
 * 
 * Examples:
 * /injuries-conditions/ → ['category' => 'injuries-conditions']
 * /injuries-conditions/ankle/ → ['category' => 'injuries-conditions', 'subcategory' => 'ankle']
 * /injuries-conditions/ankle/anatomy/ → [..., 'section' => 'anatomy']
 * 
 * @param string $url The URL path to parse
 * @return array|false Array with keys: category, subcategory (optional), section (optional), or false if invalid
 */
function parseHierarchyUrl($url) {
    $parts = array_filter(explode('/', trim($url, '/')));
    
    if (empty($parts)) {
        return false;
    }
    
    $result = [];
    
    // First part should be category
    if (count($parts) >= 1) {
        $category = $parts[0];
        if (!isset(WELLSPRING_HIERARCHY[$category])) {
            return false;
        }
        $result['category'] = $category;
    }
    
    // Second part should be subcategory
    if (count($parts) >= 2) {
        $subcategory = $parts[1];
        if (!isset(WELLSPRING_HIERARCHY[$category]['subcategories'][$subcategory])) {
            return false;
        }
        $result['subcategory'] = $subcategory;
    }
    
    // Third part should be section
    if (count($parts) >= 3) {
        $section = $parts[2];
        $sections = WELLSPRING_HIERARCHY[$category]['subcategories'][$subcategory]['sections'] ?? [];
        
        $found = false;
        foreach ($sections as $sec) {
            if ($sec['id'] === $section) {
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            return false;
        }
        
        $result['section'] = $section;
    }
    
    return $result;
}

/**
 * Get section configuration from hierarchy
 * 
 * @param string $category Category slug
 * @param string $subcategory Subcategory slug
 * @param string $section Section ID
 * @return array|false Section config or false if not found
 */
function getHierarchySectionConfig($category, $subcategory, $section) {
    $subs = WELLSPRING_HIERARCHY[$category]['subcategories'] ?? [];
    $sections = $subs[$subcategory]['sections'] ?? [];
    
    foreach ($sections as $sec) {
        if ($sec['id'] === $section) {
            return $sec;
        }
    }
    
    return false;
}

/**
 * Extract section content from article HTML based on heading patterns
 * 
 * Searches for h2/h3 tags matching section patterns and extracts everything
 * until the next heading at same or higher level.
 * 
 * @param string $html The HTML content
 * @param string $sectionId The section ID
 * @param string $category Category slug (for getting section config)
 * @param string $subcategory Subcategory slug (for getting section config)
 * @return string Extracted HTML section or empty string if not found
 */
function extractArticleSection($html, $sectionId, $category = null, $subcategory = null) {
    
    // Get section config if provided
    $sectionConfig = null;
    if ($category && $subcategory) {
        $sectionConfig = getHierarchySectionConfig($category, $subcategory, $sectionId);
    }
    
    if (!$sectionConfig) {
        return '';
    }
    
    $patterns = $sectionConfig['patterns'] ?? [];
    if (empty($patterns)) {
        return '';
    }
    
    // Create regex to find opening heading
    $headingPattern = '/^\\s*<(h2|h3)\\b[^>]*>\\s*(' . implode('|', array_map('preg_quote', $patterns)) . ')\\s*<\\/\\1>\\s*$/im';
    
    // Find the starting position of the section
    if (!preg_match($headingPattern, $html, $matches, PREG_OFFSET_CAPTURE)) {
        return '';
    }
    
    $startPos = $matches[0][1];
    $headingLevel = $matches[1][0]; // 'h2' or 'h3'
    
    // Find content from start heading
    $endPos = strlen($html);
    
    // Look for next heading at same or higher level
    $nextHeadingPattern = '/<(h[1-' . ($headingLevel === 'h2' ? '2' : '3') . '])\\b[^>]*>/i';
    
    if (preg_match($nextHeadingPattern, $html, $nextMatches, PREG_OFFSET_CAPTURE, $startPos + strlen($matches[0][0]))) {
        $endPos = $nextMatches[0][1];
    }
    
    // Extract section
    $section = substr($html, $startPos, $endPos - $startPos);
    
    return trim($section);
}

/**
 * Get all sections for a subcategory
 * 
 * @param string $category Category slug
 * @param string $subcategory Subcategory slug
 * @return array Array of section configs
 */
function getSubcategorySections($category, $subcategory) {
    return WELLSPRING_HIERARCHY[$category]['subcategories'][$subcategory]['sections'] ?? [];
}

/**
 * Get all subcategories for a category
 * 
 * @param string $category Category slug
 * @return array Array of subcategories with metadata
 */
function getCategorySubcategories($category) {
    return WELLSPRING_HIERARCHY[$category]['subcategories'] ?? [];
}

/**
 * Get category info
 * 
 * @param string $category Category slug
 * @return array|false Category config or false if not found
 */
function getCategoryInfo($category) {
    return WELLSPRING_HIERARCHY[$category] ?? false;
}

/**
 * Build breadcrumb navigation
 * 
 * @param string $category Category slug
 * @param string $subcategory Subcategory slug (optional)
 * @param string $section Section ID (optional)
 * @return array Array of breadcrumb items with 'label' and 'url' keys
 */
function buildHierarchyBreadcrumbs($category, $subcategory = null, $section = null) {
    $breadcrumbs = [];
    
    // Category
    if ($categoryInfo = getCategoryInfo($category)) {
        $breadcrumbs[] = [
            'label' => $categoryInfo['title'],
            'url' => "/{$category}/",
            'active' => !$subcategory && !$section
        ];
    }
    
    // Subcategory
    if ($subcategory) {
        $subcats = getCategorySubcategories($category);
        if (isset($subcats[$subcategory])) {
            $breadcrumbs[] = [
                'label' => $subcats[$subcategory]['title'],
                'url' => "/{$category}/{$subcategory}/",
                'active' => !$section
            ];
        }
    }
    
    // Section
    if ($section && $subcategory) {
        $sections = getSubcategorySections($category, $subcategory);
        foreach ($sections as $sec) {
            if ($sec['id'] === $section) {
                $breadcrumbs[] = [
                    'label' => $sec['title'],
                    'url' => "/{$category}/{$subcategory}/{$section}/",
                    'active' => true
                ];
                break;
            }
        }
    }
    
    return $breadcrumbs;
}

/**
 * Render hierarchy breadcrumbs as HTML
 * 
 * @param array $breadcrumbs Array from buildHierarchyBreadcrumbs()
 * @return string HTML breadcrumb navigation
 */
function renderBreadcrumbs($breadcrumbs) {
    $html = '<nav class="breadcrumbs"><ol>';
    
    foreach ($breadcrumbs as $crumb) {
        $activeClass = $crumb['active'] ? ' class="active"' : '';
        $html .= '<li' . $activeClass . '>';
        
        if (!$crumb['active']) {
            $html .= '<a href="' . htmlspecialchars($crumb['url']) . '">';
        }
        
        $html .= htmlspecialchars($crumb['label']);
        
        if (!$crumb['active']) {
            $html .= '</a>';
        }
        
        $html .= '</li>';
    }
    
    $html .= '</ol></nav>';
    return $html;
}

?>
