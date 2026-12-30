<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function store(Request $request, Building $building): RedirectResponse
    {
        $this->authorize('update', $building);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('rooms', 'code')->where('building_id', $building->id)],
            'name' => ['required', 'string', 'max:255'],
            'floor_area_m2' => ['required', 'numeric', 'min:1', 'max:5000'],
            'ventilation_area_m2' => ['required', 'numeric', 'min:0', 'max:1000'],
            'occupants_count' => ['required', 'integer', 'min:0', 'max:500'],
        ]);

        $building->rooms()->create($data);

        return back()->with('success', 'Kamar santri berhasil ditambahkan.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->authorize('update', $room->building);
        $room->delete();

        return back()->with('success', 'Kamar santri dihapus.');
    }
}
