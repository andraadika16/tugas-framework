# PANDUAN DEMO & PRESENTASI 1-ON-1 UTS
## SISTEM MANAJEMEN INVENTARIS PINTAR BERBASIS LARAVEL & AI LINEAR REGRESSION

**Mata Kuliah:** Pemrograman Framework  
**Program Studi:** S1 Informatika — Universitas Pancasakti Tegal  
**Dosen Pengampu:** Gunawan Raharjo, S.Kom., M.KOM.  
**Mahasiswa:** (Isi Nama Anda)  
**NIM:** (Isi NIM Anda)  

---

## 1. Cara Menjalankan Aplikasi

Buka terminal di folder proyek (`d:\tugas framework new`), lalu jalankan perintah:

```bash
php artisan serve
```

Aplikasi dapat dibuka melalui browser pada tautan:  
👉 **`http://127.0.0.1:8000`**

*(Jika basis data perlu di-reset atau diisi ulang data simulasi 8 minggu, jalankan: `php artisan migrate:fresh --seed`)*

---

## 2. Kredensial Akun Pengguna (Demo Accounts)

Sistem sudah dilengkapi fitur **Login Cepat (Quick Login)** di halaman login, atau Anda dapat menggunakan email & password berikut:

| Peran (*Role*) | Alamat Email | Kata Sandi (*Password*) | Hak Akses Utama |
|---|---|---|---|
| **Admin Gudang** | `admin@smartstock.local` | `password` | Akses penuh master data, transaksi, analitik AI, dan dashboard |
| **Kasir / Staf** | `staff@smartstock.local` | `password` | Input transaksi keluar (penjualan) dan cek stok barang |
| **Pemilik Usaha (*Owner*)** | `owner@smartstock.local` | `password` | Akses eksekutif monitoring valuasi aset dan tren bisnis |

---

## 3. Skenario & Alur Demonstrasi di Depan Dosen (Step-by-Step)

Gunakan urutan 5 langkah berikut saat mempresentasikan aplikasi kepada dosen pengampu:

### Langkah 1: Pengantar Masalah Nyata & Halaman Login
* **Tunjukkan:** Halaman Login modern (`/login`).
* **Jelaskan:**  
  *"Sistem ini dibangun untuk menyelesaikan permasalahan nyata pada UMKM/usaha dagang, yaitu kejadian **Stockout** (kehabisan barang laris) dan **Overstock** (penumpukan barang lambat jual yang menahan modal). Sistem ini dibangun di atas Laravel 12 dengan arsitektur MVC murni."*
* **Aksi:** Klik tombol **"Admin Gudang"** pada tombol simulasi login cepat.

### Langkah 2: Dasbor Eksekutif & Early Warning System
* **Tunjukkan:** Halaman Dashboard (`/dashboard`).
* **Jelaskan:**  
  1. **4 Kartu KPI:** Total SKU barang, total valuasi nilai persediaan berdasarkan HPP gudang, counter barang kritis (dengan animasi berkedip), dan akurasi model AI ($R^2$).
  2. **Tabel Peringatan Dini (*Early Warning*):** Menampilkan barang yang berada di bawah *Safety Stock*.
* **Aksi:** Tunjukkan produk **Kopi Robusta Guci Tegal** yang berstatus *Kritis* (stok tersisa 8 pcs dari batas aman 15 pcs).

### Langkah 3: Master Data Barang (CRUD Lengkap)
* **Tunjukkan:** Halaman Master Data Barang (`/products`).
* **Jelaskan:**  
  1. Fitur pencarian instan dan filter kategori serta filter status stok (*Kritis*, *Perlu Restock*, *Aman*).
  2. Klik tombol **"+ Tambah Produk Baru"** untuk memperlihatkan form modal pop-up lengkap dengan penetapan *Safety Stock* dan *Lead Time*.
* **Poin Penilaian Dosen:** Struktur Eloquent ORM menghubungkan `Product belongsTo Category` dan `Product belongsTo Supplier`.

### Langkah 4: Transaksi Keluar & Masuk dengan Validasi Integritas Data
* **Tunjukkan:** Halaman Mutasi Stok (`/transactions`).
* **Jelaskan:**  
  1. Tab **Barang Masuk (Restock)** otomatis menambah saldo stok menggunakan *Database Transactions* (`DB::transaction`).
  2. Tab **Barang Keluar (Penjualan)** dilengkapi **validasi real-time anti-stok-minus**.
* **Aksi Demo:** Coba masukkan jumlah barang keluar melebihi stok yang tersedia (misal 99 pcs). Tunjukkan bahwa sistem secara cerdas menampilkan teks merah peringatan dan menonaktifkan tombol simpan guna menjaga integritas data persediaan.

### Langkah 5: Modul Unggulan AI — Analisis Prediksi Linear Regression
* **Tunjukkan:** Halaman Prediksi AI (`/predictions`).
* **Pilih Produk:** **Kopi Robusta Guci Tegal 500g**.
* **Jelaskan Logika Algoritma Matematika AI ke Dosen:**
  1. **Metode Least Squares:** Sistem mengambil riwayat penjualan 8 minggu terakhir ($X_1 \dots X_8$).
  2. **Persamaan Regresi:** Sistem menghitung koefisien kemiringan ($b$) dan konstanta ($a$) sehingga menghasilkan rumus garis tren:  
     $$\hat{Y} = 11.11 + 3.56X$$
  3. **Akurasi Model ($R^2$):** Koefisien determinasi mencapai **$99.9\%$**, membuktikan tren kenaikan penjualan sangat linier dan konsisten.
  4. **Proyeksi Masa Depan:** Untuk minggu ke-9 ($X_9$), estimasi kebutuhan penjualan diprediksi mencapai **$43$ Pcs**.
  5. **Visualisasi Grafik (Chart.js):**
     * Titik biru = Data penjualan aktual 8 minggu.
     * Garis putus-putus merah = Garis tren regresi Least Squares.
     * Titik bintang emas = Titik proyeksi periode berikutnya.
  6. **Sistem Rekomendasi Reorder Point (ROP):** Karena stok saat ini hanya 8 Pcs sedangkan proyeksi kebutuhan adalah 43 Pcs, sistem secara otomatis menerbitkan rekomendasi pengadaan: **"Saran Pembelian Minimum: 50 Pcs"**.

---

## 4. Jawaban Kunci Jika Ditanya Dosen Pengampu

* **T: Kenapa memilih algoritma Linear Regression untuk fitur AI-nya?**  
  *J:* Karena untuk data persediaan (*inventory time-series*), model regresi kuadrat terkecil (*Ordinary Least Squares*) memberikan hubungan kausal yang jelas antara periode waktu historis dengan tren volume permintaan, sangat efisien dihitung di sisi server tanpa latensi tinggi, dan dapat diukur tingkat keandalannya melalui koefisien determinasi ($R^2$).

* **T: Di mana logika regresi linier diletakkan dalam kode Laravel?**  
  *J:* Logika komputasi matematika regresi dipisahkan ke dalam modul khusus **Service Layer** di [`app/Services/LinearRegressionService.php`](file:///d:/tugas%20framework%20new/app/Services/LinearRegressionService.php) agar mematuhi prinsip *Clean Code*, *Single Responsibility Principle* (SRP), dan tidak membebani Controller.

* **T: Bagaimana cara mencegah selisih stok jika ada dua transaksi bersamaan?**  
  *J:* Setiap mutasi keluar/masuk dibungkus dalam `DB::transaction()` dengan teknik penguncian baris `Product::lockForUpdate()` untuk menjamin kepatuhan ACID (*Atomicity, Consistency, Isolation, Durability*).

