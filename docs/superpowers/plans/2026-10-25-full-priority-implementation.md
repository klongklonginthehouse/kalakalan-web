# Full Priority Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement all 10 priority items from the security/functional/polish audit: email verification + password reset, rate limiting, listing edit/delete by owner, user profile page, Form Requests + Policies, notifications, tests, PWA basics, search improvements, admin dashboard fixes.

**Architecture:** Each priority is a self-contained vertical slice. We use Laravel's built-in features (email verification, password reset, rate limiting, policies, notifications, Scout) where possible. Tasks follow TDD: write failing test, implement minimal code, verify pass. Files modified per task are minimal and focused.

**Tech Stack:** Laravel 11, PHP 8.3, SQLite (dev) / Postgres (prod), Tailwind CSS, Vite, Laravel Scout (Meilisearch driver for search), Laravel Notifications, Laravel Policies, PWA (service worker + manifest).

**Spec:** This plan itself is the spec — each task defines exact interfaces and test assertions.

---

## Global Constraints

- PHP 8.3+ syntax only
- Laravel 11 conventions (no Facades in tests where helpers exist)
- Tailwind CSS via Vite; no new CSS framework
- No new Composer packages unless explicitly required (Scout, Meilisearch client)
- All routes named; controllers single-action where practical
- Tests use `RefreshDatabase` trait
- Animations use existing CSS custom properties (`--ease-out`, `--duration-base`, etc.)
- Reduced motion respected everywhere

---

## Review Focus

| Input / Condition | Expected Behavior | Pinned to Task |
|-------------------|-------------------|----------------|
| Unverified email attempts login | Redirected to verification notice, cannot access authenticated routes | Task 1.1 |
| Expired password reset token | Shows friendly error, not exception | Task 1.3 |
| 6+ login attempts in 1 minute | 429 response with `Retry-After` header | Task 2.1 |
| 6+ claim requests in 1 minute | 429 response, listing unchanged | Task 2.2 |
| Owner edits listing after claim requested | 403/409, listing unchanged | Task 3.2 |
| Non-owner tries to edit/delete | 403 | Task 4.2 (Policy) |
| Claim request email not sent | Queue job failed, listing status still `requested` | Task 6.1 |
| Search with diacritics/typos | Returns relevant results (Meilisearch typo tolerance) | Task 9.2 |
| Admin dashboard 100 users | < 50 queries (eager loading) | Task 10.1 |
| Offline page load | Shows cached shell, queues mutations | Task 8.2 |

---

## Task 1: Email Verification + Password Reset

### Task 1.1: Implement `MustVerifyEmail` on User model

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

### Task 1.2: Add email verification routes + views

**Files:**
- Create: `resources/views/auth/verify-email.blade.php`
- Create: `resources/views/auth/verify.blade.php` (success page)
- Modify: `routes/web.php` (add `Auth::routes(['verify' => true])` equivalent)
- Test: `tests/Feature/EmailVerificationTest.php`

**Interfaces:**
- Consumes: User model with `MustVerifyEmail`
- Produces: GET `/email/verify/{id}/{hash}`, POST `/email/verification-notification`

- [ ] **Step 1: Write failing test for verification link**
- [ ] **Step 2: Add routes in `routes/web.php` using `EmailVerificationController`**
- [ ] **Step 3: Create verification views with animations (`page-enter`, `btn-interactive`)**
- [ ] **Step 4: Run test to verify it passes**
- [ ] **Step 5: Commit**

### Task 1.3: Implement password reset (forgot/reset)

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

## Task 2: Rate Limiting

### Task 2.1: Rate limit login + register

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

### Task 2.2: Rate limit claim requests

**Files:**
- Modify: `bootstrap/app.php` (add claim limiter)
- Modify: `routes/web.php` (apply to claim route)
- Test: `tests/Feature/RateLimitTest.php`

**Interfaces:**
- Consumes: `RateLimiter`
- Produces: `throttle:claim` middleware

- [ ] **Step 1: Write failing test — 6 claims in 60s returns 429**
- [ ] **Step 2: Define limiter keyed by user ID + IP**
- [ ] **Step 3: Apply to `listings.claim` route**
- [ ] **Step 4: Run test to verify it passes**
- [ ] **Step 5: Commit**

---

## Task 3: Listing Edit/Delete by Owner

### Task 3.1: Add edit/delete routes + controller methods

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

### Task 3.2: Prevent edit/delete after claim requested

**Files:**
- Modify: `app/Http/Controllers/ListingEditController.php`
- Modify: `app/Http/Controllers/ListingDeleteController.php`
- Test: `tests/Feature/ListingEditDeleteTest.php`

