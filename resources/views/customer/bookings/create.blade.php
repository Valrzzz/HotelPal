@extends('layouts.app')

@section('title', 'Buat Pemesanan Kamar')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="fw-bold outfit-font mb-0 text-dark">Formulir Pemesanan Kamar</h2>
            </div>

            <div class="card card-premium shadow-sm border-0 mb-4">
                <div class="card-body p-4 p-md-5">
                    
                    <form method="POST" action="{{ route('customer.bookings.store') }}" id="bookingForm">
                        @csrf

                        <!-- Dates Selection -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="check_in_date" class="form-label small fw-semibold text-secondary">Tanggal Check-In</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-calendar-check"></i></span>
                                    <input type="date" name="check_in_date" id="check_in_date" 
                                           class="form-control bg-light @error('check_in_date') is-invalid @enderror" 
                                           min="{{ date('Y-m-d') }}" 
                                           value="{{ old('check_in_date', date('Y-m-d')) }}" required>
                                    @error('check_in_date')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="check_out_date" class="form-label small fw-semibold text-secondary">Tanggal Check-Out</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-calendar-x"></i></span>
                                    <input type="date" name="check_out_date" id="check_out_date" 
                                           class="form-control bg-light @error('check_out_date') is-invalid @enderror" 
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                           value="{{ old('check_out_date', date('Y-m-d', strtotime('+1 day'))) }}" required>
                                    @error('check_out_date')
                                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Rooms Selection -->
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary mb-3 d-block">Pilih Kamar yang Ingin Dipesan</label>
                            
                            @error('room_ids')
                                <div class="alert alert-danger border-0 small py-2 mb-3">
                                    <i class="bi bi-exclamation-octagon me-2"></i>{{ $message }}
                                </div>
                            @enderror

                            <div class="row g-4">
                                @foreach($roomTypes as $type)
                                    <div class="col-12">
                                        <div class="p-3 border rounded-3 bg-light">
                                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                                <h5 class="fw-bold outfit-font mb-0 text-dark">
                                                    {{ $type->name }} 
                                                    <span class="fs-6 text-muted fw-normal">(Rp {{ number_format($type->price_per_night, 0, ',', '.') }}/malam)</span>
                                                </h5>
                                                <span class="badge bg-secondary rounded-pill outfit-font py-1 px-2.5" style="font-size: 0.75rem;">
                                                    Max {{ $type->capacity }} Tamu
                                                </span>
                                            </div>
                                            <p class="text-secondary small mb-3">{{ $type->description }}</p>

                                            <!-- Physical rooms checklist -->
                                            <div class="d-flex flex-wrap gap-2">
                                                @forelse($type->rooms as $room)
                                                    <div class="room-selector-item">
                                                        <input type="checkbox" name="room_ids[]" value="{{ $room->id }}" 
                                                               id="room_{{ $room->id }}" class="btn-check room-checkbox"
                                                               data-price="{{ $type->price_per_night }}"
                                                               data-room-number="{{ $room->room_number }}"
                                                               {{ (is_array(old('room_ids')) && in_array($room->id, old('room_ids'))) || (request('room_type_id') == $type->id && $loop->first) ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-dark px-3 py-2" for="room_{{ $room->id }}" style="border-radius: 8px; font-weight: 500;">
                                                            <i class="bi bi-door-closed me-1"></i>Kamar {{ $room->room_number }} (Lt. {{ $room->floor }})
                                                        </label>
                                                    </div>
                                                @empty
                                                    <span class="text-danger small"><i class="bi bi-slash-circle me-1"></i>Maaf, semua kamar tipe ini sedang penuh atau dibersihkan.</span>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Live Cost Summary Container (Glassmorphism design) -->
                        <div class="p-4 rounded-3 text-dark mb-4 border bg-warning bg-opacity-5" style="border-color: rgba(217, 119, 6, 0.25) !important;">
                            <h5 class="fw-bold outfit-font mb-3 text-warning-dark"><i class="bi bi-receipt me-2"></i>Rincian Biaya Estimasi</h5>
                            
                            <div class="row small g-2 mb-3 text-secondary">
                                <div class="col-6">Lama Menginap:</div>
                                <div class="col-6 text-end fw-semibold text-dark"><span id="summary-nights">1</span> Malam</div>
                                
                                <div class="col-6">Jumlah Kamar Dipilih:</div>
                                <div class="col-6 text-end fw-semibold text-dark"><span id="summary-rooms">0</span> Kamar</div>
                                
                                <div class="col-12"><hr class="my-2 opacity-25"></div>
                                
                                <div class="col-6">Daftar Kamar:</div>
                                <div class="col-6 text-end fw-semibold text-dark" id="summary-room-numbers">-</div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-warning border-opacity-25">
                                <span class="fw-bold outfit-font fs-5 text-dark">Total Biaya:</span>
                                <h4 class="fw-bold text-dark outfit-font mb-0" id="summary-total-price">Rp 0</h4>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-premium-secondary py-3 fw-bold" id="submitBtn">
                                <i class="bi bi-wallet2 me-2"></i>Konfirmasi Pemesanan & Bayar
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkInInput = document.getElementById('check_in_date');
        const checkOutInput = document.getElementById('check_out_date');
        const checkboxes = document.querySelectorAll('.room-checkbox');
        
        const summaryNights = document.getElementById('summary-nights');
        const summaryRooms = document.getElementById('summary-rooms');
        const summaryRoomNumbers = document.getElementById('summary-room-numbers');
        const summaryTotalPrice = document.getElementById('summary-total-price');

        // Set constraint check-out minimal H+1 dari check-in
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            const nextDay = new Date(checkInDate);
            nextDay.setDate(checkInDate.getDate() + 1);
            
            const nextDayStr = nextDay.toISOString().split('T')[0];
            checkOutInput.min = nextDayStr;
            
            if (checkOutInput.value <= this.value) {
                checkOutInput.value = nextDayStr;
            }
            calculateTotal();
        });

        checkOutInput.addEventListener('change', calculateTotal);
        checkboxes.forEach(cb => cb.addEventListener('change', calculateTotal));

        function calculateTotal() {
            // Hitung Nights
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);
            
            let nights = 0;
            if (checkOut > checkIn) {
                const diffTime = Math.abs(checkOut - checkIn);
                nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            }
            summaryNights.innerText = nights;

            // Hitung Kamar
            let roomsCount = 0;
            let totalPrice = 0;
            let selectedRoomNumbers = [];

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    roomsCount++;
                    const price = parseFloat(cb.getAttribute('data-price'));
                    totalPrice += price * nights;
                    selectedRoomNumbers.push('Kamar ' + cb.getAttribute('data-room-number'));
                }
            });

            summaryRooms.innerText = roomsCount;
            summaryRoomNumbers.innerText = selectedRoomNumbers.length > 0 ? selectedRoomNumbers.join(', ') : '-';
            
            // Format IDR Rupiah
            const formattedPrice = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(totalPrice);
            
            summaryTotalPrice.innerText = formattedPrice;

            // Handle Submit Button state
            const submitBtn = document.getElementById('submitBtn');
            if (roomsCount === 0 || nights === 0) {
                submitBtn.disabled = true;
                submitBtn.classList.remove('btn-premium-secondary');
                submitBtn.classList.add('btn-secondary');
            } else {
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-premium-secondary');
            }
        }

        // Run calculation initially
        calculateTotal();
    });
</script>
@endsection
