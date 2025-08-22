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

           if (!Auth::check() || !$user->passenger) {
        return response()->json([
            'success' => false,
            'message' => 'Please login first to like a vehicle.'
        ], 401);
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