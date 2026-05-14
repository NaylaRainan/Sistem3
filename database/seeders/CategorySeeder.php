<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Produk elektronik dan gadget',
                'color' => '#28a745',
                'is_active' => true
            ],
            [
                'name' => 'Komputer & Aksesoris',
                'description' => 'Komputer, laptop, dan aksesorisnya',
                'color' => '#17a2b8',
                'is_active' => true
            ],
            [
                'name' => 'Networking',
                'description' => 'Peralatan jaringan dan koneksi',
                'color' => '#6f42c1',
                'is_active' => true
            ],
            [
                'name' => 'Software',
                'description' => 'Lisensi software dan aplikasi',
                'color' => '#fd7e14',
                'is_active' => true
            ],
            [
                'name' => 'Aksesoris',
                'description' => 'Aksesoris komputer dan elektronik',
                'color' => '#20c997',
                'is_active' => true
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
