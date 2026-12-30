<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\GenderZone;
use App\Enums\SanitationCondition;
use App\Enums\SanitationType;
use App\Models\Building;
use App\Models\SanitationUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SanitationUnitController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('buildings.index');
    }

    public function store(Request $request, Building $building): RedirectResponse
    {
        $this->authorize('create', SanitationUnit::class);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('sanitation_units', 'code')->where('building_id', $building->id)],
            'type' => ['required', Rule::enum(SanitationType::class)],
            'gender_zone' => ['required', Rule::enum(GenderZone::class)],
            'condition_status' => ['required', Rule::enum(SanitationCondition::class)],
        ]);

        $building->sanitationUnits()->create([
            ...$data,
            'is_accessible_disability' => $request->boolean('is_accessible_disability'),
            'has_running_water' => $request->boolean('has_running_water'),
            'has_soap' => $request->boolean('has_soap'),
        ]);

        return back()->with('success', 'Unit sanitasi berhasil ditambahkan.');
    }

    public function updateCondition(Request $request, SanitationUnit $sanitationUnit): RedirectResponse
    {
        $this->authorize('updateCondition', $sanitationUnit);

        $data = $request->validate([
            'condition_status' => ['required', Rule::enum(SanitationCondition::class)],
        ]);

        $sanitationUnit->update([
            'condition_status' => $data['condition_status'],
            'has_running_water' => $request->boolean('has_running_water'),
            'has_soap' => $request->boolean('has_soap'),
        ]);

        return back()->with('success', "Status unit sanitasi {$sanitationUnit->code} diperbarui.");
    }

    public function destroy(SanitationUnit $sanitationUnit): RedirectResponse
    {
        $this->authorize('delete', $sanitationUnit);
        $sanitationUnit->delete();

        return back()->with('success', 'Unit sanitasi dihapus.');
    }
}
