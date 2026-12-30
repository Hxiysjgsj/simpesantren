<?php

declare(strict_types=1);

use App\Enums\BuildingTypology;
use App\Enums\GenderZone;
use App\Enums\PublicReportCategory;
use App\Enums\WorkOrderStatus;
use App\Models\Building;
use App\Models\PublicReport;
use App\Models\SlfDocument;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\Maintenance\WorkOrderStateMachine;
use Database\Seeders\DemoPesantren1000SantriSeeder;
use Database\Seeders\RolesAndUsersSeeder;
use Database\Seeders\StandardsConfigSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    $this->seed([
        StandardsConfigSeeder::class,
        RolesAndUsersSeeder::class,
        DemoPesantren1000SantriSeeder::class,
    ]);
});

it('enforces RBAC policies across roles with 403 for unauthorized actions', function (): void {
    $pimpinan = User::query()->where('email', 'pimpinan@simpesantren.test')->firstOrFail();
    $kesling = User::query()->where('email', 'kesling@simpesantren.test')->firstOrFail();
    $teknisi = User::query()->where('email', 'teknisi@simpesantren.test')->firstOrFail();

    // Pimpinan is read-only for buildings and user management
    $this->actingAs($pimpinan)
        ->post(route('buildings.store'), [
            'code' => 'ASR-NEW',
            'name' => 'Test',
            'typology' => BuildingTypology::MODERN->value,
            'gender_zone' => GenderZone::L->value,
            'floors_count' => 2,
            'year_built' => 2024,
            'crv_amount_rp' => 1_000_000_000,
            'total_santri' => 100,
        ])
        ->assertForbidden();

    $this->actingAs($pimpinan)->get(route('users.index'))->assertForbidden();

    // Kesling cannot access SLF archive or create buildings
    $this->actingAs($kesling)->get(route('slf.index'))->assertForbidden();
    $this->actingAs($kesling)->get(route('buildings.create'))->assertForbidden();

    // Teknisi cannot approve High/P1 Work Order or view unassigned WO
    $unassignedWo = WorkOrder::query()->where('wo_number', 'WO-2026-0002')->firstOrFail();
    $this->actingAs($teknisi)->get(route('work-orders.show', $unassignedWo))->assertForbidden();
});

it('enforces CMMS state machine transitions and append-only maintenance logs', function (): void {
    $pimpinan = User::query()->where('email', 'pimpinan@simpesantren.test')->firstOrFail();
    $sarpras = User::query()->where('email', 'sarpras@simpesantren.test')->firstOrFail();
    $teknisi = User::query()->where('email', 'teknisi@simpesantren.test')->firstOrFail();

    $wo = WorkOrder::query()->where('wo_number', 'WO-2026-0002')->firstOrFail();
    $machine = app(WorkOrderStateMachine::class);

    // Invalid jump open -> closed
    expect(fn () => $machine->transition($wo, $sarpras, WorkOrderStatus::CLOSED, 'Bypass'))
        ->toThrow(InvalidArgumentException::class);

    // Sarpras cannot approve HIGH WO (must be Pimpinan)
    expect(fn () => $machine->transition($wo, $sarpras, WorkOrderStatus::APPROVED, 'Self approve'))
        ->toThrow(InvalidArgumentException::class);

    $wo = $machine->transition($wo, $pimpinan, WorkOrderStatus::APPROVED, 'Disetujui pimpinan');
    $wo = $machine->transition($wo, $sarpras, WorkOrderStatus::ASSIGNED, 'Ditugaskan ke teknisi', $teknisi->id);
    $wo = $machine->transition($wo, $teknisi, WorkOrderStatus::IN_PROGRESS, 'Mulai perbaikan');
    $wo = $machine->transition($wo, $teknisi, WorkOrderStatus::PENDING_VERIFICATION, 'Selesai dikerjakan', null, 200_000_000);
    $wo = $machine->transition($wo, $sarpras, WorkOrderStatus::CLOSED, 'Terverifikasi selesai');

    expect($wo->status)->toBe(WorkOrderStatus::CLOSED);
    expect($wo->actual_cost_rp)->toBe(200_000_000);
    expect($wo->logs)->toHaveCount(6);
    expect($wo->finding->fresh()->status->value)->toBe('resolved');
});

