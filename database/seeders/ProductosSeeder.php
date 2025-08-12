<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;
use App\Models\Categoria;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener categorías por nombre
        $electronica = Categoria::where('nombre', 'Electrónica')->first();
        $hogar = Categoria::where('nombre', 'Hogar')->first();

        // Crear primer producto y asociar a categorías
        $p1 = Producto::create([
            'nombre' => 'Xiaomi Redmi Note 11',
            'descripcion' => 'Smartphone con pantalla AMOLED de 6.43 pulgadas, procesador Snapdragon 680, cámara cuádruple de 50 MP y batería de 5000 mAh.',
            'precio' => 250.00,
            'stock' => 8,
        ]);
        $p1->categorias()->attach($electronica->id);

        // Crear segundo producto y asociar a múltiples categorías
        $p2 = Producto::create([
            'nombre' => 'Camara Canon EOS 2000D',
            'descripcion' => 'Cámara réflex digital con sensor APS-C de 24.1 MP, grabación de video Full HD y conectividad Wi-Fi.',
            'precio' => 200.00,
            'stock' => 20,
        ]);
        $p2->categorias()->attach([$electronica->id, $hogar->id]);
    }
}
