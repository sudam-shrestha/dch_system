<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverLikeController extends Controller
{
    public function toggleLike(Driver $driver): JsonResponse
    {
        $user = Auth::user();

        if (!$user || !$user->passenger) {
            return response()->json(['error' => 'Authentication required.'], 401);
        }

        $passenger = $user->passenger;

        $result = $passenger->likedDrivers()->toggle($driver->id);

        $isLiked = count($result['attached']) > 0;

        return response()->json([
            'success' => true,
            'isLiked' => $isLiked,
        ]);
    }
}