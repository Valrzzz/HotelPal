@extends('layouts.admin')

@section('title', 'Tambah Tipe Kamar')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.room-types.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h3 class="fw-bold outfit-font mb-0 text-dark">Tambah Tipe Kamar Baru</h3>
    </div>

    <div class="card border shadow-sm rounded-3">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('admin.room-types.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-bold text-dark">Nama Tipe Kamar</label>
                        <input type="text" name="name" id="name" class="form-control bg-light @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Deluxe Suite Room" required>
                        @error('name')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="capacity" class="form-label fw-bold text-dark">Kapasitas Tamu</label>
                        <input type="number" name="capacity" id="capacity" class="form-control bg-light @error('capacity') is-invalid @enderror" value="{{ old('capacity', 2) }}" min="1" required>
                        @error('capacity')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="price_per_night" class="form-label fw-bold text-dark">Harga per Malam</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">Rp</span>
                            <input type="number" name="price_per_night" id="price_per_night" class="form-control bg-light border-start-0 @error('price_per_night') is-invalid @enderror" value="{{ old('price_per_night') }}" placeholder="600000" min="0" required>
                            @error('price_per_night')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label for="description" class="form-label fw-bold text-dark">Deskripsi Kategori</label>
                        <textarea name="description" id="description" rows="3" class="form-control bg-light @error('description') is-invalid @enderror" placeholder="Tuliskan deskripsi lengkap mengenai tipe kamar ini..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <!-- Facilities -->
                    <div class="col-12">
                        <label class="form-label fw-bold text-dark mb-2 d-block">Pilih Fasilitas Kamar</label>
                        <div class="row g-2">
                            @php
                                $facilities = ['AC', 'WiFi Gratis', 'TV LED', 'Kamar Mandi Bathtub', 'Air Panas', 'Mini Bar', 'Balkon', 'Jacuzzi', 'Ruang Tamu', 'Dapur Kecil', 'Sofa', 'Pemandangan Kota', 'Pemandangan Laut'];
                            @endphp
                            @foreach($facilities as $fac)
                                <div class="col-sm-6 col-md-4 col-lg-3">
                                    <div class="form-check p-2 border rounded-3 bg-light d-flex align-items-center gap-2">
                                        <input class="form-check-input ms-0 mt-0" type="checkbox" name="facilities[]" value="{{ $fac }}" id="fac_{{ $loop->index }}" 
                                               {{ is_array(old('facilities')) && in_array($fac, old('facilities')) ? 'checked' : '' }}>
                                        <label class="form-check-label text-secondary small mb-0" for="fac_{{ $loop->index }}" style="cursor: pointer;">
                                            {{ $fac }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Image & Status -->
                    <div class="col-md-8">
                        <label for="image" class="form-label fw-bold text-dark">Foto Kamar (Opsional)</label>
                        <input type="file" name="image" id="image" class="form-control bg-light @error('image') is-invalid @enderror" accept="image/*">
                        <span class="small text-muted">Format yang didukung: JPG, PNG, WEBP. Maks 2MB.</span>
                        @error('image')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-md-4 d-flex align-items-center">
                        <div class="form-check form-switch p-3 border rounded-3 bg-light w-100 d-flex justify-content-between align-items-center">
                            <label class="form-check-label fw-semibold text-dark mb-0 ms-0" for="is_active">Aktifkan Kategori (Katalog)</label>
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.room-types.index') }}" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-5">Simpan Tipe Kamar</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
