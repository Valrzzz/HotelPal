@extends('layouts.app')

@section('title', 'Kamar Terfavorit')

@section('content')
<div class="container py-5" style="min-height: 70vh;">
    <div class="mb-4">
        <h2 class="fw-bold outfit-font text-dark mb-1">Kamar Favorit Saya</h2>
        <p class="text-muted small mb-0">Lihat dan pesan langsung pilihan tipe kamar yang sudah Anda bookmark.</p>
    </div>

    @if($bookmarkedRoomTypes->isEmpty())
        <div class="card card-premium text-center p-5 border-0 shadow-sm">
            <div class="card-body py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded-circle p-4 mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-bookmark-dash fs-1 text-danger"></i>
                </div>
                <h4 class="fw-bold text-dark outfit-font mb-2">Belum Ada Kamar Favorit</h4>
                <p class="text-secondary small mb-4 mx-auto col-md-6">Telusuri landing page kami dan simpan tipe kamar favorit Anda dengan mengklik ikon bookmark untuk pemesanan cepat di masa mendatang.</p>
                <a href="{{ route('home') }}" class="btn btn-premium-primary">Jelajahi Kamar</a>
            </div>
        </div>
    @else
        <div class="row g-4" id="bookmark-grid">
            @foreach($bookmarkedRoomTypes as $type)
                @php
                    // Set fallback image based on name
                    $fallbackImage = 'https://images.unsplash.com/photo-1611891487122-2075b96244e1?auto=format&fit=crop&w=800&q=85';
                    if (str_contains(strtolower($type->name), 'deluxe')) {
                        $fallbackImage = 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=85';
                    } elseif (str_contains(strtolower($type->name), 'suite')) {
                        $fallbackImage = 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=85';
                    } elseif (str_contains(strtolower($type->name), 'family')) {
                        $fallbackImage = 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=85';
                    }
                    $imagePath = $type->image ? asset('storage/' . $type->image) : $fallbackImage;
                @endphp
                <div class="col-md-6 col-lg-4 bookmark-card-wrapper" id="bookmark-wrapper-{{ $type->id }}">
                    <div class="card card-premium h-100 overflow-hidden position-relative">
                        
                        <!-- Floating Capacity badge -->
                        <div class="position-absolute top-0 start-0 z-3 m-3">
                            <span class="badge bg-dark bg-opacity-75 badge-premium text-white d-flex align-items-center gap-1">
                                <i class="bi bi-people-fill text-warning"></i> Max {{ $type->capacity }} Tamu
                            </span>
                        </div>

                        <!-- Bookmark Toggle Button -->
                        <div class="position-absolute top-0 end-0 z-3 m-3">
                            <button class="bookmark-btn bookmark-toggle-btn bookmarked" 
                                    data-room-type-id="{{ $type->id }}" 
                                    title="Hapus Bookmark">
                                <i class="fa-solid fa-bookmark"></i>
                            </button>
                        </div>

                        <!-- Room Image -->
                        <div class="position-relative overflow-hidden" style="height: 220px;">
                            <img src="{{ $imagePath }}" class="w-100 h-100 object-fit-cover transition" alt="{{ $type->name }}" style="transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
                            <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                <span class="badge bg-success badge-premium text-white">
                                    {{ $type->rooms_count }} Kamar Tersedia
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4 d-flex flex-column">
                            <h4 class="fw-bold text-dark outfit-font mb-2">{{ $type->name }}</h4>
                            <p class="text-secondary small mb-3 flex-grow-1">{{ Str::limit($type->description, 110) }}</p>

                            <hr class="my-3 text-muted opacity-25">
                            
                            <!-- Pricing & Action -->
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <span class="text-muted small d-block">Harga per malam</span>
                                    <h5 class="fw-bold text-dark outfit-font mb-0">Rp {{ number_format($type->price_per_night, 0, ',', '.') }}</h5>
                                </div>
                                <a href="{{ route('customer.bookings.create', ['room_type_id' => $type->id]) }}" class="btn btn-premium-secondary px-3 py-2 small">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Overload global bookmark success callback to animate card removal in real-time
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                // If toast is shown, we check which button was clicked
            });
        });

        // Intercept click on bookmark button to fade out the card from listing
        document.querySelectorAll('.bookmark-toggle-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const roomTypeId = this.getAttribute('data-room-type-id');
                const wrapper = document.getElementById('bookmark-wrapper-' + roomTypeId);
                
                // Wait for the AJAX fetch script to complete
                setTimeout(() => {
                    if (!this.classList.contains('bookmarked') && wrapper) {
                        wrapper.style.transition = 'all 0.5s ease';
                        wrapper.style.opacity = '0';
                        wrapper.style.transform = 'scale(0.9)';
                        
                        setTimeout(() => {
                            wrapper.remove();
                            // Check if grid is now empty
                            const remaining = document.querySelectorAll('.bookmark-card-wrapper');
                            if (remaining.length === 0) {
                                window.location.reload();
                            }
                        }, 500);
                    }
                }, 400);
            });
        });
    });
</script>
@endsection
