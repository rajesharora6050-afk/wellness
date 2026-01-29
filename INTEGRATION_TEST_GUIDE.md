# Quick Test Guide - Hierarchy Integration

**Date**: January 28, 2026  
**Ready**: Testing and deployment

---

## Before You Deploy

Run these tests to verify everything works:

---

## Test 1: Legacy URL (Backward Compatibility)

```
URL: /article.php?article=ankle-sprain-grade-1

Expected Result:
- Full article loads
- No breadcrumbs shown
- Article renders normally
- Status: 200 OK
```

**Why**: Ensures existing URLs still work

---

## Test 2: Hierarchy URL - Full Article

```
URL: /injuries-conditions/ankle/?article=ankle-sprain-grade-1

Expected Result:
- Full article loads
- Breadcrumbs shown above article:
  "Injuries & Conditions > Ankle"
- Status: 200 OK
```

**Why**: Verifies hierarchy URL parsing works

---

## Test 3: Hierarchy URL - Specific Section

```
URL: /injuries-conditions/ankle/anatomy/?article=ankle-sprain-grade-1

Expected Result:
- ONLY the Anatomy section renders
- NOT the full article
- Breadcrumbs shown: "Injuries & Conditions > Ankle > Anatomy"
- Section starts with <h2> heading
- Status: 200 OK
```

**Why**: Tests section extraction logic

---

## Test 4: Hierarchy URL - Another Section

```
URL: /injuries-conditions/ankle/exercises/?article=ankle-sprain-grade-1

Expected Result:
- ONLY the Exercises section renders
- Breadcrumbs: "Injuries & Conditions > Ankle > Exercises"
- Status: 200 OK
```

**Why**: Verifies multiple sections work

---

## Test 5: Invalid Section (Error Handling)

```
URL: /injuries-conditions/ankle/nonexistent/?article=ankle-sprain-grade-1

Expected Result:
- Error message: "Section not found in article"
- Status: 404 Not Found
- Page shows alert
```

**Why**: Tests error handling

---

## Test 6: Different Subcategory

```
URL: /injuries-conditions/knee/treatment/?article=knee-acl-tear

Expected Result:
- Treatment section from knee article loads
- Breadcrumbs: "Injuries & Conditions > Knee > Treatment"
- Status: 200 OK
```

**Why**: Tests other subcategories work

---

## Test 7: No Article Parameter

```
URL: /article.php (no parameters)

Expected Result:
- First article loads
- No errors
- Status: 200 OK
```

**Why**: Ensures fallback works

---

## Test 8: Browser Console

```
Open browser Developer Tools (F12)
Go to Console tab

Expected Result:
- NO red errors
- NO 404s for resources
- NO PHP warnings
```

**Why**: Verify clean execution

---

## Checklist

Use this to verify deployment:

### Functionality
- [ ] Legacy URL works: `/article.php?article=ankle-sprain-grade-1`
- [ ] Hierarchy URL works: `/injuries-conditions/ankle/?article=ankle-sprain-grade-1`
- [ ] Section extraction works: `/injuries-conditions/ankle/anatomy/?article=ankle-sprain-grade-1`
- [ ] Section shows ONLY that section (not full article)
- [ ] Invalid section shows error message
- [ ] Breadcrumbs display correctly

