# Struktur Tabel Users

Dokumentasi struktur tabel `users` setelah semua migration dijalankan.

## Migration Sequence

1. `0001_01_01_000000_create_users_table.php` - Membuat tabel users dasar
2. `2025_11_11_000001_add_role_and_profile_to_users.php` - Menambahkan role dan profile
3. `2025_11_13_000003_add_dosen_pembimbing_to_users.php` - Menambahkan relasi dosen pembimbing

## Struktur Tabel Users

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| `id` | bigint | PK, auto_increment | Primary key |
| `name` | varchar(255) | NOT NULL | Nama lengkap user |
| `email` | varchar(255) | NOT NULL, UNIQUE | Email user (unique) |
| `email_verified_at` | timestamp | NULLABLE | Timestamp verifikasi email |
| `password` | varchar(255) | NOT NULL | Password (hashed) |
| `role` | varchar(255) | NOT NULL, DEFAULT 'mahasiswa' | Role: 'admin', 'dosen', atau 'mahasiswa' |
| `nim` | varchar(20) | NULLABLE | Nomor Induk Mahasiswa |
| `judul_kerja_praktek` | varchar(500) | NULLABLE | Judul kerja praktek |
| `signature_path` | varchar(255) | NULLABLE | Path file tanda tangan dosen |
| `dosen_pembimbing_id` | bigint | NULLABLE, FK, INDEX | Foreign key ke users.id (dosen pembimbing) |
| `remember_token` | varchar(100) | NULLABLE | Remember token untuk "remember me" |
| `created_at` | timestamp | NULLABLE | Timestamp created |
| `updated_at` | timestamp | NULLABLE | Timestamp updated |

## Indexes

- `email` (unique index)
- `dosen_pembimbing_id` (index)
- `role` (bisa ditambahkan index jika diperlukan untuk query filtering)

## Foreign Keys

- `dosen_pembimbing_id` → `users.id` (ON DELETE SET NULL)

## Constraints

- `email` harus unique
- `role` default value: 'mahasiswa'
- `dosen_pembimbing_id` harus merujuk ke user dengan role 'dosen'

## Contoh Data

### Admin
```php
[
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'nim' => null,
    'judul_kerja_praktek' => null,
    'signature_path' => null,
    'dosen_pembimbing_id' => null,
]
```

### Dosen
```php
[
    'name' => 'Dr. Budi Santoso',
    'email' => 'budi.santoso@example.com',
    'password' => Hash::make('password'),
    'role' => 'dosen',
    'nim' => null,
    'judul_kerja_praktek' => null,
    'signature_path' => 'signatures/budi_santoso.png',
    'dosen_pembimbing_id' => null,
]
```

### Mahasiswa
```php
[
    'name' => 'Ahmad Fauzi',
    'email' => 'ahmad.fauzi@example.com',
    'password' => Hash::make('password'),
    'role' => 'mahasiswa',
    'nim' => '2022001',
    'judul_kerja_praktek' => 'Sistem Informasi Manajemen',
    'signature_path' => null,
    'dosen_pembimbing_id' => 2, // ID dosen pembimbing
]
```

## Relasi

### User Model Relationships

```php
// Mahasiswa → Dosen Pembimbing
$user->dosenPembimbing() // BelongsTo

// Dosen → Mahasiswa Bimbingan
$user->mahasiswaBimbingan() // HasMany

// User → Revisions (sebagai mahasiswa)
$user->revisionsAsMahasiswa() // HasMany

// User → Revisions (sebagai dosen)
$user->revisionsAsDosen() // HasMany
```

## Migration Commands

```bash
# Jalankan semua migration
php artisan migrate

# Rollback migration terakhir
php artisan migrate:rollback

# Rollback semua migration
php artisan migrate:reset

# Refresh database (drop semua tabel dan migrate ulang)
php artisan migrate:fresh

# Refresh dengan seed
php artisan migrate:fresh --seed

# Status migration
php artisan migrate:status
```

## Notes

- Field `role` wajib diisi, default: 'mahasiswa'
- Field `nim` hanya untuk user dengan role 'mahasiswa'
- Field `signature_path` hanya untuk user dengan role 'dosen' atau 'admin'
- Field `dosen_pembimbing_id` hanya untuk user dengan role 'mahasiswa'
- Foreign key `dosen_pembimbing_id` menggunakan ON DELETE SET NULL untuk mencegah cascade delete

