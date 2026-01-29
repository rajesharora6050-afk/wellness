$contentPath = "c:\xampp\htdocs\wellspring-library\content-source"
$files = Get-ChildItem -Path $contentPath -Filter "*.html"

$count = 0

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    
    # Replace image paths to use /assets/img/
    # This handles paths like ../../media/path/file.jpg
    $updated = $content -replace '(["\s])([^"\s]*media[^"\s]*?)([a-zA-Z0-9_-]+\.(jpg|jpeg|png|gif|webp|svg))', '$1/assets/img/$3'
    
    # Wrap body content in article tag
    $updated = $updated -replace '(<body[^>]*>)', '$1<article class="ws-article">'
    $updated = $updated -replace '(</body>)', '</article>$1'
    
    Set-Content -Path $file.FullName -Value $updated -Force
    $count++
    
    if ($count % 500 -eq 0) {
        Write-Host "Processed $count files..."
    }
}

Write-Host "Complete: $count files processed"
