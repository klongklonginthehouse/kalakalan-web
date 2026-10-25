# Task 4.1: Create profile page (my listings, my claims, settings)

**Files:**
- Create: `app/Http/Controllers/ProfileController.php`
- Create: `resources/views/profile/index.blade.php`
- Create: `resources/views/profile/partials/_my-listings.blade.php`
- Create: `resources/views/profile/partials/_my-claims.blade.php`
- Create: `resources/views/profile/partials/_settings.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/ProfileTest.php`

**Interfaces:**
- Consumes: `User` with `listings()`, `claims()` relationships
- Produces: GET `/profile`

- [ ] **Step 1: Write failing test — authenticated user sees their listings**
- [ ] **Step 2: Create controller with tabs (listings/claims/settings)**
- [ ] **Step 3: Build view with animations (`page-enter`, `card-interactive`)**
- [ ] **Step 4: Add edit profile form (name, location, password change)**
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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-4.1-report.md`