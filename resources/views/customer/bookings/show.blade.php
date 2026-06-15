@extends('layouts.app')

@section('title', 'Detail Reservasi ' . $booking->booking_code)

@section('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #printable-area, #printable-area * {
            visibility: visible;
        }
        #printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <!-- Breadcrumbs / header -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <h4 class="fw-bold outfit-font mb-0 text-dark">Informasi Detail Pemesanan</h4>
                </div>
                
                <button onclick="window.print()" class="btn btn-premium-primary btn-sm">
                    <i class="bi bi-printer me-2"></i>Cetak Tiket / Resi
                </button>
            </div>

            <!-- Printable Booking Card -->
            <div class="card card-premium shadow-sm border-0 mb-4" id="printable-area">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Invoice Header -->
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4 flex-wrap gap-3">
                        <div>
                            <h3 class="fw-bold text-dark outfit-font mb-1"><i class="fa-solid fa-hotel me-2 text-warning"></i>HotelPal</h3>
                            <p class="text-secondary small mb-0">Jl. Kemang Raya No. 10, Jakarta Selatan</p>
                            <p class="text-secondary small">Telp: +62 812 3456 7890 | Email: support@hotelpal.com</p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge bg-dark badge-premium text-white mb-2 outfit-font tracking-wide">RESERVASI TIKET</span>
                            <h5 class="fw-bold text-secondary mb-1 outfit-font">{{ $booking->booking_code }}</h5>
                            <p class="text-muted small mb-0">Tanggal Pemesanan: {{ $booking->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Status Badges Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light">
                                <span class="text-muted small d-block mb-1">STATUS RESERVASI</span>
                                @php
                                    $statusColor = 'text-warning';
                                    $statusText = 'Menunggu Konfirmasi';
                                    if ($booking->status === 'confirmed') { $statusColor = 'text-success'; $statusText = 'Dikonfirmasi'; }
                                    elseif ($booking->status === 'checked_in') { $statusColor = 'text-primary'; $statusText = 'Sudah Check In'; }
                                    elseif ($booking->status === 'checked_out') { $statusColor = 'text-info'; $statusText = 'Sudah Check Out'; }
                                    elseif ($booking->status === 'cancelled') { $statusColor = 'text-danger'; $statusText = 'Dibatalkan'; }
                                @endphp
                                <h5 class="fw-bold {{ $statusColor }} outfit-font mb-0 text-capitalize">{{ $statusText }}</h5>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 border rounded bg-light">
                                <span class="text-muted small d-block mb-1">STATUS PEMBAYARAN</span>
                                @php
                                    $payColor = 'text-danger';
                                    $payText = 'Belum Lunas';
                                    if ($booking->payment_status === 'paid') { $payColor = 'text-success'; $payText = 'Lunas'; }
                                    elseif ($booking->payment_status === 'refunded') { $payColor = 'text-secondary'; $payText = 'Refund / Dikembalikan'; }
                                @endphp
                                <h5 class="fw-bold {{ $payColor }} outfit-font mb-0 text-capitalize">
                                    {{ $payText }}
                                    @if($booking->payment_method)
                                        <span class="text-muted fw-normal text-lowercase">({{ $booking->payment_method }})</span>
                                    @endif
                                </h5>
                            </div>
                        </div>
                    </div>

                    <!-- Guest Details -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold outfit-font text-dark mb-2">Informasi Tamu</h6>
                            <table class="table table-sm table-borderless small mb-0">
                                <tr>
                                    <td class="text-muted py-1" style="width: 100px;">Nama Lengkap</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->user->name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Email</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->user->email }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Telepon</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->user->phone ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold outfit-font text-dark mb-2">Rincian Durasi Menginap</h6>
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
                                    <td class="text-muted py-1">Durasi</td>
                                    <td class="fw-semibold text-dark py-1">: {{ $booking->nights ?? Carbon\Carbon::parse($booking->check_in_date)->diffInDays(Carbon\Carbon::parse($booking->check_out_date)) }} Malam</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Room list table -->
                    <h6 class="fw-bold outfit-font text-dark mb-3">Kamar Yang Dipesan</h6>
                    <div class="table-responsive border mb-4">
                        <table class="table table-borderless mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-2.5 px-3">Nomor Kamar</th>
                                    <th class="py-2.5 px-3">Tipe Kamar</th>
                                    <th class="py-2.5 px-3 text-center">Kapasitas</th>
                                    <th class="py-2.5 px-3 text-end">Harga/Malam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->details as $detail)
                                    <tr>
                                        <td class="py-2.5 px-3 fw-bold">Kamar {{ $detail->room->room_number }} (Lantai {{ $detail->room->floor }})</td>
                                        <td class="py-2.5 px-3">{{ $detail->room->roomType->name }}</td>
                                        <td class="py-2.5 px-3 text-center">Max {{ $detail->room->roomType->capacity }} Tamu</td>
                                        <td class="py-2.5 px-3 text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Row -->
                    <div class="row justify-content-end mb-4">
                        <div class="col-md-5">
                            <table class="table table-borderless small mb-0">
                                <tr>
                                    <td class="text-muted py-1">Jumlah Malam</td>
                                    <td class="text-end fw-semibold py-1">x{{ $booking->nights ?? Carbon\Carbon::parse($booking->check_in_date)->diffInDays(Carbon\Carbon::parse($booking->check_out_date)) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted py-1">Jumlah Kamar</td>
                                    <td class="text-end fw-semibold py-1">x{{ $booking->details->count() }}</td>
                                </tr>
                                <tr class="border-top">
                                    <td class="fw-bold text-dark py-2.5 fs-6">Grand Total</td>
                                    <td class="fw-bold text-dark text-end py-2.5 fs-5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Transfer Instructions (if unpaid) -->
                    @if($booking->payment_status === 'unpaid' && $booking->status !== 'cancelled')
                        <div class="p-4 rounded-3 border bg-warning bg-opacity-5 border-warning border-opacity-25 mt-4 no-print">
                            <h6 class="fw-bold text-dark outfit-font mb-2"><i class="bi bi-wallet2 me-2"></i>Instruksi Pembayaran Transfer Bank</h6>
                            <p class="small text-secondary mb-3">Silakan selesaikan pembayaran Anda dengan mentransfer nominal yang tertera di atas ke salah satu rekening bank kami berikut:</p>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-2 border rounded bg-white small">
                                        <span class="text-muted d-block">Bank BCA (Transfer Instan)</span>
                                        <strong>123-456-7890</strong> <span class="text-muted">a.n. HotelPal Luxury</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 border rounded bg-white small">
                                        <span class="text-muted d-block">Bank Mandiri</span>
                                        <strong>987-654-3210</strong> <span class="text-muted">a.n. HotelPal Luxury</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info border-0 mt-3 mb-0 small">
                                <i class="bi bi-info-circle-fill me-2"></i>Pembayaran Anda akan diverifikasi oleh Staf/Resepsionis kami secara otomatis dalam waktu maksimal 15 menit setelah transfer. Harap simpan bukti transfer Anda.
                            </div>
                        </div>
                    @else
                        <div class="p-4 rounded-3 border border-success border-opacity-25 bg-success bg-opacity-5 mt-4 text-center">
                            <span class="text-success fw-bold outfit-font"><i class="bi bi-check-circle-fill me-2 fs-5"></i>Reservasi Selesai. Terima kasih telah memesan kamar di HotelPal!</span>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
