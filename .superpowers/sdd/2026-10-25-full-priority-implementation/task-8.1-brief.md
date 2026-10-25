# Task 8.1: Install and configure Scout

**Files:**
- Modify: `composer.json` (require `laravel/scout`)
- Create: `config/scout.php` (publish)
- Modify: `app/Models/Listing.php` (add `Searchable` trait, `toSearchableArray()`)
- Modify: `.env.example` (add SCOUT_DRIVER)
- Test: `tests/Feature/SearchTest.php`

**Interfaces:**
- Consumes: Meilisearch instance (or database driver)
- Produces: Searchable Listing model

- [ ] **Step 1: Write failing test — search returns results via Scout**
- [ ] **Step 2: Install packages: `composer require laravel/scout`**
- [ ] **Step 3: Publish config, add `Searchable` trait to Listing**
- [ ] **Step 4: Define `toSearchableArray()` with title, description, category, location, status**
- [ ] **Step 5: Run `php artisan scout:import` in test setup**
- [ ] **Step 6: Run test to verify it passes**
- [ ] **Step 7: Commit**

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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-8.1-report.md`