<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TouristDestination;
use App\Models\Facility;
use App\Models\Accommodation;
use Illuminate\Http\Request;

class TouristDestinationController extends Controller
{

    public function index()
    {
        try {
            $destinations = TouristDestination::with(['facilities', 'accommodations'])
                ->orderBy('id', 'desc')
                ->paginate(5);

            // Tambahkan URL gambar untuk tiap destinasi
            $destinations->getCollection()->transform(function($item) {
                $item->image_url = $item->image ? url($item->image) : null;
                return $item;
            });

            return response()->json($destinations, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengambil data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'destinationName' => 'required|string|max:255',
                'location'        => 'required|string|max:255',
                'category'        => 'required|string|max:100',
                'description'     => 'nullable|string',
                'openTime'        => 'nullable|date_format:H:i',
                'closeTime'       => 'nullable|date_format:H:i',
                'ticketPrice'     => 'nullable|numeric',
                'latitude'        => 'required|numeric',
                'longitude'       => 'required|numeric',
                'facilities'      => 'array',
                'facilities.*'    => 'exists:facility,id',
                'accommodations'  => 'array',
                'accommodations.*'=> 'exists:accommodation,id',
                'image'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $destination = TouristDestination::create($validated);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads/destinations'), $filename);
                $destination->image = 'uploads/destinations/' . $filename;
                $destination->save();
            }

            if ($request->has('facilities')) {
                $facilityData = [];
                foreach ($request->facilities as $facilityId) {
                    $facility = Facility::find($facilityId);
                    if ($facility) {
                        $distance = $this->calculateDistance(
                            $destination->latitude, $destination->longitude,
                            $facility->latitude, $facility->longitude
                        );
                        $facilityData[$facilityId] = [
                            'distance' => $distance,
                            'travelTime' => $this->calculateTravelTime($distance)
                        ];
                    }
                }
                $destination->facilities()->attach($facilityData);
            }

            if ($request->has('accommodations')) {
                $accommodationData = [];
                foreach ($request->accommodations as $accommodationId) {
                    $accommodation = Accommodation::find($accommodationId);
                    if ($accommodation) {
                        $distance = $this->calculateDistance(
                            $destination->latitude, $destination->longitude,
                            $accommodation->latitude, $accommodation->longitude
                        );
                        $accommodationData[$accommodationId] = [
                            'distance' => $distance,
                            'travelTime' => $this->calculateTravelTime($distance)
                        ];
                    }
                }
                $destination->accommodations()->attach($accommodationData);
            }

            return response()->json([
                'message' => 'Destination created successfully',
                'data'    => $destination->load(['facilities', 'accommodations'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan data', 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $destination = TouristDestination::with(['facilities', 'accommodations'])->findOrFail($id);
            $destination->image_url = $destination->image ? url($destination->image) : null;

            return response()->json($destination, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Data tidak ditemukan', 
                'message' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'destinationName' => 'sometimes|required|string|max:255',
                'location'        => 'sometimes|required|string|max:255',
                'category'        => 'sometimes|required|string|max:100',
                'description'     => 'nullable|string',
                'openTime'        => 'nullable|date_format:H:i',
                'closeTime'       => 'nullable|date_format:H:i',
                'ticketPrice'     => 'nullable|numeric',
                'latitude'        => 'nullable|numeric',
                'longitude'       => 'nullable|numeric',
                'facilities'      => 'array',
                'facilities.*'    => 'exists:facility,id',
                'accommodations'  => 'array',
                'accommodations.*'=> 'exists:accommodation,id',
                'image'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $destination = TouristDestination::findOrFail($id);
            $destination->update($validated);

            if ($request->hasFile('image')) {
                if ($destination->image && file_exists(public_path($destination->image))) {
                    unlink(public_path($destination->image));
                }
                $file = $request->file('image');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads/destinations'), $filename);
                $destination->image = 'uploads/destinations/' . $filename;
                $destination->save();
            }

            if ($request->has('facilities')) {
                $facilityData = [];
                foreach ($request->facilities as $facilityId) {
                    $facility = Facility::find($facilityId);
                    if ($facility) {
                        $distance = $this->calculateDistance(
                            $destination->latitude, $destination->longitude,
                            $facility->latitude, $facility->longitude
                        );
                        $facilityData[$facilityId] = [
                            'distance' => $distance,
                            'travelTime' => $this->calculateTravelTime($distance)
                        ];
                    }
                }
                $destination->facilities()->sync($facilityData);
            }

            if ($request->has('accommodations')) {
                $accommodationData = [];
                foreach ($request->accommodations as $accommodationId) {
                    $accommodation = Accommodation::find($accommodationId);
                    if ($accommodation) {
                        $distance = $this->calculateDistance(
                            $destination->latitude, $destination->longitude,
                            $accommodation->latitude, $accommodation->longitude
                        );
                        $accommodationData[$accommodationId] = [
                            'distance' => $distance,
                            'travelTime' => $this->calculateTravelTime($distance)
                        ];
                    }
                }
                $destination->accommodations()->sync($accommodationData);
            }

            return response()->json([
                'message' => 'Destination updated successfully',
                'data'    => $destination->load(['facilities', 'accommodations'])
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengupdate data', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $destination = TouristDestination::findOrFail($id);

            if ($destination->image && file_exists(public_path($destination->image))) {
                unlink(public_path($destination->image));
            }

            $destination->facilities()->detach();
            $destination->accommodations()->detach();
            $destination->delete();

            return response()->json(['message' => 'Destination deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menghapus data', 'message' => $e->getMessage()], 500);
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        return round($distance, 2);
    }

    private function calculateTravelTime($distance, $speed = 40)
    {
        if ($distance <= 0) return "0 menit";
        $timeInHours = $distance / $speed;
        $timeInMinutes = $timeInHours * 60;
        return round($timeInMinutes) . " menit";
    }
}
