<?php

declare(strict_types=1);

namespace App\Services\RiskEngine;

use App\Enums\FindingStatus;
use App\Enums\RiskLevel;
use App\Models\Building;
use App\Models\StandardsConfig;
use Illuminate\Support\Collection;

class FciCalculatorService
{
    /**
     * Calculate FCI and effective risk level (with Hard Override P1) for a single building.
     *
     * @return array{
     *     dm_rp: int,
     *     crv_rp: int,
     *     fci_pct: float,
     *     fci_level: RiskLevel,
     *     has_active_p1: bool,
     *     effective_risk_level: RiskLevel
     * }
     */
    public function calculateBuildingFci(Building $building, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();

        $activeStatuses = [
            FindingStatus::OPEN->value,
            FindingStatus::IN_PROGRESS->value,
            FindingStatus::DEFERRED->value,
        ];

        $activeFindings = $building->relationLoaded('findings')
            ? $building->findings->filter(fn ($f) => in_array($f->status->value, $activeStatuses, true))
            : $building->findings()->whereIn('status', $activeStatuses)->get();

        $dmRp = (int) $activeFindings->sum('estimated_cost_rp');
        $crvRp = (int) $building->crv_amount_rp;

        $fciPct = $crvRp > 0 ? round(($dmRp / $crvRp) * 100, 2) : 0.0;
        $fciLevel = $this->classifyFci($fciPct, $config);
        $hasActiveP1 = $activeFindings->contains(fn ($f) => (bool) $f->is_life_safety_p1);

        $effectiveRiskLevel = $hasActiveP1 ? RiskLevel::CRITICAL : $fciLevel;

        return [
            'dm_rp' => $dmRp,
            'crv_rp' => $crvRp,
            'fci_pct' => $fciPct,
            'fci_level' => $fciLevel,
            'has_active_p1' => $hasActiveP1,
            'effective_risk_level' => $effectiveRiskLevel,
        ];
    }

    /**
     * Calculate weighted portfolio FCI: (SUM(DM) / SUM(CRV)) * 100.
     * Never uses simple arithmetic mean of building FCIs.
     *
     * @param  Collection<int, Building>|null  $buildings
     * @return array{
     *     total_dm_rp: int,
     *     total_crv_rp: int,
     *     portfolio_fci_pct: float,
     *     portfolio_fci_level: RiskLevel,
     *     has_any_p1: bool,
     *     effective_risk_level: RiskLevel
     * }
     */
    public function calculatePortfolioFci(?Collection $buildings = null, ?StandardsConfig $config = null): array
    {
        $config ??= StandardsConfig::currentActive();
        $buildings ??= Building::query()->where('is_active', true)->with('findings')->get();

        $totalDm = 0;
        $totalCrv = 0;
        $hasAnyP1 = false;

        foreach ($buildings as $building) {
            $item = $this->calculateBuildingFci($building, $config);
            $totalDm += $item['dm_rp'];
            $totalCrv += $item['crv_rp'];
            if ($item['has_active_p1']) {
                $hasAnyP1 = true;
            }
        }

        $portfolioFciPct = $totalCrv > 0 ? round(($totalDm / $totalCrv) * 100, 2) : 0.0;
        $portfolioLevel = $this->classifyFci($portfolioFciPct, $config);
        $effectiveLevel = $hasAnyP1 ? RiskLevel::CRITICAL : $portfolioLevel;

        return [
            'total_dm_rp' => $totalDm,
            'total_crv_rp' => $totalCrv,
            'portfolio_fci_pct' => $portfolioFciPct,
            'portfolio_fci_level' => $portfolioLevel,
            'has_any_p1' => $hasAnyP1,
            'effective_risk_level' => $effectiveLevel,
        ];
    }

    public function classifyFci(float $fciPct, ?StandardsConfig $config = null): RiskLevel
    {
        $config ??= StandardsConfig::currentActive();

        if ($fciPct <= $config->fci_good_max) {
            return RiskLevel::GOOD;
        }
        if ($fciPct <= $config->fci_fair_max) {
            return RiskLevel::FAIR;
        }
        if ($fciPct <= $config->fci_poor_max) {
            return RiskLevel::POOR;
        }

        return RiskLevel::CRITICAL;
    }
}
