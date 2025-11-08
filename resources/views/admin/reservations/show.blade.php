{{-- resources/views/admin/reservations/show.blade.php --}}
@extends('layouts.app')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.reservations.index') }}">Reservations</a></li>
<li class="breadcrumb-item active" aria-current="page">#{{ $reservation->id }}</li>
@endsection

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
      <h1 class="h4 mb-0">Reservation #{{ $reservation->id }}</h1>
      <div class="d-flex flex-wrap gap-2">
          @if(in_array($reservation->status, ['pending','confirmed']))
              <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}" onsubmit="return confirm('Mark as Confirmed?');">
                  @csrf @method('PATCH')
                  <button class="btn btn-outline-primary btn-sm">Confirm</button>
              </form>
              <form method="POST" action="{{ route('admin.reservations.checkin', $reservation) }}" onsubmit="return confirm('Check in this reservation?');">
                  @csrf @method('PATCH')
                  <button class="btn btn-success btn-sm">Check-in</button>
              </form>
          @endif

          @if($reservation->status === 'checked_in')
              <form method="POST" action="{{ route('admin.reservations.checkout', $reservation) }}" onsubmit="return confirm('Check out this reservation?');">
                  @csrf @method('PATCH')
                  <button class="btn btn-dark btn-sm">Check-out</button>
              </form>
          @endif

          @if($reservation->status !== 'checked_out')
              <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}" onsubmit="return confirm('Cancel this reservation?');">
                  @csrf @method('PATCH')
                  <button class="btn btn-outline-danger btn-sm">Cancel</button>
              </form>
          @endif
      </div>
  </div>

  @php
      $badge = [
          'pending'     => 'secondary',
          'confirmed'   => 'info',
          'checked_in'  => 'success',
          'checked_out' => 'dark',
          'cancelled'   => 'danger',
      ][$reservation->status] ?? 'secondary';
  @endphp

  <div class="row g-3">
      <div class="col-lg-8">
          <div class="card shadow-sm">
              <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                      <h5 class="mb-0">
                          {{ $reservation->room?->name ?: ('Room '.$reservation->room?->number) }}
                          <span class="text-muted small ms-1">({{ \Illuminate\Support\Str::title($reservation->room?->type) }})</span>
                      </h5>
                      <span class="badge bg-{{ $badge }}">{{ ucfirst(str_replace('_',' ', $reservation->status)) }}</span>
                  </div>
                  <div class="row small">
                      <div class="col-md-6">
                          <div><strong>Guest:</strong> {{ $reservation->user?->name ?? '—' }}</div>
                          <div><strong>Email:</strong> {{ $reservation->user?->email ?? '—' }}</div>
                          <div><strong>Source:</strong> {{ ucfirst(str_replace('_',' ',$reservation->source)) }}</div>
                      </div>
                      <div class="col-md-6">
                          <div><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($reservation->check_in)->timezone('Asia/Manila')->toFormattedDateString() }}</div>
                          <div><strong>Check-out:</strong> {{ \Carbon\Carbon::parse($reservation->check_out)->timezone('Asia/Manila')->toFormattedDateString() }}</div>
                          <div><strong>Guests:</strong> {{ (int) $reservation->guests_count }}</div>
                          @if(!is_null($reservation->total_price))
                              <div><strong>Total:</strong> ₱{{ number_format((float)$reservation->total_price, 2) }}</div>
                          @endif
                      </div>
                  </div>

                  @if($reservation->notes)
                      <hr>
                      <div class="small"><strong>Notes:</strong><br>{{ $reservation->notes }}</div>
                  @endif
              </div>
          </div>
      </div>

      <div class="col-lg-4">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <h6 class="fw-semibold mb-2">Quick Actions</h6>
                  <div class="d-grid gap-2">
                      @if(in_array($reservation->status, ['pending','confirmed']))
                          <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}" onsubmit="return confirm('Mark as Confirmed?');">
                              @csrf @method('PATCH')
                              <button class="btn btn-outline-primary btn-sm">Confirm</button>
                          </form>
                          <form method="POST" action="{{ route('admin.reservations.checkin', $reservation) }}" onsubmit="return confirm('Check in this reservation?');">
                              @csrf @method('PATCH')
                              <button class="btn btn-success btn-sm">Check-in</button>
                          </form>
                      @endif

                      @if($reservation->status === 'checked_in')
                          <form method="POST" action="{{ route('admin.reservations.checkout', $reservation) }}" onsubmit="return confirm('Check out this reservation?');">
                              @csrf @method('PATCH')
                              <button class="btn btn-dark btn-sm">Check-out</button>
                          </form>
                      @endif

                      @if($reservation->status !== 'checked_out')
                          <form method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}" onsubmit="return confirm('Cancel this reservation?');">
                              @csrf @method('PATCH')
                              <button class="btn btn-outline-danger btn-sm">Cancel</button>
                          </form>
                      @endif
                  </div>
              </div>
          </div>
      </div>
  </div>
@endsection
