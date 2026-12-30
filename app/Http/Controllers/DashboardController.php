<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\WorkOrderStatus;
use App\Models\Finding;
use App\Models\PublicReport;
use App\Models\SlfDocument;
use App\Models\StandardsConfig;
use App\Models\WorkOrder;
use App\Services\RiskEngine\RiskScoringService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(RiskScoringService $riskScoring): View
    {
        $summary = $riskScoring->calculatePortfolioSummary();
        $profiles = StandardsConfig::query()->orderBy('code')->get();

        $activeP1Findings = Finding::query()
            ->with('building')
            ->where('is_life_safety_p1', true)
            ->whereIn('status', ['open', 'in_progress', 'deferred'])
            ->latest()
            ->get();

        $openWorkOrders = WorkOrder::query()
            ->with(['building', 'assignee'])
            ->whereNotIn('status', [WorkOrderStatus::CLOSED->value, WorkOrderStatus::CANCELLED->value])
            ->latest()
            ->limit(8)
            ->get();

        $slfAlerts = SlfDocument::query()
            ->with('building')
            ->whereIn('reminder_status', ['h90_warning', 'h60_warning', 'expired'])
            ->orderBy('expiry_date')
            ->get();

        $pendingReportsCount = PublicReport::query()
            ->where('status', 'received')
            ->count();

        return view('dashboard.index', [
            'summary' => $summary,
            'profiles' => $profiles,
            'activeP1Findings' => $activeP1Findings,
            'openWorkOrders' => $openWorkOrders,
            'slfAlerts' => $slfAlerts,
            'pendingReportsCount' => $pendingReportsCount,
        ]);
    }
}
