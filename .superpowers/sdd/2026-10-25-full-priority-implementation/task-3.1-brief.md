# Task 3.1: Add edit/delete routes + controller methods

**Files:**
- Create: `app/Http/Controllers/ListingEditController.php`
- Create: `app/Http/Controllers/ListingDeleteController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/ListingEditDeleteTest.php`

**Interfaces:**
- Consumes: `Listing` model, `ListingPolicy` (later)
- Produces: GET `/listings/{listing}/edit`, PUT `/listings/{listing}`, DELETE `/listings/{listing}`

- [ ] **Step 1: Write failing test — owner can edit title**
- [ ] **Step 2: Create single-action controllers**
- [ ] **Step 3: Add routes with `auth` middleware**
- [ ] **Step 4: Create edit view (reuse create view partials)**
- [ ] **Step 5: Run test to verify it passes**
- [ ] **Step 6: Commit**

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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-3.1-report.md`