# HTML Cleanup: Production Rollout Plan

**Status**: Ready for Phase 1 Dry-Run  
**Date**: January 28, 2026  
**Files to Process**: 1,883 HTTrack-generated medical articles  
**Safety Level**: Maximum (multi-phase, dry-run first, manual QA, rollback plan)

---

## Quick Reference: Commands to Run

### PHASE 1: Dry-Run Testing (SAFE - No Files Modified)

```bash
# Step 1: Run cleanup with --dry-run flag (reads all files, no writes)
C:\xampp\php\php.exe scripts/cleanup-html.php --dry-run
```

**Expected Output**:
- ✅ Processes 1,883 files
- ✅ Shows size before/after for each
- ✅ NO files are modified
- ✅ Final summary with total reduction estimate
- ✅ Example: `✅ ankle-article-1019845235.html - 54.2 KB → 12.8 KB (76% smaller)`

**Time**: ~2-5 minutes

**What to Watch For**:
- Any files with `❌` (errors)
- Any files with `⊘` (skipped - no content extracted)
- Size reduction in range 50-85% (expected for bloat removal)
- Total reduction percentage displayed at end

---

### PHASE 2: Manual QA Review (REQUIRED Before Proceeding)

After dry-run completes successfully:

1. **Review console output** - Look for any ❌ or ⊘ markers
2. **Check for red flags** in the summary statistics
3. **If satisfied** → Proceed to Phase 3
4. **If issues found** → STOP and investigate before proceeding

**Red Flags that STOP the process**:
- ❌ More than 5 files fail with errors
- ⊘ More than 10 files skipped (no content extracted)
- Size reduction > 90% (may indicate over-aggressive removal)
- Size reduction < 20% (may indicate script not working)

---

### PHASE 3: Full Production Cleanup (Modifies All Files)

```bash
# Step 2: Run cleanup for real (writes cleaned files back)
C:\xampp\php\php.exe scripts/cleanup-html.php
```

**What Happens**:
1. ✅ Processes all 1,883 files
2. ✅ Extracts only semantic HTML content
3. ✅ Removes all bloat (style, script, font, center, etc.)
4. ✅ Overwrites original files with cleaned versions
5. ✅ Logs each file processed
6. ✅ Displays total size reduction at end

**Expected Output**: `✨ Done! All files processed and saved.`

**Time**: ~5-15 minutes (depends on disk I/O)

**IMPORTANT**: 
- After this runs, original file contents are REPLACED
- Only files in a backup should be kept as safety net
- See Rollback Plan below if issues arise

---

## Safety Measures

### Dry-Run Mode Explanation

The `--dry-run` flag tells the script to:
- ✅ Read all 1,883 HTML files
- ✅ Process each through cleanup function
- ✅ Calculate what size reduction would occur
- ✅ Display results to console
- ✅ **NOT write any changes to disk**

This lets you see what WILL happen before files are actually modified.

### File Backups

**Option 1: Manual Backup Before Running**
```bash
# Copy entire content-source to backup location (BEFORE running cleanup)
xcopy "c:\xampp\htdocs\wellspring-library\content-source" "c:\xampp\htdocs\wellspring-library\content-source.backup" /E /I
```

**Option 2: Restore from Git**
If your content-source is version-controlled, you can restore files from git history if needed.

### Rollback Plan

If something goes wrong after running cleanup:

**Option A: Restore from Backup**
```bash
# Restore from backup created above
xcopy "c:\xampp\htdocs\wellspring-library\content-source.backup" "c:\xampp\htdocs\wellspring-library\content-source" /E /I /Y
```

**Option B: Restore Individual Files from Git**
```bash
git checkout c:\xampp\htdocs\wellspring-library\content-source\
```

**Option C: Stop and Investigate**
- Check logs for errors
- Identify which files failed
- Contact support with error details

---

## Cleanup Script Logic

The `cleanup-html.php` script uses this approach:

1. **Regex Preprocessing** (fast)
   - Remove `<style>...</style>` blocks
   - Remove `<script>...</script>` blocks
   - Remove `<header>`, `<footer>`, `<nav>` sections
   - Remove elements with sidebar/widget/ads class names

