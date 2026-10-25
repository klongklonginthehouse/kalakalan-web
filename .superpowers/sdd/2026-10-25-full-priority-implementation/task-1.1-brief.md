# Task 1.1: Implement `MustVerifyEmail` on User model

**Files:**
- Modify: `app/Models/User.php:10-12`
- Test: `tests/Feature/EmailVerificationTest.php`

**Interfaces:**
- Consumes: —
- Produces: `User::implements(MustVerifyEmail::class)`

- [ ] **Step 1: Write failing test**

```php
// tests/Feature/EmailVerificationTest.php
public function test_unverified_user_cannot_access_authenticated_routes(): void
{
    $user = User::factory()->unverified()->create();
    $this->actingAs($user)->get(route('listings.create'))->assertRedirect(route('verification.notice'));
}
```

- [ ] **Step 2: Run test to verify it fails**
- [ ] **Step 3: Add `implements MustVerifyEmail` to User class**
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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-1.1-report.md`

Your report must contain:
1. Commits made (hash range)
2. Test summary (command run, output)
3. Any concerns or deviations from the brief
4. Self-review findings (if any)

Return only status, commits, one-line test summary, and concerns.