it('complies with UU PDP 27/2022 by having zero santri PII columns in aggregates and public reports', function (): void {
    $envColumns = Schema::getColumnListing('env_health_aggregates');
    $reportColumns = Schema::getColumnListing('public_reports');

    $forbiddenPii = ['nama_santri', 'nik', 'nis', 'tanggal_lahir', 'santri_id', 'nama_pelapor', 'no_hp', 'telepon', 'email'];

    foreach ($forbiddenPii as $col) {
        expect($envColumns)->not->toContain($col);
        expect($reportColumns)->not->toContain($col);
    }
});

it('accepts anonymous QR public reports without login and blocks honeypot spam', function (): void {
    $building = Building::query()->where('code', 'ASR-ALG')->firstOrFail();

    $this->get(route('public.report.create', $building->qr_token))->assertOk();

    // Honeypot filled => rejected
    $this->post(route('public.report.store', $building->qr_token), [
        'website_url' => 'http://spam.example',
        'category' => PublicReportCategory::KEBOCORAN->value,
        'description' => 'Atap lorong bocor parah saat hujan.',
    ])->assertStatus(422);

    $response = $this->post(route('public.report.store', $building->qr_token), [
        'category' => PublicReportCategory::KEBOCORAN->value,
        'description' => 'Atap lorong lantai 2 bocor saat hujan deras.',
    ]);

    $response->assertRedirect();
    $report = PublicReport::query()->latest('id')->firstOrFail();
    expect(strlen($report->tracking_code))->toBe(10);
});

it('stores SLF documents on private disk, blocks unauthenticated downloads, and updates H-90/H-60 reminders', function (): void {
    Storage::fake('private');

    $sarpras = User::query()->where('email', 'sarpras@simpesantren.test')->firstOrFail();
    $building = Building::query()->where('code', 'ASR-IBS')->firstOrFail();

    $this->actingAs($sarpras)->post(route('slf.store'), [
        'building_id' => $building->id,
        'doc_type' => 'slf',
        'doc_number' => 'SLF-TEST-009',
        'issued_date' => now()->subYears(4)->toDateString(),
        'expiry_date' => now()->addDays(75)->toDateString(),
        'document_file' => UploadedFile::fake()->create('slf-test.pdf', 120, 'application/pdf'),
    ])->assertRedirect();

    $doc = SlfDocument::query()->where('doc_number', 'SLF-TEST-009')->firstOrFail();
    expect($doc->reminder_status)->toBe('h90_warning');
    Storage::disk('private')->assertExists($doc->file_path);

    $this->artisan('slf:check-expiry')->assertSuccessful();

    auth()->logout();
    $this->get(route('slf.download', $doc))->assertRedirect(route('login'));
});

it('allows pimpinan to download compliance PDF and Excel exports', function (): void {
    $pimpinan = User::query()->where('email', 'pimpinan@simpesantren.test')->firstOrFail();

    $this->actingAs($pimpinan)
        ->get(route('exports.compliance-pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($pimpinan)
        ->get(route('exports.compliance-xlsx'))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
});

it('renders all authenticated Bootstrap 5 module views without errors for super_admin', function (): void {
    $admin = User::query()->where('email', 'admin@simpesantren.test')->firstOrFail();
    $building = Building::query()->where('code', 'ASR-ALG')->firstOrFail();
    $wo = WorkOrder::query()->firstOrFail();

    $routes = [
        route('dashboard'),
        route('buildings.index'),
        route('buildings.create'),
        route('buildings.show', $building),
        route('buildings.edit', $building),
        route('buildings.qr-labels', $building),
        route('standards.index'),
        route('inspections.index'),
        route('inspections.create'),
        route('findings.index'),
        route('findings.create'),
        route('work-orders.index'),
        route('work-orders.show', $wo),
        route('water.index'),
        route('env-health.index'),
        route('slf.index'),
        route('public-reports.index'),
        route('users.index'),
        route('audit-logs.index'),
    ];

    foreach ($routes as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }

    $this->actingAs($admin)
        ->get(route('audit-logs.index', ['event' => 'created', 'q' => 'ASR-ALG']))
        ->assertOk();
});
