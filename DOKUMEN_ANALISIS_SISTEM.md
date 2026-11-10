# DOKUMEN ANALISIS SISTEM & KEBUTUHAN (SYSTEM ANALYSIS)

**Mata Kuliah:** Pemrograman Framework  
**Program Studi:** S1 Informatika — Universitas Pancasakti Tegal  
**Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.KOM.  
**Judul Tugas:** Sistem Manajemen Inventaris Pintar Berbasis Laravel dengan Integrasi Algoritma Linear Regression untuk Prediksi Stok Barang  

---

## 1. Analisis & Uraian Permasalahan Nyata (Problem Identification)

### 1.1 Latar Belakang Masalah
Dalam ekosistem bisnis modern, khususnya pada sektor usaha dagang, pergudangan, dan UMKM ritel/grosir di daerah, pengelolaan stok barang (*inventory management*) merupakan urat nadi keberlangsungan operasional. Namun, mayoritas pelaku usaha masih mengelola persediaan secara konvensional, seperti mengandalkan pencatatan manual di buku, lembar kerja terpisah (spreadsheet), atau perkiraan intuitif (*feeling*) pemilik toko.

Praktik konvensional tersebut menimbulkan dua permasalahan nyata yang fatal:
1. **Fenomena *Stockout* (Kekurangan Stok):** Ketika barang laris mendadak habis tanpa disadari, pelaku usaha kehilangan potensi penjualan, mengecewakan pelanggan, dan berisiko kehilangan pangsa pasar kepada kompetitor.
2. **Fenomena *Overstock* (Kelebihan Stok):** Menumpuknya barang yang perputarannya lambat (*slow-moving items*) menyebabkan modal kerja tertahan (*dead stock*), biaya sewa/penyimpanan gudang membengkak, serta memperbesar risiko kerusakan atau kedaluwarsa barang.
3. **Ketiadaan Sistem Pendukung Keputusan Berbasis Data:** Pengambilan keputusan kapan harus memesan ulang (*reorder point*) dan berapa jumlah barang yang harus dipesan (*order quantity*) belum didasarkan pada analisis tren historis penjualan yang terukur secara matematis.

### 1.2 Solusi yang Ditawarkan
Melalui proyek ini, dikembangkan sebuah **Sistem Manajemen Inventaris Pintar Berbasis Framework Laravel** yang dilengkapi modul analitik kecerdasan buatan sederhana namun akurat, yaitu **Algoritma Linear Regression (Regresi Linier Sederhana - Least Squares Method)**. Sistem ini tidak hanya berfungsi sebagai aplikasi pencatatan transaksi masuk dan keluar (CRUD), melainkan bertindak sebagai asisten pintar yang memprediksi kebutuhan stok barang di masa mendatang dan memberikan rekomendasi pengadaan secara proaktif.

---

## 2. Analisis Kebutuhan Pengguna (User Requirements)

Sistem dirancang untuk melayani 3 (tiga) peran pengguna (*roles*) dengan hak akses dan kebutuhan fungsional yang berbeda:

### 2.1 Admin Gudang / Manajer Logistik
* **Karakteristik:** Bertanggung jawab penuh terhadap perputaran logistik, master data, dan ketersediaan barang.
* **Kebutuhan Pengguna:**
  * Mengelola katalog master data barang (nama, SKU/kode, kategori, satuan, harga beli, harga jual, stok minimal/safety stock).
  * Mengelola data pemasok (*suppliers*).
  * Menyetujui dan mencatat penerimaan stok masuk (*restock/purchasing*) serta pengeluaran barang.
  * Mengakses modul prediksi stok berbasis Linear Regression untuk melihat perkiraan kebutuhan barang $N$ hari/minggu ke depan.
  * Mendapatkan notifikasi peringatan dini (*stock early warning*) jika stok riil mendekati titik kritis atau diprediksi habis sebelum pasokan baru tiba.
  * Mengunduh rekap laporan mutasi stok dan hasil analisis prediksi dalam format cetak/PDF/Excel.

### 2.2 Kasir / Staf Operasional Lapangan
* **Karakteristik:** Petugas harian yang menangani transaksi keluar barang (penjualan ritel/distribusi) dan input fisik barang masuk.
* **Kebutuhan Pengguna:**
  * Melakukan pencatatan transaksi barang keluar (*sales / dispatch*) secara cepat dan akurat.
  * Memeriksa ketersediaan stok fisik barang saat ini (*real-time stock availability*).
  * Melakukan *stock opname* untuk mencocokkan stok fisik dengan stok sistem.

### 2.3 Pemilik Usaha (Owner / Stakeholder)
* **Karakteristik:** Pengambil keputusan strategis keuangan dan operasional.
* **Kebutuhan Pengguna:**
  * Melihat ringkasan eksekutif (*Executive Dashboard*) terkait nilai total aset persediaan, tren penjualan bulanan, dan efisiensi modal.
  * Mengetahui daftar barang yang masuk kategori *fast-moving* vs *slow-moving*.
  * Menyetujui rencana anggaran pengadaan barang berdasarkan hasil rekomendasi peramalan (*forecasting recommendation*).

