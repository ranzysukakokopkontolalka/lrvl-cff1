<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Pengaturan aplikasi ----------
        $settings = [
            ['key' => 'app_name', 'value' => 'TokoKita', 'type' => 'string'],
            ['key' => 'currency', 'value' => 'Rp', 'type' => 'string'],
            ['key' => 'tax_rate', 'value' => '11', 'type' => 'number'],
            ['key' => 'low_stock_threshold', 'value' => '10', 'type' => 'number'],
            ['key' => 'footer_note', 'value' => 'Terima kasih telah berbelanja di TokoKita!', 'type' => 'string'],
        ];
        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // ---------- Pengguna ----------
        $admin = User::updateOrCreate(['email' => 'admin@tokokita.test'], [
            'name' => 'Admin Utama',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $kasir = User::updateOrCreate(['email' => 'kasir@tokokita.test'], [
            'name' => 'Kasir Budi',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir',
            'email_verified_at' => now(),
        ]);

        // ---------- Kategori ----------
        $categoryNames = ['Sembako', 'Minuman', 'Snack & Cokelat', 'Kebutuhan Dapur', 'Rumah Tangga'];
        $categories = collect($categoryNames)->map(fn (string $name) => Category::updateOrCreate(
            ['name' => $name],
            ['slug' => Str::slug($name).'-'.Str::random(4), 'description' => fake()->sentence(8)]
        ));

        // ---------- Produk ----------
        $catalog = [
            ['Minyak Goreng Bimoli 2L', 34500],
            ['Beras Rojolele 5kg', 68000],
            ['Gula Pasir Gulaku 1kg', 15500],
            ['Telur Ayam Ras 1kg', 28000],
            ['Kopi Kapal Api 65gr', 8500],
            ['Teh Celung Sariwangi Kotak', 9500],
            ['Air Mineral Aqua 600ml', 4200],
            ['Frisian Flag Susu Kental Manis', 17000],
            ['Chitato Snack Potato 68gr', 12500],
            ['Silverqueen Chocolate 68gr', 18500],
            ['Indomie Goreng Original', 3500],
            ['Sabun Cuci Piring Sunlight 755ml', 16800],
            ['Pewangi Rinso Molto 800ml', 22500],
            ['Tisu Paseo Roll 250 sheets', 13500],
            ['Kecap Manis Bango 135ml', 9000],
            ['Saus Tomat ABC 135ml', 7500],
        ];

        $products = collect();
        foreach ($catalog as [$name, $price]) {
            $products->push(Product::create([
                'category_id' => $categories->random()->id,
                'name' => $name,
                'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
                'description' => fake()->paragraph(2),
                'price' => $price,
                'stock' => fake()->numberBetween(20, 120),
                'status' => 'aktif',
            ]));
        }

        // Beberapa produk stok rendah (memicu peringatan dashboard)
        $products->take(3)->each(fn (Product $p) => $p->update(['stock' => fake()->numberBetween(1, 5)]));

        // ---------- Riwayat transaksi 21 hari ke belakang ----------
        for ($day = 20; $day >= 0; $day--) {
            $transactions = fake()->numberBetween(0, 4);

            for ($t = 0; $t < $transactions; $t++) {
                $itemCount = fake()->numberBetween(1, 3);
                $items = $products->random($itemCount);
                $subtotal = 0;
                $rows = [];

                foreach ($items as $product) {
                    $qty = fake()->numberBetween(1, 3);
                    $subtotal += $product->price * $qty;
                    $rows[] = [$product, $qty];
                }

                $tax = round($subtotal * 11 / 100, 2);

                $sale = Sale::create([
                    'user_id' => fake()->randomElement([$admin->id, $kasir->id]),
                    'customer_name' => fake()->optional(0.5)->name(),
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $subtotal + $tax,
                    'payment_method' => fake()->randomElement(['tunai', 'qris', 'kartu']),
                ]);

                foreach ($rows as [$product, $qty]) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $product->price,
                        'subtotal' => $product->price * $qty,
                    ]);
                }

                $sale->created_at = now()->subDays($day)->subHours(fake()->numberBetween(0, 9))->subMinutes(fake()->numberBetween(0, 59));
                $sale->save();
            }
        }
    }
}
