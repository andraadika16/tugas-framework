# SmartStock AI — Sistem Manajemen Inventaris Pintar Berbasis Laravel dengan Integrasi Algoritma Linear Regression

> **Tugas Proyek Berbasis Masalah (Problem-Based Project) UTS**  
> **Mata Kuliah:** Pemrograman Framework  
> **Program Studi:** S1 Informatika — Fakultas Teknik dan Ilmu Komputer, Universitas Pancasakti Tegal  
> **Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.KOM.  

---

## 📌 Ringkasan Proyek
**SmartStock AI** adalah aplikasi web enterprise berbasis **Framework Laravel 12** yang dirancang untuk mengatasi permasalahan nyata pada pengelolaan persediaan barang di sektor UMKM, toko grosir, dan pergudangan lokal. 

Aplikasi ini tidak hanya menyediakan pencatatan transaksi mutasi masuk dan keluar (CRUD), melainkan mengintegrasikan modul kecerdasan buatan (**Artificial Intelligence**) menggunakan **Algoritma Linear Regression (Metode Least Squares)** untuk menganalisis tren historis penjualan, memproyeksikan kebutuhan stok di periode berikutnya, serta menghitung rekomendasi kuantitas pemesanan ulang (*Reorder Point / ROP*) secara proaktif demi mencegah fenomena *Stockout* dan *Overstock*.

---

## 🚀 Fitur Utama Sistem

1. **Autentikasi & Multi-Role Berbasis Sesi:**
   - Hak akses pengguna: **Admin Gudang**, **Kasir / Staf**, dan **Pemilik Usaha (*Owner*)**.
   - Dilengkapi fitur *Quick Role Switcher* untuk kemudahan demonstrasi pengujian.
2. **Executive & Operations Dashboard:**
   - 4 Kartu KPI real-time (Total SKU, Valuasi Persediaan HPP Rp, Indikator Kritis, dan Akurasi Model AI $R^2$).
   - Sistem Peringatan Dini (*Early Warning System*) barang di bawah ambang batas *Safety Stock*.
3. **Katalog Master Data Barang (CRUD Penuh):**
   - Manajemen informasi produk, kategori, pemasok (*supplier*), harga beli/jual, stok riil, dan batas kritis.
   - Filter pencarian instan dan filter kategori/status stok.
4. **Transaksi Mutasi Stok (ACID Transaction):**
   - Pencatatan barang masuk (Restock) dan barang keluar (Penjualan).
   - Menggunakan `DB::transaction` dan `lockForUpdate` untuk mencegah selisih stok (*race condition*).
   - Validasi *real-time* anti-stok-minus.
5. **Modul Unggulan AI (Linear Regression Forecasting):**
   - Perhitungan matematis kuadrat terkecil (*Ordinary Least Squares*):
     $$\hat{Y} = a + bX$$
   - Penentuan koefisien kemiringan ($b$), konstanta ($a$), koefisien determinasi ($R^2$), dan *Mean Absolute Error* (MAE).
   - Rekomendasi kuantitas *Reorder Point* (ROP) otomatis.
   - Visualisasi grafik interaktif menggunakan **Chart.js**.

---

## 🛠️ Arsitektur & Teknologi

* **Backend Framework:** Laravel 12 (PHP 8.2+)
* **Database:** SQLite / MySQL dengan Eloquent ORM & Migrations
* **Frontend:** Laravel Blade + Tailwind CSS + Chart.js
* **AI Module:** Custom Service Layer (`app/Services/LinearRegressionService.php`)
* **Testing:** PHPUnit 11 (Automated Unit Tests)
* **Design & Mockup:** [Penpot](https://penpot.app) + Live Interactive Prototype (`ui_ux_prototype.html`)

---

## 💻 Panduan Instalasi & Menjalankan Aplikasi

1. **Clone / Buka Direktori Proyek:**
   ```bash
   cd "d:/tugas framework new"
   ```

2. **Setup Konfigurasi Environment:**
   Pastikan file `.env` sudah ada dan database SQLite terinisialisasi:
   ```bash
   php artisan key:generate
   ```

3. **Migrasi Database & Seeder Data Historis 8 Minggu:**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Buka peramban di: **`http://127.0.0.1:8000`**

5. **Menjalankan Pengujian Otomatis (Unit Test):**
   ```bash
   php vendor/phpunit/phpunit/phpunit
   ```

---

## 🔑 Akun Demo Pengujian

| Peran | Email | Password |
|---|---|---|
| **Admin Gudang** | `admin@smartstock.local` | `password` |
| **Kasir / Staf** | `staff@smartstock.local` | `password` |
| **Pemilik Usaha** | `owner@smartstock.local` | `password` |

---

## 📑 Berkas Dokumentasi Tugas

* 📄 [**`DOKUMEN_ANALISIS_SISTEM.md`**](file:///d:/tugas%20framework%20new/DOKUMEN_ANALISIS_SISTEM.md): Analisis Kebutuhan Sistem & Arsitektur AI (Tahap 1)
* 🎨 [**`DOKUMEN_DESAIN_PENPOT.md`**](file:///d:/tugas%20framework%20new/DOKUMEN_DESAIN_PENPOT.md): Panduan Desain & Style Guide Penpot (Tahap 2)
* 💻 [**`ui_ux_prototype.html`**](file:///d:/tugas%20framework%20new/ui_ux_prototype.html): High-Fidelity Interactive UI/UX Prototype
* 🎤 [**`PANDUAN_PRESENTASI_UTS.md`**](file:///d:/tugas%20framework%20new/PANDUAN_PRESENTASI_UTS.md): Panduan Demo 1-on-1 dengan Dosen Pengampu