---

## 3. Analisis Kebutuhan Sistem

### 3.1 Kebutuhan Fungsional (Functional Requirements)

| Kode | Modul / Fitur | Deskripsi Fungsional | Target UTS ($\ge$50%) |
|---|---|---|:---:|
| **FR-01** | **Otentikasi & Otorisasi** | Sistem menyediakan fitur registrasi, login, logout, dan manajemen sesi pengguna dengan hak akses berbasis role (Admin, Staf, Owner). | **Ya** |
| **FR-02** | **Manajemen Master Data** | CRUD master data barang, kategori barang, satuan, dan data rekanan/supplier, termasuk penentuan batas stok minimal (*minimum stock threshold*). | **Ya** |
| **FR-03** | **Manajemen Transaksi Masuk** | Pencatatan transaksi penerimaan barang dari supplier yang secara otomatis menambah kuantitas stok barang di gudang. | **Ya** |
| **FR-04** | **Manajemen Transaksi Keluar** | Pencatatan pengeluaran atau penjualan barang yang secara otomatis memotong stok barang dengan validasi stok tidak boleh minus. | **Ya** |
| **FR-05** | **Dashboard & Riwayat Mutasi** | Tampilan ringkasan stok riil, kartu stok (*stock ledger*), dan riwayat pergerakan keluar-masuk barang secara kronologis. | **Ya** |
| **FR-06** | **Modul Algoritma Linear Regression** | Sistem mengagregasi data historis penjualan barang per periode (mingguan/bulanan) dan menghitung nilai koefisien $a$ (konstanta) dan $b$ (kemiringan/slope) untuk memproyeksikan penjualan periode berikutnya. | Rencana / Evaluasi |
| **FR-07** | **Evaluasi Akurasi Prediksi** | Sistem menghitung metrik performa model regresi seperti *Mean Absolute Error* (MAE) atau Koefisien Determinasi ($R^2$) guna memberikan indikator tingkat keandalan prediksi. | Rencana UAS |
| **FR-08** | **Early Warning & Reorder Recommendation** | Sistem membandingkan sisa stok saat ini dengan hasil proyeksi Linear Regression, lalu menandai status barang (*Aman*, *Perlu Restock*, *Kritis/Habis*) dan menyarankan kuantitas pembelian. | Rencana UAS |
| **FR-09** | **Pelaporan & Ekspor Data** | Mencetak atau mengekspor laporan transaksi inventaris dan laporan analisis peramalan stok ke dalam format PDF/Excel. | Rencana UAS |

---

### 3.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)

1. **Performa (Performance):**
   * Proses kalkulasi algoritma regresi linier pada kumpulan data historis $\le$ 1.000 transaksi harus selesai dalam waktu kurang dari 1,5 detik.
   * Waktu muat halaman (*page load time*) rata-rata di bawah 2 detik pada jaringan standar.
2. **Keamanan (Security):**
   * Password dienkripsi menggunakan algoritma *Bcrypt* atau *Argon2*.
   * Menggunakan perlindungan bawaan Laravel: pencegahan *Cross-Site Request Forgery* (CSRF), *SQL Injection* via Eloquent ORM Parameter Binding, dan *Cross-Site Scripting* (XSS) via Blade escaping engine.
3. **Integritas Data (Data Integrity & Reliability):**
   * Transaksi stok keluar-masuk menggunakan *Database Transactions* (`DB::transaction`) untuk memastikan sifat ACID (*Atomicity, Consistency, Isolation, Durability*), sehingga tidak terjadi selisih stok jika terjadi kegagalan jaringan di tengah proses.
4. **Antarmuka & Pengalaman Pengguna (Usability & Responsiveness):**
   * Tampilan antarmuka responsif (dapat dibuka dengan nyaman pada layar desktop, tablet, maupun smartphone) menggunakan styling Tailwind CSS atau Bootstrap.
   * Visualisasi grafik tren dan hasil peramalan disajikan dalam bentuk chart interaktif menggunakan Chart.js atau ApexCharts.
5. **Kemudahan Pemeliharaan (Maintainability & Clean Code):**
   * Struktur kode menerapkan arsitektur MVC (*Model-View-Controller*) murni dengan pemisahan logika kalkulasi matematika AI ke dalam *Service Layer* terisolasi (`LinearRegressionService.php`), sehingga mudah diuji (*unit test*) dan dipresentasikan di depan dosen.

---

## 4. Arsitektur Sistem & Alur Integrasi Laravel dengan AI (Linear Regression)

### 4.1 Formulasi Matematis Linear Regression (Metode Least Squares)
Model prediksi menggunakan persamaan regresi linier sederhana:
$$\hat{Y} = a + bX$$