**Interfaces:**
- Consumes: `Listing` status field
- Produces: 409 response if status !== `available`

- [ ] **Step 1: Write failing test — edit fails when status is `requested`**
- [ ] **Step 2: Add status check in controllers (abort 409)**
- [ ] **Step 3: Run test to verify it passes**
- [ ] **Step 4: Commit**

---

## Task 4: User Profile Page + Form Requests + Policies

### Task 4.1: Create profile page (my listings, my claims, settings)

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

### Task 4.2: Extract Form Requests

**Files:**
- Create: `app/Http/Requests/StoreListingRequest.php`
- Create: `app/Http/Requests/UpdateListingRequest.php`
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

### Task 4.3: Create ListingPolicy

**Files:**
- Create: `app/Policies/ListingPolicy.php`
- Modify: `bootstrap/providers.php` (register policy)
- Modify: Controllers to use `$this->authorize()`
- Test: `tests/Feature/ListingPolicyTest.php`

**Interfaces:**
- Consumes: `User`, `Listing`
- Produces: `view`, `update`, `delete`, `claim`, `accept`, `decline`, `complete` methods

- [ ] **Step 1: Write failing test — non-owner cannot update**
- [ ] **Step 2: Implement policy methods**
- [ ] **Step 3: Register in `AuthServiceProvider` (or `bootstrap/providers.php`)**
- [ ] **Step 4: Replace `abort_unless` in controllers with `$this->authorize()`**
- [ ] **Step 5: Run test to verify it passes**
- [ ] **Step 6: Commit**

---

## Task 5: Notifications (Email on Claim/Accept/Decline)

### Task 5.1: Create notification classes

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

### Task 5.2: Dispatch notifications in controllers

**Files:**
- Modify: `app/Http/Controllers/ListingController.php` (claim, accept, decline, complete)
- Test: `tests/Feature/NotificationTest.php`

**Interfaces:**
- Consumes: Notification classes
- Produces: `$user->notify()` calls

- [ ] **Step 1: Write failing test — accept claim triggers email to requester**
- [ ] **Step 2: Add `$listing->user->notify(new ClaimAccepted($listing))` etc.**
- [ ] **Step 3: Run test to verify it passes**
- [ ] **Step 4: Commit**

### Task 5.3: Add notification dropdown in header

**Files:**
- Modify: `resources/views/layouts/app.blade.php`
- Create: `resources/views/components/notification-dropdown.blade.php`
- Test: `tests/Feature/NotificationTest.php`

**Interfaces:**
- Consumes: `auth()->user()->unreadNotifications`
- Produces: Bell icon with count, dropdown list

- [ ] **Step 1: Write failing test — unread count shows in header**
- [ ] **Step 2: Add notification dropdown with animations**
- [ ] **Step 3: Mark as read on click (AJAX or full page)**
- [ ] **Step 4: Run test to verify it passes**
- [ ] **Step 5: Commit**

---

## Task 6: Tests (Coverage)

### Task 6.1: Auth tests (register, login, logout, verification, password reset)

**Files:**
- Create: `tests/Feature/AuthTest.php`
- Test: All auth flows

- [ ] **Step 1: Write tests for each auth endpoint**
- [ ] **Step 2: Run tests to verify all pass**
- [ ] **Step 3: Commit**

### Task 6.2: Listing CRUD tests

**Files:**
- Create: `tests/Feature/ListingCrudTest.php`
- Test: Create, read, update, delete, claim flow

- [ ] **Step 1: Write tests for listing lifecycle**
- [ ] **Step 2: Run tests to verify all pass**
- [ ] **Step 3: Commit**

### Task 6.3: Admin tests

**Files:**
- Create: `tests/Feature/AdminTest.php`
- Test: Dashboard stats, user verification, listing deletion

- [ ] **Step 1: Write tests for admin endpoints**
- [ ] **Step 2: Run tests to verify all pass**
- [ ] **Step 3: Commit**

### Task 6.4: Policy tests

**Files:**
- Create: `tests/Feature/ListingPolicyTest.php`
- Test: Each policy method with various user/listing combinations

- [ ] **Step 1: Write tests for policy**
- [ ] **Step 2: Run tests to verify all pass**
- [ ] **Step 3: Commit**

---

## Task 7: PWA Basics

### Task 7.1: Create web manifest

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

### Task 7.2: Create service worker (offline shell + cache strategies)

**Files:**
- Create: `public/sw.js`
- Create: `resources/js/pwa.js` (registration)
- Modify: `resources/js/app.js` (import pwa.js)
- Modify: `vite.config.js` (copy sw.js to public)
- Test: Manual verification (DevTools Application tab)

