<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Teclado',
                'categoria_id' => 1,
                'descripcion' => 'Tecldo en español',
                'precio' => 150,
                'stock' => 10,
                'activo' => true,
            ],
            [
                'nombre' => 'Mouse',
                'categoria_id' => 1,
                'descripcion' => 'Mouse inalambrico',
                'precio' => 85,
                'stock' => 39,
                'activo' => true,
            ],
            [
                'nombre' => 'Santa que baila',
                'categoria_id' => 2,
                'descripcion' => 'Santa que baila forever',
                'precio' => 8500,
                'stock' => 2,
                'activo' => true,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
