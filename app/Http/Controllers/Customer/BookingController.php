<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar booking milik customer yang login.
     */
    public function index()
    {
        $bookings = auth()->user()->bookings()
            ->with(['details.room.roomType'])
            ->latest()
            ->get();

        return view('customer.bookings.index', compact('bookings'));
    }

    /**
     * Menampilkan form booking.
     */
    public function create()
    {
        // Ambil semua tipe kamar beserta kamar yang available
        $roomTypes = RoomType::with(['rooms' => function ($query) {
            $query->where('status', 'available');
        }])->get();

        return view('customer.bookings.create', compact('roomTypes'));
    }

    /**
     * Menyimpan booking baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_ids' => 'required|array',
            'room_ids.*' => 'exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        // Cek ketersediaan kamar (status available)
        $rooms = Room::whereIn('id', $validated['room_ids'])
            ->where('status', 'available')
            ->get();

        if ($rooms->count() !== count($validated['room_ids'])) {
            return back()->withErrors(['room_ids' => 'Beberapa kamar yang dipilih sudah tidak tersedia.']);
        }

        // Hitung jumlah malam
        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);
        $nights = $checkIn->diffInDays($checkOut);

        // Hitung total harga dan siapkan data detail
        $totalPrice = 0;
        $details = [];
        foreach ($rooms as $room) {
            $price = $room->roomType->price_per_night;
            $totalPrice += $price * $nights;
            $details[] = [
                'room_id' => $room->id,
                'price' => $price,
                'nights' => $nights,
            ];
        }

        // Generate kode booking unik
        $bookingCode = 'HTL-' . strtoupper(Str::random(8));

        // Gunakan transaction untuk menjaga konsistensi data
        DB::beginTransaction();
        try {
            // Simpan booking
            $booking = Booking::create([
                'user_id'       => auth()->id(),
                'booking_code'  => $bookingCode,
                'check_in_date' => $validated['check_in_date'],
                'check_out_date'=> $validated['check_out_date'],
                'total_price'   => $totalPrice,
                'nights'        => $nights,
                'status'        => 'pending',
            ]);

            // Simpan detail booking & update status kamar
            foreach ($details as $detail) {
                $detail['booking_id'] = $booking->id;
                BookingDetail::create($detail);
                Room::where('id', $detail['room_id'])->update(['status' => 'booked']);
            }

            DB::commit();

            return redirect()->route('customer.bookings.show', $booking->id)
                ->with('success', 'Pemesanan berhasil! Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memproses pemesanan. Silakan coba lagi.']);
        }
    }

    /**
     * Menampilkan detail booking milik customer.
     */
    public function show(Booking $booking)
    {
        // Pastikan booking milik user yang login
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        $booking->load(['details.room.roomType', 'user']);

        return view('customer.bookings.show', compact('booking'));
    }
}
