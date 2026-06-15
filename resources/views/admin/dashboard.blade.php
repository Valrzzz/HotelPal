@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    
    <!-- Title Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold outfit-font text-dark mb-1">Dasbor HotelPal</h2>
            <p class="text-secondary small mb-0">Selamat datang, <strong>{{ auth()->user()->name }}</strong>. Berikut adalah ikhtisar operasional hari ini.</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
            <i class="bi bi-calendar-plus me-2"></i>Buat Booking Baru
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="row g-3 mb-4">
        <!-- Revenue Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-0">
                    <div>
                        <span class="text-muted small d-block">TOTAL PENDAPATAN</span>
                        <h4 class="fw-bold outfit-font mb-0 text-dark">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h4>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-15 text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-0">
                    <div>
                        <span class="text-muted small d-block">TOTAL TRANSAKSI</span>
                        <h4 class="fw-bold outfit-font mb-0 text-dark">{{ $stats['total_bookings'] }}</h4>
                        <span class="small text-warning"><i class="bi bi-clock"></i> {{ $stats['pending_bookings'] }} pending</span>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-15 text-primary">
                        <i class="bi bi-journal-bookmark"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-0">
                    <div>
                        <span class="text-muted small d-block">TOTAL CUSTOMER</span>
                        <h4 class="fw-bold outfit-font mb-0 text-dark">{{ $stats['total_customers'] }}</h4>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-15 text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rooms Availability Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card p-3 h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-0">
                    <div>
                        <span class="text-muted small d-block">KETERSEDIAAN KAMAR</span>
                        <h4 class="fw-bold outfit-font mb-0 text-success">{{ $stats['available_rooms'] }} <span class="text-muted fs-6 font-weight-normal">/ {{ $stats['total_rooms'] }}</span></h4>
                        <span class="small text-secondary">{{ $stats['booked_rooms'] }} terisi, {{ $stats['maintenance_rooms'] }} perbaikan</span>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-15 text-warning">
                        <i class="bi bi-door-open"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Room Status Map & Latest Bookings -->
    <div class="row g-4 mb-4">
        <!-- Room Status Grid Map -->
        <div class="col-xl-7">
            <div class="card border shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold outfit-font mb-0 text-dark"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Peta Status Unit Kamar (Interaktif)</h5>
                    <div class="d-flex gap-2 flex-wrap text-muted small">
                        <span><span class="badge bg-success py-1 px-1.5 me-0.5">&nbsp;</span> Ready</span>
                        <span><span class="badge bg-danger py-1 px-1.5 me-0.5">&nbsp;</span> Booked</span>
                        <span><span class="badge bg-warning text-dark py-1 px-1.5 me-0.5">&nbsp;</span> Cleaning</span>
                        <span><span class="badge bg-secondary py-1 px-1.5 me-0.5">&nbsp;</span> Maint</span>
                    </div>
                </div>
                <div class="card-body p-4">
                    
                    @if(count($roomsByFloor) === 0)
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-door-closed fs-1 mb-2 d-block"></i>Belum ada data unit kamar fisik.
                        </div>
                    @else
                        @foreach($roomsByFloor as $floor => $rooms)
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark outfit-font border-bottom pb-2 mb-3">Lantai {{ $floor }}</h6>
                                <div class="d-flex flex-wrap gap-3">
                                    @php
                                        // Load all rooms in this floor sorted by room_number
                                        $floorRooms = \App\Models\Room::with('roomType')->where('floor', $floor)->orderBy('room_number')->get();
                                    @endphp
                                    @foreach($floorRooms as $room)
                                        @php
                                            $btnClass = 'btn-outline-success';
                                            $badgeClass = 'bg-success';
                                            if ($room->status === 'booked') { $btnClass = 'btn-danger'; $badgeClass = 'bg-danger'; }
                                            elseif ($room->status === 'cleaning') { $btnClass = 'btn-warning text-dark'; $badgeClass = 'bg-warning'; }
                                            elseif ($room->status === 'maintenance') { $btnClass = 'btn-secondary'; $badgeClass = 'bg-secondary'; }
                                        @endphp
                                        
                                        <!-- Room Grid Item Button -->
                                        <button type="button" class="btn {{ $btnClass }} position-relative p-3 rounded-3 text-center" 
                                                style="width: 100px; min-height: 80px;"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#roomModal"
                                                data-room-id="{{ $room->id }}"
                                                data-room-number="{{ $room->room_number }}"
                                                data-room-type="{{ $room->roomType->name }}"
                                                data-room-status="{{ $room->status }}">
                                            <span class="d-block fw-bold fs-5">{{ $room->room_number }}</span>
                                            <span class="small d-block text-capitalize" style="font-size: 0.65rem;">{{ $room->roomType->name }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>

        <!-- Latest Bookings Table -->
        <div class="col-xl-5">
            <div class="card border shadow-sm rounded-3 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold outfit-font mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Booking Terbaru</h5>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-dark btn-sm rounded-2">Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive border-0 shadow-none rounded-0">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode / Customer</th>
                                    <th>Check In/Out</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestBookings as $b)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $b->id) }}" class="fw-bold text-decoration-none text-dark">{{ $b->booking_code }}</a>
                                            <span class="d-block text-secondary small">{{ $b->user->name }}</span>
                                        </td>
                                        <td>
                                            <span class="small d-block text-dark">{{ Carbon\Carbon::parse($b->check_in_date)->format('d M') }} - {{ Carbon\Carbon::parse($b->check_out_date)->format('d M Y') }}</span>
                                            <span class="small text-muted">{{ $b->nights }} malam</span>
                                        </td>
                                        <td class="text-end">
                                            @php
                                                $badgeC = 'bg-warning text-dark';
                                                if ($b->status === 'confirmed') $badgeC = 'bg-success';
                                                elseif ($b->status === 'checked_in') $badgeC = 'bg-primary';
                                                elseif ($b->status === 'checked_out') $badgeC = 'bg-info';
                                                elseif ($b->status === 'cancelled') $badgeC = 'bg-danger';
                                            @endphp
                                            <span class="badge {{ $badgeC }} badge-status text-capitalize">{{ $b->status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">Belum ada booking masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Update Status Kamar -->
<div class="modal fade" id="roomModal" tabindex="-1" aria-labelledby="roomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold outfit-font" id="roomModalLabel">Kelola Status Kamar</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" data-bs-target="#roomModal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="updateRoomStatusForm">
                @csrf
                @method('PATCH')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <span class="text-muted small d-block">NOMOR KAMAR</span>
                        <h4 class="fw-bold text-dark mb-0 outfit-font" id="modalRoomNumber">Kamar 101</h4>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block">TIPE KAMAR</span>
                        <p class="fw-semibold text-secondary mb-0" id="modalRoomType">Standard</p>
                    </div>
                    
                    <hr class="my-3">

                    <div class="mb-3">
                        <label for="roomStatusSelect" class="form-label fw-bold text-dark">Ubah Status Menjadi:</label>
                        <select name="status" id="roomStatusSelect" class="form-select bg-light">
                            <option value="available">Available / Ready</option>
                            <option value="booked">Booked / Terisi</option>
                            <option value="cleaning">Cleaning / Sedang Dibersihkan</option>
                            <option value="maintenance">Maintenance / Perbaikan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roomModal = document.getElementById('roomModal');
        
        roomModal.addEventListener('show.bs.modal', function(event) {
            // Button yang men-trigger modal
            const button = event.relatedTarget;
            
            // Ekstrak data dari atribut button
            const roomId = button.getAttribute('data-room-id');
            const roomNumber = button.getAttribute('data-room-number');
            const roomType = button.getAttribute('data-room-type');
            const roomStatus = button.getAttribute('data-room-status');
            
            // Cari elemen-elemen di modal
            const modalRoomNumber = roomModal.querySelector('#modalRoomNumber');
            const modalRoomType = roomModal.querySelector('#modalRoomType');
            const roomStatusSelect = roomModal.querySelector('#roomStatusSelect');
            const form = roomModal.querySelector('#updateRoomStatusForm');
            
            // Isi data ke modal
            modalRoomNumber.innerText = 'Kamar ' + roomNumber;
            modalRoomType.innerText = roomType;
            roomStatusSelect.value = roomStatus;
            
            // Set action form URL dynamically ke route updateStatus kamar
            form.setAttribute('action', `/admin/rooms/${roomId}/status`);
        });
    });
</script>
@endsection
