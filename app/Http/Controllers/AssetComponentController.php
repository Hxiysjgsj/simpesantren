<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AssetCategory;
use App\Models\AssetComponent;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetComponentController extends Controller
{
    public function store(Request $request, Building $building): RedirectResponse
    {
        $this->authorize('update', $building);

        $data = $request->validate([
            'room_id' => ['nullable', 'exists:rooms,id'],
            'category' => ['required', Rule::enum(AssetCategory::class)],
            'name' => ['required', 'string', 'max:255'],
            'install_year' => ['required', 'integer', 'min:1950', 'max:2035'],
            'expected_life_years' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $building->assetComponents()->create($data);

        return back()->with('success', 'Komponen aset berhasil ditambahkan.');
    }

    public function destroy(AssetComponent $assetComponent): RedirectResponse
    {
        $this->authorize('update', $assetComponent->building);
        $assetComponent->delete();

        return back()->with('success', 'Komponen aset dihapus.');
    }
}
