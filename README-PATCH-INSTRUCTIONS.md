# Catalog Image Cards — What changed & how to apply it

Base ko lang ito sa layout ng reference mo (image sa taas, pangalan + presyo,
maliit na detalye, tapos dalawang button sa ilalim), pero ginamit ko yung
kulay/fonts ng SUBO HOTEL mo (jade/brass/ivory) para bagay pa rin sa buong site.
Wala akong ginalaw na ibang feature — dagdag lang ang mga sumusunod.

## 1. Files sa package na ito

```
database/migrations/2025_01_01_000001_add_image_column_to_categories_and_products_tables.php   → BAGO
resources/views/partials/product-card.blade.php                                                → BAGO (reusable card)
resources/views/categories/index.blade.php                                                      → PALIT (image tiles na ngayon)
resources/views/categories/show.blade.php                                                       → PALIT (image cards ng products sa loob)
resources/views/categories/create.blade.php                                                     → PALIT (dinagdagan ng photo field)
resources/views/categories/edit.blade.php                                                       → PALIT (dinagdagan ng photo field + preview)
resources/views/products/index.blade.php                                                        → PALIT (ito na yung "Catalog" page — image cards na)
resources/views/products/show.blade.php                                                         → PALIT (may image banner na sa taas)
resources/views/products/create.blade.php                                                       → PALIT (dinagdagan ng photo field)
resources/views/products/edit.blade.php                                                         → PALIT (dinagdagan ng photo field + preview)
public/css/catalog-cards-ADDITION.css                                                           → BAGO — idagdag lang sa dulo ng subo-hotel.css
```

Copy-paste lang ang mga ito sa parehong path sa loob ng project mo (`resources/...`,
`public/...`, `database/...`). Wala akong binago sa auth, sales flow, admin
bookings, o kahit anong ibang view/controller.

## 2. I-append ang CSS (huling hakbang, hindi palitan)

Buksan ang `public/css/subo-hotel.css`, pumunta sa dulo ng file, i-paste doon
ang buong laman ng `public/css/catalog-cards-ADDITION.css`. Additive lang ito —
walang na-delete o na-overwrite na existing class.

## 3. Patakbuhin ang migration

```bash
php artisan migrate
```

Nagdadagdag lang ito ng `image` column (nullable string) sa `categories` at
`products` tables — ligtas kahit may laman na yung mga table mo ngayon.

## 4. I-link ang storage (kung hindi pa)

Para makita sa browser ang mga na-upload na larawan (naka-store sa
`storage/app/public/...`):

```bash
php artisan storage:link
```

## 5. Kailangan mo idagdag sa CategoryController at ProductController

Hindi kasama sa zip mo yung `CategoryController.php` at `ProductController.php`
(wala sa binigay mong package), kaya hindi ko sila magalaw dito — pero kailangan
mong idagdag ang pag-handle ng `image` upload sa `store()` at `update()` methods
nila para gumana yung bagong photo field. Halimbawa:

**CategoryController@store / @update**
```php
$data = $request->validate([
    'name'        => 'required|string|max:255',
    'description' => 'nullable|string',
    'image'       => 'nullable|image|max:4096', // 4MB
    'is_active'   => 'nullable|boolean',
]);

if ($request->hasFile('image')) {
    $data['image'] = $request->file('image')->store('categories', 'public');
}

$category->update($data); // o Category::create($data) sa store()
```

**ProductController@store / @update** — pareho lang, dagdag lang ng `'image' =>
'nullable|image|max:4096'` sa validation at ganitong block bago i-save:

```php
if ($request->hasFile('image')) {
    $data['image'] = $request->file('image')->store('products', 'public');
}
```

Tip: kapag nag-upload ng bagong image sa `update()`, pwede mo ring i-delete
yung dating file gamit `Storage::disk('public')->delete($category->image)`
bago i-overwrite, para hindi mag-ipon ng orphan files — optional lang ito.

## 6. Paano makikita sa website

- **Header nav → "Catalog"** ngayon ay pupunta sa bagong image-card grid
  (dating table lang ito) — dito makikita lahat ng products/services na may
  litrato, presyo, category, stock, at "Details" / "Book a Stay" buttons.
- May category chips sa taas ng Catalog page para i-filter (Rooms, Spa, Dining,
  etc.) — kinuha ko yung parehong istilo ng chip na ginamit mo na sa Rooms page
  para consistent.
- **Categories page** (`/categories`) — bawat category ngayon ay may cover
  photo tile, bilang ng items, at "View Items" button papunta sa mga produkto
  sa loob ng category na iyon (na naka-card layout rin, gaya ng reference).
- Sa **Add/Edit ng Category o Product**, may bagong "Photo" field na (file
  upload) — ito yung larawang lalabas sa mga card.

Kung walang na-upload na larawan sa isang item, may neutral na placeholder
icon na lalabas sa card imbes na sirang image — hindi masisira ang layout.
