# Deployment Checklist

**Hierarchy Integration into article.php**  
**Date**: January 28, 2026

---

## PRE-DEPLOYMENT

### Step 1: Backup Current System
- [ ] Backup `article.php`
  ```bash
  copy article.php article.php.backup.2026-01-28
  ```
- [ ] Backup `hierarchy-config.php` location noted: `/wellspring-library/`
- [ ] Verify backups exist
- [ ] Document backup locations

### Step 2: Verify Files Exist
- [ ] `article.php` - Updated with hierarchy integration
- [ ] `hierarchy-config.php` - Configuration file exists and readable
- [ ] `article-index.php` - Mapping file exists
- [ ] `content-source/*.html` - Article files exist (1,883 files)
- [ ] All files have correct permissions (readable by web server)

### Step 3: Code Review
- [ ] Review all changes in INTEGRATION_CODE_REFERENCE.md
- [ ] Verify no breaking changes
- [ ] Check error handling
- [ ] Verify backward compatibility
- [ ] Confirm hierarchy-config.php is included correctly

### Step 4: Prepare Test Plan
- [ ] Create test URLs list
- [ ] Set up test environment
- [ ] Prepare browser dev tools for testing
- [ ] Document expected behavior

---

## TESTING (Before Going Live)

### Test Set 1: Legacy URLs (Backward Compatibility)
- [ ] Test: `article.php?article=ankle-sprain-grade-1`
  - Expected: Full article loads, no errors, no breadcrumbs
  - Status: ✓ Pass / ✗ Fail
  
- [ ] Test: `article.php` (no parameters)
  - Expected: First article loads
  - Status: ✓ Pass / ✗ Fail

### Test Set 2: Hierarchy URLs (3-Level Navigation)
- [ ] Test: `/injuries-conditions/ankle/?article=ankle-sprain-grade-1`
  - Expected: Full article + breadcrumbs showing
  - Breadcrumbs: "Injuries & Conditions > Ankle"
  - Status: ✓ Pass / ✗ Fail
  
- [ ] Test: `/injuries-conditions/ankle/anatomy/?article=ankle-sprain-grade-1`
  - Expected: ONLY Anatomy section, not full article
  - Breadcrumbs: "Injuries & Conditions > Ankle > Anatomy"
  - Status: ✓ Pass / ✗ Fail

### Test Set 3: Section Extraction
- [ ] Test: `/injuries-conditions/ankle/exercises/?article=ankle-sprain-grade-1`
  - Expected: ONLY Exercises section
  - Status: ✓ Pass / ✗ Fail
  
- [ ] Test: `/injuries-conditions/knee/treatment/?article=knee-acl-tear`
  - Expected: ONLY Treatment section from knee article
  - Status: ✓ Pass / ✗ Fail

### Test Set 4: Error Handling
- [ ] Test: `/injuries-conditions/ankle/nonexistent/?article=ankle-sprain-grade-1`
  - Expected: Error message "Section not found in article"
  - HTTP Status: 404
  - Status: ✓ Pass / ✗ Fail
  
- [ ] Test: `/injuries-conditions/ankle/?article=nonexistent`
  - Expected: Error message "Article not found in library"
  - Status: ✓ Pass / ✗ Fail

### Test Set 5: Breadcrumb Functionality
- [ ] Breadcrumbs render above article title: ✓ / ✗
- [ ] Links are styled correctly (teal color): ✓ / ✗
- [ ] Links are clickable: ✓ / ✗
- [ ] Current section is bold: ✓ / ✗
- [ ] Chevron separators display: ✓ / ✗
- [ ] Mobile responsive: ✓ / ✗

### Test Set 6: Rendering Quality
- [ ] No HTML tags in section output: ✓ / ✗
- [ ] No broken layout: ✓ / ✗
- [ ] Fonts render correctly: ✓ / ✗
- [ ] Images (if any) load correctly: ✓ / ✗
- [ ] Links within article work: ✓ / ✗

### Test Set 7: Browser Console (No Errors)
- [ ] Open DevTools (F12): ✓
- [ ] Go to Console tab: ✓
- [ ] No red error messages: ✓ / ✗
- [ ] No 404 resource errors: ✓ / ✗
- [ ] No PHP warnings: ✓ / ✗

### Test Set 8: Performance
- [ ] Page loads quickly (<1 second): ✓ / ✗
- [ ] No lag or hangs: ✓ / ✗
- [ ] No excessive memory usage: ✓ / ✗
- [ ] Smooth interactions: ✓ / ✗

### Test Set 9: Cross-Browser
- [ ] Chrome: ✓ / ✗
- [ ] Firefox: ✓ / ✗
- [ ] Safari: ✓ / ✗
- [ ] Edge: ✓ / ✗

