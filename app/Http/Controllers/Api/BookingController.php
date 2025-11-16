<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'service_type' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = $request->user('sanctum');

        $booking = Booking::create([
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'booking_date' => Carbon::parse($validated['booking_date']),
            'service_type' => $validated['service_type'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'created_by' => $user?->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking created',
            'data' => [
                'id' => $booking->id,
                'customer_name' => $booking->customer_name,
                'phone' => $booking->phone,
                'booking_date' => $booking->booking_date->format('Y-m-d H:i:s'),
                'service_type' => $booking->service_type,
                'notes' => $booking->notes,
                'status' => $booking->status,
            ],
        ], 201);
    }
}
