@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->booking_code)

@section('content')
<div class="container-fluid">
    
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h3 class="fw-bold outfit-font mb-0 text-dark">Detail Transaksi Booking: {{ $booking->booking_code }}</h3>
    </div>

    <div class="row g-4">
        
        <!-- Left Column: Invoice & Details -->
        <div class="col-lg-8">
            <div class="card border shadow-sm rounded-3">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Invoice Header -->
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4 flex-wrap gap-3">
                        <div>
                            <h3 class="fw-bold text-dark outfit-font mb-1"><i class="fa-solid fa-hotel text-warning me-2"></i>HotelPal</h3>
                            <p class="text-secondary small mb-0">Jl. Kemang Raya No. 10, Jakarta Selatan</p>
                            <p class="text-secondary small">Telp: +62 812 3456 7890 | Email: support@hotelpal.com</p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge bg-dark text-white badge-premium px-3 py-1.5 mb-2 outfit-font tracking-wide">RESERVATION TICKET</span>
                            <h5 class="fw-bold text-secondary mb-1 outfit-font">{{ $booking->booking_code }}</h5>
                            <p class="text-muted small mb-0">Tanggal Transaksi: {{ $booking->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Stay Dates & Customer Info -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold outfit-font text-dark mb-2"><i class="bi bi-person me-1 text-primary"></i>Data Customer</h6>
                            <table class="table table-sm table-borderless small mb-0">
                                <tr>
                                    <td class="text-muted py-1" style="width: 110px;">Nama Customer</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->user->name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Alamat Email</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->user->email }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Nomor Telepon</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->user->phone ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold outfit-font text-dark mb-2"><i class="bi bi-calendar-range me-1 text-primary"></i>Rincian Jadwal Menginap</h6>
                            <table class="table table-sm table-borderless small mb-0">
                                <tr>
                                    <td class="text-muted py-1" style="width: 100px;">Check-In</td>
                                    <td class="fw-semibold text-dark py-1">: {{ Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }} (14:00)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Check-Out</td>
                                    <td class="fw-semibold text-dark py-1">: {{ Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }} (12:00)</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Lama Tinggal</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->nights }} Malam</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Rooms Table -->
                    <h6 class="fw-bold outfit-font text-dark mb-2.5"><i class="bi bi-door-closed me-1 text-primary"></i>Daftar Unit Kamar Yang Di-booking</h6>
                    <div class="table-responsive border mb-4">
                        <table class="table table-borderless mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-2.5 px-3">Nomor Unit Kamar</th>
                                    <th class="py-2.5 px-3">Tipe Kamar</th>
                                    <th class="py-2.5 px-3 text-center">Lantai</th>
                                    <th class="py-2.5 px-3 text-end">Harga / Malam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->details as $detail)
                                    <tr>
                                        <td class="py-2.5 px-3 fw-bold">Kamar {{ $detail->room->room_number }}</td>
                                        <td class="py-2.5 px-3">{{ $detail->room->roomType->name }}</td>
                                        <td class="py-2.5 px-3 text-center">Lantai {{ $detail->room->floor }}</td>
                                        <td class="py-2.5 px-3 text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Invoice Summary -->
                    <div class="row justify-content-end mb-4">
                        <div class="col-md-5">
                            <table class="table table-sm table-borderless small mb-0">
                                <tr>
                                    <td class="text-muted py-1">Lama Tinggal</td>
                                    <td class="text-end fw-semibold py-1">x{{ $booking->nights }} Malam</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Jumlah Kamar</td>
                                    <td class="text-end fw-semibold py-1">x{{ $booking->details->count() }} Kamar</td>
                                </tr>
                                <tr class="border-top">
                                    <td class="fw-bold text-dark py-2.5 fs-6">Grand Total</td>
                                    <td class="fw-bold text-dark text-end py-2.5 fs-5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Right Column: Status Controls -->
        <div class="col-lg-4">
            <!-- Administrative Control Panel Card -->
            <div class="card border shadow-sm rounded-3 mb-4">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="fw-bold outfit-font mb-0"><i class="bi bi-sliders me-2 text-warning"></i>Kontrol Status & Pembayaran</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <!-- Booking Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold text-dark">Status Reservasi</label>
                            <select name="status" id="status" class="form-select bg-light">
                                <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending (Menunggu Pembayaran)</option>
                                <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed (Dikonfirmasi)</option>
                                <option value="checked_in" {{ $booking->status === 'checked_in' ? 'selected' : '' }}>Checked In (Tamu Tiba)</option>
                                <option value="checked_out" {{ $booking->status === 'checked_out' ? 'selected' : '' }}>Checked Out (Tamu Pulang)</option>
                                <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                            </select>
                        </div>

                        <!-- Payment Status -->
                        <div class="mb-3">
                            <label for="payment_status" class="form-label fw-bold text-dark">Status Pembayaran</label>
                            <select name="payment_status" id="payment_status" class="form-select bg-light">
                                <option value="unpaid" {{ $booking->payment_status === 'unpaid' ? 'selected' : '' }}>Unpaid (Belum Dibayar)</option>
                                <option value="paid" {{ $booking->payment_status === 'paid' ? 'selected' : '' }}>Paid (Sudah Lunas)</option>
                                <option value="refunded" {{ $booking->payment_status === 'refunded' ? 'selected' : '' }}>Refunded (Pengembalian Dana)</option>
                            </select>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label for="payment_method" class="form-label fw-bold text-dark">Metode Pembayaran</label>
                            <input type="text" name="payment_method" id="payment_method" class="form-control bg-light" 
                                   value="{{ old('payment_method', $booking->payment_method) }}" 
                                   placeholder="Contoh: BCA Transfer, Cash, Mandiri">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mb-2">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Booking deletion option -->
            <div class="card border shadow-sm rounded-3">
                <div class="card-body p-4 text-center">
                    <p class="small text-muted mb-3">Menghapus reservasi akan merilis status kamar menjadi Available kembali dan membersihkan riwayat database.</p>
                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda benar-benar yakin ingin menghapus transaksi booking ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100 py-2 btn-sm fw-semibold">
                            <i class="bi bi-trash-fill me-1"></i>Hapus Transaksi Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
