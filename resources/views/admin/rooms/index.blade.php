@extends('layouts.admin')

@section('title', 'Manajemen Unit Kamar')

@section('content')
<div class="container-fluid">
    
    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold outfit-font text-dark mb-1">Manajemen Unit Kamar Fisik</h3>
            <p class="text-secondary small mb-0">Kelola nomor kamar spesifik, lokasi lantai, status ketersediaan, dan catatan pemeliharaan.</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Unit Kamar
        </a>
    </div>

    <!-- Status Counters Summary Row -->
    <div class="row g-2.5 mb-4">
        <div class="col-6 col-sm-4 col-md-2.4 col-lg">
            <a href="{{ route('admin.rooms.index') }}" class="text-decoration-none">
                <div class="p-3 rounded-3 border text-center bg-white shadow-sm hover-shadow transition">
                    <span class="text-secondary small d-block mb-1">Semua</span>
                    <h4 class="fw-bold mb-0 text-dark">{{ $statusCounts['all'] }}</h4>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2.4 col-lg">
            <a href="{{ route('admin.rooms.index', ['status' => 'available']) }}" class="text-decoration-none">
                <div class="p-3 rounded-3 border border-success border-opacity-25 text-center bg-success bg-opacity-5 shadow-sm hover-shadow transition">
                    <span class="text-primary small d-block mb-1">Ready</span>
                    <h4 class="fw-bold mb-0 text-pr">{{ $statusCounts['available'] }}</h4>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2.4 col-lg">
            <a href="{{ route('admin.rooms.index', ['status' => 'booked']) }}" class="text-decoration-none">
                <div class="p-3 rounded-3 border border-danger border-opacity-25 text-center bg-danger bg-opacity-5 shadow-sm hover-shadow transition">
                    <span class="text-secondary small d-block mb-1">Booked</span>
                    <h4 class="fw-bold mb-0 text-primary">{{ $statusCounts['booked'] }}</h4>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2.4 col-lg">
            <a href="{{ route('admin.rooms.index', ['status' => 'cleaning']) }}" class="text-decoration-none">
                <div class="p-3 rounded-3 border border-warning border-opacity-25 text-center bg-warning bg-opacity-5 shadow-sm hover-shadow transition">
                    <span class="text-warning-dark small d-block mb-1">Cleaning</span>
                    <h4 class="fw-bold mb-0 text-warning-dark">{{ $statusCounts['cleaning'] }}</h4>
                </div>
            </a>
        </div>
        <div class="col-6 col-sm-4 col-md-2.4 col-lg">
            <a href="{{ route('admin.rooms.index', ['status' => 'maintenance']) }}" class="text-decoration-none">
                <div class="p-3 rounded-3 border border-secondary border-opacity-25 text-center bg-secondary bg-opacity-5 shadow-sm hover-shadow transition">
                    <span class="text-danger small d-block mb-1">Maint</span>
                    <h4 class="fw-bold mb-0 text-primary">{{ $statusCounts['maintenance'] }}</h4>
                </div>
            </a>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card border shadow-sm rounded-3 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.rooms.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-secondary mb-1">Cari Nomor Kamar</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm bg-light" placeholder="Contoh: 101">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Filter Tipe Kamar</label>
                    <select name="room_type_id" class="form-select form-select-sm bg-light">
                        <option value="">Semua Tipe</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" {{ request('room_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Filter Status</label>
                    <select name="status" class="form-select form-select-sm bg-light">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                        <option value="cleaning" {{ request('status') == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-dark btn-sm py-2"><i class="bi bi-filter me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Rooms Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Kamar</th>
                    <th>Tipe Kategori</th>
                    <th>Lantai</th>
                    <th>Status Ketersediaan</th>
                    <th>Catatan / Keterangan</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td>
                            <strong class="text-dark fs-5">Kamar {{ $room->room_number }}</strong>
                        </td>
                        <td>
                            <span class="fw-semibold text-secondary">{{ $room->roomType->name }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">Lantai {{ $room->floor }}</span>
                        </td>
                        <td>
                            @php
                                $badgeColor = 'bg-success';
                                $statusLabel = 'Available';
                                if ($room->status === 'booked') { $badgeColor = 'bg-danger'; $statusLabel = 'Booked'; }
                                elseif ($room->status === 'cleaning') { $badgeColor = 'bg-warning text-dark'; $statusLabel = 'Cleaning'; }
                                elseif ($room->status === 'maintenance') { $badgeColor = 'bg-secondary'; $statusLabel = 'Maintenance'; }
                            @endphp
                            <span class="badge {{ $badgeColor }} badge-status text-capitalize">{{ $statusLabel }}</span>
                        </td>
                        <td>
                            <span class="small text-muted">{{ $room->notes ?? '-' }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-outline-dark btn-sm rounded-2" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit kamar {{ $room->room_number }}?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada unit kamar terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $rooms->links() }}
    </div>

</div>
@endsection
