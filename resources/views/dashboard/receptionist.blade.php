{{-- resources/views/dashboard/receptionist.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">Front Desk</h1>
          <div class="text-muted">Today: {{ $metrics['today'] ?? now('Asia/Manila')->toFormattedDateString() }}</div>
      </div>
      <div class="d-flex gap-2">
          <a href="{{ route('admin.reservations.index') }}" class="btn btn-primary">
              Manage Reservations
          </a>
          <a href="{{ route('reception.walkins.create') }}" class="btn btn-outline-primary">
              Add Walk-in
          </a>
      </div>
  </div>

  {{-- KPI cards --}}
  <div class="row g-3 mb-4">
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">Arrivals today</div>
                  <div class="display-6 fw-bold">{{ $metrics['arrivals_today'] ?? 0 }}</div>
                  <div class="small text-muted">
                      Pending: {{ $metrics['pending_arrivals'] ?? 0 }} · Confirmed: {{ $metrics['confirmed_arrivals'] ?? 0 }}
                      · Checked-in: {{ $metrics['checkedin_arrivals'] ?? 0 }}
                  </div>
              </div>
          </div>
      </div>
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">Departures due</div>
                  <div class="display-6 fw-bold">{{ $metrics['departures_today'] ?? 0 }}</div>
                  <div class="small text-muted">Checked-in guests scheduled to leave today</div>
              </div>
          </div>
      </div>
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">In-house</div>
                  <div class="display-6 fw-bold">{{ $metrics['in_house'] ?? 0 }}</div>
              </div>
          </div>
      </div>
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">Occupancy</div>
                  <div class="display-6 fw-bold">{{ $metrics['occupancy_rate'] ?? 0 }}%</div>
              </div>
          </div>
      </div>
  </div>

  <div class="row g-4">
      {{-- Arrivals list --}}
      <div class="col-lg-6">
          <div class="card shadow-sm h-100">
              <div class="card-header bg-white fw-semibold">Today’s Arrivals</div>
              <div class="card-body p-0">
                  <div class="list-group list-group-flush">
                      @forelse($arrivals as $r)
                          <div class="list-group-item d-flex justify-content-between">
                              <div>
                                  <div class="fw-semibold">{{ $r->user?->name ?? 'Guest' }}</div>
                                  <div class="small text-muted">
                                      {{ \Illuminate\Support\Str::title($r->room?->type) }} · Room {{ $r->room?->number }}
                                  </div>
                              </div>
                              <div class="text-end">
                                  @php
                                      $badge = [
                                          'pending'    => 'secondary',
                                          'confirmed'  => 'info',
                                          'checked_in' => 'success',
                                      ][$r->status] ?? 'secondary';
                                  @endphp
                                  <span class="badge bg-{{ $badge }}">{{ ucfirst(str_replace('_',' ', $r->status)) }}</span>
                              </div>
                          </div>
                      @empty
                          <div class="list-group-item text-center text-muted">No arrivals today.</div>
                      @endforelse
                  </div>
              </div>
          </div>
      </div>

      {{-- Departures due list --}}
      <div class="col-lg-6">
          <div class="card shadow-sm h-100">
              <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                  <span>Today’s Departures (due)</span>
                  @if(isset($departuresDone) && $departuresDone->count())
                      <span class="badge text-bg-light">Already checked-out: {{ $departuresDone->count() }}</span>
                  @endif
              </div>
              <div class="card-body p-0">
                  <div class="list-group list-group-flush">
                      @forelse($departures as $r)
                          <div class="list-group-item d-flex justify-content-between">
                              <div>
                                  <div class="fw-semibold">{{ $r->user?->name ?? 'Guest' }}</div>
                                  <div class="small text-muted">
                                      {{ \Illuminate\Support\Str::title($r->room?->type) }} · Room {{ $r->room?->number }}
                                  </div>
                              </div>
                              <div class="text-end">
                                  <span class="badge bg-dark">Checkout due</span>
                              </div>
                          </div>
                      @empty
                          <div class="list-group-item text-center text-muted">No departures due today.</div>
                      @endforelse
                  </div>
              </div>
          </div>
      </div>
  </div>

  <div class="mt-4">
      <a href="{{ route('admin.reservations.index', ['status'=>'pending']) }}" class="btn btn-outline-secondary me-2">Pending</a>
      <a href="{{ route('admin.reservations.index', ['status'=>'confirmed']) }}" class="btn btn-outline-secondary me-2">Confirmed</a>
      <a href="{{ route('admin.reservations.index', ['status'=>'checked_in']) }}" class="btn btn-outline-secondary">In-house</a>
      <a href="{{ route('reception.walkins.create') }}" class="btn btn-primary ms-2">Add Walk-in</a>
  </div>
@endsection
