<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\WaterSource;
use App\Models\Building;
use App\Models\StandardsConfig;
use App\Models\WaterUtility;
use App\Services\RiskEngine\WaterComplianceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WaterUtilityController extends Controller
{
    public function index(WaterComplianceService $waterService): View
    {
        $this->authorize('viewAny', WaterUtility::class);

        $config = StandardsConfig::currentActive();
        $buildings = Building::query()->where('is_active', true)->with('waterUtilities')->orderBy('code')->get();
        $complianceMap = [];
        foreach ($buildings as $b) {
            $complianceMap[$b->id] = $waterService->calculateBuildingWater($b, $config);
        }

        $logs = WaterUtility::query()->with(['building', 'recorder'])->latest('recorded_date')->paginate(15);

        return view('water.index', compact('buildings', 'complianceMap', 'logs', 'config'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', WaterUtility::class);

        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'recorded_date' => ['required', 'date'],
            'tank_capacity_l' => ['required', 'integer', 'min:0'],
            'daily_supply_l' => ['required', 'integer', 'min:0'],
            'water_source' => ['required', Rule::enum(WaterSource::class)],
            'ph_value' => ['nullable', 'numeric', 'min:0', 'max:14'],
        ]);

        WaterUtility::query()->create([
            ...$data,
            'phys_color_ok' => $request->boolean('phys_color_ok'),
            'phys_odor_ok' => $request->boolean('phys_odor_ok'),
            'phys_taste_ok' => $request->boolean('phys_taste_ok'),
            'recorded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Data pemantauan air bersih berhasil disimpan.');
    }
}
