<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{

    public function index()
    {
        try {
            $facilities = Facility::paginate(10);
            return response()->json($facilities, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengambil data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $facility = Facility::findOrFail($id);
            return response()->json($facility, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Facility tidak ditemukan',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'facilityName' => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'location'     => 'required|string|max:255',
            'contact'      => 'nullable|string|max:50',
            'openTime'     => 'nullable|date_format:H:i',
            'closeTime'    => 'nullable|date_format:H:i',
            'latitude'     => 'nullable|numeric',
            'longitude'    => 'nullable|numeric',
        ]);

        try {
            $facility = Facility::create($validated);
            return response()->json($facility, 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal membuat facility',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'facilityName' => 'sometimes|required|string|max:255',
            'category'     => 'sometimes|required|string|max:100',
            'location'     => 'sometimes|required|string|max:255',
            'contact'      => 'nullable|string|max:50',
            'openTime'     => 'nullable|date_format:H:i',
            'closeTime'    => 'nullable|date_format:H:i',
            'latitude'     => 'nullable|numeric',
            'longitude'    => 'nullable|numeric',
        ]);

        try {
            $facility = Facility::findOrFail($id);
            $facility->update($validated);
            return response()->json($facility, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengupdate facility',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $facility = Facility::findOrFail($id);
            $facility->delete();
            return response()->json([
                'message' => 'Facility berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menghapus facility',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
