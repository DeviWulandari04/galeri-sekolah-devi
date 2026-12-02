<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolLocation;
use Illuminate\Http\Request;

class SchoolLocationController extends Controller
{
    public function edit()
    {
        return view('admin.location.edit', ['location' => SchoolLocation::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:500'],
            'google_maps_url' => ['required', 'url', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'name.required' => 'Nama sekolah wajib diisi.',
            'address.required' => 'Alamat sekolah wajib diisi.',
            'google_maps_url.required' => 'Link Google Maps wajib diisi.',
            'google_maps_url.url' => 'Link Google Maps tidak valid.',
            'latitude.required' => 'Latitude wajib diisi.',
            'longitude.required' => 'Longitude wajib diisi.',
        ]);

        $location = SchoolLocation::current();
        $location->fill($data)->save();

        return redirect()->route('admin.location.edit')->with('success', 'Informasi lokasi sekolah berhasil disimpan.');
    }
}
