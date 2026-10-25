# Task 1.3: Implement password reset (forgot/reset)

**Files:**
- Create: `resources/views/auth/forgot-password.blade.php`
- Create: `resources/views/auth/reset-password.blade.php`
- Modify: `routes/web.php` (add password reset routes)
- Test: `tests/Feature/PasswordResetTest.php`

**Interfaces:**
- Consumes: `password_reset_tokens` table, `User` model
- Produces: POST `/forgot-password`, POST `/reset-password`

- [ ] **Step 1: Write failing test for forgot password flow**
- [ ] **Step 2: Add routes using `PasswordResetLinkController` + `NewPasswordController`**
- [ ] **Step 3: Create views with animations**
- [ ] **Step 4: Configure mail driver (log for dev, SMTP for prod)**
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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-1.3-report.md`

Your report must contain:
1. Commits made (hash range)
2. Test summary (command run, output)
3. Any concerns or deviations from the brief
4. Self-review findings (if any)

Return only status, commits, one-line test summary, and concerns.