@extends('layouts.app')

@section('title', 'Kemewahan Bintang Lima')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-hotel text-white py-5 position-relative overflow-hidden" style="min-height: 520px; display: flex; align-items: center;">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-position: center;"></div>
    
    <div class="container position-relative z-1 py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill outfit-font fw-semibold mb-3">HOTELPAL LUXURY RESORT</span>
                <h1 class="display-3 fw-extrabold mb-3 outfit-font lh-sm text-white">Kemewahan Bintang Lima di Jantung Kota</h1>
                <p class="lead mb-4 text-light opacity-90">HotelPal menghadirkan kenyamanan kelas dunia, desain interior elegan, dan pelayanan eksklusif 24 jam untuk masa menginap Anda yang tak terlupakan.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#katalog" class="btn btn-premium-secondary px-4 py-3"><i class="bi bi-calendar-check me-2"></i>Lihat Kamar</a>
                    <a href="#fasilitas" class="btn btn-outline-light px-4 py-3"><i class="bi bi-info-circle me-2"></i>Fasilitas Utama</a>
                </div>
            </div>
            
            <!-- Filter Form -->
            <div class="col-lg-5">
                <div class="card bg-white text-dark border-0 rounded-4 shadow-lg p-4 bg-opacity-95" style="backdrop-filter: blur(10px);">
                    <h4 class="fw-bold mb-3 outfit-font"><i class="bi bi-search me-2 text-warning"></i>Cari Kamar Terbaik</h4>
                    <form method="GET" action="{{ route('home') }}">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Kapasitas Tamu</label>
                            <select name="capacity" class="form-select bg-light">
                                <option value="">Semua Kapasitas</option>
                                <option value="2" {{ request('capacity') == 2 ? 'selected' : '' }}>Minimal 2 Tamu</option>
                                <option value="4" {{ request('capacity') == 4 ? 'selected' : '' }}>Minimal 4 Tamu</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Harga Maksimal per Malam</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">Rp</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control bg-light" placeholder="Contoh: 1000000">
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-premium-primary py-2.5">Cari Sekarang</button>
                            @if(request()->anyFilled(['capacity', 'max_price']))
                                <a href="{{ route('home') }}" class="btn btn-light border py-2 small">Reset Filter</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rooms Catalog -->
<section class="py-5" id="katalog">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-warning small fw-bold uppercase tracking-wider outfit-font d-block mb-1">PILIHAN TERBAIK</span>
            <h2 class="fw-bold outfit-font text-dark display-5">Katalog Kamar Premium</h2>
            <div class="bg-warning mx-auto my-3" style="width: 60px; height: 3px;"></div>
            <p class="text-muted col-lg-6 mx-auto">Kami mengelompokkan kamar berdasarkan fasilitas dan luas untuk memberikan Anda pengalaman menginap paling nyaman.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($roomTypes as $type)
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
                <div class="col-md-6 col-lg-4">
                    <div class="card card-premium h-100 overflow-hidden position-relative">
                        
                        <!-- Floating Badges -->
                        <div class="position-absolute top-0 start-0 z-3 m-3">
                            <span class="badge bg-dark bg-opacity-75 badge-premium text-white d-flex align-items-center gap-1">
                                <i class="bi bi-people-fill text-warning"></i> Max {{ $type->capacity }} Tamu
                            </span>
                        </div>

                        <div class="position-absolute top-0 end-0 z-3 m-3">
                            @php
                                $isBookmarked = in_array($type->id, $userBookmarkIds);
                            @endphp
                            <button class="bookmark-btn bookmark-toggle-btn {{ $isBookmarked ? 'bookmarked' : '' }}" 
                                    data-room-type-id="{{ $type->id }}" 
                                    title="{{ $isBookmarked ? 'Hapus Bookmark' : 'Simpan Bookmark' }}">
                                <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                            </button>
                        </div>

                        <!-- Room Image -->
                        <div class="position-relative overflow-hidden" style="height: 240px;">
                            <img src="{{ $imagePath }}" class="w-100 h-100 object-fit-cover transition" alt="{{ $type->name }}" style="transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
                            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-t d-flex justify-content-between align-items-end" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                <span class="badge bg-success badge-premium text-white">
                                    {{ $type->rooms_count }} Kamar Tersedia
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4 d-flex flex-column">
                            <h4 class="fw-bold text-dark outfit-font mb-2">{{ $type->name }}</h4>
                            <p class="text-secondary small mb-3 flex-grow-1">{{ Str::limit($type->description, 130) }}</p>
                            
                            <!-- Facilities -->
                            <div class="d-flex flex-wrap gap-1.5 mb-4">
                                @if($type->facilities)
                                    @foreach($type->facilities as $fac)
                                        @php
                                            $icon = 'bi-check-circle';
                                            if (str_contains(strtolower($fac), 'wifi')) $icon = 'bi-wifi';
                                            elseif (str_contains(strtolower($fac), 'ac')) $icon = 'bi-wind';
                                            elseif (str_contains(strtolower($fac), 'tv')) $icon = 'bi-tv';
                                            elseif (str_contains(strtolower($fac), 'bathtub')) $icon = 'bi-droplet';
                                            elseif (str_contains(strtolower($fac), 'panas')) $icon = 'bi-thermometer-half';
                                            elseif (str_contains(strtolower($fac), 'bar')) $icon = 'bi-cup-straw';
                                            elseif (str_contains(strtolower($fac), 'balkon')) $icon = 'bi-map';
                                            elseif (str_contains(strtolower($fac), 'jacuzzi')) $icon = 'bi-hot-tub';
                                            elseif (str_contains(strtolower($fac), 'pemandangan')) $icon = 'bi-eye';
                                        @endphp
                                        <span class="badge bg-light text-secondary border small d-flex align-items-center gap-1" style="font-size: 0.75rem; padding: 4px 8px;">
                                            <i class="bi {{ $icon }} text-warning"></i> {{ $fac }}
                                        </span>
                                    @endforeach
                                @endif
                            </div>

                            <hr class="my-3 text-muted opacity-25">
                            
                            <!-- Pricing & Action -->
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <span class="text-muted small d-block">Harga per malam</span>
                                    <h5 class="fw-bold text-dark outfit-font mb-0">Rp {{ number_format($type->price_per_night, 0, ',', '.') }}</h5>
                                </div>
                                @auth
                                    @if(auth()->user()->hasRole('customer'))
                                        <a href="{{ route('customer.bookings.create', ['room_type_id' => $type->id]) }}" class="btn btn-premium-secondary px-3 py-2 small">
                                            Booking <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    @else
                                        <span class="small text-muted text-capitalize"><i class="bi bi-shield-check"></i> {{ auth()->user()->role }}</span>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-premium-secondary px-3 py-2 small">
                                        Booking <i class="bi bi-arrow-right-short"></i>
                                    </a>
                                @endauth
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-emoji-frown fs-1 text-muted mb-3"></i>
                    <h4 class="text-muted">Kamar tidak ditemukan</h4>
                    <p class="text-secondary small">Coba ubah kapasitas atau harga maksimal pencarian Anda.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Amenities Section -->
