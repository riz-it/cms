# CMS MVP Refactor Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the Inkify POS domain with a CMS MVP while preserving auth, users, roles, permissions, and company settings.

**Architecture:** Keep the existing Laravel Blade/controller/service pattern. Introduce `Article`, `Category`, and `Media` models with services and controllers, move admin dashboard to `/admin`, and make `/` the public landing page.

**Tech Stack:** Laravel 13, Blade, Bootstrap/Minia assets, Spatie Permission, Yajra DataTables, Pest/PHPUnit, Laravel filesystem S3/MinIO.

---

## File Structure

- Modify `src/routes/web.php`: replace POS routes with public CMS routes and authenticated admin routes.
- Create `src/app/Models/Article.php`, `src/app/Models/Category.php`, `src/app/Models/Media.php`.
- Create CMS migrations for categories, media, articles.
- Delete POS migrations for services, sales, sale items, expenses, activity logs.
- Create `src/app/Services/ArticleService.php`, `CategoryService.php`, `MediaService.php`.
- Modify `src/app/Services/SettingService.php`: keep only company info helpers.
- Create `src/app/Http/Controllers/ArticleController.php`, `CategoryController.php`, `MediaController.php`, `PublicContentController.php`.
- Modify `src/app/Http/Controllers/DashboardController.php`, `SettingController.php`.
- Delete POS controllers, services, models, commands, views, and seeders.
- Modify `src/database/seeders/PermissionSeeder.php`, `RoleSeeder.php`, `DatabaseSeeder.php`, `SettingSeeder.php`.
- Modify `src/config/filesystems.php`, `.env.example`, `.env.local.example`, and docs/readme for MinIO/CMS naming.
- Create/update Blade views under `src/resources/views/articles`, `categories`, `media`, `public`, `settings`, `dashboard`, and sidebar.
- Add feature tests under `src/tests/Feature`.

## Tasks

### Task 1: Tests For Public CMS Visibility

- [ ] Write `tests/Feature/PublicContentTest.php` to assert the public landing page shows published articles, hides drafts, and category pages only show active categories.
- [ ] Run `php artisan test tests/Feature/PublicContentTest.php` and verify it fails because CMS models/routes do not exist.
- [ ] Add models, migrations, public controller, and public views needed to pass.
- [ ] Run the test again and verify it passes.

### Task 2: Tests For Admin Content Management

- [ ] Write `tests/Feature/AdminContentTest.php` to assert authenticated users with permissions can create articles and categories.
- [ ] Run the test and verify it fails because admin CMS routes/controllers do not exist.
- [ ] Add article/category services, controllers, routes, request validation, and basic Blade forms/lists.
- [ ] Run the test again and verify it passes.

### Task 3: Tests For Media Upload

- [ ] Write `tests/Feature/MediaUploadTest.php` using `Storage::fake('s3')` and assert uploaded file metadata is saved.
- [ ] Run the test and verify it fails because media upload does not exist.
- [ ] Add media migration, model, service, controller, routes, media library view, and S3/MinIO config.
- [ ] Run the test again and verify it passes.

### Task 4: Remove POS Domain

- [ ] Remove POS routes, controllers, services, models, migrations, seeders, commands, and views.
- [ ] Update dashboard, sidebar, permissions, roles, company settings, README, and env examples.
- [ ] Run the full Laravel test suite and fix references to removed POS classes.

### Task 5: Final Verification

- [ ] Run `php artisan test`.
- [ ] Run `php artisan route:list`.
- [ ] Confirm no POS route names or menu labels remain.
- [ ] Report any verification commands that could not be run.
