<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookingController extends Controller
{

    public function index(Request $request)
    {
        $query = Booking::with(['user', 'details.room.roomType']);

        // Filter search (kode booking atau nama customer)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($qu) use ($search) {
                      $qu->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        // Ambil kamar yang berstatus available beserta tipe kamarnya
        $rooms = Room::with('roomType')->where('status', 'available')->orderBy('room_number')->get();
        return view('admin.bookings.create', compact('customers', 'rooms'));
    }

    public function store(Request $request)
    {
        // Validasi data customer
        $customerType = $request->input('customer_type', 'existing');

        $rules = [
            'customer_type' => 'required|in:existing,new',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'room_ids' => 'required|array',
            'room_ids.*' => 'exists:rooms,id',
            'payment_status' => 'required|in:unpaid,paid',
            'payment_method' => 'nullable|string',
            'status' => 'required|in:pending,confirmed,checked_in',
        ];

        if ($customerType === 'existing') {
            $rules['user_id'] = 'required|exists:users,id';
        } else {
            $rules['customer_name'] = 'required|string|max:255';
            $rules['customer_email'] = 'required|email|unique:users,email';
            $rules['customer_phone'] = 'nullable|string|max:20';
        }

        $validated = $request->validate($rules);

        $rooms = Room::whereIn('id', $validated['room_ids'])
            ->where('status', 'available')
            ->get();

        if ($rooms->count() !== count($validated['room_ids'])) {
            return back()->withErrors(['room_ids' => 'Beberapa kamar yang dipilih sudah tidak tersedia (baru saja di-booking/maintenance).']);
        }

        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights = $checkIn->diffInDays($checkOut);

        $totalPrice = 0;
        $details = [];
        foreach ($rooms as $room) {
            $pricePerNight = $room->roomType->price_per_night;
            $subtotal = $pricePerNight * $nights;
            $totalPrice += $subtotal;
            $details[] = [
                'room_id' => $room->id,
                'price' => $pricePerNight,
                'nights' => $nights,
            ];
        }

        DB::beginTransaction();
        try {
            if ($customerType === 'new') {
                $user = User::create([
                    'name' => $validated['customer_name'],
                    'email' => $validated['customer_email'],
                    'phone' => $validated['customer_phone'],
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                ]);
                $userId = $user->id;
            } else {
                $userId = $validated['user_id'];
            }

            $bookingCode = 'HTL-' . strtoupper(Str::random(8));
            $booking = Booking::create([
                'user_id' => $userId,
                'booking_code' => $bookingCode,
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'nights' => $nights,
                'guests' => 1, // default 1 guest per room
                'total_price' => $totalPrice,
                'payment_status' => $validated['payment_status'],
                'payment_method' => $validated['payment_method'] ?? null,
                'paid_at' => $validated['payment_status'] === 'paid' ? now() : null,
                'status' => $validated['status'],
            ]);

            foreach ($details as $detail) {
                $detail['booking_id'] = $booking->id;
                BookingDetail::create($detail);
                Room::where('id', $detail['room_id'])->update(['status' => 'booked']);
            }

            DB::commit();

            return redirect()->route('admin.bookings.index')
                ->with('success', "Booking {$bookingCode} berhasil dibuat!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memproses booking: ' . $e->getMessage()]);
        }
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'details.room.roomType']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'payment_method' => 'nullable|string',
        ]);

        $oldStatus = $booking->status;
        $newStatus = $request->status;

        DB::beginTransaction();
        try {
            $updateData = [
                'status' => $newStatus,
                'payment_status' => $request->payment_status,
                'payment_method' => $request->payment_method,
            ];

            if ($request->payment_status === 'paid' && $booking->payment_status !== 'paid') {
                $updateData['paid_at'] = now();
            }

            $booking->update($updateData);

            if (in_array($newStatus, ['checked_out', 'cancelled']) && !in_array($oldStatus, ['checked_out', 'cancelled'])) {
                $roomStatus = $newStatus === 'checked_out' ? 'cleaning' : 'available';
                Room::whereIn('id', $roomIds)->update(['status' => $roomStatus]);
            }

            if (in_array($newStatus, ['confirmed', 'checked_in']) && in_array($oldStatus, ['checked_out', 'cancelled'])) {
                $roomIds = $booking->details()->pluck('room_id')->toArray();
                Room::whereIn('id', $roomIds)->update(['status' => 'booked']);
            }

            DB::commit();

            return back()->with('success', 'Status booking dan kamar berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    public function destroy(Booking $booking)
    {
        DB::beginTransaction();
        try {
            $roomIds = $booking->details()->pluck('room_id')->toArray();
            Room::whereIn('id', $roomIds)->update(['status' => 'available']);

            $booking->delete();

            DB::commit();

            return redirect()->route('admin.bookings.index')
                ->with('success', 'Booking berhasil dihapus dan status kamar dikembalikan menjadi Available.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus booking: ' . $e->getMessage());
        }
    }
}