<section class="py-5 bg-white border-top border-bottom" id="fasilitas">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-warning small fw-bold uppercase tracking-wider outfit-font d-block mb-1">KUALITAS TERJAMIN</span>
            <h2 class="fw-bold outfit-font text-dark display-5">Fasilitas Hotel Bintang Lima</h2>
            <div class="bg-warning mx-auto my-3" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 text-center">
                <div class="p-4 rounded-4 shadow-sm border bg-light h-100 transition" style="transition: all 0.3s ease;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-15 text-warning rounded-circle p-3 mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-utensils fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Restoran Eksklusif</h5>
                    <p class="text-muted small mb-0">Nikmati sarapan prasmanan gratis dan santapan malam bercita rasa internasional.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 text-center">
                <div class="p-4 rounded-4 shadow-sm border bg-light h-100 transition" style="transition: all 0.3s ease;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-15 text-warning rounded-circle p-3 mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-person-swimming fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Kolam Renang Rooftop</h5>
                    <p class="text-muted small mb-0">Berenang santai sambil menikmati panorama pemandangan kota dari ketinggian.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 text-center">
                <div class="p-4 rounded-4 shadow-sm border bg-light h-100 transition" style="transition: all 0.3s ease;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-15 text-warning rounded-circle p-3 mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-dumbbell fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pusat Kebugaran / Gym</h5>
                    <p class="text-muted small mb-0">Peralatan olahraga mutakhir untuk memastikan Anda tetap bugar selama berlibur.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 text-center">
                <div class="p-4 rounded-4 shadow-sm border bg-light h-100 transition" style="transition: all 0.3s ease;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-15 text-warning rounded-circle p-3 mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-bell-concierge fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Layanan Concierge 24/7</h5>
                    <p class="text-muted small mb-0">Resepsionis dan staf kami siap membantu kebutuhan check-in, transportasi, dan informasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Zoom room images on hover
    document.querySelectorAll('.card-premium').forEach(card => {
        card.addEventListener('mouseenter', () => {
            const img = card.querySelector('img');
            if (img) img.style.transform = 'scale(1.08)';
        });
        card.addEventListener('mouseleave', () => {
            const img = card.querySelector('img');
            if (img) img.style.transform = 'scale(1)';
        });
    });
</script>
@endsection
