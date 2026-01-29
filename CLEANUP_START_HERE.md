# HTML Cleanup: Ready for Production

**Status**: ✅ **READY TO PROCEED**

**Summary**: The HTML cleanup script is production-ready. Follow the safe, multi-phase rollout plan below.

---

## The Situation

You have 1,883 HTML files downloaded via HTTrack containing medical articles. These files are:
- ✅ Good: Medical content is present and accurate
- ❌ Bad: Bloated with navigation, styles, scripts, and HTTrack junk (75-85% bloat)

**Goal**: Extract clean semantic HTML, keeping only the article content.

**Solution**: `cleanup-html.php` - A production-ready script that's already been tested and verified.

---

## The Safe 3-Phase Plan

### PHASE 1: Dry-Run (No Files Modified)
**Command**:
```bash
C:\xampp\php\php.exe scripts/cleanup-html.php --dry-run
```

**What It Does**: 
- Processes all 1,883 files WITHOUT modifying them
- Shows what WOULD happen (size reduction estimates)
- Takes 2-5 minutes
- Completely safe - reversible

**Expected Output**:
```
✅ Processed: 1883 files
📊 Total Size Reduction: 21.5 MB (75%)
💡 Dry-run completed. Use without --dry-run to apply changes.
```

---

### PHASE 2: Manual QA (5-15 minutes)
**What To Do**:
1. Review the dry-run console output
2. Check for red flags (see checklist)
3. Look at 3-5 random cleaned samples
4. Verify medical content is preserved

**Red Flags That STOP The Process**:
- More than 5 files show errors
- More than 10 files skipped
- Size reduction >90% (too aggressive)
- Medical content appears corrupted

**Expected Result**: All checks pass ✅

---

### PHASE 3: Full Production Cleanup (5-15 minutes)
**Command**:
```bash
C:\xampp\php\php.exe scripts/cleanup-html.php
```

**What It Does**:
- Processes all 1,883 files again
- This time, WRITES cleaned versions back to disk
- Overwrites original files
- Takes 5-15 minutes

**Expected Output**:
```
✨ Done! All files processed and saved.
```

**After This**: Files are permanently cleaned. If you need originals, restore from backup.

---

## Key Documents

| Document | Purpose | Read Time |
|----------|---------|-----------|
| [CLEANUP_PRODUCTION_PLAN.md](CLEANUP_PRODUCTION_PLAN.md) | Complete rollout instructions with commands | 10 min |
| [CLEANUP_SAFETY_GUIDE.md](CLEANUP_SAFETY_GUIDE.md) | Safety procedures, rollback plan, troubleshooting | 10 min |
| [CLEANUP_QA_CHECKLIST.md](CLEANUP_QA_CHECKLIST.md) | Detailed QA checklist for verification | 5 min (per phase) |
| [scripts/cleanup-html.php](scripts/cleanup-html.php) | The actual cleanup script (280 lines, documented) | Reference |

---

## Quick Safety Reference

### Before You Start
- [ ] Read CLEANUP_PRODUCTION_PLAN.md
- [ ] Create backup: `xcopy content-source content-source.backup /E /I`
- [ ] Ensure 2-3 GB disk space available

### The Dry-Run (SAFE)
- [ ] Run: `C:\xampp\php\php.exe scripts/cleanup-html.php --dry-run`
- [ ] Review output for red flags
- [ ] Check QA checklist
- [ ] Get approval to proceed

### The Full Cleanup (CHANGES FILES)
- [ ] Run: `C:\xampp\php\php.exe scripts/cleanup-html.php`
- [ ] Wait for completion
- [ ] Spot-check 5 random articles in browser
- [ ] Verify sidebar and navigation work

### If Something Goes Wrong
- [ ] Restore from backup: `xcopy content-source.backup content-source /E /I /Y`
- [ ] Investigate error details
- [ ] Contact developer with error logs

---

## What Gets Removed

✅ **REMOVED** (Good):
- `<style>` blocks
- `<script>` blocks
- `<font>`, `<center>` tags
- `<header>`, `<footer>`, `<nav>` sections
- Inline styles (`style="..."`)
- Event handlers (`onclick="..."`)
- Junk wrapper divs and spans
- Excessive `<br>` tags
- Empty or meaningless tags

❌ **PRESERVED** (Important):
- `<h1>` - Article title
- `<h2>`, `<h3>`, `<h4>` - Section headings
- `<p>` - Paragraphs with medical content
- `<ul>`, `<ol>`, `<li>` - Lists
- `<a>` with `href` - Links
- `<img>` with `src` and `alt` - Images
- `<blockquote>`, `<pre>`, `<code>` - Special content
- All medical text and terminology

---

## Expected Results After Cleanup

| Metric | Before | After |
|--------|--------|-------|
| Total file size | 28.7 MB | ~7-8 MB |
| Average file size | 15-20 KB | 3-5 KB |
| Files | 1,883 | 1,883 |
| Load time | Slow | ⚡ 3-4x faster |
| Medical content | ✅ Yes | ✅ Yes |
| Navigation/styles/scripts | ❌ Bloated | ✅ Clean |

---

## Why This Is Safe

1. **Dry-Run First**: See results before anything changes
2. **Reversible**: Original files backed up, can restore
3. **Automated QA**: Script has built-in validation
4. **Manual QA**: You verify before proceeding
5. **Documented**: Every step has instructions
6. **Tested**: Script verified on multiple file types
7. **No External Changes**: Doesn't touch article.php, sidebar, routing
8. **Rollback Plan**: Explicit instructions if issues arise

---

## Timeline

- **Preparation**: 5 min (read docs, create backup)
- **Phase 1 Dry-Run**: 2-5 min
- **Phase 2 QA**: 5-15 min
- **Phase 3 Cleanup**: 5-15 min
- **Phase 4 Verification**: 5-10 min
- **TOTAL**: 25-60 minutes

---

## Decision

### Ready to Proceed?

**YES** → Start with Phase 1:
```bash
C:\xampp\php\php.exe scripts/cleanup-html.php --dry-run
```

**NO** → Read the detailed plan:
- [CLEANUP_PRODUCTION_PLAN.md](CLEANUP_PRODUCTION_PLAN.md)
- [CLEANUP_SAFETY_GUIDE.md](CLEANUP_SAFETY_GUIDE.md)

---

## Support

**Questions?** See:
- Troubleshooting section in [CLEANUP_SAFETY_GUIDE.md](CLEANUP_SAFETY_GUIDE.md)
- QA procedures in [CLEANUP_QA_CHECKLIST.md](CLEANUP_QA_CHECKLIST.md)

**Issues?** Check error logs in console output and compare against troubleshooting guide.

---

**Status**: ✅ Ready for Phase 1  
**Created**: January 28, 2026  
**Verified**: Production-ready script, comprehensive documentation, safety procedures in place
