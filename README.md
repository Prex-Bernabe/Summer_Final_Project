# SUBO HOTEL — Landing, Auth & Multi-Step Booking Wizard (Laravel)

This package drops into your existing Laravel app (the "james" project shown
in your VS Code explorer). It demonstrates:

- **A public landing page** that welcomes visitors and gates the booking
  flow behind sign-in — with login, registration, and forgot/reset-password.
- **Parameterized routing** — `/sales/step/{step}` (dynamic step number) and
  `/sales/{submission}/summary` (route-model-bound by ID).
- **Blade layouts** — a shared `layouts/app.blade.php` with `@yield`/`@extends`,
  reusable partials for the progress bar and alerts.
- **Complex validation** — dedicated Form Request classes per step, including
  cross-field rules (checkout-after-checkin, occupancy limits, signature must
  match guest name) and custom error messages.
- **Multiple file uploads** — ID document + payment proof + up to 5 optional
  supporting documents, all validated (mime type, size) and persisted.
- **Advanced feedback** — flash messages (success/warning/error), inline
  field-level errors, a live progress indicator, and a final itemized
  transaction summary/receipt.

## 1. Copy files into your project

Copy these into your existing Laravel app at the **same relative paths**:

```
app/Models/SalesSubmission.php
app/Models/SubmissionFile.php
app/Models/Category.php
app/Models/Product.php
app/Http/Requests/GuestInfoRequest.php
app/Http/Requests/BookingDetailsRequest.php
app/Http/Requests/DocumentsUploadRequest.php
app/Http/Requests/ReviewConfirmRequest.php
app/Http/Requests/LoginRequest.php
app/Http/Requests/RegisterRequest.php
app/Http/Requests/StoreCategoryRequest.php
app/Http/Requests/UpdateCategoryRequest.php
app/Http/Requests/StoreProductRequest.php
app/Http/Requests/UpdateProductRequest.php
app/Http/Controllers/SalesSubmissionController.php
app/Http/Controllers/AuthController.php
app/Http/Controllers/CategoryController.php
app/Http/Controllers/ProductController.php
app/Http/Controllers/AdminBookingController.php
app/Http/Middleware/EnsureUserIsAdmin.php
database/migrations/2026_07_13_000001_create_sales_submissions_table.php
database/migrations/2026_07_13_000002_create_submission_files_table.php
database/migrations/2026_07_13_000003_add_phone_to_users_table.php
database/migrations/2026_07_13_000004_add_user_id_to_sales_submissions_table.php
database/migrations/2026_07_14_000001_create_categories_table.php
database/migrations/2026_07_14_000002_create_products_table.php
database/migrations/2026_07_14_000003_add_role_to_users_table.php
database/migrations/2026_07_14_000004_add_approval_fields_to_sales_submissions_table.php
database/factories/CategoryFactory.php
database/factories/ProductFactory.php
database/seeders/CategorySeeder.php
database/seeders/ProductSeeder.php
database/seeders/AdminUserSeeder.php
database/seeders/DatabaseSeeder.php   (merge — see note in the file)
resources/views/layouts/app.blade.php
resources/views/partials/progress.blade.php
resources/views/partials/alerts.blade.php
resources/views/welcome.blade.php
resources/views/auth/login.blade.php
resources/views/auth/register.blade.php
resources/views/auth/forgot-password.blade.php
resources/views/auth/reset-password.blade.php
resources/views/sales/step1.blade.php
resources/views/sales/step2.blade.php
resources/views/sales/step3.blade.php
resources/views/sales/step4.blade.php
resources/views/sales/summary.blade.php
resources/views/categories/index.blade.php
resources/views/categories/create.blade.php
resources/views/categories/edit.blade.php
resources/views/categories/show.blade.php
resources/views/products/index.blade.php
resources/views/products/create.blade.php
resources/views/products/edit.blade.php
resources/views/products/show.blade.php
resources/views/admin/bookings/index.blade.php
resources/views/admin/bookings/show.blade.php
public/css/subo-hotel.css
```

## 2. Add the routes

