# CMS MVP Refactor Design

## Goal

Refactor the existing Inkify POS printing application into a clean CMS MVP. Keep the existing Laravel application, authentication, user management, RBAC, and company information settings. Remove POS-specific features and replace them with standard content management features for articles, categories, media uploads, and public content pages.

## Current Context

The application is a Laravel 13 project under `src/` using Blade views, Bootstrap/Minia assets, Spatie Permission, and Yajra DataTables. The current domain is POS for printing services, with services, sales, sale items, expenses, profit/loss reports, receipt templates, WhatsApp templates, and sales-related console commands.

The workspace root and `src/` do not currently expose a `.git` repository, so this design can be saved but cannot be committed from this environment.

## Scope

### Keep

- Login, logout, authenticated admin shell, and impersonation.
- Users, roles, permissions, and Spatie Permission integration.
- Company information settings:
  - `company_name`
  - `company_address`
  - `company_phone`
  - `company_email`
- Minia admin template assets and general admin layout.

### Remove

- Services and service pricing.
- Sales, sale items, receipts, and WhatsApp sale messages.
- Expenses.
- Profit/loss reports.
- Nota template settings.
- WhatsApp template settings.
- Console commands that update receipt, WhatsApp, or sales data.
- POS permissions and sidebar links.
- POS dashboard metrics and charts.
- Activity logs.

### Add

- CMS dashboard.
- Article management.
- Category management.
- Media library backed by MinIO-compatible S3 storage.
- Public landing page and public article/category pages.

## Product Behavior

### Admin CMS Dashboard

The authenticated dashboard becomes a CMS overview with:

- Total articles.
- Published articles.
- Draft articles.
- Total active categories.
- Recent articles.
- Recent media uploads.

The dashboard must not reference sales, services, revenue, expenses, customers, transactions, or profit/loss.

### Articles

Admins with article permissions can manage articles with these fields:

- `title`: required string.
- `slug`: unique URL slug, generated from title by default and editable.
- `category_id`: optional relation to category.
- `featured_media_id`: optional relation to media.
- `excerpt`: optional short summary.
- `content`: required rich HTML content from CKEditor.
- `status`: `draft` or `published`.
- `published_at`: nullable timestamp. Automatically set when publishing if empty.
- `author_id`: user who created the article.

Article list view supports searching by title, filtering by status/category, and actions for edit/delete. Only published articles appear on public pages.

### Categories

Admins with category permissions can manage categories with:

- `name`: required string.
- `slug`: unique URL slug, generated from name by default and editable.
- `description`: optional text.
- `is_active`: boolean.

Public category pages show only active categories and published articles.

### Media Library

Admins with media permissions can upload and manage media files:

- Images and common document files are accepted.
- Files are stored on a MinIO-compatible S3 disk through Laravel filesystem configuration.
- Metadata is stored in a `media` table:
  - original filename
  - stored path/key
  - disk
  - MIME type
  - file size
  - public URL or derived temporary/public URL strategy
  - uploader user ID

Media can be used as article featured images. CKEditor image/file insertion can use uploaded media URLs. The MVP can provide an upload/select flow simple enough for article editing without building a full WordPress-style media modal.

### Public Landing Page

The public `/` route becomes the site landing page, not the admin dashboard. It shows:

- Company name and basic company information from settings.
- Latest published articles.
- Active categories.
- A clean public layout using available Minia/bootstrap assets where practical.

Authenticated admin dashboard moves to `/admin`.

### Public Content Pages

Public routes:

- `/articles`: list of published articles.
- `/articles/{slug}`: article detail.
- `/categories/{slug}`: published articles for one active category.

Public pages must not require login.

## Authorization

Keep existing RBAC mechanics and replace POS permissions with CMS permissions:

- `user-list`, `user-create`, `user-edit`, `user-delete`
- `role-list`, `role-create`, `role-edit`, `role-delete`
- `permission-list`, `permission-create`, `permission-edit`, `permission-delete`
- `setting-list`, `setting-edit`
- `article-list`, `article-create`, `article-edit`, `article-delete`
- `category-list`, `category-create`, `category-edit`, `category-delete`
- `media-list`, `media-create`, `media-delete`

Seeder roles should grant admin full access. Non-admin roles are configured through the existing role UI.

## Data Model

### Tables Kept

- `users`
- Spatie permission tables
- `settings`
- framework tables for cache, jobs, sessions as applicable

### Tables Removed From Fresh Refactor

Because this is a fresh refactor with no old-data migration requirement, POS migrations can be removed:

- `services`
- `sales`
- `sale_items`
- `expenses`
- `activity_logs`

### Tables Added

`categories`

- `id`
- `name`
- `slug`
- `description`
- `is_active`
- timestamps

`media`

- `id`
- `user_id`
- `disk`
- `path`
- `url`
- `original_name`
- `mime_type`
- `size`
- timestamps

`articles`

- `id`
- `user_id`
- `category_id`
- `featured_media_id`
- `title`
- `slug`
- `excerpt`
- `content`
- `status`
- `published_at`
- timestamps

## Architecture

Follow the existing controller/service/model/view pattern:

- Models: `Article`, `Category`, `Media`
- Services: `ArticleService`, `CategoryService`, `MediaService`, updated `SettingService`
- Admin controllers: `ArticleController`, `CategoryController`, `MediaController`, updated `DashboardController`, updated `SettingController`
- Public controller: `PublicContentController`
- Views:
  - `resources/views/articles/*`
  - `resources/views/categories/*`
  - `resources/views/media/*`
  - `resources/views/public/*`
  - updated `dashboard.blade.php`
  - updated admin sidebar/topbar/layout copy

Use CKEditor assets already available under the Minia template assets. If the app already has copied assets under `public/assets`, prefer using those public assets instead of referencing `templates/` directly.

## MinIO Configuration

Use Laravel's S3 filesystem driver for MinIO. Add documented environment variables:

- `FILESYSTEM_DISK=s3`
- `AWS_ACCESS_KEY_ID`
- `AWS_SECRET_ACCESS_KEY`
- `AWS_DEFAULT_REGION`
- `AWS_BUCKET`
- `AWS_ENDPOINT`
- `AWS_USE_PATH_STYLE_ENDPOINT=true`
- `AWS_URL` if a public URL base is required

The app should continue to run locally with a non-S3 fallback only if existing development setup needs it. Production media behavior targets MinIO.

## UI and Navigation

Admin sidebar groups:

- Dashboard
- Content
  - Articles
  - Categories
  - Media Library
- Management
  - Users
  - Roles & Permissions
- Settings

Remove POS labels and menu items. Rename Inkify-facing documentation and app labels to a generic CMS name. Use "CMS" as the product name.

## Testing Strategy

Use feature tests and model tests around behavior that can regress:

- Public landing shows only published articles.
- Draft articles are hidden from public routes.
- Article slug generation and uniqueness.
- Category public pages only show active category content.
- Authenticated article/category/media routes enforce permissions.
- Company settings update only supported company fields.
- Media upload stores metadata and writes to the configured disk using Laravel storage fake where possible.

Run Laravel test suite after each implementation slice.

## Acceptance Criteria

- The app no longer exposes POS routes, sidebar links, controllers, services, models, migrations, seeders, or dashboard copy.
- RBAC, users, roles, permissions, login, logout, and company settings still work.
- Admin can create, edit, publish, draft, and delete articles.
- Admin can create, edit, activate/deactivate, and delete categories.
- Admin can upload media to configured storage and use uploaded media as article featured images.
- Public visitors can view landing page, article list, article detail, and category article pages.
- Public visitors cannot view draft articles.
- MinIO/S3 configuration is represented in environment examples and Laravel filesystem config.
- Tests cover the main CMS behaviors and pass.