2. **Extract Article Body** (efficient)
   - Look for `id="article"` or `id="content"` divs
   - Look for `class="article-content"` divs
   - Fallback to `<main>` or `<body>` if needed

3. **DOM Parsing** (selective)
   - Only keep semantic tags: `h1-h6, p, ul, ol, li, a, img, blockquote, pre, code`
   - Recursively traverse and extract meaningful content
   - Skip wrapper divs and spans

4. **Sanitization** (safe)
   - Remove inline styles (`style="..."`)
   - Remove event handlers (`onclick="..."`)
   - Remove dangerous URLs (`javascript:`, `data:`)
   - Keep safe attributes: `href, src, alt, title`

5. **Normalization**
   - Clean up whitespace between tags
   - Add proper line breaks
   - Trim unnecessary blank lines

---

## Expected Results

### Size Reduction
- **Typical file**: 15-30 KB → 3-8 KB (70-80% reduction)
- **Expected range**: 50-85% reduction across all files
- **Total savings**: Approximately 20-25 MB saved

### Content Quality
- ✅ All medical content preserved
- ✅ All headings maintained
- ✅ All lists intact
- ✅ All images preserved
- ✅ All links functional
- ❌ No CSS or JavaScript (as intended)
- ❌ No inline styles (removed)
- ❌ No bloat HTML (removed)

### Article Loading
After cleanup, articles should:
- ✅ Load faster (smaller files)
- ✅ Display correctly in article.php
- ✅ Sidebar navigation works unchanged
- ✅ Search still functional
- ✅ All existing links valid

---

## Verification After Cleanup

After Phase 3 completes, verify:

```bash
# Check that files still exist
dir /s c:\xampp\htdocs\wellspring-library\content-source\*.html | find /c ".html"

# Sample a random article in browser
http://localhost/wellspring-library/article.php?article=ankle-sprain-grade-1

# Verify article displays correctly with:
# - Proper title
# - Clear content structure
# - Sidebar loads
# - Navigation works
```

---

## Decision Flowchart

```
START DRY-RUN
    ↓
All 1,883 files process? ────NO──→ STOP: Investigate errors
    ↓ YES
Any >90% reduction? ────YES──→ STOP: May be too aggressive
    ↓ NO
Any <20% reduction? ────YES──→ STOP: Script may not be working
    ↓ NO
Files with errors <5? ────NO──→ STOP: Too many failures
    ↓ YES
Files skipped <10? ────NO──→ STOP: Too many skipped
    ↓ YES
Manual review pass? ────NO──→ Adjust script, re-test
    ↓ YES
PROCEED TO PHASE 3 ✅
    ↓
Run without --dry-run flag
    ↓
All files write successfully? ────NO──→ ROLLBACK from backup
    ↓ YES
Spot-check articles load? ────NO──→ Investigate, restore
    ↓ YES
COMPLETE ✅
```

---

## Timeline

| Phase | Step | Expected Duration |
|-------|------|-------------------|
| 1 | Dry-run all files | 2-5 min |
| 2 | Manual QA review | 5-15 min |
| 2 | Decide: Proceed or Adjust | 5 min |
| 3 | Full cleanup run | 5-15 min |
| 3 | Verify results | 5-10 min |
| **TOTAL** | **All phases** | **~30-60 min** |

---

## Support & Troubleshooting

### Issue: No output from --dry-run
**Solution**: Check that content-source/ folder exists and contains .html files

### Issue: All files show >90% reduction
**Solution**: May be expected if files are very bloated. Check a sample manually.

### Issue: Errors on specific files
**Solution**: Those files may have unusual structure. Can be investigated individually.

### Issue: Files won't write in Phase 3
**Solution**: Check folder permissions on content-source/

---

## Next Steps

1. ✅ Ensure backup is created (Optional but recommended)
2. ✅ Run **Phase 1**: `--dry-run` mode
3. ✅ Review console output for red flags
4. ✅ If satisfied, run **Phase 3**: Full cleanup (no flag)
5. ✅ Spot-check articles load correctly
6. ✅ Done!

---

**Ready to proceed?**  
Run this command: `C:\xampp\php\php.exe scripts/cleanup-html.php --dry-run`

---

**Document Version**: 1.0  
**Last Updated**: January 28, 2026  
**Status**: ✅ Ready for Production