### Appearance
- [ ] Breadcrumbs render above article
- [ ] Breadcrumb links are styled in teal (#0d9488)
- [ ] Current section is bold
- [ ] Chevron separators display
- [ ] No layout shifts
- [ ] Mobile responsive

### Performance
- [ ] Page loads quickly
- [ ] No lag or hangs
- [ ] No excessive memory usage
- [ ] Smooth scrolling

### Errors
- [ ] No PHP warnings in browser console
- [ ] No 404 errors for resources
- [ ] No JavaScript errors
- [ ] Error page displays correctly for invalid input

---

## If Something Breaks

### Issue: Blank page
**Solution**: Check PHP error logs
```bash
tail -f /var/log/apache2/error.log
# or check XAMPP logs
```

### Issue: "Section not found" on valid section
**Solution**: Article heading patterns may not match
- Open article HTML in content-source/
- Search for the section heading
- Verify it matches configured patterns
- Example: "Anatomy", "Anatomical", "Structure"

### Issue: Breadcrumbs not showing
**Solution**: Check $is_hierarchy_view flag
- Verify parseHierarchyUrl() returns valid array
- Check URL format: /injuries-conditions/ankle/anatomy/
- Ensure section is specified in URL

### Issue: Old URLs broken
**Solution**: Restore backup
```bash
copy article.php.backup article.php
```

---

## Quick Test URLs (Copy & Paste)

### Test 1: Legacy
```
http://localhost/wellspring-library/article.php?article=ankle-sprain-grade-1
```

### Test 2: Hierarchy Full
```
http://localhost/wellspring-library/injuries-conditions/ankle/?article=ankle-sprain-grade-1
```

### Test 3: Hierarchy Section
```
http://localhost/wellspring-library/injuries-conditions/ankle/anatomy/?article=ankle-sprain-grade-1
```

### Test 4: Different Section
```
http://localhost/wellspring-library/injuries-conditions/ankle/exercises/?article=ankle-sprain-grade-1
```

### Test 5: Invalid Section
```
http://localhost/wellspring-library/injuries-conditions/ankle/nonexistent/?article=ankle-sprain-grade-1
```

---

## Available Sections

These are configured and ready to test:

```
/injuries-conditions/ankle/overview/
/injuries-conditions/ankle/anatomy/
/injuries-conditions/ankle/issues/
/injuries-conditions/ankle/diagnosis/
/injuries-conditions/ankle/treatment/
/injuries-conditions/ankle/surgery/
/injuries-conditions/ankle/exercises/
/injuries-conditions/ankle/prevention/
/injuries-conditions/ankle/faqs/
```

Also works for: `knee`, `hip`, `foot`, `lower-back`, `mid-back`, `upper-back-neck`, `shoulder`, `elbow`, `wrist`, `hand`, `arthritis`, `fibromyalgia`, `tendonitis`

---

## Section Heading Patterns

These headings will match each section:

```
Overview:      "Overview", "Introduction", "About"
Anatomy:       "Anatomy", "Anatomical", "Structure", "Involved"
Issues:        "Symptoms", "Issues", "Conditions", "Problems", "Signs"
Diagnosis:     "Diagnosis", "Diagnostic", "Testing", "Tests"
Treatment:     "Treatment", "Treatments", "Management", "Care"
Surgery:       "Surgery", "Surgical", "Operation", "Procedures"
Exercises:     "Exercises", "Exercise", "Rehabilitation", "Rehab", "Recovery"
Prevention:    "Prevention", "Prevent", "Preventive"
FAQs:          "FAQ", "Frequently Asked", "Questions"
```

**Case-insensitive and pattern-matched.**

---

## Expected Behavior Summary

| URL | Result | Breadcrumbs |
|-----|--------|------------|
| `?article=ankle-sprain` | Full article | None (legacy) |
| `/injuries-conditions/ankle/?article=...` | Full article | Injuries & Conditions > Ankle |
| `/injuries-conditions/ankle/anatomy/?article=...` | Anatomy section ONLY | Injuries & Conditions > Ankle > Anatomy |
| `/injuries-conditions/ankle/nonexistent/?article=...` | Error message | None |

---

## Success = Green Light ✅

When you see ALL of these working, deployment is safe:

1. ✅ Legacy URLs work unchanged
2. ✅ Hierarchy URLs work with full article
3. ✅ Section extraction works (shows only that section)
4. ✅ Breadcrumbs display properly
5. ✅ Invalid sections show friendly errors
6. ✅ No JavaScript/PHP errors in console
7. ✅ No layout issues or styling problems
8. ✅ Mobile responsive

---

**Ready?** Deploy to production with confidence.

**Questions?** Check INTEGRATION_COMPLETE.md for detailed info.
