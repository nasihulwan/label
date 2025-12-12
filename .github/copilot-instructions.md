# AI Coding Agent Instructions

This is a Laravel 12 inventory management application for products and categories with Excel import/export functionality.

## Architecture Overview

**Core Pattern**: Resource-driven RESTful API using Laravel's Resource Controllers
- **Models**: `Product`, `Category`, `User` - defined in `app/Models/`
- **Controllers**: RESTful controllers in `app/Http/Controllers/` handling CRUD + custom actions
- **Routes**: Authenticated routes in `routes/web.php` using `Route::resource()`
- **Views**: Blade templates in `resources/views/` structured by resource (products/, categories/)

**Key Data Flow**:
1. User submits form/request → `ProductController@store/update/destroy`
2. Single create/edit → validates with `StoreProductRequest`/`UpdateProductRequest`
3. Bulk Excel → validates file, uses `ProductsImport` (Maatwebsite\Excel) to parse & create models
4. Data persists immediately (no separate save step) - see `app/Imports/ProductsImport.php` for pattern

## Project-Specific Conventions

### Product Model Attributes (Key Fields)
Always use these exact column names when working with products:
- `nama_barang` (product name)
- `kategori_barang` (category)
- `kode_barang` (product code)
- `warna` (color)
- `barcode` (barcode)
- `rincian_yard` (yard details)

See `app/Models/Product.php` for fillable definition.

### Excel Import/Export Pattern
- **Export**: Simple `FromCollection` query - see `app/Exports/ProductsExport.php`
- **Import**: `ProductsImport` normalizes headers (handles variations like "nama barang" vs "nama_barang"), maps columns, and creates records via `Product::create()` (line-by-line, not bulk insert)
- **File Handling**: Modal in view triggers POST to `products.store` with `excel_file` field
- **Validation**: Server-side validation for file type (xlsx/xls/csv) and size (max 2048KB)

### View Patterns
- Uses `<x-app-layout>` wrapper component (Breeze-based)
- Bootstrap 4 classes + FontAwesome icons for UI
- Alert messages use `session('success')` and `$errors->any()` for feedback
- Forms use `@csrf`, `@method()` for DELETE operations
- Modal dialogs for secondary actions (Import modal in `products/index.blade.php`)

### Controller Conventions
- `index()` → returns all records ordered by name
- Single create/edit forms with validation
- Dual-purpose `store()`: handles both form submission AND Excel file upload (check `$request->hasFile()`)
- Custom routes like `products-import`, `products-export` in addition to resource routes

## Developer Workflows

### Running the Application
```bash
npm run dev       # Watch CSS/JS (Vite + Tailwind)
php artisan serve # Start development server
```

### Database & Migrations
- Check `database/migrations/` for schema - products have 6 main fields
- Run migrations: `php artisan migrate`
- Seeders in `database/seeders/` for test data

### Testing
```bash
php artisan test                    # Run all tests
php artisan test --filter=TestName  # Run specific test
```
Tests in `tests/Feature/` and `tests/Unit/`. Current tests include auth and profile tests.

### Common Commands
- `php artisan tinker` - Interactive shell for model testing
- `php artisan queue:listen` - Process queued jobs
- `npm run build` - Build assets for production
- `composer test` - Run full test suite

## Integration Points & Dependencies

### External Libraries
- **Maatwebsite/Excel** (v3.1): Handles Excel import/export. Used in `ProductsImport` and `ProductsExport`.
- **Laravel Breeze**: Auth scaffolding - provides auth middleware and layout components
- **Tailwind CSS + Vite**: Frontend build pipeline configured in `vite.config.js`

### Database Relationships
- Products may reference categories (see `category_barang` field) - but no explicit foreign key in current schema
- No visible relationships in models yet; if adding joins, check migrations first

### Middleware
- All product/category routes wrapped in `auth` middleware
- CSRF protection on all forms (check `@csrf`)

## Critical Patterns & Gotchas

### Import Normalization
The `ProductsImport` class heavily normalizes Excel headers because user files may have spaces, caps, or variations. When modifying import logic:
- First normalizes keys to lowercase snake_case (line 16-20)
- Falls back to positional array if headers not detected (line 23-30)
- Maps common variations (e.g., "nama barang" → "nama_barang")
This allows flexible Excel uploads but means import errors are often about missing/malformed data, not headers.

### Session/Flash Messages
- Success redirects use `.with('success', 'message')`
- Validation errors use `.withErrors()` and show via `$errors->any()` loop
- Always test redirect chains in controller tests

### File Locations Matter
- Form views in `resources/views/products/` (create, edit, show, index)
- Keep views organized by resource folder
- Layout components in `resources/views/layouts/` and `resources/views/components/`

## What NOT to Do

- Don't use `Product::all()` in loops - use pagination or chunking for large datasets
- Don't manually set timestamps - Eloquent handles `created_at`/`updated_at`
- Don't bypass validation - always use explicit `validate()` or Form Request classes
- Don't modify Excel import without testing with real files (spacing/encoding issues are common)
