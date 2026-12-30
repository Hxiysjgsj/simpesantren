<?php

declare(strict_types=1);

namespace App\Services\RiskEngine;

use App\Models\Building;
use App\Models\StandardsConfig;
use Illuminate\Support\Collection;

class WaterComplianceService
{
    /**
     * Calculate clean water (SNI 8153:2025) and wastewater estimate (SNI 9294:2024).
     *
     * @return array{
     *     santri_count: int,
     *     daily_supply_l: int,
     *     tank_capacity_l: int,
     *     min_l: int,
     *     ideal_l: int,
     *     max_l: int,
     *     pct_ideal: float,
     *     waste_min_l: int,
     *     waste_max_l: int,
     *     physically_compliant: bool,
     *     status: string
     * }
     */
    public function calculateBuildingWater(Building $building, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();
        $n = (int) $building->total_santri;

        $latest = $building->relationLoaded('waterUtilities')
            ? $building->waterUtilities->sortByDesc('recorded_date')->first()
            : $building->waterUtilities()->orderByDesc('recorded_date')->first();

        $dailySupply = $latest ? (int) $latest->daily_supply_l : 0;
        $tankCapacity = $latest ? (int) $latest->tank_capacity_l : 0;
        $physCompliant = $latest ? $latest->isPhysicallyCompliant() : false;

        $minL = $config->water_min_lpd * $n;
        $idealL = $config->water_ideal_lpd * $n;
        $maxL = $config->water_max_lpd * $n;
        $pctIdeal = $idealL > 0 ? round(($dailySupply / $idealL) * 100, 1) : 0.0;

        $wasteMinL = $config->waste_min_lpd * $n;
        $wasteMaxL = $config->waste_max_lpd * $n;

        if (! $latest) {
            $status = 'NO_DATA';
        } elseif ($dailySupply < $minL) {
            $status = 'DEFICIT';
        } elseif ($dailySupply < $idealL) {
            $status = 'BELOW_IDEAL';
        } else {
            $status = 'COMPLIANT';
        }

        return [
            'santri_count' => $n,
            'daily_supply_l' => $dailySupply,
            'tank_capacity_l' => $tankCapacity,
            'min_l' => $minL,
            'ideal_l' => $idealL,
            'max_l' => $maxL,
            'pct_ideal' => $pctIdeal,
            'waste_min_l' => $wasteMinL,
            'waste_max_l' => $wasteMaxL,
            'physically_compliant' => $physCompliant,
            'status' => $status,
        ];
    }

    /**
     * @param  Collection<int, Building>|null  $buildings
     */
    public function calculatePortfolioWater(?Collection $buildings = null, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();
        $buildings ??= Building::query()->where('is_active', true)->with('waterUtilities')->get();

        $totalSupply = 0;
        $totalMin = 0;
        $totalIdeal = 0;
        $totalMax = 0;
        $totalWasteMin = 0;
        $totalWasteMax = 0;

        foreach ($buildings as $building) {
            $res = $this->calculateBuildingWater($building, $config);
            $totalSupply += $res['daily_supply_l'];
            $totalMin += $res['min_l'];
            $totalIdeal += $res['ideal_l'];
            $totalMax += $res['max_l'];
            $totalWasteMin += $res['waste_min_l'];
            $totalWasteMax += $res['waste_max_l'];
        }

        $pctIdeal = $totalIdeal > 0 ? round(($totalSupply / $totalIdeal) * 100, 1) : 0.0;

        return [
            'total_daily_supply_l' => $totalSupply,
            'total_min_l' => $totalMin,
            'total_ideal_l' => $totalIdeal,
            'total_max_l' => $totalMax,
            'pct_ideal' => $pctIdeal,
            'total_waste_min_l' => $totalWasteMin,
            'total_waste_max_l' => $totalWasteMax,
        ];
    }
}
