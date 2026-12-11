# POS Minimart Chris — Sistem Point of Sale & Manajemen Operasional

Aplikasi **Point of Sale (POS)** dan manajemen inventaris berbasis web yang dibangun menggunakan **PHP (PDO)** dan **MySQL**. Proyek ini dirancang dengan antarmuka modern bertema **Dark Luxury** yang mendukung perpindahan **Dark Mode & Light Mode** secara dinamis, responsif untuk perangkat desktop maupun mobile, serta dilengkapi modul operasional kasir, gudang, pembelian, dan pelaporan cetak bersih.

---

## Fitur Utama

### 1. Dashboard Eksekutif
* Ringkasan KPI harian dan bulanan (Total Penjualan Hari Ini, Jumlah Transaksi, Total Barang, Pembelian Bulan Ini, serta peringatan Stok Minimum).
* Daftar aktivitas transaksi penjualan dan pembelian terbaru secara *real-time*.

### 2. Kasir & Point of Sale (`penjualan.php` & `struk.php`)
* Antarmuka kasir 2 kolom responsif dengan pencarian barang cepat.
* Perhitungan otomatis subtotal, diskon per item, PPN dinamis dari pengaturan sistem, dan kembalian.
* Validasi pembayaran otomatis agar transaksi hanya dapat diproses jika nominal bayar mencukupi.
* Cetak struk transaksi berformat kertas thermal (`@media print` bersih tanpa elemen navigasi).

### 3. Manajemen Inventaris & Pembelian
* Pengelolaan data **Barang**, **Kategori Barang**, **Stok**, dan **Vendor/Pemasok**.
* Pencatatan **Pembelian Masuk** yang otomatis memperbarui persediaan barang.
* Indikator *badge* status untuk memantau stok aman dan stok menipis.

### 4. Laporan & Mode Cetak Bersih
* **Laporan Penjualan** dan **Laporan Pembelian** dengan filter rentang tanggal.
* Dukungan cetak langsung / ekspor PDF (`Ctrl + P`) dengan tampilan tabel hitam-putih yang rapi tanpa menyertakan sidebar, topbar, maupun form filter.

### 5. Hak Akses & Pengaturan Sistem
* Manajemen pengguna (*Multi-Role Access*) dan halaman proteksi akses (`unauthorized.php`).
* Pengaturan identitas toko, persentase PPN, serta catatan *footer* struk secara terpusat melalui `pengaturan.php`.

---

## Keunggulan Antarmuka (UI/UX Overhaul)

* **Dual Theme (Dark Luxury & Light Mode):** Menggunakan CSS Variables terpusat di `assets/css/style.css` dan penyimpanan preferensi otomatis via `assets/js/theme.js` (`localStorage`).
* **Sidebar Modern & Responsif:** Dilengkapi pengelompokan kategori menu, ikon vektor SVG, serta tombol *hamburger toggle* otomatis untuk layar tablet dan smartphone.
* **Halaman Publik & Login Aman:** Desain `index.php` dan `login.php` yang bersih tanpa menampilkan kredensial demo secara terbuka.
* **Form & Modal Terstandarisasi:** Seluruh dialog tambah/edit data konsisten di semua modul dan dapat ditutup dengan tombol `ESC` maupun klik area luar (*backdrop*).

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend** | PHP 8.x (Native OOP & PDO) |
| **Database** | MySQL / MariaDB (`schema.sql` v2.0) |
| **Frontend** | HTML5, CSS3 (Custom Properties), Vanilla JavaScript |
| **Server Lokal** | XAMPP / Laragon (Apache) |

---

## Struktur Direktori

```text
pos_minimart_chris/
├── assets/
│   ├── css/
│   │   ├── style.css          # Stylesheet terpusat (Dark/Light Mode, Layout, Print)
│   │   └── dynamic.php        # Variabel gaya dinamis
│   └── js/
│       └── theme.js           # Pengelola tema Dark/Light Mode (localStorage)
├── config/
│   ├── config.php             # Konstanta aplikasi (BASE_URL, APP_NAME) & helper auth
│   └── database.php           # Kelas koneksi PDO ke MySQL
├── database/
│   └── schema.sql             # Skema database v2.0 + data awal (sample data)
├── models/                    # Kelas model (User, Barang, Penjualan, Pembelian, dll.)
├── dashboard.php              # Halaman utama KPI & aktivitas terbaru
├── penjualan.php              # Layar kasir POS
├── struk.php                  # Cetak struk thermal
├── barang.php                 # CRUD data barang
├── kategori.php               # CRUD kategori barang
├── pembelian.php              # Pencatatan pembelian dari vendor
├── stok.php                   # Monitoring persediaan & stok minimum
├── vendor.php                 # CRUD data pemasok
├── customer.php               # CRUD data pelanggan
├── users.php                  # Manajemen akun pengguna
├── laporan_penjualan.php      # Laporan & cetak rekap penjualan
├── laporan_pembelian.php      # Laporan & cetak rekap pembelian
├── pengaturan.php             # Konfigurasi toko & PPN
├── sidebar.php                # Navigasi samping SVG + injeksi tombol tema & modal ESC
├── login.php                  # Halaman autentikasi
├── index.php                  # Halaman beranda (Landing Page)
└── unauthorized.php           # Halaman peringatan akses ditolak
