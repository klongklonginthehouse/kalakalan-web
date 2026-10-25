# Task 7.2: Create service worker (offline shell + cache strategies)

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

Write your full report to: `.superpowers/sdd/2026-10-25-full-priority-implementation/task-7.2-report.md`