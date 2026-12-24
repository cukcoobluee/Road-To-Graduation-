# Road To Graduation

Website ensiklopedia kartu & panduan permainan **Road To Graduation** (Laravel + Tailwind CSS / Bootstrap untuk admin).
Data kartu dan guides dikelola lewat panel admin dan dibaca oleh app Unity melalui API.

## Menjalankan

Kebutuhan: PHP ≥ 8.2, Composer, MySQL.

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
# atur DB_* di .env, lalu:
php artisan migrate
php artisan storage:link
php artisan serve
```

Buka <http://localhost:8000>. Tailwind memakai CDN secara default (`TAILWIND_CDN=true`);
untuk produksi jalankan `npm install && npm run build` lalu set `TAILWIND_CDN=false`.

## Fitur

**Situs publik** (navbar: Beranda · Card Collection · Tentang)

| URL | Nama route | Halaman |
|-----|-----------|---------|
| `/` | `home` | Beranda |
| `/card-collection` | `card.collection` | Card Collection |
| `/tentang` | `about` | Tentang |
| `/karakter/{id}` | `characters.show` | Detail kartu karakter (dari Beranda) |

**Panel admin** (sidebar: Dashboard · Kelola Karakter · Kelola Guides · Pengguna & Hak Akses · Logout)

| URL | Nama route | Halaman |
|-----|-----------|---------|
| `/login` | `login` | Login admin |
| `/admin` | `admin.dashboard` | Dashboard |
| `/admin/karakter` | `admin.karakter.*` | Kelola Karakter (CRUD kartu) |
| `/admin/guides` | `admin.guides.*` | Kelola Guides (CRUD) |
| `/admin/pengguna` | `admin.users` | Pengguna & Hak Akses (khusus super admin) |

**API untuk Unity** (header `X-API-KEY`): `GET /api/ping`, `GET /api/cards`, `GET /api/guides`.

## Struktur MVC

```
app/Http/Controllers/
  HomeController, CardCollectionController, CharacterController, AuthController
  Admin/  DashboardController, CardController, GuideController, UserController
  Api/    CardApiController, GuideController
app/Http/Middleware/   EnsureAdmin, CardApiKey
app/Models/            Card, Guide, User
resources/views/
  layouts/       app (publik), admin
  partials/      header, footer, assets, tailwind-cdn, admin-sidebar, admin-topbar
  home, card-collection, about, characters/show, auth/index
  admin/         dashboard, karakter/index, guides, kelolaAkses
routes/            web.php, api.php
```

Catatan: tabel `cards` dibuat oleh migrasi `create_characters_table` (nama file dipertahankan
agar riwayat migrasi database yang sudah ada tidak berubah).
