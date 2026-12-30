<?php

declare(strict_types=1);

namespace App\Services\RiskEngine;

use App\Models\Building;
use App\Models\StandardsConfig;

class RiskScoringService
{
    public function __construct(
        private readonly FciCalculatorService $fciService,
        private readonly SanitationRatioService $sanitationService,
        private readonly WaterComplianceService $waterService,
    ) {}

    public function calculateRoomHealth(Building $building, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();

        $rooms = $building->relationLoaded('rooms')
            ? $building->rooms
            : $building->rooms()->get();

        $totalFloorArea = (float) $rooms->sum('floor_area_m2');
        $totalVentArea = (float) $rooms->sum('ventilation_area_m2');
        $santriCount = (int) $building->total_santri;

        $areaPerSantri = $santriCount > 0 ? round($totalFloorArea / $santriCount, 2) : 0.0;
        $ventilationPct = $totalFloorArea > 0 ? round(($totalVentArea / $totalFloorArea) * 100, 2) : 0.0;

        $latestEnv = $building->relationLoaded('envHealthAggregates')
            ? $building->envHealthAggregates->sortByDesc('period_end')->first()
            : $building->envHealthAggregates()->orderByDesc('period_end')->first();

        $scabiesCount = $latestEnv ? (int) $latestEnv->scabies_case_count_30d : 0;
        $scabiesRatePct = $santriCount > 0 ? round(($scabiesCount / $santriCount) * 100, 1) : 0.0;
        $avgTempC = $latestEnv ? (float) $latestEnv->avg_temp_c : null;
        $avgRhPct = $latestEnv ? (float) $latestEnv->avg_rh_pct : null;

        $ventilationCompliant = $ventilationPct >= $config->min_ventilation_pct;
        $tempCompliant = $avgTempC !== null && $avgTempC >= $config->temp_min_c && $avgTempC <= $config->temp_max_c;
        $rhCompliant = $avgRhPct !== null && $avgRhPct >= $config->rh_min_pct && $avgRhPct <= $config->rh_max_pct;

        return [
            'rooms_count' => $rooms->count(),
            'total_floor_area_m2' => round($totalFloorArea, 2),
            'area_per_santri_m2' => $areaPerSantri,
            'ventilation_pct' => $ventilationPct,
            'ventilation_compliant' => $ventilationCompliant,
            'avg_temp_c' => $avgTempC,
            'temp_compliant' => $tempCompliant,
            'avg_rh_pct' => $avgRhPct,
            'rh_compliant' => $rhCompliant,
            'scabies_count_30d' => $scabiesCount,
            'scabies_rate_pct' => $scabiesRatePct,
        ];
    }

    public function calculateBuildingCompositeRisk(Building $building, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();
        $weights = $config->risk_weights_json ?? [
            'fci' => 0.30,
            'toilet' => 0.25,
            'water' => 0.20,
            'occupancy' => 0.15,
            'scabies' => 0.10,
        ];

        $fci = $this->fciService->calculateBuildingFci($building, $config);
        $sanitation = $this->sanitationService->calculateBuildingSanitation($building, $config);
        $water = $this->waterService->calculateBuildingWater($building, $config);
        $roomHealth = $this->calculateRoomHealth($building, $config);

        // Normalized sub-scores (0 - 100)
        $sFci = min(100.0, round(($fci['fci_pct'] / max(1.0, $config->fci_poor_max)) * 100, 2));

        $sToilet = $sanitation['required_toilets'] > 0
            ? min(100.0, round(($sanitation['deficit'] / $sanitation['required_toilets']) * 100, 2))
            : 0.0;
        if ($sanitation['status'] === 'CRITICAL_ZERO_TOILET') {
            $sToilet = 100.0;
        }

        $sWater = $water['pct_ideal'] >= 100.0
            ? 0.0
            : min(100.0, round(100.0 - $water['pct_ideal'], 2));

        // Occupancy & ventilation penalty (ideal >= 2.0 m2/santri and >= 10% ventilation)
        $spaceDeficitScore = $roomHealth['area_per_santri_m2'] >= 2.0
            ? 0.0
            : min(100.0, round(((2.0 - $roomHealth['area_per_santri_m2']) / 2.0) * 100, 2));
        $ventDeficitScore = $roomHealth['ventilation_pct'] >= $config->min_ventilation_pct
            ? 0.0
            : min(100.0, round((($config->min_ventilation_pct - $roomHealth['ventilation_pct']) / $config->min_ventilation_pct) * 100, 2));
        $sHunian = round(($spaceDeficitScore * 0.6) + ($ventDeficitScore * 0.4), 2);

        // Scabies sub-score (10% prevalence => 100)
        $sSkabies = min(100.0, round(($roomHealth['scabies_rate_pct'] / 10.0) * 100, 2));

        $compositeIndex = round(
            ($weights['fci'] ?? 0.30) * $sFci
            + ($weights['toilet'] ?? 0.25) * $sToilet
            + ($weights['water'] ?? 0.20) * $sWater
            + ($weights['occupancy'] ?? 0.15) * $sHunian
            + ($weights['scabies'] ?? 0.10) * $sSkabies,
            2
        );

        return [
            'building' => $building,
            'fci' => $fci,
            'sanitation' => $sanitation,
            'water' => $water,
            'room_health' => $roomHealth,
            'sub_scores' => [
                's_fci' => $sFci,
                's_toilet' => $sToilet,
                's_water' => $sWater,
                's_occupancy' => $sHunian,
                's_scabies' => $sSkabies,
            ],
            'composite_risk_index' => $compositeIndex,
            'effective_risk_level' => $fci['effective_risk_level'],
        ];
    }

    public function calculatePortfolioSummary(?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();
        $buildings = Building::query()
            ->where('is_active', true)
            ->with(['rooms', 'sanitationUnits', 'findings', 'waterUtilities', 'envHealthAggregates'])
            ->orderBy('code')
            ->get();

        $buildingSummaries = $buildings->map(
            fn (Building $b) => $this->calculateBuildingCompositeRisk($b, $config)
        );

        $portfolioFci = $this->fciService->calculatePortfolioFci($buildings, $config);
        $portfolioSanitation = $this->sanitationService->calculatePortfolioSanitation($buildings, $config);
        $portfolioWater = $this->waterService->calculatePortfolioWater($buildings, $config);

        $totalSantri = (int) $buildings->sum('total_santri');
        $totalScabies = (int) $buildingSummaries->sum(fn ($item) => $item['room_health']['scabies_count_30d']);
        $scabiesRatePct = $totalSantri > 0 ? round(($totalScabies / $totalSantri) * 100, 1) : 0.0;

        $sortedByRisk = $buildingSummaries->sortByDesc('composite_risk_index')->values();

        return [
            'active_standard' => $config,
            'total_buildings' => $buildings->count(),
            'total_santri' => $totalSantri,
            'portfolio_fci' => $portfolioFci,
            'portfolio_sanitation' => $portfolioSanitation,
            'portfolio_water' => $portfolioWater,
            'total_scabies_30d' => $totalScabies,
            'portfolio_scabies_rate_pct' => $scabiesRatePct,
            'buildings' => $sortedByRisk,
        ];
    }
}
