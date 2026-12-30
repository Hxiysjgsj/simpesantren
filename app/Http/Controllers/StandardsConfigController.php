<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\StandardsConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StandardsConfigController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', StandardsConfig::class);
        $configs = StandardsConfig::query()->orderBy('code')->get();

        return view('standards.index', compact('configs'));
    }

    public function switchProfile(Request $request): RedirectResponse
    {
        $this->authorize('switchProfile', StandardsConfig::class);

        $validated = $request->validate([
            'profile_id' => ['required', 'exists:standards_config,id'],
        ]);

        $profile = StandardsConfig::query()->findOrFail($validated['profile_id']);
        StandardsConfig::activateProfile($profile);

        return back()->with('success', "Profil standar aktif beralih ke: {$profile->name}");
    }

    public function update(Request $request, StandardsConfig $standardsConfig): RedirectResponse
    {
        $this->authorize('update', $standardsConfig);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'toilet_ratio_male' => ['required', 'integer', 'min:5', 'max:200'],
            'toilet_ratio_female' => ['required', 'integer', 'min:5', 'max:200'],
            'water_min_lpd' => ['required', 'integer', 'min:20', 'max:500'],
            'water_ideal_lpd' => ['required', 'integer', 'min:20', 'max:500'],
            'water_max_lpd' => ['required', 'integer', 'min:20', 'max:500'],
            'waste_min_lpd' => ['required', 'integer', 'min:20', 'max:500'],
            'waste_max_lpd' => ['required', 'integer', 'min:20', 'max:500'],
            'min_ventilation_pct' => ['required', 'numeric', 'min:1', 'max:100'],
            'temp_min_c' => ['required', 'numeric', 'min:10', 'max:35'],
            'temp_max_c' => ['required', 'numeric', 'min:15', 'max:45'],
            'rh_min_pct' => ['required', 'numeric', 'min:10', 'max:90'],
            'rh_max_pct' => ['required', 'numeric', 'min:20', 'max:100'],
            'fci_good_max' => ['required', 'numeric', 'min:1', 'max:50'],
            'fci_fair_max' => ['required', 'numeric', 'min:2', 'max:60'],
            'fci_poor_max' => ['required', 'numeric', 'min:5', 'max:90'],
            'weight_fci' => ['required', 'numeric', 'min:0', 'max:1'],
            'weight_toilet' => ['required', 'numeric', 'min:0', 'max:1'],
            'weight_water' => ['required', 'numeric', 'min:0', 'max:1'],
            'weight_occupancy' => ['required', 'numeric', 'min:0', 'max:1'],
            'weight_scabies' => ['required', 'numeric', 'min:0', 'max:1'],
        ]);

        $standardsConfig->update([
            ...collect($data)->except(['weight_fci', 'weight_toilet', 'weight_water', 'weight_occupancy', 'weight_scabies'])->all(),
            'risk_weights_json' => [
                'fci' => (float) $data['weight_fci'],
                'toilet' => (float) $data['weight_toilet'],
                'water' => (float) $data['weight_water'],
                'occupancy' => (float) $data['weight_occupancy'],
                'scabies' => (float) $data['weight_scabies'],
            ],
        ]);

        return back()->with('success', "Konfigurasi standar {$standardsConfig->code} diperbarui.");
    }
}