Open `routes/web.php` and paste in the contents of **all four** route files
(don't overwrite your existing routes — just append these blocks).
Add `auth_web_routes.php` first, since it defines `/` (the landing page).

```
routes/auth_web_routes.php
routes/sales_web_routes.php
routes/catalog_web_routes.php
routes/admin_web_routes.php
```

> If your app already has a `/` route or its own `login`/`register` routes,
> remove the duplicates before merging so route names don't collide.

## 3. Update the `User` model

Add `phone` and `role` to the `$fillable` array in `app/Models/User.php` so
registration/seeding can save them, and add a tiny helper method:

```php
protected $fillable = [
    'name',
    'email',
    'phone',
    'role',
    'password',
];

public function isAdmin(): bool
{
    return $this->role === 'admin';
}

// Optional but handy — lets you do $user->salesSubmissions to see a
// guest's booking history.
public function salesSubmissions()
{
    return $this->hasMany(\App\Models\SalesSubmission::class);
}
```

## 4. Register the `admin` middleware alias

**Laravel 11+ (bootstrap/app.php):**

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
    ]);
})
```

**Laravel 10 and earlier (app/Http/Kernel.php):**

```php
protected $middlewareAliases = [
    // ...
    'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
];
```

## 5. Run migrations, seed, and link storage

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

`storage:link` is required — uploaded documents are saved to
`storage/app/public/sales_documents/...` and served via the `public/storage`
symlink so they're viewable/downloadable. Migrations run in filename/date
order, so the catalog, role, and approval-field migrations (dated
`2026_07_14_*`) will apply after the original booking-wizard migrations
automatically — no manual reordering needed.

Seeding creates:
- 8 categories (5 named + 3 random) and ~25 products via `CategorySeeder` /
  `ProductSeeder`, demonstrating the factory + `Category hasMany Product` /
  `Product belongsTo Category` relationship.
- One ready-to-use admin account via `AdminUserSeeder`:
  - **email:** `admin@subohotel.com`
  - **password:** `Admin@12345`

## 6. Try it out

Visit:

```
http://your-app.test/
```

**As a guest:**
1. `/` — Welcome / landing page
2. `/register` or `/login` — create an account or sign in
3. `/sales/start` → `/sales/step/1..4` — the booking wizard
4. `/sales/{id}/summary` — final transaction summary
5. `/categories` and `/products` — browse the add-on service catalog (any
   signed-in user can view; only admins see the create/edit/delete controls)

**As the hotel admin** (log in with the seeded admin account above — the
same `/login` form redirects admins straight to the dashboard instead of
the booking wizard):
6. `/admin/bookings` — every booking application, pending ones surfaced
   first, with counts and status filters
7. `/admin/bookings/{submission}` — review a single application in full,
   then **Accept** or **Reject** it (rejecting requires a short reason)
8. `/categories/create`, `/products/create`, and the edit/delete actions on
   every catalog page — full CRUD for managing the product catalog

## How it works

- The entire `sales.*` route group is wrapped in the `auth` middleware, so
  anyone who isn't signed in is redirected to `/login` and returned to their
  intended step after authenticating (`redirect()->intended(...)`).
- `AuthController` handles registration (auto-signs the guest in), login,
  logout, and forgot/reset-password using Laravel's built-in `Auth` facade
  and `Password` broker — no extra packages required. After a successful
  login it checks `role` and sends admins to `/admin/bookings` instead of
  the booking wizard.
- `SalesSubmissionController::start()` pre-fills Step 1 with the signed-in
  guest's name, email, and phone from their account.
- Every confirmed booking is saved with `user_id = auth()->id()` and starts
  with `approval_status = 'pending'` until an admin decides on it.
- Steps 1–3 are held in the session (`sales_wizard` array) until the guest
  confirms on Step 4 — nothing touches the database until then.
- Uploaded files are stored temporarily under `storage/app/sales_tmp/{uuid}`
  and only moved to permanent storage once the booking is confirmed, so
  abandoned wizards don't leave orphaned "real" documents behind.
- `SalesSubmissionController::showStep()` and `storeStep()` both accept a
  `{step}` route parameter and dispatch dynamically — a single pair of
  routes powers all four steps.
- Visiting a step out of order (e.g. jumping straight to step 3) redirects
  the guest back with a warning telling them exactly which step to finish
  first.
- Pricing (room rate × nights × rooms + add-ons + 12% VAT) is calculated by
  one shared method so the Step 4 preview and the final saved total can
  never drift apart.

### Product Catalog (Categories & Products)

- **Migrations** — `create_categories_table` and `create_products_table`
  build the schema; `products.category_id` is a foreign key with
  `cascadeOnDelete()`.
- **Eloquent relationships** — `Category::products()` is a `hasMany`,
  `Product::category()` is the inverse `belongsTo`. Try it in Tinker:
  ```php
  $c = App\Models\Category::first();
  $c->products;                 // all products in this category
  $p = App\Models\Product::first();
  $p->category->name;           // the category this product belongs to
  ```
- **Factories & Seeders** — `CategoryFactory`/`ProductFactory` generate
  realistic fake data with Faker; `CategorySeeder` seeds 5 named
  hotel-service categories plus 3 random ones, and `ProductSeeder` seeds a
  curated product per named category plus 3 random products per category
  via the factory (`php artisan db:seed --class=ProductSeeder` to re-run
  just this one).
- **Resource controllers** — `CategoryController` and `ProductController`
  implement all seven RESTful actions (`index, create, store, show, edit,
  update, destroy`) registered with `Route::resource(...)` in
  `catalog_web_routes.php`.
- **Route model binding** — both `{category}` and `{product}` route
  parameters resolve straight to model instances, bound by their `slug`
  (see `getRouteKeyName()` on each model) instead of the numeric id, e.g.
  `/products/60-minute-swedish-massage-4821`.
- **Access control** — browsing (`index`/`show`) only requires being signed
  in; creating/editing/deleting requires the `admin` role, enforced by the
  `EnsureUserIsAdmin` middleware.

### Admin booking approval

- A `role` column (`guest` default / `admin`) was added to `users` so the
  same login screen and session can serve both audiences.
- `sales_submissions` gained `approval_status` (`pending` / `accepted` /
  `rejected`), `reviewed_by`, `reviewed_at`, and `admin_notes` — purely
  additive columns, so no risky `ALTER ... MODIFY ENUM` was needed and the
  migration works the same on MySQL or SQLite.
- `AdminBookingController` lists, filters, and shows booking applications,
  and exposes `accept()` / `reject()` actions (`PATCH /admin/bookings/
  {submission}/accept|reject`) that update `approval_status`, `status`,
  `reviewed_by`, and `reviewed_at` in one call. Rejecting requires a short
  reason, stored in `admin_notes` and shown back to the admin later.
- The whole `/admin/*` route group is wrapped in `['auth', 'admin']`, so a
  signed-in guest who isn't staff gets a 403, not a silent redirect.

## Testing with Tinker

With the app fully wired up, `php artisan tinker` is the fastest way to
poke at the new relationships and CRUD without touching the browser:

```php
// Relationships
$category = App\Models\Category::where('name', 'Spa & Wellness')->first();
$category->products;                       // hasMany
$category->products()->count();

$product = App\Models\Product::first();
$product->category;                        // belongsTo
$product->category->name;

// CRUD via Eloquent (mirrors what the resource controllers do)
$new = App\Models\Category::create(['name' => 'Kids Club', 'description' => 'Supervised activities for younger guests.']);
$new->products()->create(['name' => 'Half-Day Kids Camp', 'price' => 1200, 'stock' => 10]);
$new->update(['description' => 'Updated description.']);
$new->delete();

// Admin booking workflow
$booking = App\Models\SalesSubmission::where('approval_status', 'pending')->first();
$booking->update(['approval_status' => 'accepted', 'status' => 'confirmed', 'reviewed_at' => now()]);

// Factories, straight from the console
App\Models\Category::factory()->count(3)->create();
App\Models\Product::factory()->count(5)->create(); // random category each time
```

## Notes / things you may want to customize

- Room prices, VAT rate, and add-on fees are constants at the top of
  `SalesSubmissionController` — easy to change.
- The phone validation regex currently expects PH mobile numbers
  (`09xxxxxxxxx` / `+639xxxxxxxxx`) — adjust if you need other formats.
- Password rules live in `RegisterRequest` (min 8 chars, mixed case, a
  number) — tune via `Illuminate\Validation\Rules\Password`.
- Forgot-password emails require `MAIL_*` to be configured in `.env`; until
  then, `Password::sendResetLink()` will still generate a token but no email
  will actually be delivered.
- Change the seeded admin's password immediately in a real deployment —
  `AdminUserSeeder` is meant for local/dev testing only.
- There's currently no self-service "become an admin" flow by design — grant
  the role via the seeder or `php artisan tinker` (`User::find($id)->update(['role' => 'admin'])`).
