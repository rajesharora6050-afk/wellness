# FINAL Content Migration & Asset Pipeline
# PowerShell version for reliable execution

param(
    [switch]$DryRun,
    [switch]$Verbose
)

$SourceRoot = "C:\xampp\htdocs\hamiltonphysiorehab\www.hamiltonphysiorehab.ca"
$SourceInjuries = "$SourceRoot\Injuries-Conditions"
$SourceMedia = "$SourceRoot\media"

$DestRoot = "C:\xampp\htdocs\wellspring-library"
$DestContent = "$DestRoot\content-source"
$DestAssets = "$DestRoot\assets\img"

# Statistics
$stats = @{
    ArticlesMigrated = 0
    ArticlesSkipped = 0
    ImagesCopied = 0
    Errors = @()
}

Write-Host ""
Write-Host "═══════════════════════════════════════════════════════════════"
Write-Host "  WELLSPRING LIBRARY - FINAL CONTENT MIGRATION PIPELINE"
Write-Host "═══════════════════════════════════════════════════════════════"
Write-Host "Date: $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
Write-Host "Mode: $(if ($DryRun) { 'DRY RUN (no changes)' } else { 'LIVE EXECUTION' })"
Write-Host ""

# ===================================================================
# Helper Functions
# ===================================================================

function Slugify {
    param([string]$Text)
    
    $text = $text.ToLower()
    $text = $text -replace '[\s_]+', '-'
    $text = $text -replace '[^a-z0-9\-]', ''
    $text = $text -replace '-+', '-'
    $text = $text.Trim('-')
    
    return $text
}

function GenerateSlug {
    param($Article)
    
    $category = Slugify $Article.Category
    $subcategory = Slugify $Article.Subcategory
    $id = $Article.ArticleId -replace 'a_', 'a'
    
    return "$category-$subcategory-$id"
}

function SanitizeArticle {
    param([string]$Html)
    
    # Extract body if present
    if ($html -match '<body[^>]*>(.*?)<\/body>'[0]) {
        $html = $matches[1]
    }
    
    # Remove scripts, styles, meta tags
    $html = $html -replace '<style[^>]*>.*?<\/style>', '', 'IgnoreCase'
    $html = $html -replace '<script[^>]*>.*?<\/script>', '', 'IgnoreCase'
    $html = $html -replace '<meta[^>]*>', '', 'IgnoreCase'
    $html = $html -replace '<link[^>]*>', '', 'IgnoreCase'
    $html = $html -replace '<(header|footer|nav)[^>]*>.*?</(header|footer|nav)>', '', 'IgnoreCase'
    
    # Extract main content
    if ($html -match '<main[^>]*site-body[^>]*>(.*?)<\/main>'[0]) {
        $html = $matches[1]
    } elseif ($html -match '<main[^>]*>(.*?)<\/main>'[0]) {
        $html = $matches[1]
    } elseif ($html -match '<div[^>]*site-body[^>]*>(.*?)<\/div>'[0]) {
        $html = $matches[1]
    } elseif ($html -match '<section[^>]*>(.*?)<\/section>'[0]) {
        $html = $matches[1]
    }
    
    return $html.Trim()
}

function NormalizePaths {
    param([string]$Html)
    
    # Replace /media/ with /assets/img/
    $html = $html -replace 'src=["\']\/media\/', 'src="/assets/img/', 'IgnoreCase'
    
    # Replace relative paths like ../media/
    $html = $html -replace 'src=["\'](?:\.\.\/)*media\/', 'src="/assets/img/', 'IgnoreCase'
    
    # Replace HTTP(S) URLs pointing to media
    $html = $html -replace 'src=["\']https?:\/\/[^\/]*\/media\/', 'src="/assets/img/', 'IgnoreCase'
    
    return $html
}

