# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A standalone Laravel 13 app that lets anonymous visitors browse nurseries/plants and build a quote request ("bag") — it does not sell anything or process payments. It reads from the `nurseries` and `plants` tables of a separate, pre-existing "FloraNepal" application's database and layers its own quote-cart tables on top.

## Commands

```bash
# Install & first-time setup (creates .env, generates key, builds assets — do NOT migrate; see below)
composer run setup

# Local dev — runs php artisan serve + queue:listen + pail (log tailing) + vite, concurrently
composer run dev

# Run the full test suite (also clears config cache first)
composer run test
# equivalent to:
php artisan test

# Run a single test file / filter by name
php artisan test tests/Feature/BagTest.php
php artisan test --filter=test_name

# Lint / format PHP (Laravel Pint)
vendor/bin/pint

# Frontend
npm run dev      # Vite dev server
npm run build    # Production asset build
```

The test database is in-memory SQLite (`phpunit.xml`). Because there are no migrations here, `tests/TestCase.php` builds the schema from `tests/Support/TestSchema.php`. `SchemaDriftTest` compares it to the seller repo's quote_* migrations (found at `../floranepal` or `FLORANEPAL_SELLER_PATH`) and fails on any difference, or if the seller repo is missing; set `SKIP_SCHEMA_DRIFT=1` to skip. When the seller's quote_* schema changes, update `TestSchema` to match.

**Deploy order: seller first (`php artisan migrate` in the seller app), then buyer.** Never run `migrate` from this app. Before launch the shared DB is rebuilt with `migrate:fresh` from the seller repo, not migrated in place.

## Architecture

**Two data domains, deliberately kept apart:**

- `App\Models\Nursery` and `App\Models\Plant` are **read-only** mappings onto tables owned by the separate, pre-existing FloraNepal application (`nurseries`, `plants`). There are no migrations for these tables in this repo and none should ever be added — this app must never write to or alter their schema. `Plant` exposes an `effective_price` accessor (offer price wins over selling price if set).
- `QuoteCart` / `QuoteCartItem` / `QuoteInquiry` / `QuoteInquiryItem` / `User` (`quote_customers`) are this app's own models, but **the seller app owns every migration** (this app has none — never add one; `database/migrations/` is intentionally empty). Schema lives in `../floranepal/database/migrations/*quote_*`. `quote_cart_items.plant_id` deliberately has no foreign key constraint to `plants`, again to avoid coupling to the other app's schema.

**No authentication / no accounts.** There is a `User` model and Laravel's default auth scaffolding is present, but nothing in `routes/web.php` uses it. Instead, `App\Http\Middleware\ResolveQuoteCart` (registered globally on the `web` group in `bootstrap/app.php`) resolves each visitor's `QuoteCart` from a long-lived (~2 year) `quote_cart_token` cookie, creating one if absent, and stashes it on `$request->attributes->get('quoteCart')`. Losing the cookie loses the cart — this is an accepted tradeoff for zero-signup-friction anonymous use, not a bug to "fix" by adding accounts.

**Controllers are thin** and live directly under `app/Http/Controllers` (no nested namespaces):
- `HomeController` — featured nurseries / trending plants.
- `NurseryController` — search (`?q=`) + pagination (custom paginator view at `resources/views/pagination/floranepal.blade.php`) over nurseries; only nurseries with a non-null `user_id` are shown (filters out nurseries not yet "claimed" in the upstream app).
- `PlantController` — single plant show page.
- `BagController` — CRUD on the quote cart's items, keyed off the cookie-resolved cart, not a logged-in user.

**Dual response pattern in `BagController`:** the bag UI is a modal that fetches `/bag` and submits add/update/remove forms via `fetch` (AJAX), expecting back the `bag._content` partial to swap in directly. The same routes are also hit via plain full-page form submissions from nursery/plant listing pages, expecting a normal redirect-back with flash `status`. Every bag action branches on `$request->ajax()` to decide which of these two response shapes to return — preserve both paths when touching this controller.

**Ownership checks without users:** since bag items aren't tied to an account, `BagController::authorizeItem()` verifies ownership by comparing `$item->quote_cart_id` against the cart resolved from the current visitor's cookie (404s on mismatch), not via policies/gates.

## Inquiries and cancellation requests

`InquiryController` serves `/inquiries` (the customer's sent quotes; there is no separate detail page — each card shows the nursery, items, indicative total and status) and `POST /inquiries/{inquiry}/cancellation-request`.

**The buyer app may only REQUEST a cancellation.** The one write it makes to `quote_inquiries` after sending is `cancel_requested_at = now()` (Eloquent also bumps `updated_at`). It must never change `status`, `canceled_at`, `contacted_at` or any other inquiry column — the seller app owns all status transitions (pending → contacted/canceled, approve/decline of cancellation requests). Rules, enforced in `requestCancellation` inside `DB::transaction` + `lockForUpdate`:
- Only the owning customer: the inquiry is looked up with `where('user_id', <logged-in customer id>)`, so anyone else's is a 404 (`user_id` is the customer id; the column was deliberately not renamed).
- Allowed only when `QuoteInquiry::canRequestCancellation()` — status is pending or contacted AND `cancel_requested_at` is null. Otherwise nothing changes and the customer sees a friendly message. If the seller declines, the seller app clears `cancel_requested_at` and the customer may request again.
- The list shows the status badge (pending orange, contacted green, canceled red — same hues as the seller app) and "Cancellation requested, waiting for the nursery" while a request is open (`hasOpenCancellationRequest()`).
- Inquiry items display `plant_name` (a send-time snapshot), never `plant->name`: there is no FK, so the plant — or the nursery — may have been deleted.

## Frontend

Tailwind CSS v4 (via `@tailwindcss/vite`) + Vite, no JS framework — views are server-rendered Blade under `resources/views/`, with `bag/_content.blade.php` as the one fragment reused for both full-page and AJAX rendering (see above).

