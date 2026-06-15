<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama untuk admin & resepsionis.
     */
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'active_bookings' => Booking::whereIn('status', ['confirmed', 'checked_in'])->count(),
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'booked_rooms' => Room::where('status', 'booked')->count(),
            'maintenance_rooms' => Room::where('status', 'maintenance')->count(),
            'cleaning_rooms' => Room::where('status', 'cleaning')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
                ->where('payment_status', 'paid')
                ->sum('total_price'),
        ];

        // Ambil 5 booking terbaru
        $latestBookings = Booking::with(['user', 'details.room'])
            ->latest()
            ->limit(5)
            ->get();

        // Ambil hunian kamar per lantai
        $roomsByFloor = Room::select('floor', 'status', DB::raw('count(*) as count'))
            ->groupBy('floor', 'status')
            ->get()
            ->groupBy('floor');

        return view('admin.dashboard', compact('stats', 'latestBookings', 'roomsByFloor'));
    }

    /**
     * Menampilkan halaman landing publik (welcome page).
     */
    public function landing(Request $request)
    {
        $query = RoomType::withCount(['rooms' => function ($query) {
            $query->where('status', 'available');
        }]);

        // Filter kapasitas jika diisi
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // Filter harga maksimal jika diisi
        if ($request->filled('max_price')) {
            $query->where('price_per_night', '<=', $request->max_price);
        }

        $roomTypes = $query->where('is_active', true)->get();

        // Jika user login sebagai customer, ambil list ID room type yang dibookmark
        $userBookmarkIds = [];
        if (auth()->check() && auth()->user()->hasRole('customer')) {
            $userBookmarkIds = auth()->user()->bookmarkedRoomTypes()->pluck('room_types.id')->toArray();
        }

        return view('welcome', compact('roomTypes', 'userBookmarkIds'));
    }
}
