<?php

declare(strict_types=1);

namespace App\Services\RiskEngine;

use App\Enums\GenderZone;
use App\Enums\SanitationCondition;
use App\Enums\SanitationType;
use App\Models\Building;
use App\Models\StandardsConfig;
use Illuminate\Support\Collection;

class SanitationRatioService
{
    public function requiredToiletsForGender(int $santriCount, GenderZone $gender, ?StandardsConfig $config = null): int
    {
        if ($santriCount <= 0) {
            return 0;
        }

        $config ??= StandardsConfig::currentActive();
        $ratio = $gender === GenderZone::L
            ? $config->toilet_ratio_male
            : $config->toilet_ratio_female;

        return (int) ceil($santriCount / max(1, $ratio));
    }

    /**
     * @return array{
     *     santri_count: int,
     *     ratio_target: int,
     *     required_toilets: int,
     *     active_toilets: int,
     *     total_toilets: int,
     *     deficit: int,
     *     actual_ratio_per_toilet: float|null,
     *     ratio_display: string,
     *     status: string,
     *     has_disability_unit: bool,
     *     running_water_pct: float,
     *     soap_pct: float
     * }
     */
    public function calculateBuildingSanitation(Building $building, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();

        $units = $building->relationLoaded('sanitationUnits')
            ? $building->sanitationUnits
            : $building->sanitationUnits()->get();

        $toilets = $units->filter(fn ($u) => in_array($u->type, [
            SanitationType::TOILET_JONGKOK,
            SanitationType::TOILET_DUDUK,
        ], true));

        $activeToilets = $toilets->filter(
            fn ($u) => $u->condition_status === SanitationCondition::ACTIVE
        )->count();

        $totalToilets = $toilets->count();
        $santriCount = (int) $building->total_santri;
        $ratioTarget = $building->gender_zone === GenderZone::L
            ? $config->toilet_ratio_male
            : $config->toilet_ratio_female;

        $required = $this->requiredToiletsForGender($santriCount, $building->gender_zone, $config);
        $deficit = max(0, $required - $activeToilets);

        $actualRatio = $activeToilets > 0 ? round($santriCount / $activeToilets, 1) : null;
        $ratioDisplay = $actualRatio !== null ? '1:'.number_format($actualRatio, 1) : 'Tidak ada toilet aktif';

        if ($activeToilets === 0 && $santriCount > 0) {
            $status = 'CRITICAL_ZERO_TOILET';
        } elseif ($deficit > 0) {
            $status = 'DEFICIT';
        } else {
            $status = 'COMPLIANT';
        }

        $unitCount = $units->count();
        $hasDisability = $units->contains(fn ($u) => (bool) $u->is_accessible_disability);
        $waterPct = $unitCount > 0 ? round(($units->where('has_running_water', true)->count() / $unitCount) * 100, 1) : 0.0;
        $soapPct = $unitCount > 0 ? round(($units->where('has_soap', true)->count() / $unitCount) * 100, 1) : 0.0;

        return [
            'santri_count' => $santriCount,
            'ratio_target' => $ratioTarget,
            'required_toilets' => $required,
            'active_toilets' => $activeToilets,
            'total_toilets' => $totalToilets,
            'deficit' => $deficit,
            'actual_ratio_per_toilet' => $actualRatio,
            'ratio_display' => $ratioDisplay,
            'status' => $status,
            'has_disability_unit' => $hasDisability,
            'running_water_pct' => $waterPct,
            'soap_pct' => $soapPct,
        ];
    }

    /**
     * @param  Collection<int, Building>|null  $buildings
     */
    public function calculatePortfolioSanitation(?Collection $buildings = null, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();
        $buildings ??= Building::query()->where('is_active', true)->with('sanitationUnits')->get();

        $totalActive = 0;
        $totalToilets = 0;
        $totalRequired = 0;
        $totalDeficit = 0;
        $hasZeroToilet = false;

        foreach ($buildings as $building) {
            $res = $this->calculateBuildingSanitation($building, $config);
            $totalActive += $res['active_toilets'];
            $totalToilets += $res['total_toilets'];
            $totalRequired += $res['required_toilets'];
            $totalDeficit += $res['deficit'];
            if ($res['status'] === 'CRITICAL_ZERO_TOILET') {
                $hasZeroToilet = true;
            }
        }

        return [
            'total_active_toilets' => $totalActive,
            'total_toilets' => $totalToilets,
            'total_required_toilets' => $totalRequired,
            'total_deficit' => $totalDeficit,
            'has_critical_zero_toilet' => $hasZeroToilet,
        ];
    }
}
