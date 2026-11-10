<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Pengguna (3 Role: Admin, Staff, Owner)
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartstock.local'],
            [
                'name' => 'Gunawan (Admin Gudang)',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'staff@smartstock.local'],
            [
                'name' => 'Siti Rahma (Staf Kasir)',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '081234567891',
            ]
        );

        $owner = User::firstOrCreate(
            ['email' => 'owner@smartstock.local'],
            [
                'name' => 'Budi Santoso (Pemilik Usaha)',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'phone' => '081234567892',
            ]
        );

        // 2. Buat Kategori Barang
        $catMinuman = Category::firstOrCreate(['slug' => 'minuman-bahan'], ['name' => 'Bahan Baku & Minuman', 'description' => 'Bahan baku kopi, teh poci, dan olahan minuman']);
        $catMakanan = Category::firstOrCreate(['slug' => 'makanan-khas'], ['name' => 'Makanan Khas Daerah', 'description' => 'Produk olahan pangan dan cemilan khas Tegal']);
        $catBumbu = Category::firstOrCreate(['slug' => 'bumbu-dapur'], ['name' => 'Bumbu Dapur Tradisional', 'description' => 'Kecap manis, rempah, dan bumbu dapur khas']);
        $catKemasan = Category::firstOrCreate(['slug' => 'kemasan-logistik'], ['name' => 'Kemasan & Logistik', 'description' => 'Plastik vakum, kardus, dan bahan pengemas']);

        // 3. Buat Data Pemasok (Suppliers)
        $supKopi = Supplier::firstOrCreate(['name' => 'Gudang Kopi Guci Mandiri'], [
            'contact_person' => 'Bpk. Hartono',
            'phone' => '085612344321',
            'email' => 'kopi.guci@supplier.id',
            'address' => 'Jl. Wisata Guci No. 12, Bumijawa, Tegal',
        ]);

        $supTahu = Supplier::firstOrCreate(['name' => 'Sentra Tahu Adiwerna Abadi'], [
            'contact_person' => 'Ibu Maryam',
            'phone' => '087812987654',
            'email' => 'tahu.adiwerna@supplier.id',
            'address' => 'Sentra Industri Tahu, Adiwerna, Tegal',
        ]);

        $supPangan = Supplier::firstOrCreate(['name' => 'CV Pangan Nusantara Tegal'], [
            'contact_person' => 'Bpk. Slamet',
            'phone' => '081398761234',
            'email' => 'pangan.nusantara@supplier.id',
            'address' => 'Kawasan Industri Mejasem, Kramat, Tegal',
        ]);

        // 4. Buat Master Data Produk
        $productsData = [
            [
                'category_id' => $catMinuman->id,
                'supplier_id' => $supKopi->id,
                'sku' => 'SKU-KPB-01',
                'name' => 'Kopi Robusta Guci Tegal 500g',
                'description' => 'Biji kopi robusta pilihan dari lereng Gunung Slamet, Guci Tegal dengan aroma khas cokelat karamel.',
                'purchase_price' => 45000,
                'selling_price' => 65000,
                'stock' => 8, // Sengaja diset kritis untuk pengujian AI
                'unit' => 'Pcs',
                'safety_stock' => 15,
                'lead_time_days' => 3,
                // Tren penjualan naik konsisten: 15, 18, 22, 25, 29, 32, 36, 40
                'weekly_sales' => [15, 18, 22, 25, 29, 32, 36, 40],
            ],
            [
                'category_id' => $catMakanan->id,
                'supplier_id' => $supTahu->id,
                'sku' => 'SKU-THP-09',
                'name' => 'Tahu Pletok Crispy Pack',
                'description' => 'Tahu pletok khas Tegal siap goreng dalam kemasan beku higienis.',
                'purchase_price' => 18000,
                'selling_price' => 25000,
                'stock' => 14, // Perlu restock
                'unit' => 'Pack',
                'safety_stock' => 20,
                'lead_time_days' => 2,
                'weekly_sales' => [12, 11, 14, 15, 16, 15, 18, 17],
            ],
            [
                'category_id' => $catBumbu->id,
                'supplier_id' => $supPangan->id,
                'sku' => 'SKU-KCP-03',
                'name' => 'Kecap Asli Khas Tegal 600ml',
                'description' => 'Kecap manis kental gurih resep tradisional Tegal untuk olahan sate dan kupat glabed.',
                'purchase_price' => 22000,
                'selling_price' => 30000,
                'stock' => 65, // Stok aman
                'unit' => 'Botol',
                'safety_stock' => 20,
                'lead_time_days' => 2,
                'weekly_sales' => [24, 25, 26, 25, 27, 26, 25, 26],
            ],
            [
                'category_id' => $catMinuman->id,
                'supplier_id' => $supPangan->id,
                'sku' => 'SKU-TPM-04',
                'name' => 'Teh Poci Melati Tong Tji 25s',
                'description' => 'Teh celup aroma melati legendaris khas budaya minum poci Tegal.',
                'purchase_price' => 9500,
                'selling_price' => 14000,
                'stock' => 45,
                'unit' => 'Kotak',
                'safety_stock' => 15,
                'lead_time_days' => 2,
                'weekly_sales' => [20, 22, 24, 23, 26, 28, 30, 31],
            ],
            [
                'category_id' => $catMakanan->id,
                'supplier_id' => $supPangan->id,
                'sku' => 'SKU-KRA-05',
                'name' => 'Kerupuk Antor Bumbu Kelapa 250g',
                'description' => 'Kerupuk goreng pasir khas Tegal yang dibalur bumbu kelapa dan bawang gurih.',
                'purchase_price' => 12000,
                'selling_price' => 18000,
                'stock' => 30,
                'unit' => 'Bungkus',
                'safety_stock' => 12,
                'lead_time_days' => 2,
                'weekly_sales' => [10, 12, 14, 15, 13, 16, 17, 18],
            ],
        ];

        // 5. Masukkan Data Produk & Generate Transaksi Historis 8 Minggu
        foreach ($productsData as $data) {
            $weeklySales = $data['weekly_sales'];
            unset($data['weekly_sales']);

            $product = Product::firstOrCreate(['sku' => $data['sku']], $data);

            // Buat transaksi awal barang masuk (Restock besar di awal)
            $totalSales = array_sum($weeklySales);
            $initialStock = $product->stock + $totalSales;

            StockIn::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'reference_no' => 'PO-INIT-' . $product->sku,
                ],
                [
                    'supplier_id' => $product->supplier_id,
                    'user_id' => $admin->id,
                    'quantity' => $initialStock,
                    'purchase_price' => $product->purchase_price,
                    'date' => Carbon::now()->subWeeks(9)->toDateString(),
                    'notes' => 'Saldo awal persediaan dan pasokan batch 1',
                ]
            );

            // Buat transaksi keluar per minggu (8 minggu terakhir)
            for ($w = 0; $w < count($weeklySales); $w++) {
                $qty = $weeklySales[$w];
                $weeksAgo = 8 - $w;
                $txDate = Carbon::now()->subWeeks($weeksAgo)->startOfWeek()->addDays(2)->toDateString();

                StockOut::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'reference_no' => 'INV-W' . ($w + 1) . '-' . $product->sku,
                    ],
                    [
                        'user_id' => $staff->id,
                        'quantity' => $qty,
                        'selling_price' => $product->selling_price,
                        'date' => $txDate,
                        'notes' => 'Penjualan grosir & ritel Minggu ke-' . ($w + 1),
                    ]
                );
            }
        }
    }
}
