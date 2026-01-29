$contentPath = "c:\xampp\htdocs\wellspring-library\content-source"
$files = Get-ChildItem -Path $contentPath -Filter "*.html"

$count = 0
$errors = 0

foreach ($file in $files) {
    try {
        $content = Get-Content $file.FullName -Raw
        
        # Replace img src paths - match src="..." with any path before filename
        $updated = $content -replace 'src="[^"]*(/)?([^/"]+\.(jpg|jpeg|png|gif|webp|svg))"', 'src="/assets/img/$2"'
        
        # Also replace src='...' format
        $updated = $updated -replace "src='[^']*(/)?([^/']+\.(jpg|jpeg|png|gif|webp|svg))'", "src='/assets/img/$2'"
        
        # Wrap content in article tag
        if ($updated -match '<body[^>]*>') {
            $wrappedContent = $updated -replace '(<body[^>]*>)([\s\S]*?)(</body>)', '$1<article class="ws-article">$2</article>$3'
            Set-Content -Path $file.FullName -Value $wrappedContent -Force
            $count++
            
            if ($count % 500 -eq 0) {
                Write-Host "Processed $count files..."
            }
        } else {
            Write-Host "Warning: No body tag in $($file.Name)"
        }
    }
    catch {
        Write-Host "Error processing $($file.Name): $_"
        $errors++
    }
}

Write-Host "Processing complete: $count files updated, $errors errors"
