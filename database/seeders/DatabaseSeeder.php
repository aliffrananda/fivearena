<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Field;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Five Arena',
            'email' => 'admin@fivearena.test',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081200000000',
        ]);

        // Customer demo (punya saldo poin awal supaya fitur tukar poin bisa dicoba)
        User::create([
            'name' => 'Budi Customer',
            'email' => 'budi@fivearena.test',
            'password' => 'password',
            'role' => 'customer',
            'phone' => '081211111111',
            'points' => 300,
            'lifetime_points' => 600, // tier Silver
        ]);

        User::create([
            'name' => 'Andi Customer',
            'email' => 'andi@fivearena.test',
            'password' => 'password',
            'role' => 'customer',
            'phone' => '081222222222',
        ]);

        // ---- Lapangan (foto diambil dari database/seeders/images) ----
        $fields = [
            ['name' => 'Lapangan Vinyl Indoor', 'floor_type' => 'Vinyl', 'price_per_hour' => 100000, 'peak_price_per_hour' => 150000,
                'description' => 'Lapangan vinyl indoor yang luas, lantai empuk dan nyaman untuk pemain.', 'file' => 'vinyl-indoor.jpg'],
            ['name' => 'Lapangan Vinyl AC', 'floor_type' => 'Vinyl', 'price_per_hour' => 120000, 'peak_price_per_hour' => 170000,
                'description' => 'Lapangan vinyl ber-AC dengan pencahayaan terang, sejuk walau main lama.', 'file' => 'vinyl-ac.jpg'],
            ['name' => 'Lapangan Sintetis Indoor', 'floor_type' => 'Sintetis', 'price_per_hour' => 100000, 'peak_price_per_hour' => 140000,
                'description' => 'Rumput sintetis di dalam ruangan, bebas hujan dan panas.', 'file' => 'sintetis-indoor.jpg'],
            ['name' => 'Lapangan Sintetis Outdoor', 'floor_type' => 'Sintetis', 'price_per_hour' => 80000, 'peak_price_per_hour' => 120000,
                'description' => 'Rumput sintetis outdoor dengan suasana terbuka, cocok untuk main sore.', 'file' => 'sintetis-outdoor.jpg'],
            ['name' => 'Lapangan Parket 1', 'floor_type' => 'Parket', 'price_per_hour' => 120000, 'peak_price_per_hour' => 170000,
                'description' => 'Lantai parket kayu premium, pantulan bola stabil, cocok untuk permainan teknis.', 'file' => 'parket-1.jpg'],
            ['name' => 'Lapangan Parket 2', 'floor_type' => 'Parket', 'price_per_hour' => 110000, 'peak_price_per_hour' => 160000,
                'description' => 'Lapangan parket dengan area bermain berwarna, nyaman untuk latihan maupun turnamen.', 'file' => 'parket-2.jpg'],
        ];

        foreach ($fields as $f) {
            $src = database_path('seeders/images/' . $f['file']);
            $image = null;
            if (file_exists($src)) {
                // salin ke storage/app/public/fields agar bisa diakses lewat /storage/...
                Storage::disk('public')->put('fields/' . $f['file'], file_get_contents($src));
                $image = 'fields/' . $f['file'];
            }
            unset($f['file']);
            Field::create($f + ['image' => $image, 'is_active' => true]);
        }

        Addon::insert([
            ['name' => 'Sewa Bola Futsal', 'price' => 15000, 'max_qty' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sewa Rompi (per buah)', 'price' => 3000, 'max_qty' => 10, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sewa Sepatu Futsal (per pasang)', 'price' => 20000, 'max_qty' => 10, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