### Test Set 10: Mobile
- [ ] Mobile breadcrumbs readable: ✓ / ✗
- [ ] No horizontal scroll: ✓ / ✗
- [ ] Touch-friendly links: ✓ / ✗
- [ ] Responsive layout: ✓ / ✗

---

## Issues Found During Testing

| Issue | Severity | Solution | Resolved |
|-------|----------|----------|----------|
| | | | |
| | | | |
| | | | |

---

## DEPLOYMENT

### Step 1: Schedule
- [ ] Deployment scheduled for: _____________ (date/time)
- [ ] Maintenance window: _____________ (duration)
- [ ] Notify stakeholders: ✓ / ✗

### Step 2: Final Verification
- [ ] All tests passed: ✓ / ✗
- [ ] No critical issues remain: ✓ / ✗
- [ ] Team approval obtained: ✓ / ✗
- [ ] Backup verified and accessible: ✓ / ✗

### Step 3: Deploy to Production
- [ ] Copy updated article.php to production
- [ ] Verify file permissions
- [ ] Clear any cached files
- [ ] Verify website loads without errors

### Step 4: Post-Deployment Verification
- [ ] Test legacy URL: `/article.php?article=ankle-sprain-grade-1` ✓ / ✗
- [ ] Test hierarchy URL: `/injuries-conditions/ankle/anatomy/?article=ankle-sprain-grade-1` ✓ / ✗
- [ ] Check error logs for warnings: ✓ / ✗
- [ ] Monitor page load times: ✓ / ✗
- [ ] Check user feedback/reports: ✓ / ✗

---

## MONITORING (First 24 Hours)

### Hour 1 (Immediate)
- [ ] Website accessible: ✓ / ✗
- [ ] No 404 errors: ✓ / ✗
- [ ] No PHP errors: ✓ / ✗
- [ ] Sidebar still works: ✓ / ✗

### Hour 4
- [ ] Monitor error logs: ✓ / ✗
- [ ] Check page load times: ✓ / ✗
- [ ] Spot check random articles: ✓ / ✗
- [ ] Verify breadcrumbs work: ✓ / ✗

### Hour 12
- [ ] No issues reported: ✓ / ✗
- [ ] System performance normal: ✓ / ✗
- [ ] All test URLs still work: ✓ / ✗

### Hour 24
- [ ] Full day stable: ✓ / ✗
- [ ] Close monitoring period: ✓ / ✗
- [ ] Document any issues: ✓ / ✗

---

## ROLLBACK PROCEDURE (If Issues Found)

### If Critical Issue Found
1. Stop traffic to article.php
2. Restore backup:
   ```bash
   copy article.php.backup.2026-01-28 article.php
   ```
3. Verify website loads
4. Document issue
5. Investigate and fix
6. Retry deployment

---

## SIGN-OFF

### Pre-Deployment
- Reviewed by: _________________ Date: _______
- Tested by: _________________ Date: _______
- Approved by: _________________ Date: _______

### Post-Deployment
- Deployed by: _________________ Date: _______
- Verified by: _________________ Date: _______
- Approved by: _________________ Date: _______

---

## DOCUMENTATION

### Links to Reference
- Integration Summary: `INTEGRATION_COMPLETE.md`
- Code Changes: `INTEGRATION_CODE_REFERENCE.md`
- Test Guide: `INTEGRATION_TEST_GUIDE.md`
- Hierarchy Documentation: `HIERARCHY_IMPLEMENTATION.md`
- API Reference: `HIERARCHY_API_REFERENCE.md`

### Key Contacts
- Lead Developer: _________________
- System Admin: _________________
- Product Owner: _________________
- QA Lead: _________________

---

## NOTES

### What Changed
- ✅ article.php - Added hierarchy support
- ✅ No other files changed
- ✅ Fully backward compatible
- ✅ Zero breaking changes

### What's New
- ✅ 3-level URL support
- ✅ Section extraction
- ✅ Breadcrumb navigation
- ✅ Error handling

### What's Unchanged
- ✅ Legacy URLs still work
- ✅ Article index unchanged
- ✅ Content files unchanged
- ✅ Database unchanged
- ✅ Sidebar unchanged

---

## Post-Deployment Tasks (Optional)

- [ ] Update documentation links if needed
- [ ] Add breadcrumbs to sitemap if applicable
- [ ] Update search index if applicable
- [ ] Monitor analytics for hierarchy URL usage
- [ ] Plan sidebar 3-level navigation update (separate task)
- [ ] Plan URL rewriting for cleaner URLs (separate task)

---

**Status**: Ready for Deployment ✅

When all testing is complete and all items checked, you're ready to deploy to production.

