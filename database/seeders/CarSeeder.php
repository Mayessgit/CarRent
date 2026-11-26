<?php

namespace Database\Seeders;

use App\Enums\CarStatus;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        if (Car::query()->exists()) {
            return;
        }

        $categories = Category::pluck('id', 'name');

        // Tarifs journaliers en dinars tunisiens (TND), cohérents avec le marché local.
        $cars = [
            ['Renault', 'Clio V', 2024, 'Économique', 95, 'manual', 'petrol', 5, 5, '221 TUN 4578', CarStatus::Available, 'Citadine agile et économique, parfaite pour Tunis et les routes du Sahel. Consommation maîtrisée, écran tactile et climatisation.'],
            ['Peugeot', '208 GT', 2024, 'Économique', 110, 'automatic', 'petrol', 5, 5, '222 TUN 4581', CarStatus::Available, 'La citadine française la plus vendue : design affirmé, boîte automatique EAT8 et i-Cockpit 3D.'],
            ['Dacia', 'Sandero Stepway', 2023, 'Économique', 85, 'manual', 'diesel', 5, 5, '223 TUN 4594', CarStatus::Available, 'Le meilleur rapport équipement/prix du marché, avec une position de conduite surélevée.'],
            ['Volkswagen', 'Golf 8', 2024, 'Berline', 160, 'automatic', 'diesel', 5, 5, '224 TUN 4602', CarStatus::Available, 'La référence des compactes : finition soignée, confort autoroutier et technologies embarquées.'],
            ['Toyota', 'Corolla Hybride', 2024, 'Berline', 175, 'automatic', 'hybrid', 5, 5, '225 TUN 4617', CarStatus::Available, 'Hybride auto-rechargeable, silence de fonctionnement et consommation record sur l’axe Tunis–Sfax.'],
            ['BMW', 'Série 3 320d', 2023, 'Berline', 300, 'automatic', 'diesel', 5, 5, '226 TUN 4623', CarStatus::Available, 'Berline premium dynamique, intérieur cuir et aides à la conduite de dernière génération.'],
            ['Peugeot', '3008 Allure', 2023, 'SUV', 210, 'automatic', 'diesel', 5, 5, '227 TUN 4638', CarStatus::Available, 'SUV familial au confort remarquable, coffre généreux et position de conduite dominante.'],
            ['Jeep', 'Renegade Trailhawk', 2022, 'SUV', 230, 'manual', 'petrol', 5, 5, '228 TUN 4645', CarStatus::Available, 'Un SUV au tempérament baroudeur, capable d’affronter les pistes du Sud tunisien.'],
            ['Mercedes-Benz', 'GLE 300d', 2024, 'Luxe', 550, 'automatic', 'hybrid', 5, 5, '229 TUN 4659', CarStatus::Available, 'SUV de luxe spacieux, suspension pneumatique et ambiance intérieure haut de gamme.'],
            ['Audi', 'A6 40 TDI', 2023, 'Luxe', 420, 'automatic', 'diesel', 5, 4, '230 TUN 4661', CarStatus::Available, 'Berline executive au silence exemplaire, idéale pour les déplacements d’affaires.'],
            ['Ford', 'Mustang GT', 2022, 'Sport', 650, 'automatic', 'petrol', 4, 3, '231 TUN 4677', CarStatus::Available, 'V8 atmosphérique, sonorité mythique et sensations de conduite inoubliables.'],
            ['Porsche', '911 Carrera', 2023, 'Sport', 900, 'automatic', 'petrol', 4, 3, '232 TUN 4683', CarStatus::Rented, 'L’icône intemporelle : flat-six, châssis d’exception et performances de supercar.'],
            ['Renault', 'Trafic L2H1', 2022, 'Utilitaire', 180, 'manual', 'diesel', 3, 4, '233 TUN 4696', CarStatus::Available, 'Utilitaire de 9 m³ pour vos déménagements et livraisons, avec hayon et cloison de séparation.'],
            ['Citroën', 'Berlingo Van', 2023, 'Utilitaire', 140, 'manual', 'diesel', 2, 4, '234 TUN 4701', CarStatus::Maintenance, 'Petit utilitaire maniable, volume utile de 3,3 m³ et faible coût d’usage.'],
            ['Hyundai', 'Tucson Hybrid', 2024, 'SUV', 250, 'automatic', 'hybrid', 5, 5, '235 TUN 4715', CarStatus::Available, 'SUV hybride au design futuriste, très bien équipé et confortable en famille.'],
            ['Mini', 'Cooper S', 2023, 'Sport', 290, 'automatic', 'petrol', 4, 3, '236 TUN 4728', CarStatus::Available, 'Compacte premium au châssis joueur, un concentré de plaisir de conduite.'],
            ['Volkswagen', 'Polo', 2024, 'Économique', 130, 'automatic', 'petrol', 5, 5, '237 TUN 4730', CarStatus::Available, 'Polo dernière génération : finition allemande, boîte DSG et coffre étonnamment spacieux.'],
            ['Hyundai', 'i20', 2023, 'Économique', 105, 'manual', 'petrol', 5, 5, '238 TUN 4744', CarStatus::Available, 'Citadine coréenne fiable et bien équipée, idéale pour les trajets quotidiens en ville.'],
            ['Kia', 'Picanto', 2023, 'Économique', 80, 'manual', 'petrol', 5, 5, '239 TUN 4757', CarStatus::Available, 'La plus maniable de la flotte : format compact, consommation minime et stationnement facile.'],
            ['Toyota', 'Yaris', 2024, 'Économique', 115, 'automatic', 'hybrid', 5, 5, '240 TUN 4762', CarStatus::Available, 'Yaris hybride : 4,5 l/100 km en ville, boîte automatique douce et fiabilité Toyota.'],
            ['Peugeot', '301', 2022, 'Berline', 100, 'manual', 'diesel', 5, 4, '241 TUN 4775', CarStatus::Available, 'Berline tricorps accessible, coffre généreux et excellent confort sur longue distance.'],
            ['Dacia', 'Logan', 2023, 'Économique', 75, 'manual', 'petrol', 5, 4, '242 TUN 4788', CarStatus::Available, 'Le prix le plus doux de la flotte, sans sacrifier l’habitabilité ni la fiabilité.'],
        ];

        foreach ($cars as $index => $car) {
            [$brand, $model, $year, $category, $price, $transmission, $fuel, $seats, $doors, $plate, $status, $description] = $car;

            $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);

            $created = Car::create([
                'brand' => $brand,
                'model' => $model,
                'year' => $year,
                'category_id' => $categories[$category],
                'description' => $description,
                'price_per_day' => $price,
                'currency' => 'TND',
                'transmission' => $transmission,
                'fuel_type' => $fuel,
                'seats' => $seats,
                'doors' => $doors,
                'registration_number' => $plate,
                'status' => $status,
                'main_image' => 'images/cars/car-'.$number.'.jpg',
            ]);

            foreach ([2, 3] as $offset) {
                $galleryNumber = str_pad((string) (($index + $offset * 4) % 24 + 1), 2, '0', STR_PAD_LEFT);

                $created->images()->create([
                    'image_path' => 'images/cars/car-'.$galleryNumber.'.jpg',
                    'sort_order' => $offset,
                ]);
            }
        }
    }
}
