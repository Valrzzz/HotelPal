<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('roomType');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        if ($request->filled('search')) {
            $query->where('room_number', 'like', '%' . $request->search . '%');
        }

        $rooms = $query->orderBy('room_number')->paginate(15);
        $roomTypes = RoomType::all();

        $statusCounts = [
            'all'         => Room::count(),
            'available'   => Room::where('status', 'available')->count(),
            'booked'      => Room::where('status', 'booked')->count(),
            'maintenance' => Room::where('status', 'maintenance')->count(),
            'cleaning'    => Room::where('status', 'cleaning')->count(),
        ];

        return view('admin.rooms.index', compact('rooms', 'roomTypes', 'statusCounts'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        return view('admin.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number'  => 'required|string|max:20|unique:rooms,room_number',
            'floor'        => 'nullable|integer|min:1',
            'status'       => 'required|in:available,booked,maintenance,cleaning',
            'notes'        => 'nullable|string',
        ]);

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', "Kamar {$validated['room_number']} berhasil ditambahkan!");
    }

    public function show(Room $room)
    {
        $room->load(['roomType', 'bookingDetails.booking.user']);
        return view('admin.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number'  => 'required|string|max:20|unique:rooms,room_number,' . $room->id,
            'floor'        => 'nullable|integer|min:1',
            'status'       => 'required|in:available,booked,maintenance,cleaning',
            'notes'        => 'nullable|string',
        ]);

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', "Kamar {$room->room_number} berhasil diperbarui!");
    }

    public function destroy(Room $room)
    {
        if ($room->bookingDetails()->count() > 0) {
            return back()->with('error', 'Kamar tidak bisa dihapus karena memiliki riwayat booking!');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', "Kamar berhasil dihapus!");
    }

    public function updateStatus(Request $request, Room $room)
    {
        $request->validate(['status' => 'required|in:available,booked,maintenance,cleaning']);
        $room->update(['status' => $request->status]);

        return back()->with('success', "Status kamar {$room->room_number} berhasil diubah!");
    }
}