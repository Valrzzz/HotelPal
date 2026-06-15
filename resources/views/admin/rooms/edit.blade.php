@extends('layouts.admin')

@section('title', 'Edit Unit Kamar')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h3 class="fw-bold outfit-font mb-0 text-dark">Edit Unit Kamar: Kamar {{ $room->room_number }}</h3>
    </div>

    <div class="card border shadow-sm rounded-3">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Room Number -->
                    <div class="col-md-4">
                        <label for="room_number" class="form-label fw-bold text-dark">Nomor Kamar</label>
                        <input type="text" name="room_number" id="room_number" class="form-control bg-light @error('room_number') is-invalid @enderror" value="{{ old('room_number', $room->room_number) }}" required>
                        @error('room_number')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Room Type -->
                    <div class="col-md-4">
                        <label for="room_type_id" class="form-label fw-bold text-dark">Tipe Kamar</label>
                        <select name="room_type_id" id="room_type_id" class="form-select bg-light @error('room_type_id') is-invalid @enderror" required>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                            @endforeach
                        </select>
                        @error('room_type_id')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Floor -->
                    <div class="col-md-2">
                        <label for="floor" class="form-label fw-bold text-dark">Lantai</label>
                        <input type="number" name="floor" id="floor" class="form-control bg-light @error('floor') is-invalid @enderror" value="{{ old('floor', $room->floor) }}" min="1" required>
                        @error('floor')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-2">
                        <label for="status" class="form-label fw-bold text-dark">Status Kamar</label>
                        <select name="status" id="status" class="form-select bg-light @error('status') is-invalid @enderror" required>
                            <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="booked" {{ old('status', $room->status) == 'booked' ? 'selected' : '' }}>Booked</option>
                            <option value="cleaning" {{ old('status', $room->status) == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                            <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold text-dark">Catatan / Keterangan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control bg-light @error('notes') is-invalid @enderror" placeholder="Tuliskan catatan pemeliharaan atau letak spesifik kamar jika ada...">{{ old('notes', $room->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-5">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
