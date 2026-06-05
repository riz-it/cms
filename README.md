# CMS

Laravel CMS MVP untuk manajemen artikel, kategori, media library, RBAC, user management, dan informasi perusahaan.

## Development

1. Salin environment:

   ```bash
   cp .env.local.example .env
   ```

2. Jalankan container:

   ```bash
   docker compose up --build -d
   ```

   Jika sebelumnya pernah menjalankan versi Inkify dengan volume Postgres lama, reset volume lokal dulu:

   ```bash
   docker compose down -v
   docker compose up --build -d
   ```

3. Jalankan migrasi dan seeder:

   ```bash
   docker compose exec app php artisan migrate --seed
   ```

4. Akses aplikasi:

   - Public site: http://localhost:8001
   - Admin dashboard: http://localhost:8001/admin
   - Login default: `admin@gmail.com` / `password`

## MinIO / S3 Media

Media library memakai Laravel filesystem disk `s3`, kompatibel dengan MinIO.

```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=minio
AWS_SECRET_ACCESS_KEY=miniosecret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=cms
AWS_ENDPOINT=http://minio:9000
AWS_USE_PATH_STYLE_ENDPOINT=true
AWS_URL=http://localhost:9000/cms
```
