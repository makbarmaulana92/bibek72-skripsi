<?php

namespace Database\Seeders;

use App\Enums\TableStatus;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RestaurantTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            ['table_number' => 'Meja 01', 'capacity' => 2, 'qr_token' => 'meja-01-token-resto'],
            ['table_number' => 'Meja 02', 'capacity' => 2, 'qr_token' => 'meja-02-token-resto'],
            ['table_number' => 'Meja 03', 'capacity' => 4, 'qr_token' => 'meja-03-token-resto'],
            ['table_number' => 'Meja 04', 'capacity' => 4, 'qr_token' => 'meja-04-token-resto'],
            ['table_number' => 'Meja 05', 'capacity' => 4, 'qr_token' => 'meja-05-token-resto'],
            ['table_number' => 'Meja 06', 'capacity' => 6, 'qr_token' => 'meja-06-token-resto'],
            ['table_number' => 'Meja 07', 'capacity' => 6, 'qr_token' => 'meja-07-token-resto'],
            ['table_number' => 'Meja 08', 'capacity' => 8, 'qr_token' => 'meja-08-token-resto'],
        ];

        foreach ($tables as $tbl) {
            RestaurantTable::updateOrCreate(
                ['table_number' => $tbl['table_number']],
                [
                    'capacity' => $tbl['capacity'],
                    'qr_token' => $tbl['qr_token'] ?? Str::random(24),
                    'status' => TableStatus::Tersedia,
                ]
            );
        }
    }
}
