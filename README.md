# 🛠️ Admin Panel Setup Guide

## Files to Copy into Your Laravel Project

```
admin-panel/
├── app/Http/Controllers/Admin/
│   ├── AdminController.php       ← Dashboard stats
│   ├── SliderController.php      ← Slider CRUD
│   └── ProductController.php     ← Product CRUD
├── app/Http/Middleware/
│   └── AdminMiddleware.php       ← Protect admin routes
├── app/Models/
│   ├── Product.php               ← Product model
│   └── Slider.php                ← Slider model
├── resources/views/
│   ├── admin/
│   │   ├── layouts/app.blade.php ← Dark admin sidebar layout
│   │   ├── dashboard.blade.php   ← Dashboard with stats
│   │   ├── sliders/
│   │   │   ├── index.blade.php   ← List all sliders
│   │   │   └── form.blade.php    ← Add/Edit slider
│   │   └── products/
│   │       ├── index.blade.php   ← List all products (with search)
│   │       └── form.blade.php    ← Add/Edit product
│   └── shop/index.blade.php      ← Updated home (dynamic slider + products)
├── database/migrations/
│   ├── ..._create_products_table.php
│   └── ..._create_sliders_table.php
├── routes/web.php                ← Updated routes with admin group
└── app/Http/Controllers/ShopController.php  ← Updated (reads from DB)
```

---

## ✅ Step-by-Step Setup

### Step 1 — Copy all files
Copy all files above into your Laravel project at the matching paths.

### Step 2 — Run migrations
```bash
php artisan migrate
```

### Step 3 — Register AdminMiddleware

**In Laravel 11** — open `bootstrap/app.php` and add:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

**In Laravel 10** — open `app/Http/Kernel.php` and add to `$routeMiddleware`:
```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
```

### Step 4 — Set admin email in .env
```env
ADMIN_EMAILS=admin@shopnow.com
```
Register with this email to access `/admin`.

### Step 5 — Storage symlink (for file uploads)
```bash
php artisan storage:link
```

### Step 6 — Clear cache and run
```bash
php artisan config:clear
php artisan cache:clear
php artisan serve
```

---

## 🔗 URLs

| URL | Description |
|-----|-------------|
| `http://127.0.0.1:8000/` | Store home page |
| `http://127.0.0.1:8000/admin` | Admin dashboard |
| `http://127.0.0.1:8000/admin/products` | Manage products |
| `http://127.0.0.1:8000/admin/sliders` | Manage sliders |

---

## 🎛️ Admin Features

### Slider Management
- ✅ Add / Edit / Delete sliders
- ✅ Upload image file OR paste image URL (Unsplash, etc.)
- ✅ Set title, subtitle, button text & link
- ✅ Sort order (which slide appears first)
- ✅ Enable/disable without deleting

### Product Management
- ✅ Add / Edit / Delete products
- ✅ Upload image or use URL
- ✅ Set price + original price (for strikethrough)
- ✅ Category, rating, review count
- ✅ "New" badge toggle
- ✅ Search by name, filter by category & status
- ✅ Pagination (15 per page)

### Dashboard
- ✅ Product count, slider count, customer count
- ✅ Recent products table
- ✅ Active sliders list
- ✅ Quick action buttons

---

## 🔒 Security

Admin access is protected by `AdminMiddleware`. Only users whose email is in `ADMIN_EMAILS` (`.env`) can access `/admin/*`. You can extend this to add an `is_admin` column to the users table for more granular control.
