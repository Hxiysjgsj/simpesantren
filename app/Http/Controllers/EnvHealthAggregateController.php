<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\EnvHealthAggregate;
use App\Models\StandardsConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnvHealthAggregateController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', EnvHealthAggregate::class);

        $config = StandardsConfig::currentActive();
        $buildings = Building::query()->where('is_active', true)->with('rooms')->orderBy('code')->get();
        $aggregates = EnvHealthAggregate::query()
            ->with(['building', 'room', 'submitter'])
            ->latest('period_end')
            ->paginate(15);

        return view('env-health.index', compact('buildings', 'aggregates', 'config'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', EnvHealthAggregate::class);

        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'avg_temp_c' => ['required', 'numeric', 'min:0', 'max:60'],
            'avg_rh_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'scabies_case_count_30d' => ['required', 'integer', 'min:0', 'max:5000'],
            'skin_complaint_count_30d' => ['required', 'integer', 'min:0', 'max:5000'],
        ]);

        EnvHealthAggregate::query()->create([
            ...$data,
            'submitted_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Agregat kesling & skabies 30 hari (anonim UU PDP) berhasil dicatat.');
    }
}
