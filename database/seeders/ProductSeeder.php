<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Resistencia Eléctrica Modelo X100',
            'description' => 'Resistencia eléctrica de alta eficiencia para calefacción.',
            'price' => 49.99,
            'stock' => 150,
        ]);

        Product::create([
            'name' => 'Led 100W Blanco Frío',
            'description' => 'Luz LED de alta eficiencia para iluminación general.',
            'price' => 29.99,
            'stock' => 200,
        ]);

        //Product::factory()->count(50)->create();
    }
}
