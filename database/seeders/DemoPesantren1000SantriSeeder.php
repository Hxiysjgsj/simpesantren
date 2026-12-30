<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AssetCategory;
use App\Enums\BuildingDimension;
use App\Enums\BuildingTypology;
use App\Enums\FindingStatus;
use App\Enums\GenderZone;
use App\Enums\InspectionCycleType;
use App\Enums\InspectionStatus;
use App\Enums\PublicReportCategory;
use App\Enums\PublicReportStatus;
use App\Enums\SanitationCondition;
use App\Enums\SanitationType;
use App\Enums\SlfDocType;
use App\Enums\WaterSource;
use App\Enums\WorkOrderPriority;
use App\Enums\WorkOrderStatus;
use App\Models\AssetComponent;
use App\Models\Building;
use App\Models\EnvHealthAggregate;
use App\Models\Finding;
use App\Models\Inspection;
use App\Models\MaintenanceLog;
use App\Models\PublicReport;
use App\Models\Room;
use App\Models\SanitationUnit;
use App\Models\SlfDocument;
use App\Models\User;
use App\Models\WaterUtility;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class DemoPesantren1000SantriSeeder extends Seeder
{
    public function run(): void
    {
        if (Building::query()->where('code', 'ASR-ALG')->exists()) {
            return;
        }

        $sarpras = User::query()->where('email', 'sarpras@simpesantren.test')->firstOrFail();
        $pimpinan = User::query()->where('email', 'pimpinan@simpesantren.test')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@simpesantren.test')->firstOrFail();
        $kesling = User::query()->where('email', 'kesling@simpesantren.test')->firstOrFail();

        // 1. Asrama Al-Ghazali (Salafiyah, L, 420 santri)
        $alGhazali = Building::query()->create([
            'code' => 'ASR-ALG',
            'name' => 'Asrama Al-Ghazali',
            'typology' => BuildingTypology::SALAFIYAH,
            'gender_zone' => GenderZone::L,
            'floors_count' => 2,
            'year_built' => 2010,
            'crv_amount_rp' => 1_800_000_000,
            'total_santri' => 420,
            'is_active' => true,
        ]);
        $this->seedRooms($alGhazali, 8, 30.00, 1.95, [53, 53, 53, 53, 52, 52, 52, 52]);
        $this->seedSanitation($alGhazali, 10, 7, GenderZone::L);
        $this->seedAssets($alGhazali);

        // 2. Asrama Ibnu Sina (Modern, L, 280 santri)
        $ibnuSina = Building::query()->create([
            'code' => 'ASR-IBS',
            'name' => 'Asrama Ibnu Sina',
            'typology' => BuildingTypology::MODERN,
            'gender_zone' => GenderZone::L,
            'floors_count' => 3,
            'year_built' => 2019,
            'crv_amount_rp' => 3_200_000_000,
            'total_santri' => 280,
            'is_active' => true,
        ]);
        $this->seedRooms($ibnuSina, 20, 30.00, 3.45, array_fill(0, 20, 14));
        $this->seedSanitation($ibnuSina, 12, 11, GenderZone::L);
        $this->seedAssets($ibnuSina);

        // 3. Asrama Khadijah (Tahfidz, P, 300 santri)
        $khadijah = Building::query()->create([
            'code' => 'ASR-KHD',
            'name' => 'Asrama Khadijah',
            'typology' => BuildingTypology::TAHFIDZ,
            'gender_zone' => GenderZone::P,
            'floors_count' => 3,
            'year_built' => 2016,
            'crv_amount_rp' => 2_900_000_000,
            'total_santri' => 300,
            'is_active' => true,
        ]);
        $this->seedRooms($khadijah, 18, 30.00, 3.06, array_merge(array_fill(0, 12, 17), array_fill(0, 6, 16)));
        $this->seedSanitation($khadijah, 10, 9, GenderZone::P);
        $this->seedAssets($khadijah);

        // Inspections
        $inspAlg = Inspection::query()->create([
            'building_id' => $alGhazali->id,
            'inspector_id' => $sarpras->id,
            'inspection_date' => now()->subDays(5)->toDateString(),
            'cycle_type' => InspectionCycleType::PRA_SLF,
            'safety_score' => 74.0,
            'health_score' => 58.0,
            'comfort_score' => 62.0,
            'accessibility_score' => 60.0,
            'notes' => 'Kepadatan kamar tinggi, ventilasi < 10%, perlu peremajaan atap dan sanitasi.',
            'status' => InspectionStatus::VERIFIED,
        ]);

        $inspIbs = Inspection::query()->create([
            'building_id' => $ibnuSina->id,
            'inspector_id' => $sarpras->id,
            'inspection_date' => now()->subDays(4)->toDateString(),
            'cycle_type' => InspectionCycleType::RUTIN_BULANAN,
            'safety_score' => 92.0,
            'health_score' => 89.0,
            'comfort_score' => 88.0,
            'accessibility_score' => 85.0,
            'notes' => 'Kondisi gedung terawat baik, minor perbaikan plambing lantai 2.',
            'status' => InspectionStatus::VERIFIED,
        ]);

        $inspKhd = Inspection::query()->create([
            'building_id' => $khadijah->id,
            'inspector_id' => $sarpras->id,
            'inspection_date' => now()->subDays(3)->toDateString(),
            'cycle_type' => InspectionCycleType::SEMESTERAN,
            'safety_score' => 85.0,
            'health_score' => 79.0,
            'comfort_score' => 82.0,
            'accessibility_score' => 78.0,
            'notes' => 'Perbaikan waterproofing dak dan penambahan bilik sanitasi putri.',
            'status' => InspectionStatus::VERIFIED,
        ]);

        // Findings matching exact DM per building:
        // Al-Ghazali DM = 285.000.000
        $fAlg1 = Finding::query()->create([
            'inspection_id' => $inspAlg->id,
            'building_id' => $alGhazali->id,
            'dimension' => BuildingDimension::KESELAMATAN,
            'title' => 'Penggantian rangka atap lapuk sisi timur',
            'description' => 'Rangka kayu atap mengalami pelapukan dan kebocoran musiman.',
            'likelihood' => 4,
            'impact' => 3,
            'is_life_safety_p1' => false,
            'estimated_cost_rp' => 165_000_000,
            'status' => FindingStatus::OPEN,
        ]);
        $fAlg2 = Finding::query()->create([
            'inspection_id' => $inspAlg->id,
            'building_id' => $alGhazali->id,
            'dimension' => BuildingDimension::KESEHATAN,
            'title' => 'Rehabilitasi 3 bilik sanitasi & perbaikan ventilasi kamar',
            'description' => 'Pemasangan exhaust fan dan perbaikan 3 bilik toilet rusak.',
            'likelihood' => 4,
            'impact' => 3,
            'is_life_safety_p1' => false,
            'estimated_cost_rp' => 120_000_000,
            'status' => FindingStatus::IN_PROGRESS,
        ]);

        // Ibnu Sina DM = 140.000.000
        $fIbs1 = Finding::query()->create([
            'inspection_id' => $inspIbs->id,
            'building_id' => $ibnuSina->id,
            'dimension' => BuildingDimension::KENYAMANAN,
            'title' => 'Perbaikan instalasi pipa air panas/dingin & pengecatan koridor',
            'description' => 'Peremajaan valve pipa riser dan cat ulang koridor lantai 2.',
            'likelihood' => 2,
            'impact' => 3,
            'is_life_safety_p1' => false,
            'estimated_cost_rp' => 140_000_000,
            'status' => FindingStatus::DEFERRED,
        ]);

        // Khadijah DM = 215.000.000
        $fKhd1 = Finding::query()->create([
            'inspection_id' => $inspKhd->id,
            'building_id' => $khadijah->id,
            'dimension' => BuildingDimension::KESEHATAN,
            'title' => 'Waterproofing atap dak & perbaikan 1 bilik sanitasi',
            'description' => 'Rembesan pada dak beton di atas ruang belajar lantai 3.',
            'likelihood' => 3,
            'impact' => 4,
            'is_life_safety_p1' => false,
            'estimated_cost_rp' => 215_000_000,
            'status' => FindingStatus::OPEN,
        ]);

        // Work Orders & append-only logs
        $wo1 = WorkOrder::query()->create([
            'wo_number' => 'WO-2026-0001',
            'finding_id' => $fAlg2->id,
            'building_id' => $alGhazali->id,
            'requested_by' => $sarpras->id,
            'approved_by' => $pimpinan->id,
            'assigned_to' => $teknisi->id,
            'priority' => WorkOrderPriority::HIGH,
            'due_date' => now()->addDays(7)->toDateString(),
            'estimated_cost_rp' => 120_000_000,
            'status' => WorkOrderStatus::IN_PROGRESS,
        ]);
        foreach ([
            [null, 'open', $sarpras->id, 'Temuan ditriase menjadi Work Order'],
            ['open', 'approved', $pimpinan->id, 'Anggaran disetujui pimpinan pondok'],
            ['approved', 'assigned', $sarpras->id, 'Ditugaskan ke Budi Teknisi Lapangan'],
            ['assigned', 'in_progress', $teknisi->id, 'Mulai pembongkaran keramik sanitasi rusak'],
        ] as [$from, $to, $actor, $note]) {
            MaintenanceLog::query()->create([
                'work_order_id' => $wo1->id,
                'actor_id' => $actor,
                'from_status' => $from,
                'to_status' => $to,
                'note' => $note,
                'logged_at' => now()->subDays(2),
            ]);
        }

        $wo2 = WorkOrder::query()->create([
            'wo_number' => 'WO-2026-0002',
            'finding_id' => $fKhd1->id,
            'building_id' => $khadijah->id,
            'requested_by' => $sarpras->id,
            'priority' => WorkOrderPriority::HIGH,
            'due_date' => now()->addDays(7)->toDateString(),
            'estimated_cost_rp' => 215_000_000,
            'status' => WorkOrderStatus::OPEN,
        ]);
        MaintenanceLog::query()->create([
            'work_order_id' => $wo2->id,
            'actor_id' => $sarpras->id,
            'from_status' => null,
            'to_status' => 'open',
            'note' => 'Menunggu persetujuan anggaran pimpinan (kategori High).',
            'logged_at' => now()->subDay(),
        ]);

        // Water utilities (SNI 8153:2025): Al-Ghazali 30.000, Ibnu Sina 38.000, Khadijah 40.000
        WaterUtility::query()->create([
            'building_id' => $alGhazali->id,
            'recorded_date' => now()->toDateString(),
            'tank_capacity_l' => 20000,
            'daily_supply_l' => 30000,
            'water_source' => WaterSource::SUMUR_BOR,
            'phys_color_ok' => true,
            'phys_odor_ok' => true,
            'phys_taste_ok' => true,
            'ph_value' => 7.1,
            'recorded_by' => $kesling->id,
        ]);
        WaterUtility::query()->create([
            'building_id' => $ibnuSina->id,
            'recorded_date' => now()->toDateString(),
            'tank_capacity_l' => 30000,
            'daily_supply_l' => 38000,
            'water_source' => WaterSource::PDAM,
            'phys_color_ok' => true,
            'phys_odor_ok' => true,
            'phys_taste_ok' => true,
            'ph_value' => 7.2,
            'recorded_by' => $kesling->id,
        ]);
        WaterUtility::query()->create([
            'building_id' => $khadijah->id,
            'recorded_date' => now()->toDateString(),
            'tank_capacity_l' => 30000,
            'daily_supply_l' => 40000,
            'water_source' => WaterSource::CAMPURAN,
            'phys_color_ok' => true,
            'phys_odor_ok' => true,
            'phys_taste_ok' => true,
            'ph_value' => 7.0,
            'recorded_by' => $kesling->id,
        ]);

        // Env health aggregates (30d anonymous scabies: 38, 6, 9 => total 53)
        EnvHealthAggregate::query()->create([
            'building_id' => $alGhazali->id,
            'period_start' => now()->subDays(30)->toDateString(),
            'period_end' => now()->toDateString(),
            'avg_temp_c' => 31.2,
            'avg_rh_pct' => 72.5,
            'scabies_case_count_30d' => 38,
            'skin_complaint_count_30d' => 52,
            'submitted_by' => $kesling->id,
        ]);
        EnvHealthAggregate::query()->create([
            'building_id' => $ibnuSina->id,
            'period_start' => now()->subDays(30)->toDateString(),
            'period_end' => now()->toDateString(),
            'avg_temp_c' => 26.8,
            'avg_rh_pct' => 54.0,
            'scabies_case_count_30d' => 6,
            'skin_complaint_count_30d' => 11,
            'submitted_by' => $kesling->id,
        ]);
        EnvHealthAggregate::query()->create([
            'building_id' => $khadijah->id,
            'period_start' => now()->subDays(30)->toDateString(),
            'period_end' => now()->toDateString(),
            'avg_temp_c' => 27.5,
            'avg_rh_pct' => 58.0,
            'scabies_case_count_30d' => 9,
            'skin_complaint_count_30d' => 15,
            'submitted_by' => $kesling->id,
        ]);

        // SLF Documents (PP 16/2021)
        SlfDocument::query()->create([
            'building_id' => $alGhazali->id,
            'doc_type' => SlfDocType::SLF,
            'doc_number' => 'SLF-2022-ALG-001',
            'issued_date' => now()->subYears(5)->addDays(50)->toDateString(),
            'expiry_date' => now()->addDays(50)->toDateString(),
            'reminder_status' => 'h60_warning',
            'verified_by' => $pimpinan->id,
        ]);
        SlfDocument::query()->create([
            'building_id' => $ibnuSina->id,
            'doc_type' => SlfDocType::SLF,
            'doc_number' => 'SLF-2025-IBS-002',
            'issued_date' => now()->subYear()->toDateString(),
            'expiry_date' => now()->addYears(4)->toDateString(),
            'reminder_status' => 'ok',
            'verified_by' => $pimpinan->id,
        ]);
        SlfDocument::query()->create([
            'building_id' => $khadijah->id,
            'doc_type' => SlfDocType::PBG,
            'doc_number' => 'PBG-2016-KHD-003',
            'issued_date' => '2016-06-15',
            'expiry_date' => null,
            'reminder_status' => 'ok',
            'verified_by' => $pimpinan->id,
        ]);

        // Public anonymous report sample (Kepdirjen 13/2026)
        PublicReport::query()->create([
            'building_id' => $alGhazali->id,
            'category' => PublicReportCategory::TOILET_RUSAK,
            'description' => 'Keran bilik toilet nomor 8 bocor deras sejak pagi.',
            'status' => PublicReportStatus::RECEIVED,
        ]);
    }

    private function seedRooms(
        Building $building,
        int $count,
        float $floorArea,
        float $ventArea,
        array $occupants
    ): void {
        for ($i = 1; $i <= $count; $i++) {
            Room::query()->create([
                'building_id' => $building->id,
                'code' => sprintf('KMR-%02d', $i),
                'name' => sprintf('Kamar Santri %02d', $i),
                'floor_area_m2' => $floorArea,
                'ventilation_area_m2' => $ventArea,
                'occupants_count' => $occupants[$i - 1] ?? 0,
            ]);
        }
    }

    private function seedSanitation(
        Building $building,
        int $totalToilets,
        int $activeToilets,
        GenderZone $genderZone
    ): void {
        for ($i = 1; $i <= $totalToilets; $i++) {
            $isActive = $i <= $activeToilets;
            SanitationUnit::query()->create([
                'building_id' => $building->id,
                'code' => sprintf('SAN-%02d', $i),
                'type' => $i === 1 ? SanitationType::TOILET_DUDUK : SanitationType::TOILET_JONGKOK,
                'gender_zone' => $genderZone,
                'is_accessible_disability' => $i === 1,
                'has_running_water' => $isActive,
                'has_soap' => $isActive,
                'condition_status' => $isActive ? SanitationCondition::ACTIVE : SanitationCondition::BROKEN,
            ]);
        }
    }

    private function seedAssets(Building $building): void
    {
        $items = [
            [AssetCategory::STRUKTUR, 'Kolom & Balok Utama', $building->year_built, 50],
            [AssetCategory::ATAP, 'Rangka & Penutup Atap', $building->year_built, 20],
            [AssetCategory::LISTRIK, 'Panel Induk MDP & MCB', $building->year_built, 15],
            [AssetCategory::PROTEKSI_KEBAKARAN, 'APAR & Jalur Evakuasi', 2023, 5],
        ];

        foreach ($items as [$category, $name, $installYear, $life]) {
            AssetComponent::query()->create([
                'building_id' => $building->id,
                'category' => $category,
                'name' => $name.' - '.$building->code,
                'install_year' => $installYear,
                'expected_life_years' => $life,
            ]);
        }
    }
}