Dimana:
* **$X$ (Variabel Bebas):** Periode waktu historis (misal minggu ke-1, 2, 3, ... $n$).
* **$Y$ (Variabel Terikat):** Jumlah barang yang keluar/terjual pada periode $X$.
* **$\hat{Y}$:** Nilai estimasi penjualan barang pada periode mendatang ($X_{n+1}$).
* **$b$ (Slope / Gradien):** Kecepatan tren kenaikan/penurunan penjualan per satuan periode:
  $$b = \frac{n \sum (XY) - (\sum X)(\sum Y)}{n \sum (X^2) - (\sum X)^2}$$
* **$a$ (Intercept / Konstanta):** Titik potong sumbu $Y$ saat $X = 0$:
  $$a = \frac{\sum Y - b(\sum X)}{n}$$

Setelah nilai proyeksi kebutuhan penjualan $\hat{Y}$ diperoleh, sistem menghitung **Rekomendasi Reorder Point (ROP)**:
$$\text{Rekomendasi Restock} = (\hat{Y} \times \text{Lead Time}) + \text{Safety Stock} - \text{Stok Tersedia}$$

---

### 4.2 Diagram Arsitektur Sistem

```
+--------------------------------------------------------------------------+
|                                CLIENT TIER                               |
|          Web Browser (Desktop / Mobile) - Tailwind CSS + Chart.js        |
+--------------------------------------------------------------------------+
                                     |  HTTP Request / Inertia / Blade
                                     v
+--------------------------------------------------------------------------+
|                              LARAVEL BACKEND                             |
|                                                                          |
|  [ Routes (web.php / api.php) ]                                          |
|                 |                                                        |
|                 v                                                        |
|  [ Middleware ] (Auth, Role Check, CSRF Verify)                          |
|                 |                                                        |
|                 v                                                        |
|  [ Controllers ]                                                         |
|       - AuthController & DashboardController                             |
|       - ProductController & StockTransactionController                   |
|       - StockPredictionController <------------------------+             |
|                 |                                          |             |
|                 v                                          | (Kirim Data |
|  [ Service Layer / AI Engine ]                             |  Hasil      |
|       - LinearRegressionService.php                        |  Prediksi)  |
|         * Ekstraksi deret waktu (Time Series Aggregator)   |             |
|         * Hitung koefisien (Slope b, Intercept a, Nilai R2)|             |
|         * Proyeksi Periode Masa Depan (Y = a + bX)         |             |
|         * Hitung Safety Stock & Rekomendasi Restock        |             |
|                 |                                          |             |
|                 v                                          |             |
|  [ Eloquent ORM / Models ]                                 |             |
|       (Product, Category, StockIn, StockOut, Supplier)     |             |
+------------------------------------------------------------|-------------+
                                     |                       |
                                     v                       |
+------------------------------------------------------------+-------------+
|                              DATABASE TIER                               |
|        MySQL / SQLite Relational Database (Transaksional & Log Historis) |
+--------------------------------------------------------------------------+
```

---

### 4.3 Alur Integrasi & Pemrosesan Data (Sequence Flow)

1. **Pengumpulan Data Transaksi:**
   Staf mencatat setiap kejadian barang keluar (`stock_outs`) lengkap dengan kuantitas dan tanggal transaksi. Data ini tersimpan di basis data secara konsisten.
2. **Pemicu Modul Prediksi (*Trigger*):**
   Ketika Manajer Gudang membuka halaman analisis peramalan barang tertentu, `StockPredictionController` memanggil `LinearRegressionService`.
3. **Agregasi Data Deret Waktu (*Data Preprocessing*):**
   `LinearRegressionService` menarik riwayat penjualan barang tersebut selama $N$ periode ke belakang (misal 8 minggu terakhir) dan mengelompokkannya ke dalam koordinat pasangan data $(X_i, Y_i)$.
4. **Eksekusi Komputasi Regresi (*Model Training & Inference*):**
   * Menghitung nilai $\sum X, \sum Y, \sum XY, \sum X^2$.
   * Menentukan nilai kemiringan $b$ dan konstanta $a$.
   * Mengukur nilai korelasi / $R^2$ (koefisien determinasi) untuk memvalidasi apakah tren penjualan linier atau fluktuatif acak.
   * Memasukkan nilai periode masa depan ($X_{prediksi}$) ke dalam rumus $\hat{Y} = a + bX$.
5. **Kalkulasi Status Ambang Batas (*Stock Health Evaluation*):**
   Service membandingkan stok fisik gudang saat ini dengan $\hat{Y}$. Apabila stok fisik $<$ kebutuhan periode berikutnya, sistem memicu status *"Peringatan: Stok Habis dalam Waktu Dekat"*.
6. **Penyajian Data ke Pengguna (*Visualization*):**
   Controller mengembalikan struktur data JSON atau variabel Blade yang berisi:
   * Riwayat data aktual ($X, Y$)
   * Titik garis tren regresi
   * Nilai prediksi masa depan ($\hat{Y}$)
   * Rekomendasi jumlah pengadaan barang
   View merender grafik garis menggunakan **Chart.js** sehingga dosen atau penguji dapat melihat garis tren historis dan titik proyeksi ke depan secara visual.

