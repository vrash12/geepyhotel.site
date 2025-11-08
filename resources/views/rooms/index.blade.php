{{-- resources/views/rooms/index.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">Rooms</h1>
          <div class="text-muted">Browse available room types</div>
      </div>

      <form method="GET" class="d-flex gap-2">
          @php $t = request('type'); @endphp
          <select name="type" class="form-select" onchange="this.form.submit()">
              <option value="">All types</option>
              <option value="standard" @selected($t==='standard')>Standard</option>
              <option value="deluxe"   @selected($t==='deluxe')>Deluxe</option>
              <option value="suite"    @selected($t==='suite')>Suite</option>
          </select>
          @if($t)
              <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Reset</a>
          @endif
      </form>
  </div>

  <div class="row g-4">
      @forelse($rooms as $room)
          <div class="col-md-4">
              <div class="card h-100 shadow-sm">
                  @php $thumb = $room->main_photo_url; @endphp
                  @if($thumb)
                      <img src="{{ $thumb }}" class="card-img-top" alt="Room photo"
                           style="height:180px;object-fit:cover;">
                  @else
                      <div class="bg-light d-flex align-items-center justify-content-center"
                           style="height:180px;">
                          <div class="text-muted">🛏️ No image</div>
                      </div>
                  @endif

                  <div class="card-body">
                      <h5 class="card-title mb-1">{{ $room->display_name }}</h5>
                      <div class="text-muted small mb-2">
                          {{ ucfirst($room->type) }} • up to {{ (int) $room->capacity }} guests
                      </div>

                      @if(!empty($room->description))
                          <p class="mb-2 text-muted small">
                              {{ \Illuminate\Support\Str::limit($room->description, 100) }}
                          </p>
                      @endif

                      <div class="fw-semibold mb-3">
                          @if(!is_null($room->rate))
                              ₱{{ number_format((float) $room->rate, 2) }} / night
                          @else
                              <span class="text-muted">Rate not set</span>
                          @endif
                      </div>

                      @auth
                          @if(auth()->user()->role === 'guest')
                              <a href="{{ route('guest.reservations.create', ['room_id' => $room->id]) }}"
                                 class="btn btn-primary">Book</a>
                          @endif
                      @else
                          <a href="{{ route('login') }}" class="btn btn-outline-primary">Log in to book</a>
                      @endauth
                  </div>

                  <div class="card-footer bg-white small d-flex justify-content-between align-items-center">
                      @php
                          $badge = [
                              'available'   => 'success',
                              'occupied'    => 'primary',
                              'maintenance' => 'warning',
                          ][$room->status] ?? 'secondary';
                      @endphp
                      <span class="badge bg-{{ $badge }}">{{ ucfirst($room->status) }}</span>
                      <span class="text-muted">#{{ $room->number }}</span>
                  </div>
              </div>
          </div>
      @empty
          <div class="col-12">
              <p class="text-center text-muted">No rooms yet.</p>
          </div>
      @endforelse
  </div>

  <div class="mt-4">
      {{ $rooms->links() }}
  </div>
@endsection
