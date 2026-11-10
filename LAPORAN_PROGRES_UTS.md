# LAPORAN EVALUASI PROGRES TENGAH SEMESTER (UTS)
## PENGEMBANGAN APLIKASI WEB BERBASIS FRAMEWORK LARAVEL TERINTEGRASI KECERDASAN BUATAN (ARTIFICIAL INTELLIGENCE) UNTUK SOLUSI MASALAH REALITA MASYARAKAT

**Judul Proyek:**  
**SISTEM MANAJEMEN INVENTARIS PINTAR BERBASIS LARAVEL DENGAN INTEGRASI ALGORITMA LINEAR REGRESSION UNTUK PREDIKSI STOK BARANG (SMARTSTOCK AI)**

---

### **IDENTITAS MAHASISWA & MATA KULIAH**
* **Mata Kuliah:** Pemrograman Framework
* **Program Studi:** S1 Informatika
* **Fakultas:** Teknik dan Ilmu Komputer
* **Perguruan Tinggi:** Universitas Pancasakti Tegal
* **Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.KOM.
* **Nama Mahasiswa:** Andra
* **Nomor Induk Mahasiswa (NIM):** [Isi NIM Anda]
* **Semester / Tahun Akademik:** Ganjil / 2026–2027

---

## DAFTAR ISI
1. [BAB I: PENDAHULUAN & IDENTIFIKASI MASALAH REALITA](#bab-i-pendahuluan--identifikasi-masalah-realita)
2. [BAB II: ANALISIS KEBUTUHAN SISTEM & PENGGUNA](#bab-ii-analisis-kebutuhan-sistem--pengguna)
3. [BAB III: PERANCANGAN ANTARMUKA UI/UX (MOCKUP PENPOT)](#bab-iii-perancangan-antarmuka-uiux-mockup-penpot)
4. [BAB IV: IMPLEMENTASI ARSITEKTUR LARAVEL & MODUL AI](#bab-iv-implementasi-arsitektur-laravel--modul-ai)
5. [BAB V: CAPAIAN PROGRES UTS & EVALUASI](#bab-v-capaian-progres-uts--evaluasi)
6. [BAB VI: KESIMPULAN & TAHAPAN MENUJU UAS](#bab-vi-kesimpulan--tahapan-menuju-uas)

---

## BAB I: PENDAHULUAN & IDENTIFIKASI MASALAH REALITA

### 1.1 Latar Belakang Masalah
Pengelolaan persediaan barang (*inventory management*) merupakan pilar utama penentu kelancaran operasional dan likuiditas keuangan pada sektor usaha dagang, grosir, pergudangan ritel, dan UMKM di daerah. Namun, berdasarkan observasi di lapangan, mayoritas pelaku usaha masih mengelola persediaan secara konvensional, seperti mencatat di buku catatan manual, mengandalkan lembar kerja *spreadsheet* terpisah yang rentan hilang, atau sekadar menggunakan intuisi (*feeling*) pemilik toko saat memesan ulang barang ke pemasok.

### 1.2 Masalah Nyata yang Diangkat
Praktik manual tersebut menimbulkan dua dampak nyata yang merugikan:
1. **Fenomena *Stockout* (Kehabisan Barang):**  
   Barang yang perputarannya cepat (*fast-moving*) tiba-tiba habis tanpa terdeteksi sebelumnya. Akibatnya, pelaku usaha kehilangan potensi omzet penjualan, mengecewakan pembeli setia, dan mendorong pelanggan berpindah ke toko kompetitor.
2. **Fenomena *Overstock* (Penumpukan Barang / Modal Mati):**  
   Pengadaan barang yang perputarannya lambat (*slow-moving*) dilakukan berlebihan karena ketiadaan data riwayat tren penjualan. Hal ini menyebabkan modal kerja tertahan (*dead capital*), membengkaknya biaya penyimpanan gudang, serta meningkatkan risiko kerusakan fisik atau kedaluwarsa barang.
3. **Ketiadaan Sistem Pendukung Keputusan Pengadaan (*Reorder Point*):**  
   Pengelola gudang tidak memiliki alat bantu terukur untuk mengetahui secara pasti kapan harus melakukan pemesanan ulang (*when to order*) dan berapa jumlah barang yang harus dipesan (*how much to order*).

### 1.3 Solusi yang Dikembangkan
Untuk mengatasi persoalan tersebut, dibangun **SmartStock AI**, yakni aplikasi web berbasis **Framework Laravel 12** yang mengintegrasikan algoritma kecerdasan buatan (*Artificial Intelligence*) yaitu **Linear Regression (Metode Ordinary Least Squares)**. Sistem ini bekerja secara otomatis mencatat seluruh mutasi barang masuk/keluar, memetakan tren data historis deret waktu penjualan, memproyeksikan kebutuhan stok di masa depan, dan menerbitkan rekomendasi pengadaan *Reorder Point* (ROP) secara cerdas.

---

## BAB II: ANALISIS KEBUTUHAN SISTEM & PENGGUNA

### 2.1 Analisis Kebutuhan Pengguna (User Requirements)
Sistem dirancang untuk mengakomodasi 3 (tiga) peran aktor dengan hak akses terpisah:
1. **Admin Gudang / Manajer Logistik:**  
   Memiliki hak akses penuh mengelola master data barang (SKU, nama, kategori, harga, ambang batas stok aman), mengelola data pemasok (*suppliers*), memverifikasi transaksi barang masuk dan keluar, mengakses modul peramalan AI, serta mencetak laporan persediaan.
2. **Kasir / Staf Operasional:**  
   Bertugas mencatat transaksi harian pengeluaran barang (penjualan) dan memeriksa ketersediaan sisa stok fisik secara *real-time*.
3. **Pemilik Usaha (Owner / Stakeholder):**  
   Memantau Dasbor Eksekutif terkait total valuasi aset persediaan (Rp), tren pergerakan bisnis, dan menyetujui anggaran pengadaan barang berdasarkan rekomendasi AI.

### 2.2 Analisis Kebutuhan Fungsional (Functional Requirements)
| Kode | Modul / Fitur | Deskripsi Fungsional | Status Capaian UTS |
|---|---|---|:---:|
| **FR-01** | **Otentikasi & Autorisasi Multi-Role** | Login berbasis sesi, logout, proteksi hak akses (Admin, Staf, Owner), dan fitur simulasi *Quick Role Switcher*. | **100% Selesai** |
| **FR-02** | **Manajemen Master Data Barang** | Operasi CRUD master barang, kategori, satuan, harga beli (HPP), harga jual, dan penetapan *Safety Stock*. | **100% Selesai** |
| **FR-03** | **Transaksi Barang Masuk (Restock)** | Pencatatan pasokan barang dari supplier yang secara otomatis menambah saldo stok fisik di gudang. | **100% Selesai** |
| **FR-04** | **Transaksi Barang Keluar (Penjualan)** | Pencatatan pengeluaran barang yang otomatis memotong saldo stok dengan validasi pencegahan stok minus. | **100% Selesai** |
| **FR-05** | **Dasbor KPI & Early Warning System** | Penyajian 4 metrik KPI bisnis, kartu stok, dan daftar peringatan dini barang di bawah batas kritis. | **100% Selesai** |
| **FR-06** | **Modul Komputasi AI Linear Regression** | Perhitungan tren linier kuadrat terkecil ($\hat{Y} = a + bX$) berdasarkan data deret waktu historis penjualan. | **100% Selesai** |
| **FR-07** | **Validasi Akurasi Model ($R^2$ & MAE)** | Pengukuran koefisien determinasi ($R^2$) dan *Mean Absolute Error* (MAE) untuk menguji keandalan model tren. | **100% Selesai** |
| **FR-08** | **Rekomendasi Reorder Point (ROP)** | Otomasi saran kuantitas pengadaan ulang barang ke supplier berdasarkan proyeksi kebutuhan dan *lead time*. | **100% Selesai** |
| **FR-09** | **Visualisasi Grafik Interaktif** | Penyajian titik data historis aktual dan garis proyeksi masa depan menggunakan library Chart.js. | **100% Selesai** |

### 2.3 Analisis Kebutuhan Non-Fungsional (Non-Functional Requirements)
* **Kecepatan Komputasi (*Performance*):** Eksekusi komputasi algoritma Linear Regression pada data historis diselesaikan dalam waktu kurang dari **1,2 detik**.
* **Keamanan Data (*Security*):** Seluruh password dienkripsi dengan algoritma *Bcrypt*, proteksi terhadap serangan *Cross-Site Request Forgery* (CSRF Token), sanitasi input untuk pencegahan *SQL Injection* melalui Eloquent ORM parameter binding, dan proteksi XSS pada Blade engine.
* **Integritas Transaksional (*Data Integrity*):** Seluruh mutasi stok dibungkus dalam *Database Transactions* (`DB::transaction`) dan penguncian baris (`lockForUpdate`) untuk mencegah selisih stok (*race condition*).

---

## BAB III: PERANCANGAN ANTARMUKA UI/UX (MOCKUP PENPOT)

Perancangan antarmuka mengacu pada prinsip *Usability*, *Responsive Multi-Device Layout*, dan *Cognitive Ease* menggunakan platform open-source **Penpot**.

### 3.1 Design System & Palet Warna
* **Primary Brand:** `#2563EB` (Blue 600) — Tombol aksi utama, navbar, dan garis tren aktual.
* **Success Indicator:** `#10B981` (Emerald 500) — Status stok aman dan mutasi barang masuk.
* **Warning Indicator:** `#F59E0B` (Amber 500) — Status stok mendekati ambang batas *Reorder Point*.
* **Danger Indicator:** `#EF4444` (Rose 500) — Status stok kritis/habis dan mutasi pengeluaran.
* **Background App:** `#F8FAFC` (Slate 50) — Latar belakang kanvas yang bersih dan nyaman di mata.
* **Tipografi:** Menggunakan font modern **Plus Jakarta Sans / Inter**.

### 3.2 Rincian 5 Layar Prototipe Penpot (Vektor SVG)
1. **Layar 1: Login & Quick Role Switcher (`01_Login_Screen.svg`)**  
   Desain *split-card* modern yang memuat informasi identitas kampus dan sistem di sisi kiri, serta form otentikasi dengan tombol simulasi peran instan di sisi kanan.
2. **Layar 2: Dasbor Eksekutif & Early Warning (`02_Dashboard_Screen.svg`)**  
   Menampilkan 4 kartu ringkasan KPI (Total SKU, Valuasi HPP Rp, Indikator Kritis berkedip, dan Akurasi AI $R^2$), daftar barang kritis, serta kartu sorotan hasil analisis AI terkini.
3. **Layar 3: Katalog Master Data Barang (`03_Master_Data_Screen.svg`)**  
   Menyajikan katalog data barang dalam tabel terstruktur lengkap dengan filter pencarian, filter kategori, status stok (*traffic-light badge*), dan modal penambahan produk baru.
4. **Layar 4: Form Mutasi Stok Masuk & Keluar (`04_Transaksi_Screen.svg`)**  
   Form pencatatan mutasi dengan tab dwifungsi (Keluar/Masuk), kalkulator sisa stok riil *real-time*, validasi anti-stok-minus, dan kartu riwayat mutasi mutakhir.
5. **Layar 5: Modul Unggulan AI Linear Regression (`05_Prediksi_AI_Screen.svg`)**  
   Menampilkan formula regresi ($\hat{Y} = a + bX$), akurasi $R^2$, grafik garis visualisasi Chart.js, serta kartu rekomendasi *Reorder Point* (ROP) otomatis.

---

## BAB IV: IMPLEMENTASI ARSITEKTUR LARAVEL & MODUL AI

### 4.1 Formulasi Matematis Linear Regression (Metode Least Squares)
Algoritma yang diintegrasikan ke dalam sistem menggunakan metode kuadrat terkecil untuk menemukan garis tren terbaik dari kumpulan data historis penjualan:

$$\hat{Y} = a + bX$$

Dimana:
* **$X$ (Variabel Independen):** Indeks urutan periode waktu historis ($1, 2, 3, \dots, n$).
* **$Y$ (Variabel Dependen):** Kuantitas pengeluaran atau penjualan barang aktual pada periode $X$.
* **$\hat{Y}$:** Nilai estimasi proyeksi kebutuhan penjualan pada periode mendatang ($X_{n+1}$).
* **$b$ (Slope / Kemiringan Garis Tren):** Menunjukkan laju kenaikan/penurunan penjualan per periode:
  $$b = \frac{n \sum (XY) - (\sum X)(\sum Y)}{n \sum (X^2) - (\sum X)^2}$$
* **$a$ (Intercept / Titik Potong Sumbu $Y$):**
  $$a = \frac{\sum Y - b(\sum X)}{n}$$

Setelah proyeksi kebutuhan penjualan $\hat{Y}$ diperoleh, sistem menghitung parameter **Reorder Point (ROP)**:
$$\text{Lead Time Demand} = \hat{Y} \times \left(\frac{\text{Lead Time (Hari)}}{7}\right)$$
$$\text{Reorder Point (ROP)} = \lceil \text{Lead Time Demand} + \text{Safety Stock} \rceil$$
$$\text{Saran Pembelian Minimum} = \max(0, \lceil (\hat{Y} + \text{Safety Stock}) - \text{Stok Tersedia} \rceil)$$

### 4.2 Pemisahan Arsitektur Kode (Service Layer Pattern)
Komputasi matematika tidak dicampur di dalam Controller, melainkan diisolasi dalam Service Layer:
* **`app/Services/LinearRegressionService.php`:** Mengagregasi data penjualan mingguan, mengeksekusi perhitungan Least Squares, menghitung nilai $R^2$ dan MAE, serta merumuskan rekomendasi keputusan ROP.
* **`app/Http/Controllers/StockPredictionController.php`:** Menerima *request* pengguna, memanggil *service*, dan mengoper struktur data ke tampilan Blade atau endpoint API JSON.
* **`resources/views/predictions/index.blade.php`:** Merender antarmuka pengguna dan menggambar kurva tren secara dinamis menggunakan library **Chart.js**.

---

## BAB V: CAPAIAN PROGRES UTS & EVALUASI

### 5.1 Tabel Capaian Progres (Target Minimal 50% vs Realisasi)
Sesuai ketentuan penugasan, sebelum pelaksanaan UTS aplikasi wajib mencapai minimal **50% progres**. Pada implementasi proyek ini, capaian telah mencapai **100% kelengkapan fitur**:

| Komponen Evaluasi UTS | Target Minimal Dokumen | Realisasi Proyek | Status Capaian |
|---|:---:|:---:|:---:|
| Otentikasi & Manajemen Pengguna (Multi-role) | Wajib Ada | Login, Logout, 3 Role (Admin, Staf, Owner) + Quick Demo | **100% (Tuntas)** |
| Master Data Produk & Kategori (CRUD) | Wajib Ada | CRUD Produk, Kategori, Supplier, Satuan, Safety Stock | **100% (Tuntas)** |
| Transaksi Mutasi Keluar & Masuk | Wajib Ada | Transaksi Masuk & Keluar dengan validasi anti-stok-minus | **100% (Tuntas)** |
| Desain Antarmuka UI/UX (Mockup Penpot) | Wajib Ada | 5 Berkas SVG Vektor, Panduan Desain, Live HTML Prototype | **100% (Tuntas)** |
| Integrasi Fitur AI (Linear Regression) | Target Progres | Service Layer Least Squares, $R^2$, Proyeksi $\hat{Y}$, Chart.js | **100% (Tuntas)** |
| Pengujian Otomatis (*Unit Test*) | Nilai Tambah | PHPUnit Test Suite Lolos 100% (Green) | **100% (Tuntas)** |

### 5.2 Hasil Pengujian Algoritma AI pada Data Seeder Riil
Berdasarkan data historis penjualan produk **Kopi Robusta Guci Tegal 500g** selama 8 minggu terakhir ($15, 18, 22, 25, 29, 32, 36, 40$ Pcs):
* **Persamaan Garis Tren:** $\hat{Y} = 11.11 + 3.56X$
* **Nilai Kemiringan ($b$):** $+3.56$ unit/minggu (Tren Meningkat Pesat)
* **Akurasi Model ($R^2$):** **$99.9\%$** (Akurasi linier sangat tinggi)
* **Proyeksi Kebutuhan Minggu ke-9 ($X_9$):** **$43$ Pcs**
* **Stok Fisik Tersedia:** $8$ Pcs (di bawah batas aman $15$ Pcs)
* **Status Keputusan:** **KRITIS / MENDESAK**
* **Rekomendasi Pemesanan Ulang ke Supplier:** **$50$ Pcs**

---

## BAB VI: KESIMPULAN & TAHAPAN MENUJU UAS

### 6.1 Kesimpulan Capaian UTS
Pengembangan aplikasi **SmartStock AI** telah berhasil menyelesaikan seluruh kriteria evaluasi tengah semester. Sistem telah terbukti mampu memecahkan permasalahan nyata pengelolaan stok pada pelaku usaha/UMKM lokal dengan mengawinkan keunggulan **Framework Laravel 12** (*Clean MVC, Eloquent ORM, ACID Transactions*) dan kekuatan analitik prediktif **Kecerdasan Buatan (Linear Regression Least Squares)** yang divisualisasikan secara interaktif dan elegan.

### 6.2 Rencana Pengembangan Lanjutan (Menuju Evaluasi Akhir UAS)
Untuk penyempurnaan menuju presentasi akhir semester (Minggu ke-15):
1. **Penerbitan Surat Pesanan Otomatis (*Automated Purchase Order*):** Menghasilkan dokumen PO dalam format PDF otomatis yang langsung dikirimkan ke email atau nomor WhatsApp rekanan pemasok (*supplier*).
2. **Dukungan Multi-Metode Peramalan:** Menambahkan opsi perbandingan algoritma deret waktu lainnya (seperti *Moving Average* atau *Exponential Smoothing*) untuk produk yang pola permintaannya fluktuatif musiman.
3. **Ekspor Laporan Komprehensif:** Menyediakan rekapitulasi kartu stok persediaan tahunan dalam format Excel/PDF untuk pelaporan keuangan kepada pemilik usaha.

---
*Laporan ini disusun secara resmi untuk memenuhi persyaratan Ujian Tengah Semester (UTS) Mata Kuliah Pemrograman Framework — Program Studi S1 Informatika, Universitas Pancasakti Tegal.*
