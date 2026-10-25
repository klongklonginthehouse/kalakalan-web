# Task 5.1: Create notification classes

**Files:**
- Create: `app/Notifications/ClaimRequested.php`
- Create: `app/Notifications/ClaimAccepted.php`
- Create: `app/Notifications/ClaimDeclined.php`
- Create: `app/Notifications/ListingCompleted.php`
- Test: `tests/Feature/NotificationTest.php`

**Interfaces:**
- Consumes: `Listing`, `User` (recipient)
- Produces: `toMail()`, `toArray()` (for database notifications)

- [ ] **Step 1: Write failing test — claim request sends email to poster**
- [ ] **Step 2: Create notification classes with markdown mail templates**
- [ ] **Step 3: Add `via()` returning `['mail', 'database']`**
- [ ] **Step 4: Run test to verify it passes**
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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-5.1-report.md`