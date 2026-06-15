@extends('layouts.admin')

@section('title', 'Manajemen Pemesanan')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold outfit-font text-dark mb-1">Manajemen Transaksi Booking</h3>
            <p class="text-secondary small mb-0">Kelola reservasi tamu, verifikasi status pembayaran, check-in, dan check-out.</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
            <i class="bi bi-calendar-plus me-1"></i>Buat Booking Baru
        </a>
    </div>

    <!-- Filters -->
    <div class="card border shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Kode Booking / Nama Customer</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm bg-light" placeholder="Contoh: HTL-BUDI3344">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status Reservasi</label>
                    <select name="status" class="form-select form-select-sm bg-light">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                        <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Status Pembayaran</label>
                    <select name="payment_status" class="form-select form-select-sm bg-light">
                        <option value="">Semua Status</option>
                        <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark btn-sm py-2"><i class="bi bi-filter me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Nama Customer</th>
                    <th>Tanggal Menginap</th>
                    <th>Kamar & Tipe</th>
                    <th>Total Biaya</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td>
                            <strong class="text-dark">{{ $b->booking_code }}</strong>
                            <span class="small text-muted d-block" style="font-size: 0.7rem;">{{ $b->created_at->format('d M Y, H:i') }}</span>
                        </td>
                        <td>
                            <strong class="text-secondary d-block">{{ $b->user->name }}</strong>
                            <span class="small text-muted" style="font-size: 0.75rem;">{{ $b->user->email }} | {{ $b->user->phone ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="d-block text-dark fw-medium" style="font-size: 0.85rem;">{{ Carbon\Carbon::parse($b->check_in_date)->format('d M') }} - {{ Carbon\Carbon::parse($b->check_out_date)->format('d M Y') }}</span>
                            <span class="small text-muted">{{ $b->nights }} malam</span>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-0.5">
                                @foreach($b->details as $d)
                                    <span class="small text-dark fw-semibold">
                                        Kamar {{ $d->room->room_number }} <span class="text-muted fw-normal">({{ $d->room->roomType->name }})</span>
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="fw-bold">
                            Rp {{ number_format($b->total_price, 0, ',', '.') }}
                        </td>
                        <td>
                            @php
                                $payColor = 'bg-danger bg-opacity-10 text-danger';
                                $payText = 'Belum Lunas';
                                if ($b->payment_status === 'paid') { $payColor = 'bg-success bg-opacity-10 text-success'; $payText = 'Lunas'; }
                                elseif ($b->payment_status === 'refunded') { $payColor = 'bg-secondary bg-opacity-10 text-secondary'; $payText = 'Refunded'; }
                            @endphp
                            <span class="badge {{ $payColor }} py-1 px-2.5" style="font-size: 0.75rem;">{{ $payText }}</span>
                        </td>
                        <td>
                            @php
                                $badgeColor = 'bg-warning text-dark';
                                $statusLabel = 'Pending';
                                if ($b->status === 'confirmed') { $badgeColor = 'bg-success text-white'; $statusLabel = 'Confirmed'; }
                                elseif ($b->status === 'checked_in') { $badgeColor = 'bg-primary text-white'; $statusLabel = 'Checked In'; }
                                elseif ($b->status === 'checked_out') { $badgeColor = 'bg-info text-white'; $statusLabel = 'Checked Out'; }
                                elseif ($b->status === 'cancelled') { $badgeColor = 'bg-danger text-white'; $statusLabel = 'Cancelled'; }
                            @endphp
                            <span class="badge {{ $badgeColor }} badge-status text-capitalize">{{ $statusLabel }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-outline-dark btn-sm rounded-2" title="Kelola / Detail">
                                    <i class="bi bi-gear-fill me-1"></i>Kelola
                                </a>
                                
                                <form action="{{ route('admin.bookings.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini? Kamar terikat akan dilepaskan menjadi Available kembali.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi booking terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $bookings->links() }}
    </div>

</div>
@endsection
