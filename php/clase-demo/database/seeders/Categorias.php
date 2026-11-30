<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class Categorias extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            [
                'id' => 1,
                'nombre' => 'Electrodomesticos',
            ],
            [
                'id' => 2,
                'nombre' => 'Decoraciones navideñas',
            ],

        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
