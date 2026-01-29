# HTML Cleanup: Production Safety & QA Guide

## Overview

This document defines the **safe, step-by-step process** for cleaning 1,883 HTTrack-generated HTML files.

**Objective**: Extract clean semantic HTML while preserving all medical content integrity.

**Timeline**:
- Phase 1: Dry-run on 20-file sample (this phase)
- Phase 2: QA review of sample (manual checklist)
- Phase 3: Full production cleanup (all 1,883 files)
- Phase 4: Post-cleanup validation

---

## Phase 1: Dry-Run on Representative Sample

### What Gets Tested

The cleanup script will:
1. ✅ Remove bloat HTML (style, script, font, center, nav, footer, header)
2. ✅ Extract only semantic content (h1-h4, p, ul, ol, li, a, img, blockquote, pre, code)
3. ✅ Sanitize URLs (remove javascript:, data:)
4. ✅ Remove inline styles and event handlers
5. ✅ Normalize whitespace
6. ✅ Report size reduction

### What Does NOT Get Modified

- ❌ CSS files (untouched)
- ❌ JavaScript (untouched)
- ❌ Database or routing
- ❌ article-index.php (untouched)
- ❌ article.php (untouched)
- ❌ File names (untouched)
- ❌ Medical content meaning (preserved)

### Sample Selection Strategy

The 20-file sample includes:
- **Smallest file** - Tests minimal HTML
- **Largest file** - Tests complex content
- **Median file** - Typical article
- **Quartile files** - Size distribution coverage
- **15 random files** - Representative mix

**Rationale**: If cleanup works on extremes and random sample, it's safe for all 1,883.

---

## Phase 2: QA Verification Checklist

### Manual Review Requirements

For **each of the 20 test files**, verify:

#### ✅ Structure Checks

```
☐ File loads without errors
☐ Exactly ONE <h1> tag (article title)
☐ NO malformed HTML or broken tags
☐ No orphaned closing tags
```

#### ✅ Content Preservation

```
☐ All section headings (<h2>/<h3>/<h4>) preserved
☐ All paragraphs preserved
☐ All lists (<ul>/<ol>/<li>) intact with no items lost
☐ All links have href attributes
☐ All images have src attributes
☐ All images have alt attributes (or placeholder)
☐ Blockquotes and code blocks intact
```

#### ✅ Bloat Removal

```
☐ No <style> tags
☐ No <script> tags
☐ No <font> tags
☐ No <center> tags
☐ No <nav>, <header>, <footer>, <aside> tags
☐ No inline styles (style="...")
☐ No event handlers (onclick, onerror, etc.)
☐ No <span> or <div> wrapper noise
☐ No excessive <br> tags (only semantic breaks)
☐ No empty tags: <div></div>, <span></span>, etc.
```

#### ✅ URL Sanitization

```
☐ No javascript: URLs
☐ No data: URLs
☐ No vbscript: URLs
☐ HTTrack relative paths converted (../, index.html removed)
☐ External links preserved
```

#### ✅ Medical Content Integrity

```
☐ Medical terminology is complete and accurate
☐ No truncation of medical definitions
☐ Symptom lists are complete
☐ Treatment descriptions are complete
☐ Anatomical descriptions are intact
☐ No scientific accuracy loss
☐ No loss of important context
```

#### ✅ Whitespace & Formatting

```
☐ Readable formatting (not minified)
☐ Proper line breaks between elements
☐ No excessive blank lines
☐ Consistent indentation (optional but preferred)
```

---

## Red Flags to Watch For

If ANY of these occur, **STOP immediately** and investigate:

| Red Flag | Action |
|----------|--------|
| Size reduction > 95% | Check if too much content removed |
| Size reduction < 10% | May indicate script failure or already clean |
| Missing entire sections | Verify medical content preserved |
| Broken HTML structure | Check for unclosed tags |
| All files fail | Check filesystem permissions or PHP errors |
| Random files fail | Check for unusual HTML structures |

---

## Dry-Run Commands

### Step 1: Prepare Sample Files

```bash
C:\xampp\php\php.exe scripts/prepare-sample.php
```

**Output**: `scripts/sample-20-files.txt` (list of selected files)

**Expected**: 20-file list with sizes displayed

---

### Step 2: Run Dry-Run & Generate Reports

```bash
C:\xampp\php\php.exe scripts/dry-run-sample.php
```

**Output Files Created**:
- `content-test/` - Copy of 20 test files (cleaned)
- `cleanup-report/` - Before/After comparisons for each file

