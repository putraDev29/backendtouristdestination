<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccommodationController extends Controller
{
 
    public function index()
    {
        try {
            $accommodations = Accommodation::paginate(10);
            return response()->json($accommodations, 200);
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
            $accommodation = Accommodation::findOrFail($id);
            return response()->json($accommodation, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Data tidak ditemukan',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'accommodationName' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price' => 'nullable|numeric|min:0',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validasi gagal',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $accommodation = Accommodation::create($request->only([
                'accommodationName', 'category', 'location', 'contact', 'rating', 'price', 'latitude', 'longitude'
            ]));
            return response()->json($accommodation, 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal membuat data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'accommodationName' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|nullable|string|max:100',
            'location' => 'sometimes|nullable|string|max:255',
            'contact' => 'sometimes|nullable|string|max:255',
            'rating' => 'sometimes|nullable|numeric|min:0|max:5',
            'price' => 'sometimes|nullable|numeric|min:0',
            'latitude' => 'sometimes|nullable|numeric',
            'longitude' => 'sometimes|nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validasi gagal',
                'messages' => $validator->errors()
            ], 422);
        }

        try {
            $accommodation = Accommodation::findOrFail($id);
            $accommodation->update($request->only([
                'accommodationName', 'category', 'location', 'contact', 'rating', 'price', 'latitude', 'longitude'
            ]));
            return response()->json($accommodation, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal memperbarui data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $accommodation = Accommodation::findOrFail($id);
            $accommodation->delete();

            return response()->json([
                'message' => 'Accommodation berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal menghapus data',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
