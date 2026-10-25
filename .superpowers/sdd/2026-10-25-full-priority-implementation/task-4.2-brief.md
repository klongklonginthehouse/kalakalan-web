# Task 4.2: Extract Form Requests

**Files:**
- Create: `app/Http/Requests/StoreListingRequest.php`
- Create: `app/Http/Requests/ClaimListingRequest.php`
- Create: `app/Http/Requests/RegisterRequest.php`
- Create: `app/Http/Requests/LoginRequest.php`
- Modify: Controllers to use requests
- Test: Existing tests cover validation

**Interfaces:**
- Consumes: Validation rules from controllers
- Produces: Reusable request classes with `authorize()` + `rules()`

- [ ] **Step 1: Write failing test for one request (e.g., `StoreListingRequest`)**
- [ ] **Step 2: Extract all validation rules into request classes**
- [ ] **Step 3: Update controllers to type-hint requests**
- [ ] **Step 4: Run all tests to verify no regression**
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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-4.2-report.md`