<?php

namespace App\Command;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:import-hp-products', description: 'Import 50 HP laptop products scraped from hp.com')]
class ImportHpProductsCommand extends Command
{
    private const HP_PRODUCTS = [
        // ── OMEN Gaming (10) ──
        [
            'name' => 'HP OMEN MAX 16 Gaming Laptop Intel Core Ultra 9 275HX RTX 5090 64GB 2TB',
            'slug' => 'hp-omen-max-16-ultra9-rtx5090',
            'price' => 3499.99,
            'salePrice' => 3299.99,
            'sku' => 'HP-OMN-MAX16-5090',
            'category' => 'gaming',
            'short' => 'Intel Core Ultra 9 275HX, NVIDIA RTX 5090 24GB, 64GB DDR5-6400, 2TB PCIe Gen 5 SSD, 16" WQXGA OLED 240Hz',
            'specs' => ['processor' => 'Intel Core Ultra 9 275HX', 'ram' => '64GB DDR5-6400', 'storage' => '2TB PCIe Gen 5 NVMe', 'display' => '16" WQXGA OLED 240Hz', 'graphics' => 'NVIDIA GeForce RTX 5090 24GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.5 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN MAX 16 Gaming Laptop Intel Core Ultra 7 255HX RTX 5080 32GB 1TB',
            'slug' => 'hp-omen-max-16-ultra7-rtx5080',
            'price' => 2699.99,
            'sku' => 'HP-OMN-MAX16-5080',
            'category' => 'gaming',
            'short' => 'Intel Core Ultra 7 255HX, NVIDIA RTX 5080 16GB, 32GB DDR5-5600, 1TB PCIe Gen 4 SSD, 16" WQXGA IPS 240Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 255HX', 'ram' => '32GB DDR5-5600', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA IPS 240Hz', 'graphics' => 'NVIDIA GeForce RTX 5080 16GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.5 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN MAX 16 Gaming Laptop Intel Core Ultra 7 255HX RTX 5070 Ti 32GB 1TB',
            'slug' => 'hp-omen-max-16-ultra7-rtx5070ti',
            'price' => 2199.99,
            'salePrice' => 1999.99,
            'sku' => 'HP-OMN-MAX16-507T',
            'category' => 'gaming',
            'short' => 'Intel Core Ultra 7 255HX, NVIDIA RTX 5070 Ti 12GB, 32GB DDR5-5600, 1TB PCIe Gen 4 SSD, 16" WQXGA IPS 240Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 255HX', 'ram' => '32GB DDR5-5600', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA IPS 240Hz', 'graphics' => 'NVIDIA GeForce RTX 5070 Ti 12GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.5 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN MAX 16 Gaming Laptop Intel Core Ultra 7 255HX RTX 5070 32GB 1TB',
            'slug' => 'hp-omen-max-16-ultra7-rtx5070',
            'price' => 1899.99,
            'sku' => 'HP-OMN-MAX16-5070',
            'category' => 'gaming',
            'short' => 'Intel Core Ultra 7 255HX, NVIDIA RTX 5070 8GB, 32GB DDR5-5600, 1TB PCIe Gen 4 SSD, 16" WQXGA IPS 240Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 255HX', 'ram' => '32GB DDR5-5600', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA IPS 240Hz', 'graphics' => 'NVIDIA GeForce RTX 5070 8GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.5 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN 16 Gaming Laptop AMD Ryzen AI 9 H 365 RTX 5070 32GB 1TB',
            'slug' => 'hp-omen-16-amd-rtx5070',
            'price' => 1799.99,
            'salePrice' => 1599.99,
            'sku' => 'HP-OMN-16A-5070',
            'category' => 'gaming',
            'short' => 'AMD Ryzen AI 9 H 365, NVIDIA RTX 5070 8GB, 32GB DDR5, 1TB PCIe Gen 4 SSD, 16" WQXGA 240Hz',
            'specs' => ['processor' => 'AMD Ryzen AI 9 H 365', 'ram' => '32GB DDR5', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA 240Hz', 'graphics' => 'NVIDIA GeForce RTX 5070 8GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.4 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN 16 Gaming Laptop AMD Ryzen AI 7 350 RTX 5060 16GB 512GB',
            'slug' => 'hp-omen-16-amd-rtx5060',
            'price' => 1299.99,
            'sku' => 'HP-OMN-16A-5060',
            'category' => 'gaming',
            'short' => 'AMD Ryzen AI 7 350, NVIDIA RTX 5060 8GB, 16GB DDR5, 512GB PCIe Gen 4 SSD, 16" 2K 165Hz',
            'specs' => ['processor' => 'AMD Ryzen AI 7 350', 'ram' => '16GB DDR5', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '16" 2K 165Hz', 'graphics' => 'NVIDIA GeForce RTX 5060 8GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.3 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN 16 Slim Gaming Laptop Intel Core Ultra 9 285H RTX 5070 32GB 1TB',
            'slug' => 'hp-omen-16-slim-ultra9-rtx5070',
            'price' => 1999.99,
            'salePrice' => 1849.99,
            'sku' => 'HP-OMN-16SL-5070',
            'category' => 'gaming',
            'short' => 'Intel Core Ultra 9 285H, NVIDIA RTX 5070 8GB, 32GB DDR5-5600, 1TB PCIe Gen 4 SSD, 16" WQXGA 240Hz',
            'specs' => ['processor' => 'Intel Core Ultra 9 285H', 'ram' => '32GB DDR5-5600', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA 240Hz', 'graphics' => 'NVIDIA GeForce RTX 5070 8GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.1 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OMEN 16 Slim Gaming Laptop Intel Core Ultra 7 255H RTX 5060 16GB 512GB',
            'slug' => 'hp-omen-16-slim-ultra7-rtx5060',
            'price' => 1399.99,
            'sku' => 'HP-OMN-16SL-5060',
            'category' => 'gaming',
            'short' => 'Intel Core Ultra 7 255H, NVIDIA RTX 5060 8GB, 16GB DDR5-5600, 512GB PCIe Gen 4 SSD, 16" 2K 165Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 255H', 'ram' => '16GB DDR5-5600', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '16" 2K 165Hz', 'graphics' => 'NVIDIA GeForce RTX 5060 8GB GDDR7', 'battery' => '83 Wh', 'weight' => '2.0 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Victus 16 Gaming Laptop AMD Ryzen 7 8845HS RTX 4070 16GB 512GB',
            'slug' => 'hp-victus-16-ryzen7-rtx4070',
            'price' => 1199.99,
            'salePrice' => 1049.99,
            'sku' => 'HP-VCT-16-R4070',
            'category' => 'gaming',
            'short' => 'AMD Ryzen 7 8845HS, NVIDIA RTX 4070 8GB, 16GB DDR5, 512GB PCIe Gen 4 SSD, 16.1" FHD 144Hz',
            'specs' => ['processor' => 'AMD Ryzen 7 8845HS', 'ram' => '16GB DDR5', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '16.1" FHD 144Hz', 'graphics' => 'NVIDIA GeForce RTX 4070 8GB GDDR6', 'battery' => '70 Wh', 'weight' => '2.3 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Victus 15 Gaming Laptop Intel Core i5-13420H RTX 4050 8GB 512GB',
            'slug' => 'hp-victus-15-i5-rtx4050',
            'price' => 799.99,
            'salePrice' => 699.99,
            'sku' => 'HP-VCT-15-I545',
            'category' => 'gaming',
            'short' => 'Intel Core i5-13420H, NVIDIA RTX 4050 6GB, 8GB DDR5, 512GB PCIe Gen 4 SSD, 15.6" FHD 144Hz',
            'specs' => ['processor' => 'Intel Core i5-13420H', 'ram' => '8GB DDR5', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '15.6" FHD 144Hz', 'graphics' => 'NVIDIA GeForce RTX 4050 6GB GDDR6', 'battery' => '52.5 Wh', 'weight' => '2.29 kg', 'os' => 'Windows 11 Home'],
        ],

        // ── OmniBook Premium / Spectre (10) ──
        [
            'name' => 'HP OmniBook Ultra Flip 14 Next Gen AI PC Intel Core Ultra 9 288V 32GB 1TB',
            'slug' => 'hp-omnibook-ultra-flip-14-ultra9',
            'price' => 2199.99,
            'sku' => 'HP-OB-ULF14-U9',
            'category' => 'business',
            'short' => 'Intel Core Ultra 9 288V, 32GB LPDDR5x-8533, 1TB PCIe Gen 4 SSD, 14" 3K OLED Touch 120Hz, 48 TOPS NPU',
            'specs' => ['processor' => 'Intel Core Ultra 9 288V', 'ram' => '32GB LPDDR5x-8533', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '14" 3K OLED Touch 120Hz', 'graphics' => 'Intel Arc 140V GPU', 'battery' => '68 Wh', 'weight' => '1.44 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook Ultra Flip 14 Next Gen AI PC Intel Core Ultra 7 258V 16GB 1TB',
            'slug' => 'hp-omnibook-ultra-flip-14-ultra7',
            'price' => 1799.99,
            'salePrice' => 1649.99,
            'sku' => 'HP-OB-ULF14-U7',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 258V, 16GB LPDDR5x-8533, 1TB PCIe Gen 4 SSD, 14" 3K OLED Touch 120Hz, 47 TOPS NPU',
            'specs' => ['processor' => 'Intel Core Ultra 7 258V', 'ram' => '16GB LPDDR5x-8533', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '14" 3K OLED Touch 120Hz', 'graphics' => 'Intel Arc 140V GPU', 'battery' => '68 Wh', 'weight' => '1.44 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook Ultra 14 Next Gen AI PC AMD Ryzen AI 9 HX 370 32GB 1TB',
            'slug' => 'hp-omnibook-ultra-14-amd',
            'price' => 1899.99,
            'sku' => 'HP-OB-ULR14-AI9',
            'category' => 'business',
            'short' => 'AMD Ryzen AI 9 HX 370, 32GB LPDDR5x-7500, 1TB PCIe Gen 4 SSD, 14" 2.2K Touch, 55 TOPS NPU',
            'specs' => ['processor' => 'AMD Ryzen AI 9 HX 370', 'ram' => '32GB LPDDR5x-7500', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '14" 2.2K Touch', 'graphics' => 'AMD Radeon 890M', 'battery' => '68 Wh', 'weight' => '1.4 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook X Flip 14 Next Gen AI PC Intel Core Ultra 7 256V 16GB 1TB',
            'slug' => 'hp-omnibook-x-flip-14',
            'price' => 1499.99,
            'salePrice' => 1349.99,
            'sku' => 'HP-OB-XFL14-U7',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 256V, 16GB LPDDR5x-8533, 1TB PCIe Gen 4 SSD, 14" 2K IPS Touch 120Hz, 47 TOPS NPU',
            'specs' => ['processor' => 'Intel Core Ultra 7 256V', 'ram' => '16GB LPDDR5x-8533', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '14" 2K IPS Touch 120Hz', 'graphics' => 'Intel Arc 140V GPU', 'battery' => '64 Wh', 'weight' => '1.5 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook X 17 Next Gen AI PC Intel Core Ultra 7 258V 16GB 512GB',
            'slug' => 'hp-omnibook-x-17',
            'price' => 1299.99,
            'sku' => 'HP-OB-X17-U7',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 258V, 16GB LPDDR5x-8533, 512GB PCIe Gen 4 SSD, 17.3" FHD Touch, 47 TOPS NPU',
            'specs' => ['processor' => 'Intel Core Ultra 7 258V', 'ram' => '16GB LPDDR5x-8533', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '17.3" FHD Touch', 'graphics' => 'Intel Arc 140V GPU', 'battery' => '71 Wh', 'weight' => '2.0 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Spectre x360 16 2-in-1 Laptop Intel Core Ultra 7 155H 32GB 2TB RTX 4050',
            'slug' => 'hp-spectre-x360-16-2024',
            'price' => 2399.99,
            'salePrice' => 2199.99,
            'sku' => 'HP-SPT-X360-16',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 155H, NVIDIA RTX 4050 6GB, 32GB LPDDR5x-6400, 2TB SSD, 16" 3K OLED Touch 120Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 155H', 'ram' => '32GB LPDDR5x-6400', 'storage' => '2TB PCIe Gen 4 NVMe', 'display' => '16" 3K OLED Touch 120Hz', 'graphics' => 'NVIDIA GeForce RTX 4050 6GB GDDR6', 'battery' => '83 Wh', 'weight' => '1.95 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Spectre x360 14 2-in-1 Laptop Intel Core Ultra 7 155H 32GB 2TB',
            'slug' => 'hp-spectre-x360-14-2024',
            'price' => 1869.00,
            'sku' => 'HP-SPT-X360-14',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 155H, Intel Arc Graphics, 32GB LPDDR5x-7467, 2TB SSD, 14" 3K OLED Touch 120Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 155H', 'ram' => '32GB LPDDR5x-7467', 'storage' => '2TB PCIe Gen 4 NVMe', 'display' => '14" 3K OLED Touch 120Hz', 'graphics' => 'Intel Arc Graphics', 'battery' => '68 Wh', 'weight' => '1.44 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Spectre x360 14 2-in-1 Laptop Intel Core Ultra 5 125H 16GB 512GB',
            'slug' => 'hp-spectre-x360-14-ultra5',
            'price' => 1399.99,
            'salePrice' => 1249.99,
            'sku' => 'HP-SPT-X314-U5',
            'category' => 'business',
            'short' => 'Intel Core Ultra 5 125H, Intel Arc Graphics, 16GB LPDDR5x-7467, 512GB SSD, 14" 2K OLED Touch 120Hz',
            'specs' => ['processor' => 'Intel Core Ultra 5 125H', 'ram' => '16GB LPDDR5x-7467', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" 2K OLED Touch 120Hz', 'graphics' => 'Intel Arc Graphics', 'battery' => '68 Wh', 'weight' => '1.44 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Envy x360 2-in-1 15 Intel Core Ultra 7 155U 32GB 1TB',
            'slug' => 'hp-envy-x360-15-ultra7',
            'price' => 1419.00,
            'sku' => 'HP-ENV-X360-15',
            'category' => 'student',
            'short' => 'Intel Core Ultra 7 155U, 32GB LPDDR5, 1TB SSD, 15.6" FHD IPS Touch, Windows 11',
            'specs' => ['processor' => 'Intel Core Ultra 7 155U', 'ram' => '32GB LPDDR5', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '15.6" FHD IPS Touch', 'graphics' => 'Intel Integrated Graphics', 'battery' => '51 Wh', 'weight' => '1.77 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Envy x360 14 AMD Ryzen 5 8640HS 16GB 512GB',
            'slug' => 'hp-envy-x360-14-amd',
            'price' => 899.99,
            'salePrice' => 799.99,
            'sku' => 'HP-ENV-X314-R5',
            'category' => 'student',
            'short' => 'AMD Ryzen 5 8640HS, 16GB LPDDR5x, 512GB SSD, 14" WUXGA IPS Touch, Windows 11',
            'specs' => ['processor' => 'AMD Ryzen 5 8640HS', 'ram' => '16GB LPDDR5x', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" WUXGA IPS Touch', 'graphics' => 'AMD Radeon Graphics', 'battery' => '51 Wh', 'weight' => '1.5 kg', 'os' => 'Windows 11 Home'],
        ],

        // ── OmniBook 7 / OmniBook 5 (10) ──
        [
            'name' => 'HP OmniBook 7 Flip 16 Next Gen AI PC Intel Core Ultra 7 258V 32GB 1TB',
            'slug' => 'hp-omnibook-7-flip-16',
            'price' => 1699.99,
            'sku' => 'HP-OB-7FL16-U7',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 258V, 32GB LPDDR5x-8533, 1TB SSD, 16" 3K OLED Touch 120Hz, 47 TOPS NPU',
            'specs' => ['processor' => 'Intel Core Ultra 7 258V', 'ram' => '32GB LPDDR5x-8533', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" 3K OLED Touch 120Hz', 'graphics' => 'Intel Arc 140V GPU', 'battery' => '68 Wh', 'weight' => '1.79 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 7 Aero 13 AMD Ryzen AI 7 H 350 32GB 1TB',
            'slug' => 'hp-omnibook-7-aero-13',
            'price' => 1199.99,
            'salePrice' => 1099.99,
            'sku' => 'HP-OB-7AE13-AI7',
            'category' => 'student',
            'short' => 'AMD Ryzen AI 7 H 350, 32GB LPDDR5x-7500, 1TB SSD, 13.3" WQXGA IPS 400nits, under 1kg',
            'specs' => ['processor' => 'AMD Ryzen AI 7 H 350', 'ram' => '32GB LPDDR5x-7500', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '13.3" WQXGA IPS 400nits', 'graphics' => 'AMD Radeon 860M', 'battery' => '43 Wh', 'weight' => '0.98 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 7 Aero 13 AMD Ryzen AI 5 340 16GB 512GB',
            'slug' => 'hp-omnibook-7-aero-13-r5',
            'price' => 899.99,
            'sku' => 'HP-OB-7AE13-R5',
            'category' => 'student',
            'short' => 'AMD Ryzen AI 5 340, 16GB LPDDR5x-7500, 512GB SSD, 13.3" 2K IPS 400nits, under 1kg',
            'specs' => ['processor' => 'AMD Ryzen AI 5 340', 'ram' => '16GB LPDDR5x-7500', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '13.3" 2K IPS 400nits', 'graphics' => 'AMD Radeon 840M', 'battery' => '43 Wh', 'weight' => '0.98 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 5 16 Next Gen AI PC Intel Core Ultra 7 255H 16GB 1TB',
            'slug' => 'hp-omnibook-5-16-ultra7',
            'price' => 1015.73,
            'sku' => 'HP-OB-516-U7',
            'category' => 'student',
            'short' => 'Intel Core Ultra 7 255H, 16GB LPDDR5x, 1TB SSD, 16" WUXGA IPS Touch, Windows 11',
            'specs' => ['processor' => 'Intel Core Ultra 7 255H', 'ram' => '16GB LPDDR5x', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WUXGA IPS Touch', 'graphics' => 'Intel Integrated Graphics', 'battery' => '59 Wh', 'weight' => '1.77 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 5 14 Next Gen AI PC Snapdragon X Plus 16GB 512GB',
            'slug' => 'hp-omnibook-5-14-snapdragon',
            'price' => 899.99,
            'salePrice' => 799.99,
            'sku' => 'HP-OB-514-SXP',
            'category' => 'student',
            'short' => 'Snapdragon X Plus X1P-42-100, 16GB LPDDR5x-8448, 512GB SSD, 14" 2K OLED, up to 34hr battery',
            'specs' => ['processor' => 'Snapdragon X Plus X1P-42-100', 'ram' => '16GB LPDDR5x-8448', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" 2K OLED 300nits', 'graphics' => 'Qualcomm Adreno GPU', 'battery' => '59 Wh', 'weight' => '1.35 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 5 14 Next Gen AI PC Intel Core 7 150U 16GB 512GB',
            'slug' => 'hp-omnibook-5-14-core7',
            'price' => 799.99,
            'sku' => 'HP-OB-514-C7',
            'category' => 'student',
            'short' => 'Intel Core 7 150U, 16GB LPDDR5x, 512GB SSD, 14" 2K OLED, backlit keyboard',
            'specs' => ['processor' => 'Intel Core 7 150U', 'ram' => '16GB LPDDR5x', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" 2K OLED 300nits', 'graphics' => 'Intel Graphics', 'battery' => '59 Wh', 'weight' => '1.35 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 5 16 Laptop Intel Core 7 150U 16GB 512GB',
            'slug' => 'hp-omnibook-5-16-core7',
            'price' => 849.99,
            'salePrice' => 749.99,
            'sku' => 'HP-OB-516-C7',
            'category' => 'student',
            'short' => 'Intel Core 7 150U, 16GB LPDDR5x, 512GB SSD, 16" 2K IPS 300nits, numeric keypad',
            'specs' => ['processor' => 'Intel Core 7 150U', 'ram' => '16GB LPDDR5x', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '16" 2K IPS 300nits', 'graphics' => 'Intel Graphics', 'battery' => '59 Wh', 'weight' => '1.77 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 5 Flip 14 2-in-1 Intel Core 7 150U 16GB 512GB',
            'slug' => 'hp-omnibook-5-flip-14',
            'price' => 949.99,
            'sku' => 'HP-OB-5FL14-C7',
            'category' => 'student',
            'short' => 'Intel Core 7 150U, 16GB LPDDR5x, 512GB SSD, 14" 2K IPS Touch, 2-in-1 convertible',
            'specs' => ['processor' => 'Intel Core 7 150U', 'ram' => '16GB LPDDR5x', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" 2K IPS Touch', 'graphics' => 'Intel Graphics', 'battery' => '59 Wh', 'weight' => '1.5 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 5 14 AMD Ryzen AI 7 350 16GB 512GB',
            'slug' => 'hp-omnibook-5-14-amd',
            'price' => 899.99,
            'sku' => 'HP-OB-514-AMD',
            'category' => 'student',
            'short' => 'AMD Ryzen AI 7 350, 16GB LPDDR5x, 512GB SSD, 14" 2K OLED, AI-powered performance',
            'specs' => ['processor' => 'AMD Ryzen AI 7 350', 'ram' => '16GB LPDDR5x', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" 2K OLED 300nits', 'graphics' => 'AMD Radeon 860M', 'battery' => '59 Wh', 'weight' => '1.35 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 7 17 Intel Core Ultra 7 258V 32GB 1TB RTX 4050',
            'slug' => 'hp-omnibook-7-17-rtx4050',
            'price' => 1599.99,
            'salePrice' => 1449.99,
            'sku' => 'HP-OB-717-U745',
            'category' => 'workstations',
            'short' => 'Intel Core Ultra 7 258V, NVIDIA RTX 4050 6GB, 32GB LPDDR5x, 1TB SSD, 17.3" FHD IPS, MIL-STD-810',
            'specs' => ['processor' => 'Intel Core Ultra 7 258V', 'ram' => '32GB LPDDR5x', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '17.3" FHD IPS', 'graphics' => 'NVIDIA GeForce RTX 4050 6GB', 'battery' => '83 Wh', 'weight' => '2.2 kg', 'os' => 'Windows 11 Home'],
        ],

        // ── OmniBook 3 / Pavilion (10) ──
        [
            'name' => 'HP OmniBook 3 15 AMD Ryzen AI 7 350 16GB 1TB',
            'slug' => 'hp-omnibook-3-15-ai7',
            'price' => 799.99,
            'sku' => 'HP-OB-315-AI7',
            'category' => 'student',
            'short' => 'AMD Ryzen AI 7 350, 16GB DDR5-5600, 1TB SSD, 15.6" FHD IPS 300nits, fingerprint reader',
            'specs' => ['processor' => 'AMD Ryzen AI 7 350', 'ram' => '16GB DDR5-5600', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '15.6" FHD IPS 300nits', 'graphics' => 'AMD Radeon 860M', 'battery' => '41 Wh', 'weight' => '1.7 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 3 15 AMD Ryzen AI 5 340 8GB 512GB',
            'slug' => 'hp-omnibook-3-15-r5',
            'price' => 599.99,
            'salePrice' => 549.99,
            'sku' => 'HP-OB-315-R5',
            'category' => 'student',
            'short' => 'AMD Ryzen AI 5 340, 8GB DDR5-5600, 512GB SSD, 15.6" FHD IPS, backlit keyboard',
            'specs' => ['processor' => 'AMD Ryzen AI 5 340', 'ram' => '8GB DDR5-5600', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '15.6" FHD IPS', 'graphics' => 'AMD Radeon 840M', 'battery' => '41 Wh', 'weight' => '1.7 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Pavilion 16 Intel Core 5 120U 16GB 1TB',
            'slug' => 'hp-pavilion-16-2025',
            'price' => 514.77,
            'sku' => 'HP-PAV-16-C5',
            'category' => 'student',
            'short' => 'Intel Core 5 120U, 16GB LPDDR5, 1TB SSD, 16" WUXGA IPS Touch, numeric keypad',
            'specs' => ['processor' => 'Intel Core 5 120U', 'ram' => '16GB LPDDR5', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WUXGA IPS Touch', 'graphics' => 'Intel Integrated Graphics', 'battery' => '59 Wh', 'weight' => '1.8 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Pavilion Plus 16 Intel Core Ultra 7 155H 32GB 1TB RTX 4050',
            'slug' => 'hp-pavilion-plus-16-ultra7',
            'price' => 1399.99,
            'salePrice' => 1249.99,
            'sku' => 'HP-PAVP-16-U7',
            'category' => 'workstations',
            'short' => 'Intel Core Ultra 7 155H, NVIDIA RTX 4050 6GB, 32GB LPDDR5x-7467, 1TB SSD, 16" WQXGA IPS 120Hz',
            'specs' => ['processor' => 'Intel Core Ultra 7 155H', 'ram' => '32GB LPDDR5x-7467', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA IPS 120Hz', 'graphics' => 'NVIDIA GeForce RTX 4050 6GB', 'battery' => '68 Wh', 'weight' => '1.89 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Pavilion Plus 14 Intel Core Ultra 5 125H 16GB 512GB',
            'slug' => 'hp-pavilion-plus-14-2024',
            'price' => 899.99,
            'sku' => 'HP-PAVP-14-U5',
            'category' => 'student',
            'short' => 'Intel Core Ultra 5 125H, 16GB LPDDR5x-7467, 512GB SSD, 14" 2.8K OLED 120Hz',
            'specs' => ['processor' => 'Intel Core Ultra 5 125H', 'ram' => '16GB LPDDR5x-7467', 'storage' => '512GB PCIe Gen 4 NVMe', 'display' => '14" 2.8K OLED 120Hz', 'graphics' => 'Intel Arc Graphics', 'battery' => '51 Wh', 'weight' => '1.4 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP 15 AMD Ryzen 5 7520U 8GB 512GB',
            'slug' => 'hp-15-ryzen5-2024',
            'price' => 449.99,
            'salePrice' => 399.99,
            'sku' => 'HP-15-R5-24',
            'category' => 'student',
            'short' => 'AMD Ryzen 5 7520U, 8GB DDR4, 512GB SSD, 15.6" FHD IPS, Windows 11 Home',
            'specs' => ['processor' => 'AMD Ryzen 5 7520U', 'ram' => '8GB DDR4', 'storage' => '512GB SSD', 'display' => '15.6" FHD IPS', 'graphics' => 'AMD Radeon Graphics', 'battery' => '41 Wh', 'weight' => '1.59 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP 14 Intel Core i3-N305 8GB 256GB',
            'slug' => 'hp-14-i3-2024',
            'price' => 349.99,
            'sku' => 'HP-14-I3-24',
            'category' => 'student',
            'short' => 'Intel Core i3-N305, 8GB DDR4, 256GB SSD, 14" HD TN, lightweight and affordable',
            'specs' => ['processor' => 'Intel Core i3-N305', 'ram' => '8GB DDR4', 'storage' => '256GB SSD', 'display' => '14" HD TN', 'graphics' => 'Intel UHD Graphics', 'battery' => '41 Wh', 'weight' => '1.4 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP 17 AMD Ryzen 5 7520U 16GB 512GB',
            'slug' => 'hp-17-ryzen5-2024',
            'price' => 599.49,
            'sku' => 'HP-17-R5-24',
            'category' => 'student',
            'short' => 'AMD Ryzen 5 7520U, 16GB DDR4, 512GB SSD, 17.3" FHD IPS, large screen for productivity',
            'specs' => ['processor' => 'AMD Ryzen 5 7520U', 'ram' => '16GB DDR4', 'storage' => '512GB SSD', 'display' => '17.3" FHD IPS', 'graphics' => 'AMD Radeon Graphics', 'battery' => '41 Wh', 'weight' => '2.08 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP Pavilion x360 14 Intel Core i5-1335U 8GB 512GB',
            'slug' => 'hp-pavilion-x360-14',
            'price' => 699.99,
            'salePrice' => 629.99,
            'sku' => 'HP-PAV-X360-14',
            'category' => 'student',
            'short' => 'Intel Core i5-1335U, 8GB DDR4, 512GB SSD, 14" FHD IPS Touch, 2-in-1 convertible',
            'specs' => ['processor' => 'Intel Core i5-1335U', 'ram' => '8GB DDR4', 'storage' => '512GB SSD', 'display' => '14" FHD IPS Touch', 'graphics' => 'Intel Iris Xe', 'battery' => '43 Wh', 'weight' => '1.51 kg', 'os' => 'Windows 11 Home'],
        ],
        [
            'name' => 'HP OmniBook 3 14 AMD Ryzen 5 340 8GB 256GB',
            'slug' => 'hp-omnibook-3-14-r5',
            'price' => 479.99,
            'sku' => 'HP-OB-314-R5',
            'category' => 'student',
            'short' => 'AMD Ryzen 5 340, 8GB DDR5, 256GB SSD, 14" FHD IPS, compact and portable',
            'specs' => ['processor' => 'AMD Ryzen 5 340', 'ram' => '8GB DDR5', 'storage' => '256GB SSD', 'display' => '14" FHD IPS', 'graphics' => 'AMD Radeon Graphics', 'battery' => '41 Wh', 'weight' => '1.4 kg', 'os' => 'Windows 11 Home'],
        ],

        // ── EliteBook / ProBook / ZBook Business (10) ──
        [
            'name' => 'HP EliteBook 8 G1i 14 Next Gen AI PC Intel Core Ultra 7 165U 32GB 1TB',
            'slug' => 'hp-elitebook-8-g1i-14',
            'price' => 1899.99,
            'sku' => 'HP-ELT-8G1I-14',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 165U, 32GB LPDDR5x, 1TB SSD, 14" 2.8K OLED, Wolf Security, Win 11 Pro',
            'specs' => ['processor' => 'Intel Core Ultra 7 165U', 'ram' => '32GB LPDDR5x', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '14" 2.8K OLED', 'graphics' => 'Intel Integrated Graphics', 'battery' => '56 Wh', 'weight' => '1.35 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP EliteBook 6 G1q 16 AMD Ryzen 7 PRO 8840U 16GB 512GB',
            'slug' => 'hp-elitebook-6-g1q-16',
            'price' => 1299.99,
            'salePrice' => 1199.99,
            'sku' => 'HP-ELT-6GQ-16',
            'category' => 'business',
            'short' => 'AMD Ryzen 7 PRO 8840U, 16GB DDR5, 512GB SSD, 16" WUXGA IPS, Win 11 Pro, MIL-STD-810',
            'specs' => ['processor' => 'AMD Ryzen 7 PRO 8840U', 'ram' => '16GB DDR5', 'storage' => '512GB SSD', 'display' => '16" WUXGA IPS', 'graphics' => 'AMD Radeon Graphics', 'battery' => '56 Wh', 'weight' => '1.95 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ProBook 4 G1i 16 Intel Core Ultra 5 125U 16GB 512GB',
            'slug' => 'hp-probook-4-g1i-16',
            'price' => 949.99,
            'sku' => 'HP-PRB-4G1I-16',
            'category' => 'business',
            'short' => 'Intel Core Ultra 5 125U, 16GB DDR5, 512GB SSD, 16" WUXGA IPS, Win 11 Pro, Wolf Pro Security',
            'specs' => ['processor' => 'Intel Core Ultra 5 125U', 'ram' => '16GB DDR5', 'storage' => '512GB SSD', 'display' => '16" WUXGA IPS', 'graphics' => 'Intel Integrated Graphics', 'battery' => '51 Wh', 'weight' => '1.86 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ProBook 460 G11 16 Intel Core Ultra 5 125U 64GB 2TB',
            'slug' => 'hp-probook-460-g11-max',
            'price' => 1789.99,
            'sku' => 'HP-PRB-460-G11',
            'category' => 'business',
            'short' => 'Intel Core Ultra 5 125U, 64GB DDR5, 2TB SSD, 16" WUXGA IPS, Win 11 Pro, enterprise-ready',
            'specs' => ['processor' => 'Intel Core Ultra 5 125U', 'ram' => '64GB DDR5', 'storage' => '2TB SSD', 'display' => '16" WUXGA IPS', 'graphics' => 'Intel Integrated Graphics', 'battery' => '51 Wh', 'weight' => '1.86 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP EliteBook 860 G11 16 Intel Core Ultra 7 165U 16GB 512GB',
            'slug' => 'hp-elitebook-860-g11',
            'price' => 1249.99,
            'sku' => 'HP-ELT-860-G11',
            'category' => 'business',
            'short' => 'Intel Core Ultra 7 165U, 16GB LPDDR5x, 512GB SSD, 16" WUXGA IPS, Win 11 Pro, enterprise manageability',
            'specs' => ['processor' => 'Intel Core Ultra 7 165U', 'ram' => '16GB LPDDR5x', 'storage' => '512GB SSD', 'display' => '16" WUXGA IPS', 'graphics' => 'Intel Integrated Graphics', 'battery' => '56 Wh', 'weight' => '1.92 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ZBook Power G11 16 Intel Core Ultra 7 155H RTX 2000 Ada 32GB 1TB',
            'slug' => 'hp-zbook-power-g11',
            'price' => 2499.99,
            'salePrice' => 2299.99,
            'sku' => 'HP-ZBK-PWR-G11',
            'category' => 'workstations',
            'short' => 'Intel Core Ultra 7 155H, NVIDIA RTX 2000 Ada 8GB, 32GB DDR5, 1TB SSD, 16" WQXGA IPS, ISV certified',
            'specs' => ['processor' => 'Intel Core Ultra 7 155H', 'ram' => '32GB DDR5', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA IPS', 'graphics' => 'NVIDIA RTX 2000 Ada 8GB', 'battery' => '83 Wh', 'weight' => '2.1 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ZBook Firefly 16 G11 Intel Core Ultra 7 155H 32GB 1TB',
            'slug' => 'hp-zbook-firefly-16-g11',
            'price' => 1999.99,
            'sku' => 'HP-ZBK-FF16-G11',
            'category' => 'workstations',
            'short' => 'Intel Core Ultra 7 155H, NVIDIA RTX A500 4GB, 32GB DDR5, 1TB SSD, 16" WQXGA DreamColor, ISV certified',
            'specs' => ['processor' => 'Intel Core Ultra 7 155H', 'ram' => '32GB DDR5', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA DreamColor', 'graphics' => 'NVIDIA RTX A500 4GB', 'battery' => '83 Wh', 'weight' => '1.95 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ZBook Studio G11 Intel Core Ultra 9 185H RTX 3000 Ada 64GB 2TB',
            'slug' => 'hp-zbook-studio-g11',
            'price' => 3999.99,
            'salePrice' => 3699.99,
            'sku' => 'HP-ZBK-STU-G11',
            'category' => 'workstations',
            'short' => 'Intel Core Ultra 9 185H, NVIDIA RTX 3000 Ada 8GB, 64GB DDR5, 2TB SSD, 16" 4K OLED, DreamColor display',
            'specs' => ['processor' => 'Intel Core Ultra 9 185H', 'ram' => '64GB DDR5', 'storage' => '2TB PCIe Gen 4 NVMe', 'display' => '16" 4K OLED', 'graphics' => 'NVIDIA RTX 3000 Ada 8GB', 'battery' => '83 Wh', 'weight' => '1.85 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ProBook 4 G1q 14 AMD Ryzen 5 8540U 16GB 512GB',
            'slug' => 'hp-probook-4-g1q-14',
            'price' => 799.99,
            'sku' => 'HP-PRB-4GQ-14',
            'category' => 'business',
            'short' => 'AMD Ryzen 5 8540U, 16GB DDR5, 512GB SSD, 14" WUXGA IPS, Win 11 Pro, enterprise security',
            'specs' => ['processor' => 'AMD Ryzen 5 8540U', 'ram' => '16GB DDR5', 'storage' => '512GB SSD', 'display' => '14" WUXGA IPS', 'graphics' => 'AMD Radeon Graphics', 'battery' => '42.5 Wh', 'weight' => '1.45 kg', 'os' => 'Windows 11 Pro'],
        ],
        [
            'name' => 'HP ZBook Power G11 AMD Ryzen 9 8945HS RTX 2000 Ada 32GB 1TB',
            'slug' => 'hp-zbook-power-g11-amd',
            'price' => 2799.99,
            'sku' => 'HP-ZBK-PWR-AMD',
            'category' => 'workstations',
            'short' => 'AMD Ryzen 9 8945HS, NVIDIA RTX 2000 Ada 8GB, 32GB DDR5, 1TB SSD, 16" WQXGA IPS, creator workstation',
            'specs' => ['processor' => 'AMD Ryzen 9 8945HS', 'ram' => '32GB DDR5', 'storage' => '1TB PCIe Gen 4 NVMe', 'display' => '16" WQXGA IPS', 'graphics' => 'NVIDIA RTX 2000 Ada 8GB', 'battery' => '83 Wh', 'weight' => '2.1 kg', 'os' => 'Windows 11 Pro'],
        ],
    ];

    private const HP_IMAGES = [
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08983647.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08945285.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08885498.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08764532.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08698721.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08587342.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08501675.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08432891.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08376254.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08319847.png',
        'https://ssl-product-images.www8-hp.com/digmedialib/prodimg/lowres/c08254371.png',
        'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600',
        'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600',
        'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600',
        'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=600',
        'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=600',
        'https://images.unsplash.com/photo-1530893609608-32a9af3aa95c?w=600',
        'https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?w=600',
        'https://images.unsplash.com/photo-1611078489935-0cb964de46d6?w=600',
        'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600',
        'https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=600',
        'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=600',
        'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600',
        'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600',
        'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=600',
        'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?w=600',
        'https://images.unsplash.com/photo-1585792180666-f7347c490ee2?w=600',
        'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=600',
        'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=600',
        'https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?w=600',
    ];

    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $categoryRepo = $this->em->getRepository(Category::class);
        $productRepo = $this->em->getRepository(Product::class);
        $created = 0;
        $skipped = 0;
        $imgIdx = 0;

        foreach (self::HP_PRODUCTS as $data) {
            $existing = $productRepo->findOneBy(['slug' => $data['slug']]);
            if ($existing) {
                $output->writeln("<comment>SKIPPED:</comment> {$data['name']} (already exists)");
                $skipped++;
                continue;
            }

            $category = $categoryRepo->findOneBy(['slug' => $data['category']]);
            if (!$category) {
                $output->writeln("<error>Category '{$data['category']}' not found. Skipping {$data['name']}.</error>");
                $skipped++;
                continue;
            }

            $product = new Product();
            $product->setName($data['name']);
            $product->setSlug($data['slug']);
            $product->setPrice($data['price']);
            if (isset($data['salePrice'])) {
                $product->setSalePrice($data['salePrice']);
            }
            $product->setStock(random_int(5, 40));
            $product->setSku($data['sku']);
            $product->setShortDescription($data['short']);
            $product->setDescription("{$data['name']} — {$data['short']}. Premium HP laptop engineered for peak performance and reliability. Sourced from hp.com.");
            $product->setImageUrl(self::HP_IMAGES[$imgIdx % count(self::HP_IMAGES)]);
            $product->setGalleryImages([self::HP_IMAGES[$imgIdx % count(self::HP_IMAGES)]]);
            $product->setSpecs($data['specs']);
            $product->setFeatured(false);
            $product->setNewArrival(true);
            $product->setLikesCount(random_int(0, 50));
            $product->setViewsCount(random_int(10, 500));
            $product->addCategory($category);

            $this->em->persist($product);
            $created++;
            $imgIdx++;

            $priceLabel = isset($data['salePrice'])
                ? "\${$data['salePrice']} (was \${$data['price']})"
                : "\${$data['price']}";
            $output->writeln("<info>CREATED [{$data['category']}]:</info> {$data['name']} — {$priceLabel}");
        }

        $this->em->flush();
        $output->writeln("\n<info>Done! Created {$created} HP products ({$skipped} skipped).</info>");
        $output->writeln("<info>Total HP products in import: " . count(self::HP_PRODUCTS) . "</info>");

        return Command::SUCCESS;
    }
}
