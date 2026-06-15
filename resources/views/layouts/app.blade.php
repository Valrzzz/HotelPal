<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'HotelPal') - Premium Hotel Reservation System</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="HotelPal - Sistem Reservasi dan Manajemen Hotel Skala Industri dengan Layanan Bintang 5. Nikmati kemudahan memesan kamar Standard, Deluxe, dan Suite secara instan.">
    <meta name="author" content="HotelPal Team">

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap 5 CSS & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <!-- Inline Custom Styles for Industry-scale Aesthetic -->
    <style>
        :root {
            --primary-color: #0f172a; /* Slate 900 */
            --secondary-color: #d97706; /* Amber 600 */
            --accent-color: #3b82f6; /* Blue 500 */
            --bg-light: #f8fafc; /* Slate 50 */
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(226, 232, 240, 0.8);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .outfit-font {
            font-family: 'Outfit', sans-serif;
        }

        /* Glassmorphism Navbar */
        .navbar-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.6rem;
            color: var(--primary-color) !important;
        }
        
        .navbar-brand span {
            color: var(--secondary-color);
        }

        .nav-link {
            font-weight: 500;
            color: #475569 !important;
            padding: 0.5rem 1rem !important;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--secondary-color) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: var(--secondary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after, .nav-link.active::after {
            width: 70%;
        }

        /* Hero Section Gradient background */
        .bg-gradient-hotel {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        }

        /* Cards & Containers Styling */
        .card-premium {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05), 0 2px 8px -1px rgba(15, 23, 42, 0.03);
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        }

        .card-premium:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 10px 10px -5px rgba(15, 23, 42, 0.04);
        }

        /* Buttons Styling */
        .btn-premium-primary {
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-premium-primary:hover {
            background-color: #1e293b;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        .btn-premium-secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #b45309 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-premium-secondary:hover {
            opacity: 0.95;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
        }

        /* Badge Styling */
        .badge-premium {
            padding: 0.45em 0.85em;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.2px;
        }

        /* Bookmark Toggle anim */
        .bookmark-btn {
            border: none;
            background: rgba(255, 255, 255, 0.9);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .bookmark-btn:hover {
            transform: scale(1.15);
        }

        .bookmark-btn i {
            font-size: 1.2rem;
            color: #64748b;
            transition: color 0.2s ease;
        }

        .bookmark-btn.bookmarked i {
            color: #e11d48; /* Red rose 600 */
        }

        /* Footer styling */
        footer {
            margin-top: auto;
            background-color: #0f172a;
            color: #94a3b8;
            border-top: 1px solid #1e293b;
        }

        /* Notification Toast Styling */
        .toast-notification {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1090;
            background: #0f172a;
            color: #fff;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .toast-notification.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* Page Loading Indicator */
        .page-transition {
            animation: fadeIn 0.4s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-glass sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fa-solid fa-hotel me-2 text-warning"></i>Hotel<span>Pal</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    @auth
                        @if(auth()->user()->hasRole('customer'))
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('customer.bookings.*') ? 'active' : '' }}" href="{{ route('customer.bookings.index') }}">Riwayat Booking</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('customer.bookmarks.*') ? 'active' : '' }}" href="{{ route('customer.bookmarks.index') }}">
                                    Bookmarks
                                    <span class="badge bg-danger rounded-pill ms-1 py-1 px-1.5" id="bookmark-count-badge">
                                        {{ auth()->user()->bookmarkedRoomTypes()->count() }}
                                    </span>
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-link nav-link text-decoration-none px-0">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-premium-primary">Daftar</a>
                    @else
                        <!-- Logged In Dropdown -->
                        <div class="dropdown">
                            <a class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border px-3 py-2 rounded-3" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-5 text-secondary"></i>
                                <span>{{ auth()->user()->name }}</span>
                                <span class="badge bg-secondary text-capitalize outfit-font py-1 px-2">{{ auth()->user()->role }}</span>
                            </a>
                            
                            <ul class="dropdown-menu dropdown-menu-end border shadow-sm mt-2 rounded-3">
                                @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('receptionist'))
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2 text-primary"></i>Panel Admin
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="page-transition">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="text-white mb-3 fw-bold"><i class="fa-solid fa-hotel me-2 text-warning"></i>HotelPal</h5>
                    <p class="small text-muted">Sistem reservasi dan manajemen hotel modern berskala industri dengan desain premium dan responsif. Pengalaman menginap bintang lima dimulai dari sini.</p>
                </div>
                <div class="col-lg-2 offset-lg-2">
                    <h6 class="text-white mb-3 fw-bold">Navigasi</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-muted text-decoration-none hover-link">Beranda</a></li>
                        @auth
                            @if(auth()->user()->hasRole('customer'))
                                <li class="mb-2"><a href="{{ route('customer.bookings.index') }}" class="text-muted text-decoration-none hover-link">Riwayat Pemesanan</a></li>
                                <li class="mb-2"><a href="{{ route('customer.bookmarks.index') }}" class="text-muted text-decoration-none hover-link">Kamar Terfavorit</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white mb-3 fw-bold">Kontak Kami</h6>
                    <p class="small text-muted mb-2"><i class="bi bi-geo-alt me-2 text-warning"></i>Jl. Kemang Raya No. 10, Jakarta Selatan</p>
                    <p class="small text-muted mb-2"><i class="bi bi-telephone me-2 text-warning"></i>+62 812 3456 7890</p>
                    <p class="small text-muted"><i class="bi bi-envelope me-2 text-warning"></i>support@hotelpal.com</p>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <p class="small text-muted mb-0">&copy; {{ date('Y') }} HotelPal. Seluruh hak cipta dilindungi.</p>
                <div class="d-flex gap-3 mt-3 mt-sm-0">
                    <a href="#" class="text-muted"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-twitter-x fs-5"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Custom Notification Toast -->
    <div id="toast-notif" class="toast-notification">
        <i class="bi bi-info-circle-fill me-2 fs-5 text-warning" id="toast-icon"></i>
        <span id="toast-message">Notification text</span>
    </div>

    <!-- Core JS / AJAX helper for bookmarking and notifications -->
    <script>
        function showNotification(message, iconClass = 'bi-info-circle-fill', textColor = 'text-warning') {
            const toast = document.getElementById('toast-notif');
            const msgEl = document.getElementById('toast-message');
            const iconEl = document.getElementById('toast-icon');
            
            iconEl.className = 'bi me-2 fs-5 ' + iconClass + ' ' + textColor;
            msgEl.innerText = message;
            
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Handle AJAX bookmarking toggles
        document.addEventListener('DOMContentLoaded', function() {
            // Check for session flash messages
            @if(session('success'))
                showNotification("{{ session('success') }}", 'bi-check-circle-fill', 'text-success');
            @endif
            @if(session('error'))
                showNotification("{{ session('error') }}", 'bi-exclamation-triangle-fill', 'text-danger');
            @endif

            document.querySelectorAll('.bookmark-toggle-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    @guest
                        window.location.href = "{{ route('login') }}";
                        return;
                    @endguest

                    const roomTypeId = this.getAttribute('data-room-type-id');
                    const url = `/customer/bookmarks/toggle/${roomTypeId}`;
                    const self = this;

                    // Disable button during process
                    self.setAttribute('disabled', 'true');

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        self.removeAttribute('disabled');
                        if (data.success) {
                            // Toggle class on button
                            const icon = self.querySelector('i');
                            if (data.status === 'added') {
                                self.classList.add('bookmarked');
                                icon.className = 'fa-solid fa-bookmark';
                                showNotification(data.message, 'bi-bookmark-heart-fill', 'text-success');
                            } else {
                                self.classList.remove('bookmarked');
                                icon.className = 'fa-regular fa-bookmark';
                                showNotification(data.message, 'bi-bookmark-x-fill', 'text-warning');
                            }
                            
                            // Update badge count
                            const badge = document.getElementById('bookmark-count-badge');
                            if (badge) {
                                badge.innerText = data.count;
                            }
                        }
                    })
                    .catch(err => {
                        self.removeAttribute('disabled');
                        console.error('Bookmark error:', err);
                        showNotification('Gagal memproses bookmark. Coba lagi.', 'bi-exclamation-octagon-fill', 'text-danger');
                    });
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
