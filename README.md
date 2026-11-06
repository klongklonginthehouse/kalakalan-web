# Kalakalan — Laravel version

This is the application-specific code for Kalakalan (routes, models, controllers, migrations,
views, config). Drop it into a fresh Laravel install — it isn't a full skeleton itself (no
`vendor/`), since that has to come from Composer on your machine.

This version implements the four modules from the project proposal:

| Module | What's here |
|---|---|
| **Auth & Profiles** | Register/login/logout, `role` (Resident / Junk Shop / School-NGO / Admin), `location`, and an `is_verified` flag an admin can toggle. |
| **Marketplace / Material Catalog** | Post creation, category tags, structured **weight tags** (`quantity_value` + `quantity_unit`: kg/pcs/sack/box), an optional **photo upload**, and a search bar over title + description. |
| **Transactions / Claim & Logistics** | Claim a listing with a proposed **pickup date/time**, release a claim, and the poster confirms handover ("Mark as picked up"), which moves the listing to `completed`. |
| **Dashboard / Admin & Analytics** | `/admin` route (admin role only): total kg diverted, listings by category, user list with verify/unverify, listing moderation (remove). |

## Setup

1. **Create a fresh Laravel app** (PHP 8.2+, Composer):
   ```bash
   composer create-project laravel/laravel kalakalan
   cd kalakalan
   ```

2. **Copy these files in**, overwriting where they already exist:
   ```
   app/Models/User.php                              → overwrite
   app/Models/Listing.php
   app/Providers/AppServiceProvider.php              → overwrite (adds the `admin` Gate)
   app/Http/Controllers/ListingController.php
   app/Http/Controllers/AdminController.php
   app/Http/Controllers/Auth/AuthController.php
   routes/web.php                                    → overwrite
   config/kalakalan.php
   database/migrations/2024_01_01_000000_create_listings_table.php
   database/migrations/2024_01_01_000001_add_role_and_verification_to_users_table.php
   database/migrations/2024_01_01_000002_add_photo_to_listings_table.php
   database/seeders/DatabaseSeeder.php                → overwrite
   resources/views/layouts/app.blade.php
   resources/views/listings/index.blade.php
   resources/views/listings/create.blade.php
   resources/views/auth/login.blade.php
   resources/views/auth/register.blade.php
   resources/views/components/listing-card.blade.php
   resources/views/admin/dashboard.blade.php
   ```

3. **Database** — SQLite is easiest to start:
   ```bash
   touch database/database.sqlite
   ```
   In `.env`: `DB_CONNECTION=sqlite` (remove/comment the other `DB_*` lines).

4. **Migrate and seed**:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   > If you'd already run `migrate` on an earlier copy of this project before this update, run
   > `php artisan migrate:fresh --seed` instead — the `listings` table's columns changed shape
   > (quantity is now a number + unit instead of free text, and there's a new `completed` status).

5. **Link storage** (needed for uploaded photos to be viewable in the browser):
   ```bash
   php artisan storage:link
   ```
   This creates a `public/storage` symlink pointing at `storage/app/public`, where uploaded photos are saved. Without this step, photo uploads will save fine but the images won't display.

6. **Run it**: `php artisan serve` → `http://localhost:8000`

### Demo logins (from the seeder, password is `password` for all)
- `jave@gmail.com` — Admin, can see `/admin`
- `nena@example.com` — Resident, email verified and approved
- `junkshop@example.com` — Junk Shop, **not yet verified** (so you can try the verify button)
- `school@example.com` — School/NGO, verified

## How the exchange lifecycle maps to the code

1. **Post Item** — `ListingController@store`, status starts `available`.
2. **Discover** — `ListingController@index`, filtered by category/status and now searchable by keyword.
3. **Reserve & Claim** — `ListingController@claim`: sets status to `claimed`, records `claimed_by` and a `scheduled_pickup_at` the claimant proposes on the card.
4. **Complete** — `ListingController@complete`: the *poster* confirms pickup happened, setting status to `completed` and `completed_at`. Only `completed` + `kg`-denominated listings count toward the "diverted" total shown on the homepage and admin dashboard — `pcs`/`sack`/`box` items aren't summed into a weight figure.

## Still not in here (reasonable next steps)

- **Smart Matching by proximity** — right now discovery is just category/status/keyword filters, not a distance-based match. Real proximity matching needs actual coordinates (geocode the `location` field, or add lat/lng inputs) plus a distance query — happy to add if you want map-based discovery.
- Real account verification workflow (currently it's just an admin-toggled flag — no ID upload or automated check).
- Tailwind is still loaded via CDN for zero-setup viewing; swap to a compiled build (Vite) before production.
