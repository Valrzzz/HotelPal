@extends('layouts.app')

@section('title', 'Riwayat Booking Saya')

@section('content')
<div class="container py-5" style="min-height: 70vh;">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold outfit-font text-dark mb-1">Riwayat Pemesanan Kamar</h2>
            <p class="text-muted small mb-0">Kelola dan lihat rincian semua reservasi hotel Anda di sini.</p>
        </div>
        <a href="{{ route('customer.bookings.create') }}" class="btn btn-premium-secondary">
            <i class="bi bi-plus-lg me-2"></i>Pesan Kamar Baru
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="card card-premium text-center p-5 border-0 shadow-sm">
            <div class="card-body py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded-circle p-4 mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-journal-x fs-1"></i>
                </div>
                <h4 class="fw-bold text-dark outfit-font mb-2">Belum Ada Riwayat Pemesanan</h4>
                <p class="text-secondary small mb-4 mx-auto col-md-6">Anda belum pernah melakukan reservasi di HotelPal. Telusuri kamar terbaik kami dan mulailah liburan tak terlupakan Anda!</p>
                <a href="{{ route('home') }}" class="btn btn-premium-primary">Jelajahi Kamar</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($bookings as $booking)
                <div class="col-12">
                    <div class="card card-premium shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="row align-items-center g-3">
                                
                                <!-- Booking Info -->
                                <div class="col-md-3">
                                    <span class="text-muted small d-block">KODE BOOKING</span>
                                    <h5 class="fw-bold outfit-font mb-1 text-dark">{{ $booking->booking_code }}</h5>
                                    <span class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $booking->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                
                                <!-- Stay Dates -->
                                <div class="col-md-3">
                                    <span class="text-muted small d-block">TANGGAL MENGINAP</span>
                                    <div class="fw-semibold text-dark mb-0 d-flex align-items-center gap-1.5">
                                        <i class="bi bi-calendar-range text-warning"></i>
                                        <span>{{ Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</span>
                                        <span class="text-muted font-weight-normal">s/d</span>
                                        <span>{{ Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</span>
                                    </div>
                                    <span class="small text-muted">{{ $booking->nights ?? Carbon\Carbon::parse($booking->check_in_date)->diffInDays(Carbon\Carbon::parse($booking->check_out_date)) }} Malam</span>
                                </div>

                                <!-- Financials -->
                                <div class="col-md-2">
                                    <span class="text-muted small d-block">TOTAL BIAYA</span>
                                    <h6 class="fw-bold text-dark mb-0">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h6>
                                    
                                    <!-- Payment Status Badge -->
                                    @if($booking->payment_status === 'paid')
                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-25 badge-premium py-0.5 px-2 mt-1 small" style="font-size: 0.7rem;">Lunas</span>
                                    @elseif($booking->payment_status === 'refunded')
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary border-opacity-25 badge-premium py-0.5 px-2 mt-1 small" style="font-size: 0.7rem;">Refund</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 badge-premium py-0.5 px-2 mt-1 small" style="font-size: 0.7rem;">Belum Bayar</span>
                                    @endif
                                </div>

                                <!-- Status Badges -->
                                <div class="col-md-2 text-md-center">
                                    <span class="text-muted small d-block mb-1">STATUS RESERVASI</span>
                                    @php
                                        $badgeColor = 'bg-warning text-dark';
                                        $statusLabel = 'Pending';
                                        if ($booking->status === 'confirmed') { $badgeColor = 'bg-success text-white'; $statusLabel = 'Dikonfirmasi'; }
                                        elseif ($booking->status === 'checked_in') { $badgeColor = 'bg-primary text-white'; $statusLabel = 'Check In'; }
                                        elseif ($booking->status === 'checked_out') { $badgeColor = 'bg-info text-white'; $statusLabel = 'Check Out'; }
                                        elseif ($booking->status === 'cancelled') { $badgeColor = 'bg-danger text-white'; $statusLabel = 'Dibatalkan'; }
                                    @endphp
                                    <span class="badge {{ $badgeColor }} badge-premium px-3 py-1.5 text-uppercase" style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px;">
                                        {{ $statusLabel }}
                                    </span>
                                </div>

                                <!-- Action button -->
                                <div class="col-md-2 text-md-end">
                                    <a href="{{ route('customer.bookings.show', $booking->id) }}" class="btn btn-outline-dark btn-sm px-3 py-2 w-100 w-md-auto" style="border-radius: 8px;">
                                        <i class="bi bi-file-earmark-text me-1"></i>Detail Tiket
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
