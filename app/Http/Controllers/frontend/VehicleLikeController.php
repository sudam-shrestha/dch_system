<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleLikeController extends Controller
{
    public function toggleLike(Vehicle $vehicle): JsonResponse
    {
        $user = Auth::user();

        // if (!$user || !$user->passenger) {
        //     return response()->json(['error' => 'Authentication required.'], 401);
        // }
          if (!Auth::check() || !$user->passenger) {
        return response()->json([
            'success' => false,
            
            'message' => 'Please login first to like a vehicle.'
        ], 401);
    }

        $passenger = $user->passenger;
        
        // Toggle attaches if not present, and detaches if present.
        $result = $passenger->likedVehicles()->toggle($vehicle->id);

        $isLiked = count($result['attached']) > 0;

        return response()->json([
            'success' => true,
            'isLiked' => $isLiked,
        ]);
    }
}