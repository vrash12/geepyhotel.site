{{-- resources/views/reception/reservations/index.blade.php --}}
@extends('layouts.app')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item active" aria-current="page">Reservations</li>
@endsection

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
      <div>
          <h1 class="h4 mb-1">Reservations</h1>
          <div class="text-muted">Front desk workspace</div>
      </div>

      <div class="d-flex gap-2">
          <form method="GET" class="d-flex gap-2">
              <input type="date" name="date" value="{{ request('date') }}" class="form-control" style="max-width: 170px;">
              <select name="status" class="form-select" style="max-width: 170px;">
                  <option value="">All statuses</option>
                  @foreach(['pending','confirmed','checked_in','checked_out','cancelled'] as $s)
                      <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                  @endforeach
              </select>
              <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Guest / email / room">
              <button class="btn btn-outline-secondary">Filter</button>
              @if(request()->hasAny(['status','q','date']))
                  <a href="{{ route('reception.reservations.index') }}" class="btn btn-outline-secondary">Reset</a>
              @endif
          </form>

          {{-- New walk-in quick action --}}
          <a href="{{ route('reception.walkins.create') }}" class="btn btn-primary">New Walk-in</a>
      </div>
  </div>

  @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="row g-3">
      @forelse($reservations as $r)
          <div class="col-md-6 col-xl-4">
              <div class="card shadow-sm h-100">
                  <div class="card-body">
                      <div class="d-flex justify-content-between align-items-start">
                          <h5 class="card-title mb-1">{{ $r->room?->name ?? ('Room '.$r->room?->number) }}</h5>
                          @php
                              $badge = [
                                  'pending'     => 'secondary',
                                  'confirmed'   => 'info',
                                  'checked_in'  => 'success',
                                  'checked_out' => 'dark',
                                  'cancelled'   => 'danger',
                              ][$r->status] ?? 'secondary';
                          @endphp
                          <span class="badge bg-{{ $badge }}">{{ ucfirst(str_replace('_',' ', $r->status)) }}</span>
                      </div>

                      <div class="text-muted small mb-2">Guest: {{ $r->user?->name ?? '—' }}</div>
                      <div class="small">
                          <div><strong>Check-in:</strong> {{ \Illuminate\Support\Carbon::parse($r->check_in)->timezone('Asia/Manila')->toFormattedDateString() }}</div>
                          <div><strong>Check-out:</strong> {{ \Illuminate\Support\Carbon::parse($r->check_out)->timezone('Asia/Manila')->toFormattedDateString() }}</div>
                          <div><strong>Guests:</strong> {{ (int) $r->guests_count }}</div>
                          @if(!is_null($r->total_price))
                              <div><strong>Total:</strong> ₱{{ number_format((float)$r->total_price, 2) }}</div>
                          @endif
                          @if($r->source)
                              <div class="text-muted"><em>Source:</em> {{ \Illuminate\Support\Str::headline($r->source) }}</div>
                          @endif
                      </div>
                  </div>

                  <div class="card-footer bg-white d-flex flex-wrap gap-2">
                      @if(in_array($r->status, ['pending','confirmed']))
                          <form method="POST" action="{{ route('reception.reservations.status', $r) }}"
                                onsubmit="return confirm('Mark as Confirmed?');">
                              @csrf @method('PATCH')
                              <input type="hidden" name="action" value="confirm">
                              <button class="btn btn-sm btn-outline-primary">Confirm</button>
                          </form>
                      @endif

                      @if(in_array($r->status, ['pending','confirmed']))
                          <form method="POST" action="{{ route('reception.reservations.status', $r) }}"
                                onsubmit="return confirm('Check in this reservation?');">
                              @csrf @method('PATCH')
                              <input type="hidden" name="action" value="check_in">
                              <button class="btn btn-sm btn-success">Check-in</button>
                          </form>
                      @endif

                      @if($r->status === 'checked_in')
                          <form method="POST" action="{{ route('reception.reservations.status', $r) }}"
                                onsubmit="return confirm('Check out this reservation?');">
                              @csrf @method('PATCH')
                              <input type="hidden" name="action" value="check_out">
                              <button class="btn btn-sm btn-dark">Check-out</button>
                          </form>
                      @endif

                      @if($r->status !== 'checked_out')
                          <form method="POST" action="{{ route('reception.reservations.status', $r) }}"
                                onsubmit="return confirm('Cancel this reservation?');">
                              @csrf @method('PATCH')
                              <input type="hidden" name="action" value="cancel">
                              <button class="btn btn-sm btn-outline-danger">Cancel</button>
                          </form>
                      @endif
                  </div>
              </div>
          </div>
      @empty
          <div class="col-12">
              <p class="text-center text-muted">No reservations found.</p>
          </div>
      @endforelse
  </div>

  <div class="mt-3">
      {{ $reservations->links() }}
  </div>
@endsection
