# Task 7.1: Create web manifest

**Files:**
- Create: `public/manifest.json`
- Modify: `resources/views/layouts/app.blade.php` (add manifest link)
- Test: Manual verification (Lighthouse PWA audit)

**Interfaces:**
- Consumes: App name, icons, colors
- Produces: Valid manifest.json

- [ ] **Step 1: Create manifest with name, short_name, icons, theme_color, background_color, display: standalone**
- [ ] **Step 2: Add `<link rel="manifest" href="/manifest.json">` to layout**
- [ ] **Step 3: Generate icons (192x192, 512x512) from brand logo**
- [ ] **Step 4: Verify with Lighthouse**
- [ ] **Step 5: Commit**

---

## Global Constraints (from plan)

- PHP 8.3+ syntax only
- Laravel 11 conventions (no Facades in tests where helpers exist)
- Tailwind CSS via Vite; no new CSS framework
- No new Composer packages unless explicitly required
- All routes named; controllers single-action where practical
- Tests use `RefreshDatabase` trait
- Animations use existing CSS custom properties (`--ease-out`, `--duration-base`, etc.)
- Reduced motion respected everywhere

## Report File

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-7.1-report.md`