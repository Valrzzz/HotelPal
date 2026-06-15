@extends('layouts.admin')

@section('title', 'Daftar Tipe Kamar')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold outfit-font text-dark mb-1">Manajemen Tipe Kamar</h3>
            <p class="text-secondary small mb-0">Kelola katalog tipe kamar, kapasitas tamu, fasilitas, dan harga per malam.</p>
        </div>
        <a href="{{ route('admin.room-types.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Tipe Kamar
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">Foto</th>
                    <th>Nama Kategori</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Harga / Malam</th>
                    <th>Total Unit</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roomTypes as $type)
                    @php
                        // Set fallback image based on name
                        $fallbackImage = 'https://images.unsplash.com/photo-1611891487122-2075b96244e1?auto=format&fit=crop&w=150&q=80';
                        if (str_contains(strtolower($type->name), 'deluxe')) {
                            $fallbackImage = 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=150&q=80';
                        } elseif (str_contains(strtolower($type->name), 'suite')) {
                            $fallbackImage = 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=150&q=80';
                        } elseif (str_contains(strtolower($type->name), 'family')) {
                            $fallbackImage = 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=150&q=80';
                        }
                        $imagePath = $type->image ? asset('storage/' . $type->image) : $fallbackImage;
                    @endphp
                    <tr>
                        <td>
                            <img src="{{ $imagePath }}" alt="{{ $type->name }}" class="rounded-3 object-fit-cover" style="width: 64px; height: 50px;">
                        </td>
                        <td>
                            <strong class="text-dark d-block">{{ $type->name }}</strong>
                            <span class="small text-muted">{{ Str::limit($type->description, 60) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><i class="bi bi-people me-1"></i>{{ $type->capacity }} Tamu</span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1" style="max-width: 250px;">
                                @if($type->facilities)
                                    @foreach($type->facilities as $fac)
                                        <span class="badge bg-light text-secondary border py-1 px-1.5" style="font-size: 0.65rem;">{{ $fac }}</span>
                                    @endforeach
                                @endif
                            </div>
                        </td>
                        <td class="fw-bold">
                            Rp {{ number_format($type->price_per_night, 0, ',', '.') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.rooms.index', ['room_type_id' => $type->id]) }}" class="badge bg-primary bg-opacity-10 text-primary py-1 px-2.5 text-decoration-none" title="Lihat & Atur Unit Kamar">
                                {{ $type->rooms_count }} Unit <i class="bi bi-gear ms-1"></i>
                            </a>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.rooms.index', ['room_type_id' => $type->id]) }}" class="btn btn-outline-primary btn-sm rounded-2" title="Kelola Unit Kamar">
                                    <i class="bi bi-door-closed"></i> Atur Unit
                                </a>
                                <a href="{{ route('admin.room-types.edit', $type->id) }}" class="btn btn-outline-dark btn-sm rounded-2" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.room-types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tipe kamar ini? Semua unit fisik kamar juga akan terhapus.');">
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
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data tipe kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
