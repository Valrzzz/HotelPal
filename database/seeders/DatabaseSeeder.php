<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. USERS ──────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Admin Hotel',
            'email'    => 'admin@hotel.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '08123456789',
        ]);

        $receptionist = User::create([
            'name'     => 'Resepsionis',
            'email'    => 'resepsionis@hotel.com',
            'password' => Hash::make('password'),
            'role'     => 'receptionist',
            'phone'    => '08987654321',
        ]);

        $customer1 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
            'phone'    => '082112345678',
        ]);

        $customer2 = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
            'phone'    => '085298765432',
        ]);

        // ── 2. TIPE KAMAR ──────────────────────────────────────
        $standard = RoomType::create([
            'name'            => 'Standard',
            'description'     => 'Kamar nyaman dengan fasilitas dasar untuk perjalanan bisnis maupun liburan.',
            'price_per_night' => 350000,
            'capacity'        => 2,
            'facilities'      => ['AC', 'WiFi Gratis', 'TV LED', 'Kamar Mandi Dalam', 'Air Panas'],
            'is_active'       => true,
        ]);

        $deluxe = RoomType::create([
            'name'            => 'Deluxe',
            'description'     => 'Kamar mewah dengan pemandangan kota dan fasilitas premium.',
            'price_per_night' => 600000,
            'capacity'        => 2,
            'facilities'      => ['AC', 'WiFi Gratis', 'TV LED 42"', 'Kamar Mandi Bathtub', 'Mini Bar', 'Balkon'],
            'is_active'       => true,
        ]);

        $suite = RoomType::create([
            'name'            => 'Suite',
            'description'     => 'Pengalaman menginap terbaik dengan ruang tamu terpisah dan fasilitas eksklusif.',
            'price_per_night' => 1200000,
            'capacity'        => 4,
            'facilities'      => ['AC', 'WiFi Gratis', 'TV LED 55"', 'Jacuzzi', 'Mini Bar', 'Ruang Tamu', 'Dapur Kecil', 'Pemandangan Laut'],
            'is_active'       => true,
        ]);

        $family = RoomType::create([
            'name'            => 'Family Room',
            'description'     => 'Kamar keluarga luas dengan 2 tempat tidur untuk liburan bersama keluarga.',
            'price_per_night' => 850000,
            'capacity'        => 4,
            'facilities'      => ['AC', 'WiFi Gratis', 'TV LED 42"', '2 Tempat Tidur', 'Kamar Mandi Luas', 'Sofa'],
            'is_active'       => true,
        ]);

        $roomsData = [
            // Lantai 1 - Standard
            ['room_type_id' => $standard->id, 'room_number' => '101', 'floor' => 1, 'status' => 'available'],
            ['room_type_id' => $standard->id, 'room_number' => '102', 'floor' => 1, 'status' => 'available'],
            ['room_type_id' => $standard->id, 'room_number' => '103', 'floor' => 1, 'status' => 'maintenance'],
            ['room_type_id' => $standard->id, 'room_number' => '104', 'floor' => 1, 'status' => 'available'],
            // Lantai 2 - Deluxe
            ['room_type_id' => $deluxe->id,   'room_number' => '201', 'floor' => 2, 'status' => 'available'],
            ['room_type_id' => $deluxe->id,   'room_number' => '202', 'floor' => 2, 'status' => 'booked'],
            ['room_type_id' => $deluxe->id,   'room_number' => '203', 'floor' => 2, 'status' => 'available'],
            // Lantai 3 - Family
            ['room_type_id' => $family->id,   'room_number' => '301', 'floor' => 3, 'status' => 'available'],
            ['room_type_id' => $family->id,   'room_number' => '302', 'floor' => 3, 'status' => 'available'],
            // Lantai 4 - Suite
            ['room_type_id' => $suite->id,    'room_number' => '401', 'floor' => 4, 'status' => 'available'],
            ['room_type_id' => $suite->id,    'room_number' => '402', 'floor' => 4, 'status' => 'available'],
        ];

        foreach ($roomsData as $data) {
            Room::create($data);
        }

        // ── 4. CONTOH BOOKING ──────────────────────────────────
        $booking1 = Booking::create([
            'user_id'        => $customer1->id,
            'booking_code'   => 'HTL-BUDI3344',
            'check_in_date'  => now()->addDays(3)->format('Y-m-d'),
            'check_out_date' => now()->addDays(6)->format('Y-m-d'),
            'nights'         => 3,
            'guests'         => 2,
            'total_price'    => 1800000,
            'payment_status' => 'paid',
            'status'         => 'confirmed',
            'payment_method' => 'transfer',
            'paid_at'        => now(),
        ]);

        BookingDetail::create([
            'booking_id'      => $booking1->id,
            'room_id'         => Room::where('room_number', '202')->first()->id,
            'price'           => 600000,
            'nights'          => 3,
        ]);

        $booking2 = Booking::create([
            'user_id'        => $customer2->id,
            'booking_code'   => 'HTL-SITI7788',
            'check_in_date'  => now()->addDays(1)->format('Y-m-d'),
            'check_out_date' => now()->addDays(4)->format('Y-m-d'),
            'nights'         => 3,
            'guests'         => 2,
            'total_price'    => 1050000,
            'payment_status' => 'unpaid',
            'status'         => 'pending',
        ]);

        BookingDetail::create([
            'booking_id'      => $booking2->id,
            'room_id'         => Room::where('room_number', '101')->first()->id,
            'price'           => 350000,
            'nights'          => 3,
        ]);

        $this->command->info('✅ Seeder selesai! Login dengan:');
        $this->command->info('   Admin       : admin@hotel.com / password');
        $this->command->info('   Resepsionis : resepsionis@hotel.com / password');
        $this->command->info('   Customer    : budi@gmail.com / password');
    }
}