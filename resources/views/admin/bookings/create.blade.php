@extends('layouts.admin')

@section('title', 'Buat Reservasi Baru')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h3 class="fw-bold outfit-font mb-0 text-dark">Buat Reservasi Baru</h3>
    </div>

    @if($errors->has('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-octagon me-2"></i>{{ $errors->first('error') }}
        </div>
    @endif

    <form action="{{ route('admin.bookings.store') }}" method="POST" id="adminBookingForm">
        @csrf
        
        <div class="row g-4">
            
            <div class="col-lg-6">
                <div class="card border shadow-sm rounded-3 h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="fw-bold outfit-font mb-0 text-dark"><i class="bi bi-person-badge me-2 text-primary"></i>Informasi Customer & Waktu Menginap</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark d-block">Pilihan Customer</label>
                            <div class="btn-group w-100" role="group" aria-label="Customer Type Switch">
                                <input type="radio" class="btn-check" name="customer_type" id="type_existing" value="existing" checked>
                                <label class="btn btn-outline-dark py-2" for="type_existing">Customer Terdaftar</label>
                                
                                <input type="radio" class="btn-check" name="customer_type" id="type_new" value="new">
                                <label class="btn btn-outline-dark py-2" for="type_new">Daftarkan Customer Baru Inline</label>
                            </div>
                        </div>

                        
                        <div class="mb-4" id="existing-customer-section">
                            <label for="user_id" class="form-label fw-bold text-dark">Pilih Customer</label>
                            <select name="user_id" id="user_id" class="form-select bg-light @error('user_id') is-invalid @enderror">
                                <option value="">-- Pilih Customer --</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ old('user_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->email }} - {{ $c->phone ?? 'no phone' }})</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div id="new-customer-section" style="display: none;">
                            <h6 class="fw-bold outfit-font text-warning-dark border-bottom pb-1.5 mb-3"><i class="bi bi-person-plus me-1"></i>Registrasi Customer Baru</h6>
                            
                            <div class="mb-3">
                                <label for="customer_name" class="form-label fw-bold text-dark">Nama Lengkap</label>
                                <input type="text" name="customer_name" id="customer_name" class="form-control bg-light @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" placeholder="Nama Lengkap Customer">
                                @error('customer_name')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="customer_email" class="form-label fw-bold text-dark">Alamat Email</label>
                                    <input type="email" name="customer_email" id="customer_email" class="form-control bg-light @error('customer_email') is-invalid @enderror" value="{{ old('customer_email') }}" placeholder="nama@email.com">
                                    @error('customer_email')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="customer_phone" class="form-label fw-bold text-dark">Nomor Telepon</label>
                                    <input type="text" name="customer_phone" id="customer_phone" class="form-control bg-light @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone') }}" placeholder="Contoh: 08123456789">
                                    @error('customer_phone')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Check-in & Check-out Dates -->
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="check_in_date" class="form-label fw-bold text-dark">Tanggal Check-In</label>
                                <input type="date" name="check_in_date" id="check_in_date" 
                                       class="form-control bg-light @error('check_in_date') is-invalid @enderror" 
                                       min="{{ date('Y-m-d') }}" 
                                       value="{{ old('check_in_date', date('Y-m-d')) }}" required>
                                @error('check_in_date')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                                <label for="check_out_date" class="form-label fw-bold text-dark">Tanggal Check-Out</label>
                                <input type="date" name="check_out_date" id="check_out_date" 
                                       class="form-control bg-light @error('check_out_date') is-invalid @enderror" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                       value="{{ old('check_out_date', date('Y-m-d', strtotime('+1 day'))) }}" required>
                                @error('check_out_date')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status & Payment -->
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <label for="status" class="form-label fw-bold text-dark">Status Reservasi</label>
                                <select name="status" id="status" class="form-select bg-light" required>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="checked_in" {{ old('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label for="payment_status" class="form-label fw-bold text-dark">Status Pembayaran</label>
                                <select name="payment_status" id="payment_status" class="form-select bg-light" required>
                                    <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                                    <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label for="payment_method" class="form-label fw-bold text-dark">Metode Pembayaran</label>
                                <input type="text" name="payment_method" id="payment_method" class="form-control bg-light" value="{{ old('payment_method') }}" placeholder="transfer, cash, dll.">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Side: Rooms Selection & Cost Summary -->
            <div class="col-lg-6">
                <div class="card border shadow-sm rounded-3 h-100 d-flex flex-column">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="fw-bold outfit-font mb-0 text-dark"><i class="bi bi-door-closed me-2 text-primary"></i>Pilih Unit Kamar & Rincian</h5>
                    </div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        
                        <div class="flex-grow-1">
                            <label class="form-label fw-bold text-dark mb-2.5">Pilih Kamar Yang Tersedia</label>
                            
                            @error('room_ids')
                                <div class="alert alert-danger border-0 small py-2 mb-3">
                                    <i class="bi bi-exclamation-octagon me-2"></i>{{ $message }}
                                </div>
                            @enderror

                            <!-- Room checkboxes grouped by room type -->
                            <div style="max-height: 250px; overflow-y: auto;" class="pe-2">
                                @forelse($rooms as $room)
                                    <div class="form-check p-2.5 border rounded-3 bg-light d-flex align-items-center gap-2 mb-2">
                                        <input class="form-check-input ms-0 mt-0 room-checkbox" type="checkbox" name="room_ids[]" value="{{ $room->id }}" 
                                               id="room_{{ $room->id }}"
                                               data-price="{{ $room->roomType->price_per_night }}"
                                               data-room-number="{{ $room->room_number }}"
                                               {{ is_array(old('room_ids')) && in_array($room->id, old('room_ids')) ? 'checked' : '' }}>
                                        <label class="form-check-label text-dark fw-semibold small mb-0" for="room_{{ $room->id }}" style="cursor: pointer;">
                                            Kamar {{ $room->room_number }} <span class="text-secondary fw-normal">({{ $room->roomType->name }} - Lt. {{ $room->floor }} | Rp {{ number_format($room->roomType->price_per_night, 0, ',', '.') }}/malam)</span>
                                        </label>
                                    </div>
                                @empty
                                    <div class="alert alert-danger border-0 small mb-0 py-2">
                                        <i class="bi bi-slash-circle me-1"></i>Tidak ada unit kamar fisik yang berstatus Available saat ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Live Cost summary -->
                        <div class="p-4 rounded-3 border bg-light mt-4">
                            <h6 class="fw-bold outfit-font text-dark mb-2.5"><i class="bi bi-receipt me-1"></i>Rangkuman Reservasi</h6>
                            <div class="row g-2 small text-secondary">
                                <div class="col-6">Lama Menginap:</div>
                                <div class="col-6 text-end fw-semibold text-dark"><span id="sum-nights">1</span> Malam</div>
                                
                                <div class="col-6">Jumlah Kamar Dipilih:</div>
                                <div class="col-6 text-end fw-semibold text-dark"><span id="sum-rooms">0</span> Kamar</div>
                                
                                <div class="col-6">Nomor Kamar:</div>
                                <div class="col-6 text-end fw-semibold text-dark" id="sum-room-numbers">-</div>
                                
                                <div class="col-12"><hr class="my-1.5 opacity-25"></div>
                                
                                <div class="col-6 text-dark fw-bold fs-6">Total Tagihan:</div>
                                <div class="col-6 text-end text-dark fw-bold fs-5" id="sum-total-price">Rp 0</div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-5" id="adminSubmitBtn">Proses Reservasi</button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeExisting = document.getElementById('type_existing');
        const typeNew = document.getElementById('type_new');
        
        const existingSection = document.getElementById('existing-customer-section');
        const newSection = document.getElementById('new-customer-section');
        
        const userIdSelect = document.getElementById('user_id');
        const customerNameInput = document.getElementById('customer_name');
        const customerEmailInput = document.getElementById('customer_email');

        // Toggle customer input sections
        typeExisting.addEventListener('change', toggleSections);
        typeNew.addEventListener('change', toggleSections);

        function toggleSections() {
            if (typeExisting.checked) {
                existingSection.style.display = 'block';
                newSection.style.display = 'none';
                
                userIdSelect.setAttribute('required', 'true');
                customerNameInput.removeAttribute('required');
                customerEmailInput.removeAttribute('required');
            } else {
                existingSection.style.display = 'none';
                newSection.style.display = 'block';
                
                userIdSelect.removeAttribute('required');
                customerNameInput.setAttribute('required', 'true');
                customerEmailInput.setAttribute('required', 'true');
            }
        }

        // Initialize state
        toggleSections();

        // Calculator Logic
        const checkInInput = document.getElementById('check_in_date');
        const checkOutInput = document.getElementById('check_out_date');
        const checkboxes = document.querySelectorAll('.room-checkbox');
        
        const sumNights = document.getElementById('sum-nights');
        const sumRooms = document.getElementById('sum-rooms');
        const sumRoomNumbers = document.getElementById('sum-room-numbers');
        const sumTotalPrice = document.getElementById('sum-total-price');

        // Set check-out date constraints
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            const nextDay = new Date(checkInDate);
            nextDay.setDate(checkInDate.getDate() + 1);
            
            const nextDayStr = nextDay.toISOString().split('T')[0];
            checkOutInput.min = nextDayStr;
            
            if (checkOutInput.value <= this.value) {
                checkOutInput.value = nextDayStr;
            }
            calculateCost();
        });

        checkOutInput.addEventListener('change', calculateCost);
        checkboxes.forEach(cb => cb.addEventListener('change', calculateCost));

        function calculateCost() {
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);
            
            let nights = 0;
            if (checkOut > checkIn) {
                const diff = Math.abs(checkOut - checkIn);
                nights = Math.ceil(diff / (1000 * 60 * 60 * 24));
            }
            sumNights.innerText = nights;

            let roomsCount = 0;
            let totalPrice = 0;
            let roomNumbers = [];

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    roomsCount++;
                    const price = parseFloat(cb.getAttribute('data-price'));
                    totalPrice += price * nights;
                    roomNumbers.push(cb.getAttribute('data-room-number'));
                }
            });

            sumRooms.innerText = roomsCount;
            sumRoomNumbers.innerText = roomNumbers.length > 0 ? roomNumbers.join(', ') : '-';
            
            const formatted = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(totalPrice);
            
            sumTotalPrice.innerText = formatted;

            // Handle Submit Button state
            const submitBtn = document.getElementById('adminSubmitBtn');
            if (roomsCount === 0 || nights === 0) {
                submitBtn.disabled = true;
            } else {
                submitBtn.disabled = false;
            }
        }

        // Run initially
        calculateCost();
    });
</script>
@endsection