**Interfaces:**
- Consumes: Vite build output, static assets
- Produces: Registered SW, cached shell, network-first for API

- [ ] **Step 1: Write service worker with `install` (cache shell), `fetch` (stale-while-revalidate for assets, network-first for API)**
- [ ] **Step 2: Add registration script**
- [ ] **Step 3: Configure Vite to copy sw.js**
- [ ] **Step 4: Test offline: disconnect network, reload — shell loads, API calls queue**
- [ ] **Step 5: Commit**

---

## Task 8: Search Improvements (Laravel Scout + Meilisearch)

### Task 8.1: Install and configure Scout

**Files:**
- Modify: `composer.json` (require `laravel/scout`, `meilisearch/meilisearch-php`)
- Create: `config/scout.php` (publish)
- Modify: `app/Models/Listing.php` (add `Searchable` trait, `toSearchableArray()`)
- Modify: `.env.example` (add MEILISEARCH_HOST, MEILISEARCH_KEY)
- Test: `tests/Feature/SearchTest.php`

**Interfaces:**
- Consumes: Meilisearch instance
- Produces: Searchable Listing model

- [ ] **Step 1: Write failing test — search returns results via Scout**
- [ ] **Step 2: Install packages: `composer require laravel/scout meilisearch/meilisearch-php`**
- [ ] **Step 3: Publish config, add `Searchable` trait to Listing**
- [ ] **Step 4: Define `toSearchableArray()` with title, description, category, location, status**
- [ ] **Step 5: Run `php artisan scout:import` in test setup**
- [ ] **Step 6: Run test to verify it passes**
- [ ] **Step 7: Commit**

### Task 8.2: Update search endpoint to use Scout

**Files:**
- Modify: `app/Http/Controllers/ListingController.php` (index method)
- Test: `tests/Feature/SearchTest.php`

**Interfaces:**
- Consumes: `Listing::search()`
- Produces: Paginated search results

- [ ] **Step 1: Write failing test — search uses Meilisearch (typo tolerance)**
- [ ] **Step 2: Replace `->search($term)` scope with `Listing::search($term)->paginate()`**
- [ ] **Step 3: Keep category/status filters as Meilisearch filter**
- [ ] **Step 4: Run test to verify it passes**
- [ ] **Step 5: Commit**

---

## Task 9: Admin Dashboard Fixes

### Task 9.1: Fix N+1 queries in admin dashboard

**Files:**
- Modify: `app/Http/Controllers/AdminController.php`
- Test: `tests/Feature/AdminTest.php` (query count assertion)

**Interfaces:**
- Consumes: `User` with `listings_count`, `claims_count`; `Listing` with `user`, `claimer`
- Produces: Eager-loaded queries

- [ ] **Step 1: Write failing test — admin dashboard < 50 queries for 100 users + 100 listings**
- [ ] **Step 2: Add `withCount(['listings', 'claims'])` to User query**
- [ ] **Step 3: Add `with(['user', 'claimer'])` to Listing query**
- [ ] **Step 4: Run test to verify query count**
- [ ] **Step 5: Commit**

### Task 9.2: Add CSV export for listings

**Files:**
- Create: `app/Http/Controllers/AdminExportController.php`
- Modify: `routes/web.php`
- Modify: `resources/views/admin/dashboard.blade.php` (add export button)
- Test: `tests/Feature/AdminTest.php`

**Interfaces:**
- Consumes: `Listing` query
- Produces: CSV download

- [ ] **Step 1: Write failing test — export returns CSV with correct headers**
- [ ] **Step 2: Create export controller using `League\Csv` or manual output**
- [ ] **Step 3: Add route + button in dashboard**
- [ ] **Step 4: Run test to verify it passes**
- [ ] **Step 5: Commit**

---

## Execution Order & Dependencies

```
Task 1 (Email/Password) ──┐
Task 2 (Rate Limiting)    ├── Independent, can run in parallel
Task 3 (Edit/Delete)      │
Task 4 (Profile/Policies) ├──── Requires Task 3 routes
Task 5 (Notifications)    ├──── Requires Task 1 (verified users), Task 4 (policies)
Task 6 (Tests)            ├── Covers all above
Task 7 (PWA)              ├── Independent
Task 8 (Scout/Search)     ├── Independent
Task 9 (Admin Fixes)      └──── Requires Task 4 (policies for auth)
```

**Recommended execution:** Subagent-driven for Tasks 1-5 (high dependency), Native for Tasks 6-9.

---

**Plan complete.** Please review. Which execution approach?

- **Subagent-driven** — Fresh context per task, independent review. Recommended for Tasks 1-5 (security-critical, many interfaces).
- **Native** — I implement all in this session, one review at end. Faster for Tasks 6-9.