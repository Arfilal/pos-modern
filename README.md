# POS Modern — Point of Sale & Manajemen Gudang

Aplikasi web **Point of Sale (POS)** dan **manajemen gudang** yang modern, bersih, dan terstruktur, dibangun dengan **Laravel 13 (PHP 8.4)**, **MySQL**, **Tailwind CSS**, **Alpine.js**, dan **Chart.js**, lengkap dengan integrasi **payment gateway Xendit** (sandbox-ready).

[![Tests](https://github.com/Arfilal/pos-modern/actions/workflows/tests.yml/badge.svg)](https://github.com/Arfilal/pos-modern/actions/workflows/tests.yml)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)
![Xendit](https://img.shields.io/badge/Xendit-Sandbox%20Ready-3B82F6)

## Screenshot

| Landing Page | Dashboard Analitik (Admin) |
|---|---|
| ![Landing](docs/screenshots/01-landing.png) | ![Dashboard](docs/screenshots/02-dashboard-admin.png) |

| Layar Kasir (POS) | Katalog Pembeli (Self-Order) |
|---|---|
| ![POS](docs/screenshots/03-pos-kasir.png) | ![Katalog](docs/screenshots/06-katalog-pembeli.png) |

| Struk Thermal 80mm | Persetujuan Retur (Admin) |
|---|---|
| ![Struk](docs/screenshots/04-struk-thermal.png) | ![Retur](docs/screenshots/05-retur-admin.png) |

| Login | Register Pembeli |
|---|---|
| ![Login](docs/screenshots/07-login.png) | ![Register](docs/screenshots/08-register.png) |

> 💡 **Tidak punya akun Xendit?** Checkout Xendit berjalan dalam **mode simulasi lokal** bila `XENDIT_SECRET_KEY` kosong — seluruh alur (keranjang → invoice → PAID → potong stok) tetap bisa didemokan. Lihat [Konfigurasi Xendit](#konfigurasi-xendit).

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Arsitektur Proyek](#arsitektur-proyek)
- [Struktur Database](#struktur-database)
- [Akun Demo](#akun-demo)
- [Panduan Instalasi](#panduan-instalasi)
- [Konfigurasi Xendit](#konfigurasi-xendit)
- [Alur Bisnis](#alur-bisnis)
- [Pengujian](#pengujian)

## Fitur Utama

### 1. Autentikasi & Multi-Role (RBAC)
Sistem login/register dengan 3 role pada tabel `users` — `admin`, `kasir`, `pembeli` — dibatasi oleh `RoleMiddleware` (`app/Http/Middleware/RoleMiddleware.php`):

| Role | Akses |
|---|---|
| **Admin** | Dashboard analitik, master produk & kategori, mutasi stok, POS, riwayat transaksi, persetujuan retur, manajemen pengguna |
| **Kasir** | Layar kasir (POS), riwayat transaksi, barang masuk (restock), stok opname, input pengajuan retur |
| **Pembeli** | Katalog produk (self-order), keranjang belanja, riwayat pesanan pribadi, ajukan retur |

> Registrasi publik selalu membuat akun **pembeli**. Akun admin/kasir dibuat oleh admin lewat menu Manajemen Pengguna.

### 2. Dashboard Analitik (Admin)
- Kartu ringkasan: pendapatan hari ini & bulan ini, keuntungan bersih (profit), jumlah transaksi, produk stok menipis.
- Grafik Chart.js: tren **pendapatan vs keuntungan** 6 bulan terakhir + 5 produk terlaris (doughnut).

### 3. Master Produk & Manajemen Gudang
- CRUD produk dengan **upload foto** dan **generate SKU otomatis** (`PRD-YYYY-XXXXXXXX`) bila SKU dikosongkan.
- CRUD kategori (slug otomatis).
- **Barang Masuk (Restock)**: menambah stok dan otomatis mencatat `stock_movements` type `in`.
- **Stok Opname**: bandingkan stok sistem vs fisik aktual; selisih otomatis menyesuaikan stok produk dan dicatat sebagai type `opname` lengkap dengan rincian sistem/fisik/selisih.
- Halaman **Mutasi Stok** untuk audit semua pergerakan (`in`, `out`, `opname`, `return`).

### 4. Layar Kasir / POS Interaktif (Admin & Kasir)
- Split-screen: kiri grid produk (pencarian real-time + filter kategori), kanan keranjang transaksi (Alpine.js).
- Pembayaran **Tunai** dengan kalkulator kembalian otomatis + tombol nominal cepat & "Uang Pas", atau **Non-Tunai (Xendit)**.
- Stok otomatis berkurang dan tercatat di `stock_movements` (`out`) saat transaksi lunas.
- **Cetak struk thermal 80mm** dengan `@media print` khusus (hanya struk yang tercetak).

### 5. Integrasi Payment Gateway Xendit
- `App\Services\XenditService` memakai HTTP Client Laravel (`Http::withBasicAuth($secretKey, '')`) ke `https://api.xendit.co/v2/invoices`, membaca `XENDIT_SECRET_KEY` dari `.env`.
- Dipakai oleh kasir (POS) **maupun** pembeli (katalog/checkout).
- **Webhook** `POST /api/webhooks/xendit`: menerima callback `PAID` → order menjadi `paid` dan stok dipotong otomatis; `EXPIRED` → order `expired`. Pemotongan stok **idempoten** (callback ganda tidak memotong dua kali).
- **Mode simulasi lokal**: bila `XENDIT_SECRET_KEY` kosong, checkout Xendit mengarahkan ke halaman pembayaran simulasi internal (`/pay/mock/...`) yang mensimulasikan callback PAID — alur lengkap bisa diuji tanpa akun Xendit.

### 6. Modul Retur Barang
- Cari transaksi berdasarkan nomor invoice → pilih barang, jumlah, alasan, kondisi (`layak_jual`/`rusak`) → status `pending`.
- Admin **approve/reject**. Jika disetujui dan kondisi `layak_jual`, stok otomatis bertambah kembali dan dicatat di `stock_movements` (`return`).

### 7. Katalog Pembeli (Self-Order)
- Katalog dengan pencarian & filter kategori, keranjang belanja (Alpine.js, tersimpan di `localStorage`), checkout tunai/Xendit, riwayat pesanan pribadi dengan tombol bayar/retur.

> Seluruh mutasi data kritis (pembuatan order, finalisasi pembayaran, restock, opname, retur) dibungkus `DB::transaction()` dengan `lockForUpdate()` — lihat `App\Services\OrderService` — untuk menjaga konsistensi stok dan keuangan.

## Arsitektur Proyek

```
app/
├── Http/
│   ├── Controllers/        Dashboard, Product, Category, Warehouse, Pos,
│   │                       Catalog, Order, Return, UserManagement,
│   │                       XenditWebhook, Auth/ (Breeze)
│   └── Middleware/         RoleMiddleware (alias: role)
├── Models/                 User, Category, Product, StockMovement,
│                           Order, OrderItem, ProductReturn (tabel: returns)
└── Services/               OrderService (transaksi inti) · XenditService
config/xendit.php
database/
├── migrations/             users(+role,phone), categories, products,
│                           stock_movements, orders, order_items, returns
└── seeders/DatabaseSeeder  3 user demo, 4 kategori, 12 produk,
                            ±160 transaksi dummy 6 bulan terakhir
resources/views/            layouts (sidebar per-role), dashboard, products,
                            categories, warehouse, pos (+receipt thermal),
                            catalog, orders, returns, users, pay.mock
routes/                     web.php (per-role) · api.php (webhook Xendit)
```

**Stack:** Laravel 13 · PHP 8.4 · MySQL 8 · Tailwind CSS 3 · Alpine.js 3 · Chart.js 4 · Laravel Breeze (auth) · Laravel Boost (dev tooling)

```mermaid
flowchart LR
    subgraph Client
        A[Admin] & B[Kasir] & C[Pembeli]
    end
    subgraph Laravel
        MW[RoleMiddleware]
        CTRL[Controllers]
        SVC1[OrderService<br/>transaksi + stok]
        SVC2[XenditService]
        DB[(MySQL)]
    end
    A & B & C --> MW --> CTRL
    CTRL --> SVC1 --> DB
    CTRL --> SVC2
    SVC2 -->|POST /v2/invoices| X[Xendit API]
    X -->|Webhook PAID| CTRL
    CTRL -->|potong stok + mutasi| DB
```

## Struktur Database

| Tabel | Kolom kunci |
|---|---|
| `users` | `name`, `email` (unik), `password`, `role` enum(`admin`,`kasir`,`pembeli`), `phone` |
| `categories` | `name`, `slug` (unik) |
| `products` | `category_id` FK, `sku` (unik), `name`, `image`, `buy_price`, `sell_price`, `stock`, `min_stock_alert` |
| `stock_movements` | `product_id` FK, `user_id` FK, `type` enum(`in`,`out`,`opname`,`return`), `quantity`, `note` |
| `orders` | `invoice_number` (unik), `user_id` FK nullable (pembeli), `cashier_id` FK nullable, `total_amount`, `total_profit`, `payment_method` enum(`cash`,`xendit`), `payment_status` enum(`pending`,`paid`,`expired`,`refunded`), `xendit_invoice_id`, `xendit_invoice_url` |
| `order_items` | `order_id` FK, `product_id` FK, `quantity`, `buy_price`, `sell_price`, `subtotal` |
| `returns` | `order_id` FK, `product_id` FK, `user_id` FK, `quantity`, `reason`, `condition` enum(`layak_jual`,`rusak`), `status` enum(`pending`,`approved`,`rejected`) |

## Akun Demo

Semua akun memakai password **`password`** (dibuat oleh `DatabaseSeeder`):

| Role | Email |
|---|---|
| Admin | `admin@pos.com` |
| Kasir | `kasir@pos.com` |
| Pembeli | `pembeli@pos.com` |

Seeder juga mengisi 4 kategori (Makanan, Minuman, Elektronik, Aksesoris), 12 produk (beberapa sengaja stok menipis), dan ±160 transaksi lunas dalam 6 bulan terakhir agar grafik dashboard langsung hidup.

## Panduan Instalasi

Prasyarat: PHP 8.3+, Composer, Node.js/npm, MySQL (atau Laragon/XAMPP).

```bash
# 1. Clone & install dependensi
git clone <repo-anda> pos-modern && cd pos-modern
composer install
npm install

# 2. Konfigurasi environment (sesuaikan database MySQL Anda)
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 3a. (Opsional, tanpa MySQL lokal) Jalankan MySQL via Docker:
docker compose up -d
# lalu sesuaikan .env: DB_PORT=3307, DB_USERNAME=pos, DB_PASSWORD=posecret

# 3b. Buat database MySQL kosong, mis. `pos_modern`, lalu:
php artisan migrate:fresh --seed
php artisan storage:link

# 4. Build frontend
npm run build               # atau: npm run dev (hot reload)

# 5. Jalankan server
php artisan serve           # http://localhost:8000
```

Contoh konfigurasi `.env` untuk MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_modern
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan Windows/Laragon:** bila test PHPUnit gagal dengan _"could not find driver"_ untuk SQLite, aktifkan extension `pdo_sqlite` dan `sqlite3` di `php.ini` (baris `extension=pdo_sqlite`).

## Konfigurasi Xendit

1. Buat akun di [Xendit Dashboard](https://dashboard.xendit.co) → mode **Test/Sandbox**.
2. Ambil **Secret Key** (test mode, diawali `xnd_public_...`/`xnd_development_...` untuk API key sesuai dashboard Anda) dan isi di `.env`:

```env
XENDIT_SECRET_KEY=xnd_development_xxxxxxxxxxxxxxxx
XENDIT_CALLBACK_TOKEN=token-callback-dari-dashboard
XENDIT_SUCCESS_REDIRECT=http://localhost:8000/my-orders
APP_URL=http://localhost:8000
```

3. Daftarkan **Callback URL** webhook invoice di dashboard Xendit ke:
   `https://domain-anda/api/webhooks/xendit` (event: Invoice Paid / Expired).
   Header `x-callback-token` akan diverifikasi bila `XENDIT_CALLBACK_TOKEN` diisi.
4. Untuk pengujian lokal, gunakan tunnel seperti **ngrok** (`ngrok http 8000`) agar webhook dapat menjangkau aplikasi Anda, lalu set `APP_URL` ke URL ngrok.

**Tanpa Xendit key (mode simulasi):** kosongkan `XENDIT_SECRET_KEY`. Checkout Xendit akan mengarahkan ke halaman simulasi `/pay/mock/{invoice}` yang mensimulasikan pembayaran lunas — berguna untuk demo & pengujian alur.

## Alur Bisnis

1. **POS Tunai** — kasir buat transaksi → order `paid` → stok berkurang + mutasi `out` → struk thermal siap cetak.
2. **Checkout Xendit** — order `pending` + invoice dibuat (`xendit_invoice_url`) → pelanggan bayar → **webhook PAID** → order `paid`, stok dipotong (sekali, idempoten).
3. **Restock** — stok bertambah + mutasi `in`.
4. **Opname** — stok fisik dibandingkan; selisih menyesuaikan stok + mutasi `opname` dengan catatan rincian.
5. **Retur** — pengajuan `pending` → admin approve → bila `layak_jual`, stok kembali + mutasi `return`; bila `rusak`/reject, stok tidak berubah.

## Pengujian

```bash
php artisan test            # 30 test: auth Breeze + alur POS/Xendit/retur (PosFlowTest)
```

Test yang sama berjalan otomatis di **GitHub Actions** (`.github/workflows/tests.yml`) pada setiap push & pull request ke `main`.

`tests/Feature/PosFlowTest.php` mencakup: pembatasan role (403), transaksi tunai (stok & mutasi), webhook Xendit idempoten, restock, opname, dan persetujuan retur.
