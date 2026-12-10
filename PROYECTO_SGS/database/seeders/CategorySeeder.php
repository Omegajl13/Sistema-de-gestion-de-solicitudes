<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Garantía',
            'Reparación / Soporte técnico',
            'Devolución o cambio',
            'Falla en entrega o producto incompleto',
            'Facturación',
            'Otros',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}