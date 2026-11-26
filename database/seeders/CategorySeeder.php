<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Économique', 'description' => 'Des citadines sobres et abordables, idéales pour la ville et les courts trajets.'],
            ['name' => 'Berline', 'description' => 'Confort et habitabilité pour les trajets professionnels comme familiaux.'],
            ['name' => 'SUV', 'description' => 'Position de conduite surélevée, espace généreux et polyvalence route / ville.'],
            ['name' => 'Luxe', 'description' => 'Le haut de gamme pour vos déplacements d\'affaires et occasions spéciales.'],
            ['name' => 'Sport', 'description' => 'Performances et sensations fortes, pour les passionnés d\'automobile.'],
            ['name' => 'Utilitaire', 'description' => 'Volume de chargement maximal pour vos déménagements et chantiers.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['slug' => Str::slug($category['name']), 'description' => $category['description']]
            );
        }
    }
}
