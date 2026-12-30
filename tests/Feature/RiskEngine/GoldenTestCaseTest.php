<?php

declare(strict_types=1);

use App\Enums\BuildingDimension;
use App\Enums\FindingStatus;
use App\Enums\GenderZone;
use App\Enums\RiskLevel;
use App\Enums\SanitationCondition;
use App\Models\Building;
use App\Models\Finding;
use App\Models\StandardsConfig;
use App\Services\RiskEngine\FciCalculatorService;
use App\Services\RiskEngine\RiskScoringService;
use App\Services\RiskEngine\SanitationRatioService;
use Database\Seeders\DemoPesantren1000SantriSeeder;
use Database\Seeders\RolesAndUsersSeeder;
use Database\Seeders\StandardsConfigSeeder;

beforeEach(function (): void {
    $this->seed([
        StandardsConfigSeeder::class,
        RolesAndUsersSeeder::class,
        DemoPesantren1000SantriSeeder::class,
    ]);
});

it('matches exact Golden Test Case numbers for 1000 santri under Nasional and WHO profiles', function (): void {
    $riskScoring = app(RiskScoringService::class);
    $sanitationService = app(SanitationRatioService::class);

    $nasional = StandardsConfig::query()->where('code', 'NASIONAL')->firstOrFail();
    $who = StandardsConfig::query()->where('code', 'WHO')->firstOrFail();

    $summary = $riskScoring->calculatePortfolioSummary($nasional);

    expect($summary['total_santri'])->toBe(1000);
    expect($summary['portfolio_fci']['total_crv_rp'])->toBe(7_900_000_000);
    expect($summary['portfolio_fci']['total_dm_rp'])->toBe(640_000_000);
    expect($summary['portfolio_fci']['portfolio_fci_pct'])->toBe(8.10);
    expect($summary['portfolio_fci']['portfolio_fci_pct'])->not->toBe(9.21); // simple mean must be rejected
    expect($summary['portfolio_fci']['portfolio_fci_level'])->toBe(RiskLevel::FAIR);

    expect($summary['portfolio_sanitation']['total_active_toilets'])->toBe(27);
    expect($summary['portfolio_sanitation']['total_toilets'])->toBe(32);

    expect($summary['portfolio_water']['total_daily_supply_l'])->toBe(108_000);
    expect($summary['portfolio_water']['total_ideal_l'])->toBe(120_000);
    expect($summary['portfolio_water']['total_waste_min_l'])->toBe(80_000);
    expect($summary['portfolio_water']['total_waste_max_l'])->toBe(120_000);

    expect($summary['total_scabies_30d'])->toBe(53);
    expect($summary['portfolio_scabies_rate_pct'])->toBe(5.3);

    $byCode = $summary['buildings']->keyBy(fn ($item) => $item['building']->code);

    // Asrama Al-Ghazali
    $alg = $byCode['ASR-ALG'];
    expect($alg['fci']['crv_rp'])->toBe(1_800_000_000);
    expect($alg['fci']['dm_rp'])->toBe(285_000_000);
    expect($alg['fci']['fci_pct'])->toBe(15.83);
    expect($alg['effective_risk_level'])->toBe(RiskLevel::POOR);
    expect($alg['sanitation']['active_toilets'])->toBe(7);
    expect($alg['sanitation']['required_toilets'])->toBe(11);
    expect($alg['sanitation']['deficit'])->toBe(4);
    expect($alg['sanitation']['actual_ratio_per_toilet'])->toBe(60.0);
    expect($alg['water']['daily_supply_l'])->toBe(30_000);
    expect($alg['water']['ideal_l'])->toBe(50_400);
    expect($alg['water']['pct_ideal'])->toBe(59.5);
    expect($alg['room_health']['area_per_santri_m2'])->toBe(0.57);
    expect($alg['room_health']['ventilation_pct'])->toBe(6.5);
    expect($alg['room_health']['scabies_count_30d'])->toBe(38);
    expect($alg['room_health']['scabies_rate_pct'])->toBe(9.0);

    // Asrama Ibnu Sina
    $ibs = $byCode['ASR-IBS'];
    expect($ibs['fci']['crv_rp'])->toBe(3_200_000_000);
    expect($ibs['fci']['dm_rp'])->toBe(140_000_000);
    expect($ibs['fci']['fci_pct'])->toBe(4.38);
    expect($ibs['effective_risk_level'])->toBe(RiskLevel::GOOD);
    expect($ibs['sanitation']['active_toilets'])->toBe(11);
    expect($ibs['sanitation']['required_toilets'])->toBe(7);
    expect($ibs['sanitation']['deficit'])->toBe(0);
    expect($ibs['sanitation']['actual_ratio_per_toilet'])->toBe(25.5);
    expect($ibs['water']['daily_supply_l'])->toBe(38_000);
    expect($ibs['water']['ideal_l'])->toBe(33_600);
    expect($ibs['water']['pct_ideal'])->toBe(113.1);
    expect($ibs['room_health']['area_per_santri_m2'])->toBe(2.14);
    expect($ibs['room_health']['ventilation_pct'])->toBe(11.5);
    expect($ibs['room_health']['scabies_count_30d'])->toBe(6);
    expect($ibs['room_health']['scabies_rate_pct'])->toBe(2.1);

    // Asrama Khadijah
    $khd = $byCode['ASR-KHD'];
    expect($khd['fci']['crv_rp'])->toBe(2_900_000_000);
    expect($khd['fci']['dm_rp'])->toBe(215_000_000);
    expect($khd['fci']['fci_pct'])->toBe(7.41);
    expect($khd['effective_risk_level'])->toBe(RiskLevel::FAIR);
    expect($khd['sanitation']['active_toilets'])->toBe(9);
    expect($khd['sanitation']['required_toilets'])->toBe(12);
    expect($khd['sanitation']['deficit'])->toBe(3);
    expect($khd['sanitation']['actual_ratio_per_toilet'])->toBe(33.3);
    expect($khd['water']['daily_supply_l'])->toBe(40_000);
    expect($khd['water']['ideal_l'])->toBe(36_000);
    expect($khd['water']['pct_ideal'])->toBe(111.1);
    expect($khd['room_health']['area_per_santri_m2'])->toBe(1.80);
    expect($khd['room_health']['ventilation_pct'])->toBe(10.2);
    expect($khd['room_health']['scabies_count_30d'])->toBe(9);
    expect($khd['room_health']['scabies_rate_pct'])->toBe(3.0);

    // WHO Toilet checks per building
    $algWho = $sanitationService->calculateBuildingSanitation($alg['building'], $who);
    expect($algWho['required_toilets'])->toBe(14);
    expect($algWho['deficit'])->toBe(7);

    $ibsWho = $sanitationService->calculateBuildingSanitation($ibs['building'], $who);
    expect($ibsWho['required_toilets'])->toBe(10);
    expect($ibsWho['deficit'])->toBe(0);

    $khdWho = $sanitationService->calculateBuildingSanitation($khd['building'], $who);
    expect($khdWho['required_toilets'])->toBe(12);
    expect($khdWho['deficit'])->toBe(3);

    // Benchmark 1,000 santri
    // (500 L + 500 P) => Nas 33 (13+20), WHO 37 (17+20)
    expect($sanitationService->requiredToiletsForGender(500, GenderZone::L, $nasional))->toBe(13);
    expect($sanitationService->requiredToiletsForGender(500, GenderZone::P, $nasional))->toBe(20);
    expect($sanitationService->requiredToiletsForGender(500, GenderZone::L, $who))->toBe(17);
    expect($sanitationService->requiredToiletsForGender(500, GenderZone::P, $who))->toBe(20);

    // (700 L + 300 P) => Nas 30 (18+12), WHO 36 (24+12)
    expect($sanitationService->requiredToiletsForGender(700, GenderZone::L, $nasional))->toBe(18);
    expect($sanitationService->requiredToiletsForGender(300, GenderZone::P, $nasional))->toBe(12);
    expect($sanitationService->requiredToiletsForGender(700, GenderZone::L, $who))->toBe(24);
    expect($sanitationService->requiredToiletsForGender(300, GenderZone::P, $who))->toBe(12);
});

