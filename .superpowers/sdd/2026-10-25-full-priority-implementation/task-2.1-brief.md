# Task 2.1: Rate limit login + register

**Files:**
- Modify: `bootstrap/app.php` (add rate limiter)
- Modify: `routes/web.php` (apply throttle middleware)
- Test: `tests/Feature/RateLimitTest.php`

**Interfaces:**
- Consumes: Laravel's `RateLimiter` facade
- Produces: `throttle:login` and `throttle:register` middleware

- [ ] **Step 1: Write failing test — 6 requests in 60s returns 429**

```php
public function test_login_rate_limited_after_5_attempts(): void
{
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login'), ['email' => 'test@test.com', 'password' => 'wrong'])
            ->assertStatus(302); // validation error, not 429
    }
    $this->post(route('login'), ['email' => 'test@test.com', 'password' => 'wrong'])
        ->assertStatus(429)
        ->assertHeader('Retry-After');
}
```

- [ ] **Step 2: Define limiters in `bootstrap/app.php`**

```php
RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
RateLimiter::for('register', fn (Request $r) => Limit::perMinute(3)->by($r->ip()));
```

- [ ] **Step 3: Apply middleware to login/register routes**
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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-2.1-report.md`