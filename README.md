# 🧊 Frozen Food Inventory & Sales Management System

Aplikasi berbasis web untuk mencatat manajemen stok, pencatatan stok masuk (*stock-in*), transaksi penjualan (*Point of Sale*), serta pemantauan pendapatan dan stok kritis pada bisnis Frozen Food (seperti sosis, dimsum, nugget, dll).

Dibangun menggunakan **Laravel 11** dan **Bootstrap 5**.

---

## 🚀 Fitur Utama

- **📊 Dashboard Interaktif:**
  - Ringkasan total varian produk & unit stok tersedia.
  - Tracking pemasukan riil hari ini dan akumulasi total pemasukan.
  - Log 5 transaksi penjualan terkini.
  - *Alert* otomatis untuk produk dengan stok kritis ($\le$ 5 pack).
- **📦 Master Data:**
  - Manajemen Kategori Frozen Food (*CRUD*).
  - Manajemen Produk (Kode produk, Nama, Harga Beli/Modal, Harga Jual, Stok).
- **📥 Transaksi Stok Masuk:**
  - Pencatatan suplai stok dari supplier/pabrik.
  - Otomatis menambah kuantitas stok produk terkait (*Database Transaction*).
- **🛒 Transaksi Penjualan (POS):**
  - Pembuatan invoice penjualan dengan multi-item dinamis.
  - Validasi stok otomatis (mencegah *overselling*).
  - Pengurangan kuantitas stok secara otomatis per item transaksi.
  - Halaman cetak/detail invoice penjualan.

---

## 🛠️ Tech Stack

- **Framework:** Laravel 11.x
- **Bahasa:** PHP 8.2+
- **Database:** MySQL / MariaDB / PostgreSQL
- **Frontend:** Blade Templates, Bootstrap 5.3, Bootstrap Icons
- **Architecture:** MVC (Model - View - Controller) dengan Eloquent ORM

---

## 📂 Struktur Database & Relasi

- `categories` $\rightarrow$ Relasi **One to Many** ke `products`
- `products` $\rightarrow$ Relasi **One to Many** ke `stock_ins` dan `sale_items`
- `sales` $\rightarrow$ Relasi **One to Many** ke `sale_items`
- `sale_items` $\rightarrow$ Relasi **Belongs To** ke `products` dan `sales`

---

## ⚙️ Panduan Instalasi & Menjalankan

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal:

### 1. Clone Repositori
```bash
git clone [https://github.com/username/frozen-food-laravel.git](https://github.com/username/frozen-food-laravel.git)
cd frozen-food-laravel
