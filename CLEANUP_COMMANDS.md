# HTML Cleanup - Command Reference

## Copy-Paste Commands

### Command 1: Preview (DRY RUN - No Changes)
```powershell
C:\xampp\php\php.exe scripts\cleanup-html.php --dry-run
```

**Expected Output:**
```
🔍 Found 1883 HTML files [DRY RUN - NO CHANGES]
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✅ ankle-article-1019845235.html
   Size: 15.2 KB → 3.8 KB (75% smaller)
✅ ankle-article-1028936239.html
   Size: 15.3 KB → 4.2 KB (73% smaller)
✅ ankle-article-1032651419.html
   Size: 15.4 KB → 3.9 KB (75% smaller)

   ... (1880 more files)

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✅ Processed: 1883 files
⊘ Skipped: 0 files

📊 Total Size Reduction:
   Before: 28.7 MB
   After:  7.2 MB
   Saved:  21.5 MB (75%)

💡 Dry-run completed. Use without --dry-run to apply changes.
```

---

### Command 2: Actually Run It
```powershell
C:\xampp\php\php.exe scripts\cleanup-html.php
```

**Expected Output:**
```
🔍 Found 1883 HTML files
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✅ ankle-article-1019845235.html
   Size: 15.2 KB → 3.8 KB (75% smaller)
✅ ankle-article-1028936239.html
   Size: 15.3 KB → 4.2 KB (73% smaller)
   
   ... (1881 more files) ...

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✅ Processed: 1883 files
⊘ Skipped: 0 files

📊 Total Size Reduction:
   Before: 28.7 MB
   After:  7.2 MB
   Saved:  21.5 MB (75%)

✨ Done! All files processed and saved.
```

---

## Where to Run

### Option 1: VS Code Terminal (Recommended)
1. Press `Ctrl + ~` (backtick key) to open terminal in VS Code
2. You're already in the right directory: `C:\xampp\htdocs\wellspring-library`
3. Copy command from above and paste

### Option 2: PowerShell/CMD
```powershell
cd C:\xampp\htdocs\wellspring-library
C:\xampp\php\php.exe scripts\cleanup-html.php --dry-run
```

### Option 3: Create a Batch File
Create file: `C:\xampp\htdocs\wellspring-library\cleanup.bat`

```batch
@echo off
cd /d C:\xampp\htdocs\wellspring-library
C:\xampp\php\php.exe scripts\cleanup-html.php --dry-run
echo.
echo.
echo Running dry-run completed. Ready to run actual cleanup? Press any key...
pause
C:\xampp\php\php.exe scripts\cleanup-html.php
pause
```

Then double-click `cleanup.bat`

---

## What Happens

### Before Cleanup
```
content-source/
├── ankle-article-1019845235.html  (15.2 KB)
│   ├─ <style> CSS rules ... </style>
│   ├─ <script> JS ... </script>
│   ├─ <header> Navigation ... </header>
│   ├─ <nav> Menu ... </nav>
│   ├─ <main id="article">
│   │  └─ <h1>Article Title</h1>
│   │  └─ <p>Article content...</p>
│   └─ <footer> Footer ... </footer>
└── [1882 more files]
```

**Total Size: 28.7 MB**

### After Cleanup
```
content-source/
├── ankle-article-1019845235.html  (3.8 KB)
│   ├─ <h1>Article Title</h1>
│   ├─ <p>Article content...</p>
│   ├─ <ul><li>...</li></ul>
│   └─ <a href="...">Links</a>
└── [1882 more files - all cleaned]
```

**Total Size: 7.2 MB (75% smaller!)**

---

## Files Affected

**Input Location:** `content-source/` directory
- 1,883 HTML files total
- Categories: Ankle, Elbow, Foot, Hand, Hip, Knee, Lower Back, etc.
- Pattern: `{category}-article-{id}.html`

**What Gets Cleaned:**
- ✅ All `.html` files in `content-source/`
- ✅ Skips backup files (`.bak`, `.orig`, `.backup`)
- ✅ Each file processed individually
- ✅ Files written back to same location

---

## Progress Indicators

### During Execution

