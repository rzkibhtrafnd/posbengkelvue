<?php

namespace Database\Seeders;

use App\Enums\ProductType;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->get()->keyBy('name');

        $products = [
            [
                'category' => 'Oli dan Pelumas',
                'code' => 'OLI-001',
                'name' => 'Oli Mesin 10W-40 1L',
                'type' => ProductType::BARANG,
                'cost_price' => 65000,
                'selling_price' => 80000,
                'stock' => 20,
                'min_stock' => 5,
                'unit' => 'Botol',
                'description' => 'Oli mesin motor 10W-40 kemasan 1 liter.',
            ],
            [
                'category' => 'Oli dan Pelumas',
                'code' => 'OLI-002',
                'name' => 'Oli Gardan 120ml',
                'type' => ProductType::BARANG,
                'cost_price' => 12000,
                'selling_price' => 18000,
                'stock' => 25,
                'min_stock' => 5,
                'unit' => 'Botol',
                'description' => 'Oli gardan motor matic kemasan 120 ml.',
            ],
            [
                'category' => 'Suku Cadang',
                'code' => 'SP-001',
                'name' => 'Busi Standar',
                'type' => ProductType::BARANG,
                'cost_price' => 10000,
                'selling_price' => 15000,
                'stock' => 30,
                'min_stock' => 8,
                'unit' => 'Pcs',
                'description' => 'Busi standar untuk motor harian.',
            ],
            [
                'category' => 'Suku Cadang',
                'code' => 'SP-002',
                'name' => 'Kampas Rem Depan',
                'type' => ProductType::BARANG,
                'cost_price' => 22000,
                'selling_price' => 35000,
                'stock' => 15,
                'min_stock' => 4,
                'unit' => 'Set',
                'description' => 'Kampas rem depan motor.',
            ],
            [
                'category' => 'Suku Cadang',
                'code' => 'SP-003',
                'name' => 'Filter Udara',
                'type' => ProductType::BARANG,
                'cost_price' => 18000,
                'selling_price' => 28000,
                'stock' => 12,
                'min_stock' => 3,
                'unit' => 'Pcs',
                'description' => 'Filter udara pengganti untuk motor.',
            ],
            [
                'category' => 'Aksesori',
                'code' => 'AKS-001',
                'name' => 'Lampu LED Motor',
                'type' => ProductType::BARANG,
                'cost_price' => 35000,
                'selling_price' => 50000,
                'stock' => 10,
                'min_stock' => 2,
                'unit' => 'Pcs',
                'description' => 'Lampu LED motor.',
            ],
            [
                'category' => 'Jasa Servis',
                'code' => 'JSA-001',
                'name' => 'Servis Ringan',
                'type' => ProductType::JASA,
                'cost_price' => 0,
                'selling_price' => 50000,
                'stock' => 0,
                'min_stock' => 0,
                'unit' => 'Layanan',
                'description' => 'Pemeriksaan dan perawatan rutin kendaraan.',
            ],
            [
                'category' => 'Jasa Servis',
                'code' => 'JSA-002',
                'name' => 'Ganti Oli',
                'type' => ProductType::JASA,
                'cost_price' => 0,
                'selling_price' => 10000,
                'stock' => 0,
                'min_stock' => 0,
                'unit' => 'Layanan',
                'description' => 'Jasa penggantian oli mesin.',
            ],
            [
                'category' => 'Jasa Servis',
                'code' => 'JSA-003',
                'name' => 'Servis Rem',
                'type' => ProductType::JASA,
                'cost_price' => 0,
                'selling_price' => 35000,
                'stock' => 0,
                'min_stock' => 0,
                'unit' => 'Layanan',
                'description' => 'Pemeriksaan dan penyetelan sistem pengereman.',
            ],
        ];

        $catalog = [
            'Oli dan Pelumas' => [
                ['OLI-003', 'Oli Mesin 10W-30 0.8L', 52000, 68000, 'Botol'],
                ['OLI-004', 'Oli Mesin 20W-50 1L', 58000, 75000, 'Botol'],
                ['OLI-005', 'Oli Mesin Sintetis 10W-40 1L', 88000, 110000, 'Botol'],
                ['OLI-006', 'Oli Gardan Premium 120ml', 16000, 23000, 'Botol'],
                ['OLI-007', 'Minyak Rem DOT 3 50ml', 9000, 15000, 'Botol'],
                ['OLI-008', 'Cairan Pendingin Radiator 1L', 24000, 35000, 'Botol'],
                ['OLI-009', 'Pelumas Rantai 100ml', 18000, 28000, 'Botol'],
                ['OLI-010', 'Oli Shockbreaker 100ml', 14000, 22000, 'Botol'],
            ],
            'Suku Cadang' => [
                ['SP-004', 'Busi Iridium', 42000, 58000, 'Pcs'],
                ['SP-005', 'Kampas Rem Belakang', 20000, 33000, 'Set'],
                ['SP-006', 'Filter Oli', 12000, 20000, 'Pcs'],
                ['SP-007', 'Filter Udara Matic', 22000, 35000, 'Pcs'],
                ['SP-008', 'Kabel Gas', 18000, 30000, 'Pcs'],
                ['SP-009', 'Kabel Rem Belakang', 16000, 27000, 'Pcs'],
                ['SP-010', 'Roller CVT 6 Pcs', 38000, 55000, 'Set'],
                ['SP-011', 'V-Belt Matic', 68000, 92000, 'Pcs'],
                ['SP-012', 'Kampas Kopling Ganda', 72000, 98000, 'Set'],
                ['SP-013', 'Aki Motor 12V', 185000, 230000, 'Pcs'],
                ['SP-014', 'Ban Dalam 14 Inci', 42000, 60000, 'Pcs'],
                ['SP-015', 'Sekring Motor 10A', 3000, 6000, 'Pcs'],
                ['SP-016', 'Lampu Sein Depan', 14000, 24000, 'Pcs'],
                ['SP-017', 'Kampas Rem Depan Premium', 35000, 52000, 'Set'],
                ['SP-018', 'Bearing Roda Depan', 24000, 39000, 'Pcs'],
            ],
            'Aksesori' => [
                ['AKS-002', 'Handgrip Karet', 18000, 30000, 'Pasang'],
                ['AKS-003', 'Spion Motor Universal', 32000, 48000, 'Pcs'],
                ['AKS-004', 'Klakson Keong', 28000, 42000, 'Pcs'],
                ['AKS-005', 'Jas Hujan Setelan', 65000, 89000, 'Set'],
                ['AKS-006', 'Holder Ponsel Motor', 38000, 59000, 'Pcs'],
                ['AKS-007', 'Cover Motor', 45000, 68000, 'Pcs'],
            ],
            'Jasa Servis' => [
                ['JSA-004', 'Servis Lengkap', 0, 95000, 'Layanan'],
                ['JSA-005', 'Setel Rantai', 0, 15000, 'Layanan'],
                ['JSA-006', 'Ganti Kampas Rem', 0, 20000, 'Layanan'],
                ['JSA-007', 'Pembersihan Injektor', 0, 45000, 'Layanan'],
                ['JSA-008', 'Tambal Ban Tubeless', 0, 18000, 'Layanan'],
                ['JSA-009', 'Pemeriksaan Kelistrikan', 0, 35000, 'Layanan'],
                ['JSA-010', 'Ganti Aki', 0, 15000, 'Layanan'],
            ],
        ];

        foreach ($catalog as $category => $items) {
            foreach ($items as [$code, $name, $costPrice, $sellingPrice, $unit]) {
                $isService = str_starts_with($code, 'JSA-');
                $products[] = [
                    'category' => $category,
                    'code' => $code,
                    'name' => $name,
                    'type' => $isService ? ProductType::JASA : ProductType::BARANG,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'stock' => $isService ? 0 : 8 + ((int) substr($code, -2) % 38),
                    'min_stock' => $isService ? 0 : 5,
                    'unit' => $unit,
                    'description' => $isService ? "Layanan {$name} untuk kendaraan pelanggan." : "Produk {$name} untuk kebutuhan perawatan motor.",
                ];
            }
        }

        foreach ($products as $product) {
            $category = $categories->get($product['category']);

            if (! $category) {
                throw new \RuntimeException("Kategori {$product['category']} belum tersedia. Jalankan CategorySeeder terlebih dahulu.");
            }

            unset($product['category']);
            Product::firstOrCreate(
                ['code' => $product['code']],
                ['category_id' => $category->id, ...$product]
            );
        }
    }
}