**Expected**:
- ✅ Processed: 20 files
- ✅ Total size reduction: 60-80%
- ✅ All reports generated

---

### Step 3: Manual QA Review

**Location**: Open `cleanup-report/` folder

**For each file**:
1. Read the QA checklist in the .txt file
2. Check ☐ boxes as you verify
3. Note any concerns
4. If all pass → approval, if any fail → flag for investigation

**Time estimate**: ~5-10 minutes per file = 2-3 hours total

---

## Decision Tree: Proceed or Halt

```
┌─ Dry-run complete ─────────────────────────┐
│                                             │
├─ All 20 files pass QA? ────────────────────┤
│   ├─ YES → Proceed to PHASE 3 (Production) │
│   └─ NO  → STOP - Investigate issues       │
│                                             │
├─ Size reduction 50-85%? ──────────────────┤
│   ├─ YES → Expected and good               │
│   └─ NO  → Investigate                     │
│                                             │
├─ No manual content loss? ─────────────────┤
│   ├─ YES → Safe to proceed                 │
│   └─ NO  → STOP - Adjust script            │
│                                             │
└─────────────────────────────────────────────┘
```

**Safety Gate**: ALL checks must pass before proceeding to production cleanup.

---

## Phase 3: Production Cleanup (if approved)

### Full Cleanup Command

```bash
C:\xampp\php\php.exe scripts/cleanup-html.php
```

**What happens**:
1. Processes all 1,883 HTML files
2. Overwrites original files with cleaned versions
3. Creates backups automatically (if implemented)
4. Logs all changes to console

**Time estimate**: 5-15 minutes (depends on file I/O speed)

**Expected output**:
```
✅ Processed: 1883 files
📊 Total Size Reduction: XX MB (YY%)
```

---

## Phase 4: Post-Cleanup Validation

### Spot-Check Random Files

```bash
C:\xampp\php\php.exe scripts/validate-post-cleanup.php
```

**Validates**:
- ✅ All files are valid HTML
- ✅ No encoding errors
- ✅ All article-index.php links still work

---

## Rollback Plan (If Issues Found)

If something goes wrong after cleanup:

1. **Restore from backup** (if backup script was used)
   ```bash
   # Restore from content-source/*.bak files
   ```

2. **Or restore from content-test/** (before cleanup)
   ```bash
   # Copy original files from saved test copies
   ```

3. **Investigate issue in cleanup script**
   - Check debug logs
   - Identify which files failed
   - Adjust rules in `cleanArticleContent()`
   - Test again with dry-run

---

## File Locations

| File | Purpose |
|------|---------|
| `scripts/cleanup-html.php` | Main cleanup script |
| `scripts/prepare-sample.php` | Generate sample file list |
| `scripts/dry-run-sample.php` | Run cleanup on test copies |
| `scripts/sample-20-files.txt` | List of selected sample files |
| `content-test/` | Test copy directory (safe to delete after review) |
| `cleanup-report/` | Before/After comparison reports |

---

## Troubleshooting

### Issue: "No HTML files found"
- **Cause**: Path issue or no files in content-source/
- **Fix**: Verify content-source/ exists and contains .html files

### Issue: All files skipped "No significant content found"
- **Cause**: Extraction patterns failed for all files
- **Fix**: Check HTML structure, may need pattern adjustment

### Issue: Size reduction too extreme (>95%)
- **Cause**: Overly aggressive regex removing content
- **Fix**: Review extracted content, adjust $allowed_tags

### Issue: Files fail with "Failed to write"
- **Cause**: Permission issue or disk full
- **Fix**: Check folder permissions, verify disk space

---

## Success Criteria

✅ **DRY-RUN APPROVED** when:
1. ✅ All 20 sample files process without errors
2. ✅ Size reduction is 50-85% (expected for bloat removal)
3. ✅ All QA checklist items pass for all 20 files
4. ✅ No red flags detected
5. ✅ Medical content integrity verified

✅ **PRODUCTION CLEANUP COMPLETE** when:
1. ✅ All 1,883 files processed
2. ✅ Spot-check validation passes
3. ✅ article.php and sidebar still work
4. ✅ Random articles load correctly

---

## Status Tracking

- [ ] Phase 1: Prepare sample & dry-run
- [ ] Phase 2: QA review (manual checklist)
- [ ] Phase 3: Production cleanup (full 1,883 files)
- [ ] Phase 4: Post-cleanup validation

---

**Last Updated**: January 28, 2026  
**Status**: Ready for Phase 1