function WrapInArticleTag {
    param([string]$Html)
    
    if ($html -notmatch '<article') {
        $html = "<article class=`"ws-article`">$html</article>"
    }
    
    return $html
}

# ===================================================================
# PHASE 1: Scan for articles
# ===================================================================

Write-Host "PHASE 1: Article Migration (scanning + copying + path normalization)"
Write-Host "───────────────────────────────────────────────────────────────"

$articles = @()

$iterator = [System.IO.EnumerationOptions]::new()
$iterator.RecurseSubdirectories = $true

$dirs = Get-ChildItem -Path $SourceInjuries -Directory -Recurse | Where-Object { $_.Name -match '^a_\d+$' }

foreach ($dir in $dirs) {
    $articleFile = Join-Path $dir.FullName "article.html"
    if (Test-Path $articleFile) {
        # Parse path
        $relativePath = $dir.FullName -replace [regex]::Escape($SourceInjuries + '\'), ''
        $parts = $relativePath -split '\\'
        
        $articles += @{
            FullPath = $articleFile
            FolderPath = $dir.FullName
            Category = $parts[0]
            Subcategory = $parts[1]
            ArticleId = $parts[2]
        }
    }
}

Write-Host "Found $($articles.Count) articles to migrate."
Write-Host ""

# ===================================================================
# PHASE 1: Migrate articles
# ===================================================================

foreach ($article in $articles) {
    try {
        $slug = GenerateSlug $article
        $destPath = Join-Path $DestContent "$slug.html"
        
        # Read
        $html = Get-Content -Path $article.FullPath -Raw -Encoding UTF8
        
        # Process
        $html = SanitizeArticle $html
        $html = NormalizePaths $html
        $html = WrapInArticleTag $html
        
        # Write
        if (-not $DryRun) {
            # Ensure dest dir exists
            if (-not (Test-Path $DestContent)) {
                New-Item -ItemType Directory -Path $DestContent -Force | Out-Null
            }
            
            $html | Out-File -FilePath $destPath -Encoding UTF8 -NoNewline
        }
        
        $stats.ArticlesMigrated++
        
        if ($Verbose) {
            Write-Host "  ✓ $slug.html"
        }
    } catch {
        $stats.ArticlesSkipped++
        $stats.Errors += "Failed to migrate $($article.FullPath): $_"
    }
}

Write-Host ""
Write-Host "✓ Article migration complete ($($stats.ArticlesMigrated) migrated)"
Write-Host ""

# ===================================================================
# PHASE 2: Image Migration
# ===================================================================

Write-Host "PHASE 2: Image Migration (copying media folder)"
Write-Host "───────────────────────────────────────────────────────────────"

$sourceImg = Join-Path $SourceMedia "img"
if (Test-Path $sourceImg) {
    if (-not $DryRun) {
        # Ensure dest exists
        if (-not (Test-Path $DestAssets)) {
            New-Item -ItemType Directory -Path $DestAssets -Force | Out-Null
        }
        
        # Copy recursively
        Copy-Item -Path "$sourceImg\*" -Destination $DestAssets -Recurse -Force
    }
    
    # Count files
    $imageCount = (Get-ChildItem -Path $sourceImg -Recurse -File | Measure-Object).Count
    $stats.ImagesCopied = $imageCount
    
    Write-Host "Copied $imageCount image files from $sourceImg to $DestAssets"
} else {
    Write-Host "WARNING: Source image folder not found: $sourceImg"
}

Write-Host ""

# ===================================================================
# Final Report
# ===================================================================

Write-Host ""
Write-Host "═══════════════════════════════════════════════════════════════"
Write-Host "  MIGRATION COMPLETE - FINAL REPORT"
Write-Host "═══════════════════════════════════════════════════════════════"
Write-Host "Articles Migrated:  $($stats.ArticlesMigrated)"
Write-Host "Articles Skipped:   $($stats.ArticlesSkipped)"
Write-Host "Images Copied:      $($stats.ImagesCopied)"

if ($stats.Errors.Count -gt 0) {
    Write-Host ""
    Write-Host "Errors ($($stats.Errors.Count)):"
    foreach ($error in $stats.Errors) {
        Write-Host "  ✗ $error"
    }
}

Write-Host ""
Write-Host "Destination Paths:"
Write-Host "  Articles:  $DestContent"
Write-Host "  Images:    $DestAssets"
Write-Host ""
Write-Host "Next Steps:"
Write-Host "  1. Verify article count matches expected"
Write-Host "  2. Check a sample article for proper content isolation"
Write-Host "  3. Verify images render correctly in articles"
Write-Host "  4. Run production deployment checklist"
Write-Host ""
