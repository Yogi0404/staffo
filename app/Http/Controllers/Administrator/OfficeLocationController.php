<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;

class OfficeLocationController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->user()?->hasRole('administrator'),
            403,
            'Kamu tidak memiliki izin untuk mengakses halaman ini.'
        );
    }

    public function index()
    {
        $this->authorizeAdmin();

        $officeLocation = OfficeLocation::first();

        return view('administrator.office-locations.index', compact('officeLocation'));
    }

    public function update(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $officeLocation = OfficeLocation::firstOrNew();

        $officeLocation->fill([
            'name' => $validated['name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'radius_meters' => $validated['radius_meters'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $officeLocation->save();

        return redirect()
            ->route('administrator.office-locations.index')
            ->with('success', 'Lokasi kantor berhasil disimpan.');
    }
}