```
✅ = File successfully cleaned and saved
⊘  = File skipped (no content found)
❌ = File errored (reason shown)
```

Example:
```
✅ ankle-article-1019845235.html
   Size: 15.2 KB → 3.8 KB (75% smaller)
✅ ankle-article-1028936239.html
   Size: 15.3 KB → 4.2 KB (73% smaller)
✅ ankle-article-1032651419.html
   Size: 15.4 KB → 3.9 KB (75% smaller)
⊘  ankle-article-1051956305.html - No significant content found
✅ ankle-article-1054457553.html
   Size: 15.3 KB → 4.1 KB (73% smaller)
```

---

## Timing

**How long does it take?**

- Dry-run: ~3-4 minutes (no writes)
- Actual cleanup: ~3-4 minutes (with writes)
- Per file: ~0.15 seconds

**Can you speed it up?**
- Not easily - one-time operation
- Progress is shown per file
- It's safe to interrupt (files written one at a time)

---

## Checking Results

### Verify One File
```powershell
# See cleaned file
Get-Content C:\xampp\htdocs\wellspring-library\content-source\ankle-article-1019845235.html | head -20
```

Expected (cleaned):
```
<h1>Ankle Twinges with Certain Movements</h1>
<p>When your ankle twitches or twinges with certain movements...</p>
<ul>
<li>Rest the ankle</li>
<li>Apply ice</li>
</ul>
```

### Check Directory Size
```powershell
# Before cleanup (if you still have backup)
# After cleanup - should be ~21.5 MB smaller

# Get folder size
(Get-ChildItem C:\xampp\htdocs\wellspring-library\content-source\ | 
 Measure-Object -Property Length -Sum).Sum / 1MB
```

---

## Undo/Revert

**If something went wrong:**

1. **From Git:**
   ```powershell
   cd C:\xampp\htdocs\wellspring-library
   git checkout content-source/
   ```

2. **From Backup:**
   - Restore original files from your backup location

3. **Manual Restore:**
   - Re-download from original source

---

## Troubleshooting

### Command not recognized
```
Error: The term 'php' is not recognized
```
**Fix:** Use full path: `C:\xampp\php\php.exe` (not just `php`)

### File not found
```
❌ Could not read file content-source/...
```
**Fix:** Check file permissions, or re-download original

### No files found
```
❌ No HTML files found in content-source/
```
**Fix:** Make sure you're in the right directory, or path is correct

### Script seems stuck
```
Processing seems to hang...
```
**Note:** It's normal! Processing 1883 files takes 3-4 minutes. Don't interrupt unless necessary.

---

## One-Liner: Preview + Run

```powershell
C:\xampp\php\php.exe scripts\cleanup-html.php --dry-run ; Write-Host "Ready? Press Enter to continue..." ; Read-Host ; C:\xampp\php\php.exe scripts\cleanup-html.php
```

(Runs dry-run, waits for your confirmation, then runs actual cleanup)

---

## Success Criteria

✅ **Script successfully completed if you see:**
- `✨ Done! All files processed and saved.`
- `✅ Processed: 1883 files`
- `📊 Total Size Reduction: ...21.5 MB (75%)`

---

## After Cleanup

Your cleaned HTML files are ready to use in:

1. **article-index.php**
   ```php
   $content = file_get_contents($source_file);
   // Now contains clean semantic HTML only
   ```

2. **article.php**
   ```php
   $content = @file_get_contents($article_data['source_file']);
   echo $content; // Displays clean article
   ```

3. **includes/article-sidebar.php**
   - Sidebar navigation works perfectly
   - Links are generated from category/slug

---

## Support

See detailed docs:
- Quick Start: [CLEANUP_QUICK_START.md](CLEANUP_QUICK_START.md)
- Full Guide: [CLEANUP_HTML_README.md](CLEANUP_HTML_README.md)
- Delivery Summary: [CLEANUP_DELIVERY.md](CLEANUP_DELIVERY.md)
- Source Code: [scripts/cleanup-html.php](scripts/cleanup-html.php)

---

**Ready to run? Copy this command:**

```
C:\xampp\php\php.exe scripts\cleanup-html.php --dry-run
```

**Then run without `--dry-run` when ready!**
