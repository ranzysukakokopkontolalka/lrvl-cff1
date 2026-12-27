<?php

namespace App\Console\Commands;

use Database\Seeders\DemoDataSeeder;
use Illuminate\Console\Command;

class DemoDataCommand extends Command
{
    protected $signature = 'app:demo-data';

    protected $description = 'Mengisi basis data dengan akun demo, kategori, produk, dan riwayat penjualan.';

    public function handle(DemoDataSeeder $seeder): int
    {
        $this->info('Menyiapkan data demo...');
        $seeder->run();
        $this->newLine();
        $this->line('Akun admin : admin@tokokita.test / admin123');
        $this->line('Akun kasir : kasir@tokokita.test / kasir123');
        $this->newLine();
        $this->info('Selesai. Silakan jalankan: php artisan serve --host=0.0.0.0 --port=8000');

        return self::SUCCESS;
    }
}
