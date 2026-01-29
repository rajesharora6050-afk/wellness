# HTML Cleanup: QA Verification Checklist

**Purpose**: Manual verification that the cleanup script is working correctly before full production run.

---

## Pre-Run Checklist

### ✅ Script Files Exist
- [ ] `scripts/cleanup-html.php` (280 lines) - Main cleanup script
- [ ] `content-source/` folder - Contains 1,883+ HTML files
- [ ] PHP executable available at `C:\xampp\php\php.exe`

### ✅ Backup Created (Recommended)
- [ ] Original files backed up to safe location
- [ ] Backup verified (can restore if needed)

### ✅ No Other Users Accessing Files
- [ ] No one editing content-source files during cleanup
- [ ] No active file transfers
- [ ] Disk space available (recommend 2x current usage)

---

## Dry-Run Execution Checklist

### Step 1: Run Dry-Run Command
```bash
C:\xampp\php\php.exe scripts/cleanup-html.php --dry-run
```

### ✅ After Dry-Run Completes, Verify:

#### Console Output Checks
- [ ] Command ran without fatal PHP errors
- [ ] "Found XXX HTML files" message appears
- [ ] Output shows progress with ✅ and file names
- [ ] Final summary shows total files processed
- [ ] No "Permission denied" errors
- [ ] No "File not found" errors for content-source

#### File Processing Statistics
- [ ] ✅ Processed count: Should be close to 1,883
- [ ] ⊘ Skipped count: Should be 0-10 (acceptable if rare)
- [ ] ❌ Error count: Should be 0-5 (watch for patterns)
- [ ] Total size reduction: 50-85% range (expected)
- [ ] Size saved: Should show XX MB reduction estimate

#### Example Good Output:
```
🔍 Found 1883 HTML files [DRY RUN - NO CHANGES]
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✅ ankle-article-1019845235.html
   Size: 54.2 KB → 12.8 KB (76% smaller)
✅ ankle-article-1028936239.html
   Size: 38.5 KB → 9.3 KB (76% smaller)
✅ knee-article-1023048803.html
   Size: 71.4 KB → 16.2 KB (77% smaller)

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✅ Processed: 1883 files
📊 Total Size Reduction:
   Before: 28.7 MB
   After:  7.2 MB
   Saved:  21.5 MB (75%)
```

---

## Manual Content Verification

### Pick 3-5 Random Cleaned Files (From Dry-Run Output)

For each file:

