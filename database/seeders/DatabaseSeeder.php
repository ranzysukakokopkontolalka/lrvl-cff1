<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed basis data dengan akun demo, produk, dan riwayat penjualan.
     */
    public function run(): void
    {
        $this->call(DemoDataSeeder::class);
    }
}
