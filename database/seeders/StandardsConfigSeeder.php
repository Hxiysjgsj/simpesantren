<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\StandardsConfig;
use Illuminate\Database\Seeder;

class StandardsConfigSeeder extends Seeder
{
    public function run(): void
    {
        $weights = [
            'fci' => 0.30,
            'toilet' => 0.25,
            'water' => 0.20,
            'occupancy' => 0.15,
            'scabies' => 0.10,
        ];

        StandardsConfig::query()->updateOrCreate(
            ['code' => 'NASIONAL'],
            [
                'name' => 'Standar Nasional (Permendikbudristek 22/2023 & UKS Des 2026)',
                'toilet_ratio_male' => 40,
                'toilet_ratio_female' => 25,
                'water_min_lpd' => 100,
                'water_ideal_lpd' => 120,
                'water_max_lpd' => 150,
                'waste_min_lpd' => 80,
                'waste_max_lpd' => 120,
                'min_ventilation_pct' => 10.00,
                'temp_min_c' => 18.00,
                'temp_max_c' => 30.00,
                'rh_min_pct' => 40.00,
                'rh_max_pct' => 60.00,
                'fci_good_max' => 5.00,
                'fci_fair_max' => 10.00,
                'fci_poor_max' => 30.00,
                'risk_weights_json' => $weights,
                'is_active' => true,
            ]
        );

        StandardsConfig::query()->updateOrCreate(
            ['code' => 'WHO'],
            [
                'name' => 'Standar WHO (WHO Global WASH)',
                'toilet_ratio_male' => 30,
                'toilet_ratio_female' => 25,
                'water_min_lpd' => 100,
                'water_ideal_lpd' => 120,
                'water_max_lpd' => 150,
                'waste_min_lpd' => 80,
                'waste_max_lpd' => 120,
                'min_ventilation_pct' => 10.00,
                'temp_min_c' => 18.00,
                'temp_max_c' => 30.00,
                'rh_min_pct' => 40.00,
                'rh_max_pct' => 60.00,
                'fci_good_max' => 5.00,
                'fci_fair_max' => 10.00,
                'fci_poor_max' => 30.00,
                'risk_weights_json' => $weights,
                'is_active' => false,
            ]
        );
    }
}