1. **Note the filename and size reduction from output**
2. **Open the ORIGINAL file** (don't run cleanup yet - this is dry-run)
3. **Verify structure**:
   - [ ] Contains `<h1>` tag with article title
   - [ ] Contains section headings `<h2>`, `<h3>`
   - [ ] Contains paragraphs `<p>`
   - [ ] Contains lists `<ul>` or `<ol>`
   - [ ] Size seems reasonable (10-100 KB typical)

4. **Sample Content Check** (Read first 500 chars):
   - [ ] Starts with meaningful content (not navigation)
   - [ ] No `<style>` blocks visible
   - [ ] No `<script>` blocks visible
   - [ ] No `<nav>` or `<header>` tags visible
   - [ ] No excessive `<div>` wrappers

5. **Medical Content Check**:
   - [ ] Title is readable (not "Article #10" or "Untitled")
   - [ ] Content describes medical topic (ankle, knee, shoulder, etc.)
   - [ ] At least 2-3 paragraphs of actual medical info
   - [ ] No random text or corrupted content

---

## Red Flag Decision Matrix

### 🟢 GREEN: Safe to Proceed

- ✅ All 1,883 files processed
- ✅ Error count: 0-5
- ✅ Skipped count: 0-10
- ✅ Size reduction: 50-85%
- ✅ Random file samples look correct
- ✅ Medical content preserved

→ **PROCEED TO PHASE 3**

---

### 🟡 YELLOW: Investigate Further

- ⚠️ Error count: 6-20
- ⚠️ Skipped count: 11-50
- ⚠️ Size reduction: 40-50% or 85-90%
- ⚠️ Random samples mostly good but 1-2 look odd

→ **REVIEW ERRORS, THEN DECIDE**
- Are errors concentrated in specific file types?
- Are skipped files legitimately small?
- Do size reduction percentages match expectations?
- If yes to all, PROCEED. If no, ADJUST SCRIPT.

---

### 🔴 RED: STOP - Do Not Proceed

- ❌ Error count: >20
- ❌ Skipped count: >50
- ❌ Size reduction: <40% or >95%
- ❌ Multiple random samples missing content
- ❌ Medical content being removed
- ❌ File structure corrupted

→ **STOP - Do not run cleanup**
- Review cleanup script logic
- Check file format assumptions
- Adjust rules for problem files
- Test with dry-run again

---

## Post-Cleanup Verification (After Phase 3)

### Only After Phase 3 Completes:

#### ✅ Spot-Check 5 Random Articles

For each article:

1. **In Browser**, visit:
   ```
   http://localhost/wellspring-library/article.php?article={slug}
   ```
   Replace `{slug}` with a real slug from article-index.php

2. **Verify Display**:
   - [ ] Article title displays
   - [ ] Main content visible
   - [ ] No broken HTML (stray tags, incomplete elements)
   - [ ] Sidebar loads
   - [ ] Navigation links work
   - [ ] Images display (if any)
   - [ ] Content is readable

3. **Check Browser Console**:
   - [ ] No JavaScript errors
   - [ ] No broken image references
   - [ ] No security warnings

#### ✅ Verify File Sizes
```bash
# Original files should be smaller now
dir c:\xampp\htdocs\wellspring-library\content-source\*.html | measure-object -sum Length
```
- [ ] Total size is ~20-25 MB (was ~28.7 MB before)
- [ ] Individual files are 2-15 KB (were 10-100 KB)

#### ✅ Check article-index.php Still Works
- [ ] getArticle() function works
- [ ] getAllCategories() returns categories
- [ ] getArticlesByCategory() works
- [ ] All article links in index still valid

---

## Signature & Approval

| Item | Check | Initials | Date |
|------|-------|----------|------|
| Pre-run checklist complete | ☐ | _____ | _____ |
| Dry-run executed successfully | ☐ | _____ | _____ |
| Dry-run output reviewed | ☐ | _____ | _____ |
| Random files verified | ☐ | _____ | _____ |
| No red flags found | ☐ | _____ | _____ |
| **APPROVED FOR PHASE 3** | ☐ | _____ | _____ |
| Phase 3 completed | ☐ | _____ | _____ |
| Post-cleanup verification done | ☐ | _____ | _____ |
| All articles display correctly | ☐ | _____ | _____ |
| **CLEANUP COMPLETE** | ☐ | _____ | _____ |

---

## Troubleshooting During QA

### Issue: Dry-run shows lots of ❌ errors
**Likely Causes**:
- File permission issues
- Memory limits
- Unusual HTML structure in many files
**Actions**:
1. Check PHP error log for details
2. Test single file manually
3. Increase PHP memory_limit if needed
4. Review error patterns

### Issue: Size reduction too low (<40%)
**Likely Causes**:
- Files already cleaned
- Script not finding bloat to remove
- Regex patterns not matching
**Actions**:
1. Manual inspection of sample file
2. Check if content-source has recent data
3. Verify script regex patterns are correct

### Issue: Size reduction too high (>90%)
**Likely Causes**:
- Script removing too much content
- Extraction patterns too aggressive
- Medical content being lost
**Actions**:
1. Manual inspection of multiple samples
2. Compare original vs cleaned side-by-side
3. Verify $allowed_tags includes all needed elements
4. Check if content is actually being preserved

### Issue: Specific file types failing
**Example**: All "lower-back-article-*" files fail
**Actions**:
1. Examine a failing file manually
2. Identify what makes it different
3. Add exception handling for that pattern
4. Re-test with adjusted script

---

## Documents for Reference

- [CLEANUP_PRODUCTION_PLAN.md](CLEANUP_PRODUCTION_PLAN.md) - Main rollout plan
- [CLEANUP_SAFETY_GUIDE.md](CLEANUP_SAFETY_GUIDE.md) - Safety procedures
- [scripts/cleanup-html.php](scripts/cleanup-html.php) - The cleanup script itself

---

**QA Checklist Version**: 1.0  
**Last Updated**: January 28, 2026  
**Status**: ✅ Ready for Review
