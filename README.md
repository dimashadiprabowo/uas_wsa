# UAS WSA - Toko Online Komputer API

Project ini adalah RESTful API mini e-commerce bertema toko online komputer, dibuat dengan Laravel, Sanctum, file upload, pagination, search, seeder, dan dokumentasi Scribe.

## Fitur Utama

- Register, login, dan logout dengan Sanctum token.
- CRUD kategori produk.
- CRUD produk dengan upload gambar ke storage lokal.
- Relasi `product -> category` tampil nested pada response produk.
- Pagination dan search pada endpoint produk.
- Seeder otomatis untuk 1 admin, 5 kategori, 30 produk, dan data transaksi contoh.
- Dokumentasi API interaktif di `/docs`.

## Setup

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan scribe:generate
php artisan serve
```

## Akun Admin Seeder

- Email: `admin@tokokomputer.test`
- Password: `password`

## Endpoint Inti

- `POST /api/auth/register`
- `POST /api/auth/login`
- `POST /api/auth/logout`
- `GET|POST|PUT|PATCH|DELETE /api/categories`
- `GET|POST|PUT|PATCH|DELETE /api/products`
- `GET|POST /api/transactions`

## Catatan

- Endpoint inti diproteksi `auth:sanctum`, kecuali register dan login.
- Dokumentasi Scribe tersedia pada `http://127.0.0.1:8000/docs` setelah server dijalankan.
