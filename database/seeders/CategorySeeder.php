<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Menu Andalan',
                'slug' => 'menu-andalan',
                'description' => 'Menu andalan Bibek72 yang paling banyak dicari pelanggan',
            ],
            [
                'name' => 'Nasi Goreng',
                'slug' => 'nasi-goreng',
                'description' => 'Aneka nasi goreng racikan chef Bibek72',
            ],
            [
                'name' => 'Kwetiau Goreng',
                'slug' => 'kwetiau-goreng',
                'description' => 'Kwetiau goreng dengan pilihan topping ayam, bebek, dan udang',
            ],
            [
                'name' => 'Mie Goreng',
                'slug' => 'mie-goreng',
                'description' => 'Mie goreng dengan pilihan topping ayam dan udang',
            ],
            [
                'name' => 'Roti Bakar',
                'slug' => 'roti-bakar',
                'description' => 'Roti bakar dengan isian manis dan gurih',
            ],
            [
                'name' => 'Cemilan',
                'slug' => 'cemilan',
                'description' => 'Aneka gorengan dan cemilan pendamping',
            ],
            [
                'name' => 'Lauk',
                'slug' => 'lauk',
                'description' => 'Lauk pelengkap olahan cakalang dan ayam',
            ],
            [
                'name' => 'Ngopi',
                'slug' => 'ngopi',
                'description' => 'Sajian kopi susu Bibek72',
            ],
            [
                'name' => 'Spesial Bibek 72',
                'slug' => 'spesial-bibek-72',
                'description' => 'Minuman spesial andalan Bibek72',
            ],
            [
                'name' => 'Nge-Teh',
                'slug' => 'nge-teh',
                'description' => 'Aneka minuman teh segar',
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
