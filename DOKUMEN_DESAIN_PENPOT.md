# DOKUMEN PERANCANGAN ANTARMUKA UI/UX (MOCKUP & PROTOTYPE)
## PANDUAN DESAIN PENPOT & SISTEM ANTARMUKA PENGGUNA

**Mata Kuliah:** Pemrograman Framework  
**Program Studi:** S1 Informatika — Universitas Pancasakti Tegal  
**Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.KOM.  
**Judul Sistem:** Sistem Manajemen Inventaris Pintar Berbasis Laravel dengan Integrasi Algoritma Linear Regression untuk Prediksi Stok Barang  
**Tools Prototyping:** [Penpot](https://penpot.app) (Open Source UI/UX & Design Workspace)  

---

## 1. Prinsip Desain & Pengalaman Pengguna (UI/UX Principles)

Desain antarmuka sistem dirancang dengan mengutamakan 4 pilar utama:

### 1.1 Usability (Kemudahan Penggunaan)
* **Keterbacaan Informasi Cepat (Scannability):** Data stok disajikan dengan pembeda visual instan (indikator warna: *Hijau* = Stok Aman, *Kuning* = Mendekati Reorder Point, *Merah* = Kritis/Habis).
* **Efisiensi Alur Transaksi:** Petugas gudang atau kasir dapat mencatat mutasi barang keluar/masuk dalam 3 langkah singkat tanpa navigasi yang berbelit-belit.
* **Toleransi Kesalahan (Error Prevention):** Form transaksi dilengkapi validasi *real-time* (misal: sistem menolak pengeluaran barang jika kuantitas melebihi sisa stok riil).

### 1.2 Responsivitas (Responsive Layout)
* **Grid Fleksibel:** Menggunakan struktur 12-kolom grid (Desktop: $\ge 1280px$, Laptop/Tablet: $768px - 1024px$, Mobile: $\le 640px$).
* **Adaptasi Navigasi:** 
  - Desktop: Sidebar vertikal permanen di sisi kiri.
  - Mobile/Tablet: Sidebar dapat dilipat (*collapsible drawer*) dengan tombol *hamburger menu*.

### 1.3 Alur Pengalaman Pengguna (User Experience Flow)
* **Zero Confusion di Fitur AI:** Modul Prediksi Regresi Linier tidak hanya menyajikan angka mentah, melainkan divisualisasikan dalam bentuk grafik garis (*trendline*) yang menghubungkan data historis masa lalu dengan proyeksi masa depan, lengkap dengan kartu rekomendasi tindakan (*Call-to-Action*: "Restock Sekarang").

---

## 2. Design System & Style Guide (Spesifikasi untuk Penpot)

Saat mendesain di Penpot (`penpot.app`), gunakan variabel token desain berikut:

### 2.1 Palet Warna (Color Palette)
| Token Nama | Hex Code | Penggunaan di Antarmuka |
|---|---|---|
| **Primary (Brand)** | `#2563EB` (Blue 600) | Tombol utama, menu aktif, garis grafik regresi linier |
| **Primary Hover** | `#1D4ED8` (Blue 700) | Efek hover tombol utama |
| **Success (Aman)** | `#10B981` (Emerald 500) | Indikator stok aman, transaksi masuk, titik tren aktual |
| **Warning (Perhatian)** | `#F59E0B` (Amber 500) | Peringatan stok menipis, barang mendekati reorder point |
| **Danger (Kritis)** | `#EF4444` (Rose 500) | Stok habis / kritis, tombol hapus, validasi gagal |
| **Background App** | `#F8FAFC` (Slate 50) | Warna latar belakang kanvas aplikasi |
| **Card / Surface** | `#FFFFFF` (White) | Kartu dashboard, tabel data, modal form |
| **Text Primary** | `#0F172A` (Slate 900) | Judul halaman, teks penekanan utama, angka metrik |
| **Text Secondary** | `#64748B` (Slate 500) | Label form, teks deskripsi, keterangan tabel |
| **Border / Divider** | `#E2E8F0` (Slate 200) | Garis tepi kartu, tabel, dan pemisah segmen |

### 2.2 Tipografi (Typography)
* **Font Family:** `Inter` atau `Plus Jakarta Sans` (Font standar modern Penpot)
* **Hierarchy:**
  - **H1 (Judul Halaman):** SemiBold 24px (Line height 32px)
  - **H2 (Judul Kartu / Metrik Utama):** Bold 20px / 28px
  - **H3 (Sub-judul Seksi):** Medium 16px
  - **Body / Tabel:** Regular 14px (Line height 20px)
  - **Caption / Badge:** Medium 12px (Line height 16px)

### 2.3 Komponen Utama Penpot (UI Component Library)
1. **Sidebar Navigation Item:** Ikon SVG 20x20px + Teks 14px, state `Default`, `Hover`, dan `Active` (background blue-50, text blue-600).
2. **KPI Metric Card:** Wadah card rounded-xl (12px), shadow-sm, border slate-200, icon badge lingkaran, nilai angka besar (30px), dan persentase tren perbandingan.
3. **Status Badges:** Rounded-full padding 4px 12px:
   - `Aman`: Background `#ECFDF5`, Teks `#059669`
   - `Perlu Restock`: Background `#FFFBEB`, Teks `#D97706`
   - `Kritis / Habis`: Background `#FEF2F2`, Teks `#DC2626`
4. **Data Table:** Header background slate-100 uppercase tracking-wider 12px, baris zebra / hover highlight, pagination bar di footer.
5. **Chart Container:** Wadah canvas visualisasi peramalan regresi linier dengan legend warna pembeda (Aktual vs Proyeksi Prediksi).

---

## 3. Rincian 5 Layar Utama (Screen-by-Screen Blueprint)

### Layar 1: Halaman Autentikasi (Login & Pilih Peran)
* **Tujuan:** Gerbang masuk aman pengguna sesuai hak akses (Admin Gudang, Staf Kasir, Owner).
* **Layout:** *Split-Screen* modern.
  - Sisi Kiri (Desktop): Banner grafis branding ilustrasi gudang pintar dengan slogan *"Smart Inventory Forecasting Powered by Linear Regression"*.
  - Sisi Kanan: Form login minimalis (Input Email, Input Password, Checkbox 'Ingat Saya', Tombol 'Masuk ke Sistem', dan Quick Role Switcher untuk keperluan demo dosen).

### Layar 2: Dasbor Eksekutif & Operasional (Dashboard)
* **Tujuan:** Memberikan gambaran seketika mengenai kondisi kesehatan stok persediaan saat ini.
* **Elemen:**
  - **Header:** Salam pengguna, tanggal sistem, dan tombol aksi cepat (*Quick Restock* & *Transaksi Baru*).
  - **4 Kartu KPI Utama:**
    1. Total Item Produk (cth: 124 SKU)
    2. Total Valuasi Nilai Persediaan (cth: Rp 84.500.000)
    3. Peringatan Stok Kritis (cth: 3 Barang Membutuhkan Restock Cepat)
    4. Perputaran Barang Hari Ini (cth: 48 Transaksi)
  - **Grafik Tren Pergerakan Stok:** Line chart ringkas pergerakan stok 30 hari terakhir.
  - **Tabel Peringatan Dini:** Daftar 5 barang teratas yang stoknya berada di bawah *Safety Stock*.

### Layar 3: Manajemen Master Data Produk & Inventaris
* **Tujuan:** Pengelolaan data inventaris barang secara menyeluruh (CRUD).
* **Elemen:**
  - Bar pencarian instan (*live search by name/SKU*) dan filter dropdown kategori barang.
  - Tombol aksi: *"Tambah Produk Baru"*, *"Ekspor Data"*.
  - Tabel Data: Kolom Foto/Thumbnail, Kode SKU, Nama Produk, Kategori, Harga Beli, Harga Jual, Stok Riil, Satuan, Status Stok (Badge), dan Tombol Aksi (Detail, Edit, Hapus).
  - Modal Pop-up Form Tambah/Edit Produk.

### Layar 4: Transaksi Stok Masuk & Stok Keluar
* **Tujuan:** Pencatatan mutasi fisik barang secara akurat dan cepat.
* **Elemen:**
  - Tab Switcher: `[+ Stok Masuk (Restock)]` dan `[- Stok Keluar (Penjualan/Distribusi)]`.
  - Formulir Transaksi:
    - Pemilih Barang (Dropdown dengan fitur cari).
    - Menampilkan *Stok Saat Ini* otomatis saat barang dipilih.
    - Input Kuantitas (dengan validasi langsung; jika stok keluar > stok tersedia, muncul pesan peringatan merah).
    - Input Tanggal & Catatan / Nama Supplier / Pelanggan.
  - Kartu Riwayat Transaksi Terakhir di sebelah kanan formulir.

### Layar 5: Modul Unggulan AI — Analisis Prediksi Stok (Linear Regression)
* **Tujuan:** Menguji dan mendemonstrasikan algoritma kecerdasan buatan (*Least Squares*) kepada dosen pengampu.
* **Elemen:**
  - **Panel Filter Parameter:** Dropdown pemilih produk yang ingin dianalisis, pemilihan rentang data historis (4 Minggu, 8 Minggu, atau 12 Minggu terakhir).
  - **Wadah Visualisasi Grafik Regresi (Interactive Canvas):**
    - Sumbu X: Periode Waktu ($X_1, X_2, \dots, X_n$, dan titik masa depan $X_{n+1}$).
    - Sumbu Y: Kuantitas Penjualan Barang ($Y$).
    - Garis Biru Solid: Titik-titik data penjualan aktual historis.
    - Garis Putus-putus Oranye: Garis tren regresi linier hasil estimasi rumus $\hat{Y} = a + bX$.
    - Titik Emas Berkedip: Titik proyeksi periode berikutnya.
  - **Kartu Metrik Model AI:**
    - Persamaan Regresi: $\hat{Y} = 14.5 + 3.2X$
    - Koefisien Determinasi ($R^2$): $0.89$ (Akurasi Tren Tinggi)
    - Nilai Slope / Tren Kemiringan ($b$): $+3.2$ unit/minggu (Tren Naik)
  - **Panel Rekomendasi Pengadaan Cerdas (Smart Reorder Advice):**
    - Estimasi Kebutuhan Minggu Depan: $\approx 40$ Unit
    - Stok Tersedia Saat Ini: $12$ Unit
    - Status: **KRITIS — Segera Pesan Ulang**
    - Saran Kuantitas Pembelian: **Minimal 35 Unit**
    - Tombol *"Buat Surat Pesanan ke Supplier Sekarang"*.

---

## 4. Panduan Langkah Pembuatan di Penpot (Step-by-Step Penpot Guide)

Untuk menyusun prototype ini di Penpot ([https://penpot.app](https://penpot.app)):

1. **Buat File Baru di Penpot:**
   * Buka Penpot -> Klik *"New File"* -> Beri nama **"UI/UX Prototype - Smart Inventory AI Laravel"**.
2. **Definisikan Color & Typography Assets:**
   * Masuk ke tab *Assets* (ikon buku di sisi kiri).
   * Tambahkan color tokens sesuai tabel di Bab 2.1 (`Primary #2563EB`, `Success #10B981`, `Warning #F59E0B`, `Danger #EF4444`, `Slate 50`, `Slate 900`).
3. **Buat Board Utama (Artboard / Frame):**
   * Pilih tool *Board* (shortcut `B`), buat board berukuran **Desktop (1440 x 900 px)**.
   * Gandakan menjadi 5 board sesuai 5 layar di atas:
     - Board 1: `01_Auth_Login`
     - Board 2: `02_Dashboard_Overview`
     - Board 3: `03_Product_Management`
     - Board 4: `04_Stock_Transactions`
     - Board 5: `05_AI_Linear_Regression_Prediction`
4. **Buat Master Component (Sidebar & Navbar):**
   * Buat sidebar selebar 260px di sisi kiri board dengan logo, nama aplikasi, dan 5 navigasi menu.
   * Jadikan *Component* (klik kanan -> *Create Component*) agar perubahan di satu layar otomatis teraplikasikan ke seluruh board.
5. **Hubungkan Alur Interaksi (Prototyping Interaction):**
   * Klik tab *Prototype* di sisi kanan atas Penpot.
   * Tarik garis panah koneksi:
     - Tombol "Masuk" di Board 1 $\rightarrow$ navigasi ke Board 2 (*On Click, Navigate to, Dissolve*).
     - Menu "Data Produk" di Sidebar $\rightarrow$ navigasi ke Board 3.
     - Menu "Transaksi Stok" di Sidebar $\rightarrow$ navigasi ke Board 4.
     - Menu "Prediksi Stok AI" di Sidebar $\rightarrow$ navigasi ke Board 5.
     - Tombol "Analisis AI" pada baris produk di Board 3 $\rightarrow$ langsung membuka Board 5 dengan filter produk terkait.
6. **Ekspor & Presentasi:**
   * Klik ikon tombol *Play* di pojok kanan atas Penpot untuk menjalankan simulasi prototipe interaktif secara *live* saat demonstrasi dengan dosen.

