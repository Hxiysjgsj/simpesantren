<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Services\Export\SimpleXlsxExporter;
use App\Services\RiskEngine\RiskScoringService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ExportController extends Controller
{
    public function compliancePdf(Request $request, RiskScoringService $riskScoring): Response
    {
        abort_unless($request->user()->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]), 403);

        $summary = $riskScoring->calculatePortfolioSummary();
        $pdf = Pdf::loadView('exports.compliance-pdf', compact('summary'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('rekap-kepatuhan-simpesantren-'.now()->format('Ymd').'.pdf');
    }

    public function complianceXlsx(Request $request, RiskScoringService $riskScoring, SimpleXlsxExporter $exporter): Response
    {
        abort_unless($request->user()->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]), 403);

        $summary = $riskScoring->calculatePortfolioSummary();

        $headers = [
            'Kode Gedung',
            'Nama Asrama',
            'Tipologi',
            'Zona',
            'Santri',
            'CRV (Rp)',
            'Deferred Maint. (Rp)',
            'FCI (%)',
            'Level Risiko Efektif',
            'Toilet Aktif',
            'Toilet Wajib',
            'Defisit Toilet',
            'Pasokan Air (L/hr)',
            'Ideal Air (L/hr)',
            'Capaian Air (%)',
            'Ventilasi (%)',
            'Skabies 30h',
            'Indeks Risiko Komposit',
        ];

        $rows = [];
        foreach ($summary['buildings'] as $item) {
            $b = $item['building'];
            $rows[] = [
                $b->code,
                $b->name,
                $b->typology->label(),
                $b->gender_zone->value,
                $b->total_santri,
                $item['fci']['crv_rp'],
                $item['fci']['dm_rp'],
                $item['fci']['fci_pct'],
                $item['effective_risk_level']->label(),
                $item['sanitation']['active_toilets'],
                $item['sanitation']['required_toilets'],
                $item['sanitation']['deficit'],
                $item['water']['daily_supply_l'],
                $item['water']['ideal_l'],
                $item['water']['pct_ideal'],
                $item['room_health']['ventilation_pct'],
                $item['room_health']['scabies_count_30d'],
                $item['composite_risk_index'],
            ];
        }

        $xlsxBinary = $exporter->buildXlsx('Rekap Kepatuhan', $headers, $rows);
        $filename = 'rekap-kepatuhan-simpesantren-'.now()->format('Ymd').'.xlsx';

        return response($xlsxBinary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
