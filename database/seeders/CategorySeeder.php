<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * SEEDER: CategorySeeder
 *
 * Popula a tabela 'categories' com categorias realistas de locadoras.
 * Seeders servem para inserir dados iniciais no banco de desenvolvimento/demo.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Econômico',
                'description' => 'Veículos compactos e econômicos, ideais para o dia a dia na cidade com baixo consumo de combustível.',
            ],
            [
                'name'        => 'Compacto',
                'description' => 'Carros com bom espaço interno e ótimo custo-benefício, perfeitos para viagens curtas e médias.',
            ],
            [
                'name'        => 'Sedan',
                'description' => 'Veículos espaçosos com porta-malas generoso, conforto e estabilidade para viagens longas.',
            ],
            [
                'name'        => 'SUV',
                'description' => 'Utilitários esportivos com porte elevado, espaço para toda a família e versatilidade para qualquer terreno.',
            ],
            [
                'name'        => 'Pickup',
                'description' => 'Caminhonetes robustas com caçamba, ideais para trabalho, aventura e estradas de terra.',
            ],
            [
                'name'        => 'Luxo',
                'description' => 'Veículos premium com acabamento sofisticado, tecnologia embarcada e máximo conforto.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