it('forces effective_risk_level to CRITICAL when an active P1 finding exists regardless of low FCI', function (): void {
    $ibnuSina = Building::query()->where('code', 'ASR-IBS')->firstOrFail();

    Finding::query()->create([
        'building_id' => $ibnuSina->id,
        'dimension' => BuildingDimension::KESELAMATAN,
        'title' => 'Kabel panel induk terbakar',
        'likelihood' => 4,
        'impact' => 5,
        'is_life_safety_p1' => true,
        'estimated_cost_rp' => 5_000_000,
        'status' => FindingStatus::OPEN,
    ]);

    $fci = app(FciCalculatorService::class)->calculateBuildingFci($ibnuSina->fresh('findings'));

    expect($fci['fci_pct'])->toBeLessThan(5.0);
    expect($fci['fci_level'])->toBe(RiskLevel::GOOD);
    expect($fci['has_active_p1'])->toBeTrue();
    expect($fci['effective_risk_level'])->toBe(RiskLevel::CRITICAL);
});

it('flags CRITICAL_ZERO_TOILET when occupied building has zero active toilets', function (): void {
    $alGhazali = Building::query()->where('code', 'ASR-ALG')->firstOrFail();
    $alGhazali->sanitationUnits()->update(['condition_status' => SanitationCondition::BROKEN->value]);

    $res = app(SanitationRatioService::class)->calculateBuildingSanitation($alGhazali->fresh('sanitationUnits'));

    expect($res['active_toilets'])->toBe(0);
    expect($res['status'])->toBe('CRITICAL_ZERO_TOILET');
});
