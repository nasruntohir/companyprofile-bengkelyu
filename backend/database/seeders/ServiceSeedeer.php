<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeedeer extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Order Now',
                'slug' => 'order-now',
                'description' => 'Mengelola pesanan servis.',
                'image' => 'images/order.png',
                'color' => 'yellow',
            ],
            [
                'name' => 'Cust',
                'slug' => 'cust',
                'description' => 'Mengelola data pelanggan.',
                'image' => 'images/customer.png',
                'color' => 'blue',
            ],
            [
                'name' => 'Mekanik',
                'slug' => 'mekanik',
                'description' => 'Mengelola data mekanik.',
                'image' => 'images/mekanik.png',
                'color' => 'black',
            ],
            [
                'name' => 'Stock Barang',
                'slug' => 'stock-barang',
                'description' => 'Memantau persediaan barang.',
                'image' => 'images/stok.png',
                'color' => 'yellow',
            ],
            [
                'name' => 'Belanja',
                'slug' => 'belanja',
                'description' => 'Mencatat pembelian barang.',
                'image' => 'images/oli.png',
                'color' => 'blue',
            ],
            [
                'name' => 'Keuangan',
                'slug' => 'keuangan',
                'description' => 'Mencatat pemasukan dan pengeluaran.',
                'image' => 'images/keuangan.png',
                'color' => 'black',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
