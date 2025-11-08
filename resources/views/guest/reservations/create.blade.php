{{-- resources/views/guest/reservations/create.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $today = now('Asia/Manila')->toDateString();
@endphp

<h1 class="h3 mb-4">Book a Room</h1>

<form method="POST" action="{{ route('guest.reservations.store') }}" id="bookingForm">
    @csrf

    <div class="row g-4">
        <!-- LEFT: Room picker + inputs -->
        <div class="col-lg-8">
            {{-- Step 1: Pick a room --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <strong>1) Choose your room</strong>
                    <div class="text-muted small">Click a card to select</div>
                </div>
                <div class="card-body">
                    <input type="hidden" name="room_id" id="room_id" value="{{ old('room_id', $selectedRoomId ?? '') }}">
                    @error('room_id') <div class="alert alert-danger py-2 mb-3">{{ $message }}</div> @enderror

                    <div class="row g-3">
                        @forelse($rooms as $room)
                            @php
                                $rate = $room->rate; // accessor: nightly_rate || price_per_night
                                $main = $room->main_photo_url;
                                $photos = $room->photo_urls ?? [];
                                $display = $room->name ?: $room->number;
                                $payload = [
                                    'id'       => $room->id,
                                    'name'     => $display,
                                    'number'   => $room->number,
                                    'type'     => $room->type,
                                    'capacity' => (int) $room->capacity,
                                    'rate'     => is_null($rate) ? null : (float) $rate,
                                    'main'     => $main,
                                    'photos'   => $photos,
                                ];
                            @endphp
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100 card-selectable {{ (int)old('room_id', $selectedRoomId ?? 0) === $room->id ? 'selected' : '' }}"
                                     data-room='@json($payload)'>
                                    @if($main)
                                        <img src="{{ $main }}" class="card-img-top" alt="Room photo" style="height:160px;object-fit:cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                                            <div class="text-muted small">No image</div>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between">
                                            <div>
                                                <h6 class="mb-1">{{ $display }}</h6>
                                                <div class="text-muted small">
                                                    {{ ucfirst($room->type) }} · up to {{ (int)$room->capacity }} guests
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-secondary view-photos" {{ empty($photos) ? 'disabled' : '' }}>
                                                <i class="bi bi-images"></i>
                                            </button>
                                        </div>
                                        <div class="mt-2 fw-semibold">
                                            @if(!is_null($rate))
                                                ₱{{ number_format((float)$rate, 2) }} <span class="text-muted fw-normal small">/ night</span>
                                            @else
                                                <span class="text-muted">Rate not set</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                        <span class="badge bg-{{ ['available'=>'success','occupied'=>'primary','maintenance'=>'warning'][$room->status] ?? 'secondary' }}">
                                            {{ ucfirst($room->status) }}
                                        </span>
                                        <button type="button" class="btn btn-sm btn-primary choose-room">Select</button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12"><div class="text-muted text-center">No rooms available.</div></div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Step 2: Dates + guests + notes --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white"><strong>2) Your stay details</strong></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="check_in" class="form-label">Check-in</label>
                            <input type="date" id="check_in" name="check_in" min="{{ $today }}"
                                   class="form-control @error('check_in') is-invalid @enderror"
                                   value="{{ old('check_in') }}" required>
                            @error('check_in') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="check_out" class="form-label">Check-out</label>
                            <input type="date" id="check_out" name="check_out" min="{{ $today }}"
                                   class="form-control @error('check_out') is-invalid @enderror"
                                   value="{{ old('check_out') }}" required>
                            @error('check_out') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="guests_count" class="form-label">Guests</label>
                            <input type="number" id="guests_count" name="guests_count" min="1"
                                   class="form-control @error('guests_count') is-invalid @enderror"
                                   value="{{ old('guests_count', 1) }}" required>
                            @error('guests_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Notes (optional)</label>
                            <textarea id="notes" name="notes" rows="3"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Any special requests?">{{ old('notes') }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Step 3: Payment (optional) --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <strong>3) Payment (optional)</strong>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="pay_now" name="pay_now" value="1" {{ old('pay_now') ? 'checked' : '' }}>
                        <label class="form-check-label" for="pay_now">Pay now</label>
                    </div>
                </div>
                <div class="card-body" id="payFields" style="display: none;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Amount (PHP)</label>
                            <div class="input-group">
                                <span class="input-group-text">₱</span>
                                <input type="number" step="0.01" min="0.01" name="pay_amount" id="pay_amount"
                                       class="form-control @error('pay_amount') is-invalid @enderror"
                                       value="{{ old('pay_amount') }}">
                                <button type="button" class="btn btn-outline-secondary" id="btnDeposit">50%</button>
                                <button type="button" class="btn btn-outline-secondary" id="btnFull">Full</button>
                            </div>
                            @error('pay_amount') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Method</label>
                            <select name="pay_method" id="pay_method" class="form-select @error('pay_method') is-invalid @enderror">
                                @foreach(['cash','card','bank','gcash','online','other'] as $m)
                                    <option value="{{ $m }}" @selected(old('pay_method')===$m)>{{ ucfirst($m) }}</option>
                                @endforeach
                            </select>
                            @error('pay_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Posted at</label>
                            <input type="datetime-local" name="pay_posted_at" id="pay_posted_at"
                                   class="form-control @error('pay_posted_at') is-invalid @enderror"
                                   value="{{ old('pay_posted_at', now('Asia/Manila')->format('Y-m-d\TH:i')) }}">
                            @error('pay_posted_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Reference (optional)</label>
                            <input type="text" name="pay_reference" id="pay_reference"
                                   class="form-control @error('pay_reference') is-invalid @enderror"
                                   value="{{ old('pay_reference') }}" placeholder="OR / transaction #">
                            @error('pay_reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Notes (optional)</label>
                            <input type="text" name="pay_notes" id="pay_notes"
                                   class="form-control @error('pay_notes') is-invalid @enderror"
                                   value="{{ old('pay_notes') }}" placeholder="Remarks">
                            @error('pay_notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-text">
                                The amount you enter here will be recorded as a payment for this booking.
                                Final total is computed at submission (seasonal/override rates may apply).
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="{{ route('guest.reservations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit Booking</button>
                </div>
            </div>
        </div>

        <!-- RIGHT: Sticky summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm position-sticky" style="top: 84px;">
                <div class="card-header bg-white"><strong>Summary</strong></div>
                <div class="card-body">
                    <div class="ratio ratio-16x9 mb-3 bg-light rounded overflow-hidden" id="sumPhotoWrap">
                        <img id="sumPhoto" src="" alt="Room photo" style="object-fit:cover; display:none;">
                        <div class="d-flex align-items-center justify-content-center w-100 h-100 text-muted" id="sumPhotoPh">No image</div>
                    </div>

                    <div class="mb-2">
                        <div class="small text-muted">Room</div>
                        <div class="fw-semibold" id="sumRoom">—</div>
                        <div class="small text-muted" id="sumType">—</div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="small text-muted">Check-in</div>
                            <div id="sumIn">—</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Check-out</div>
                            <div id="sumOut">—</div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="small text-muted">Nights</div>
                            <div id="sumNights">0</div>
                        </div>
                        <div class="col-6">
                            <div class="small text-muted">Guests</div>
                            <div id="sumGuests">1</div>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Rate (est.)</span>
                            <span id="sumRate">—</span>
                        </div>
                        <div class="d-flex justify-content-between fw-semibold fs-5">
                            <span>Total (est.)</span>
                            <span id="sumTotal">—</span>
                        </div>
                        <div class="form-text mt-2">
                            Final pricing is computed at submission (seasonal/override rates may apply).
                        </div>
                        <button type="button" class="btn btn-outline-secondary w-100 mt-3" id="openGallery" disabled>
                            <i class="bi bi-images me-1"></i> View Photos
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Gallery Modal --}}
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="galleryTitle">Room Photos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="galleryCarousel" class="carousel slide" data-bs-ride="false">
          <div class="carousel-inner" id="galleryInner">
            {{-- slides injected by JS --}}
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
    .card-selectable{cursor:pointer;transition:transform .12s ease, box-shadow .12s ease, border-color .12s}
    .card-selectable:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(0,0,0,.08)}
    .card-selectable.selected{outline:2px solid var(--brand);box-shadow:0 0 0 3px var(--brand-50) inset}
</style>
@endpush

@push('scripts')
<script>
(function() {
    const fmt = (n) => new Intl.NumberFormat('en-PH', { minimumFractionDigits:2, maximumFractionDigits:2 }).format(n ?? 0);
    const el = (id) => document.getElementById(id);

    const roomIdInput = el('room_id');
    const sumPhoto = el('sumPhoto');
    const sumPhotoPh = el('sumPhotoPh');
    const sumRoom = el('sumRoom');
    const sumType = el('sumType');
    const sumIn = el('sumIn');
    const sumOut = el('sumOut');
    const sumNights = el('sumNights');
    const sumGuests = el('sumGuests');
    const sumRate = el('sumRate');
    const sumTotal = el('sumTotal');
    const openGalleryBtn = el('openGallery');

    let selectedRoom = null;

    function selectCard(card) {
        document.querySelectorAll('.card-selectable').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        selectedRoom = JSON.parse(card.dataset.room);
        roomIdInput.value = selectedRoom.id;
        updateSummary();
    }

    function daysBetween(a, b) {
        if (!a || !b) return 0;
        const da = new Date(a + 'T00:00:00');
        const db = new Date(b + 'T00:00:00');
        const ms = db - da;
        return Math.max(0, Math.round(ms / 86400000)); // ms/day
    }

    function currentTotalEstimate() {
        const ci = el('check_in').value;
        const co = el('check_out').value;
        const nights = daysBetween(ci, co);
        const rate = selectedRoom?.rate ?? null;
        return (rate != null && nights > 0) ? rate * nights : null;
    }

    function updateSummary() {
        const ci = el('check_in').value;
        const co = el('check_out').value;
        const g  = el('guests_count').value;

        sumIn.textContent = ci || '—';
        sumOut.textContent = co || '—';
        sumGuests.textContent = g || '1';

        const nights = daysBetween(ci, co);
        sumNights.textContent = nights;

        if (selectedRoom) {
            sumRoom.textContent = selectedRoom.name || ('Room ' + (selectedRoom.number || ''));
            sumType.textContent = (selectedRoom.type ? selectedRoom.type[0].toUpperCase() + selectedRoom.type.slice(1) : 'Room') + ' • up to ' + (selectedRoom.capacity || 1) + ' guests';

            if (selectedRoom.main) {
                sumPhoto.style.display = 'block';
                sumPhoto.src = selectedRoom.main;
                sumPhotoPh.style.display = 'none';
            } else {
                sumPhoto.style.display = 'none';
                sumPhotoPh.style.display = 'flex';
            }

            const rate = selectedRoom.rate;
            sumRate.textContent = (rate != null) ? ('₱' + fmt(rate) + ' / night') : '—';

            const total = currentTotalEstimate();
            sumTotal.textContent = (total != null) ? ('₱' + fmt(total)) : '—';
        } else {
            sumRoom.textContent = '—';
            sumType.textContent = '—';
            sumPhoto.style.display = 'none';
            sumPhotoPh.style.display = 'flex';
            sumRate.textContent = '—';
            sumTotal.textContent = '—';
            openGalleryBtn.disabled = true;
        }
    }

    // Card handlers
    document.querySelectorAll('.card-selectable').forEach(card => {
        card.addEventListener('click', () => selectCard(card));
        const btn = card.querySelector('.choose-room');
        btn?.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); selectCard(card); });
        const vp = card.querySelector('.view-photos');
        vp?.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); selectCard(card); openGallery(); });
    });

    // Inputs
    ['check_in','check_out','guests_count'].forEach(id => {
        const input = el(id);
        input.addEventListener('change', updateSummary);
        input.addEventListener('input', updateSummary);
    });

    // Preselect if there is an initial value
    (function initPreselect() {
        const initId = parseInt(roomIdInput.value || '0', 10);
        if (initId) {
            const card = Array.from(document.querySelectorAll('.card-selectable'))
                .find(c => JSON.parse(c.dataset.room).id === initId);
            if (card) selectCard(card);
        }
        updateSummary();
    })();

    // Gallery
    function openGallery() {
        if (!selectedRoom || !selectedRoom.photos || selectedRoom.photos.length === 0) return;
        const inner = document.getElementById('galleryInner');
        inner.innerHTML = '';
        selectedRoom.photos.forEach((src, i) => {
            const item = document.createElement('div');
            item.className = 'carousel-item' + (i === 0 ? ' active' : '');
            item.innerHTML = `<div class="ratio ratio-16x9"><img src="${src}" class="d-block w-100" style="object-fit:cover;"></div>`;
            inner.appendChild(item);
        });
        document.getElementById('galleryTitle').textContent = selectedRoom.name || 'Room Photos';
        const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
        modal.show();
    }
    el('openGallery')?.addEventListener('click', openGallery);

    // Payment toggles
    const paySwitch = document.getElementById('pay_now');
    const payFields = document.getElementById('payFields');
    const payAmount = document.getElementById('pay_amount');
    const btnDeposit = document.getElementById('btnDeposit');
    const btnFull = document.getElementById('btnFull');

    function togglePayFields() {
        const show = paySwitch.checked;
        payFields.style.display = show ? '' : 'none';
    }
    paySwitch.addEventListener('change', togglePayFields);
    togglePayFields();

    // Quick-fill payment buttons (based on estimated total)
    btnDeposit?.addEventListener('click', () => {
        const total = currentTotalEstimate();
        if (total != null) payAmount.value = (total * 0.5).toFixed(2);
    });
    btnFull?.addEventListener('click', () => {
        const total = currentTotalEstimate();
        if (total != null) payAmount.value = total.toFixed(2);
    });
})();
</script>
@endpush
@endsection
