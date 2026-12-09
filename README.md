# SIPANDA

**Sistem Informasi Permintaan dan Pengembangan Aplikasi Daerah**

Aplikasi untuk mengelola permintaan pembuatan, pengembangan, dan perbaikan aplikasi yang diajukan oleh dinas dan kecamatan kepada Dinas Komunikasi dan Informatika.

> Status: **Phase 2 + 4 — Web Application** selesai (autentikasi, otorisasi per peran, workflow status, unggah lampiran, UI Blade + Bootstrap 5). REST API (Phase 3) dan mobile (Phase 5) menyusul.

## Struktur Repository

```
sipanda-fullstack/
  backend/    Laravel (web + REST API)
  mobile/     React Native / Expo (Phase 5)
  docs/       erd.md, erd.png, api-documentation.md, pernyataan-ai.md
  release/    APK rilis (Phase 6)
```

## Tumpukan Teknologi

- **Backend:** Laravel 13, PHP 8.4, MySQL 8, Eloquent ORM, Laravel Sanctum
- **Frontend Web:** Blade, Bootstrap 5, Vanilla JS, Fetch API
- **Mobile:** React Native + Expo, Expo SecureStore

## Persyaratan Sistem

- PHP >= 8.3 dengan ekstensi `pdo_mysql`
- Composer
- MySQL 8
- Node.js (untuk mobile)

## Instalasi

```bash
git clone <repo-url> sipanda-fullstack
cd sipanda-fullstack/backend
cp .env.example .env
composer install
php artisan key:generate
```

## Konfigurasi Database

Atur koneksi pada `backend/.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipanda
DB_USERNAME=root
DB_PASSWORD=
```

Dengan Docker (opsional):

```bash
docker run -d --name sipanda-mysql \
  -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=sipanda \
  -p 3307:3306 mysql:8
```

## Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
```

## Akun Uji

| Username | Password | Peran |
|---|---|---|
| admin | Admin#2026 | admin |
| dev1 | Dev#2026 | developer |
| dev2 | Dev#2026 | developer |
| operator.dinas | Operator#2026 | operator |
| operator.kecamatan | Operator#2026 | operator |

## Data Seed

- 5 perangkat daerah
- 5 akun pengguna
- 15 permintaan (3 diajukan, 2 diverifikasi, 2 ditolak, 2 disetujui, 3 dikerjakan, 3 selesai)
- Riwayat status lengkap per permintaan

## ERD

Lihat [`docs/erd.md`](docs/erd.md) (Mermaid) dan [`docs/erd.png`](docs/erd.png).

## Menjalankan Aplikasi Web

```bash
cd backend
php artisan serve
```

Buka `http://127.0.0.1:8000` lalu login dengan akun uji.

## Workflow Status

| Dari | Ke | Peran |
|---|---|---|
| - | diajukan | operator |
| diajukan | diverifikasi | admin |
| diajukan | ditolak | admin (wajib alasan) |
| diverifikasi | disetujui | admin (wajib prioritas + developer) |
| disetujui | dikerjakan | developer penanggung jawab |
| dikerjakan | selesai | developer penanggung jawab (wajib catatan) |

Setiap perubahan status tercatat di `riwayat_status` dalam transaksi database. Developer juga dapat menambah catatan progres selama status `dikerjakan`.

## Menjalankan Test

```bash
cd backend
php artisan test
```

Test menggunakan database MySQL `sipanda_test` (lihat `phpunit.xml`).

## Roadmap

| Fase | Cakupan | Status |
|---|---|---|
| 1 | Foundation: DB, model, seeder, ERD | Selesai |
| 2 | Backend auth, CRUD, workflow, upload | Selesai |
| 4 | Web app (Blade + Bootstrap 5) | Selesai |
| 3 | REST API (Sanctum) | Belum |
| 5 | Mobile (Expo) | Belum |
| 6 | Finalisasi, APK, dokumentasi | Belum |
