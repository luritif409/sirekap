# Instruksi Setup SIREKAP

Project SIREKAP adalah aplikasi Sistem Informasi Revisi Tugas Akhir. Ikuti langkah-langkah berikut untuk setup project ini.

## 📋 Prerequisites

Pastikan sudah terinstall:
- PHP >= 8.2
- Composer
- Node.js >= 18.x
- NPM atau Yarn

## 🚀 Setup Awal

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 2. Setup Environment

```bash
# Copy file .env.example ke .env (jika belum ada)
if (!(Test-Path ".env")) { Copy-Item ".env.example" ".env" }

# Generate application key
php artisan key:generate
```

### 3. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi:

**Untuk SQLite (Default):**
```env
DB_CONNECTION=sqlite
# Pastikan file database/database.sqlite ada
```

Buat file database jika belum ada:
```bash
New-Item -ItemType File -Path "database\database.sqlite" -Force
```

**Untuk MySQL/PostgreSQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sirekap
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Jalankan Migration

```bash
php artisan migrate
```

### 5. Seed Database (Optional)

```bash
php artisan db:seed
```

### 6. Setup Storage Link

```bash
php artisan storage:link
```

### 7. Build Assets

**Development:**
```bash
npm run dev
```

**Production:**
```bash
npm run build
```

### 8. Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://127.0.0.1:8000`

## 🔧 Konfigurasi Tambahan

### Update APP_NAME di .env

Pastikan di file `.env`:
```env
APP_NAME=SIREKAP
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
```

### Clear Cache (Jika Perlu)

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 📝 Catatan Penting

1. **Database**: Project ini menggunakan database terpisah. Pastikan menggunakan database yang berbeda atau file SQLite yang berbeda.

2. **Storage**: Folder `storage` dan `vendor` perlu di-setup ulang. Pastikan untuk menjalankan `composer install` dan `npm install`.

3. **Environment**: File `.env` perlu dikonfigurasi ulang untuk project SIREKAP.

4. **Cache**: Cache dan session sudah dibersihkan. Project SIREKAP akan membuat cache baru.

## ✅ Verifikasi Setup

Setelah setup selesai, pastikan:

1. ✅ Server berjalan tanpa error
2. ✅ Database migration berhasil
3. ✅ Halaman login bisa diakses
4. ✅ Assets (CSS/JS) ter-load dengan benar

## 🆘 Troubleshooting

Jika ada masalah:

1. **Clear semua cache:**
   ```bash
   php artisan optimize:clear
   ```

2. **Cek log:**
   ```bash
   Get-Content storage\logs\laravel.log -Tail 50
   ```

3. **Reinstall dependencies:**
   ```bash
   Remove-Item -Recurse -Force vendor
   Remove-Item -Recurse -Force node_modules
   composer install
   npm install
   ```

4. **Cek permissions (Linux/Mac):**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

---

**Project**: SIREKAP  
**Framework**: Laravel 12  
**Framework**: Laravel 12  
**Last Updated**: Desember 2025

