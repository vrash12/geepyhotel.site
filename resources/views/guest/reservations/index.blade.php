{{-- resources/views/guest/reservations/index.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">My Reservations</h1>
          <div class="text-muted">Your bookings at {{ config('app.name', 'Geepy Hotel') }}</div>
      </div>
      <a href="{{ route('guest.reservations.create') }}" class="btn btn-primary">New Reservation</a>
  </div>

  <div class="card shadow-sm">
      <div class="card-body p-0">
          <div class="table-responsive">
              <table class="table align-middle mb-0">
                  <thead class="table-light">
                      <tr>
                          <th>Room</th>
                          <th>Dates</th>
                          <th>Guests</th>
                          <th class="text-end">Total</th>
                          <th class="text-end">Status</th>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse($reservations as $r)
                          <tr>
                              <td>
                                  <div class="fw-medium">
                                      {{ $r->room->name ?? $r->room->number ?? '—' }}
                                  </div>
                                  <div class="text-muted small">{{ ucfirst($r->room->type ?? 'room') }}</div>
                              </td>
                              <td>
                                  <div>{{ \Carbon\Carbon::parse($r->check_in)->isoFormat('MMM D') }}
                                      — {{ \Carbon\Carbon::parse($r->check_out)->isoFormat('MMM D, YYYY') }}</div>
                                  <div class="text-muted small">
                                      @php($n = \Carbon\Carbon::parse($r->check_in)->diffInDays(\Carbon\Carbon::parse($r->check_out)))
                                      {{ $n }} night{{ $n === 1 ? '' : 's' }}
                                  </div>
                              </td>
                              <td>{{ (int) $r->guests_count }}</td>
                              <td class="text-end">₱{{ number_format((float) $r->total_price, 2) }}</td>
                              <td class="text-end">
                                  <span class="badge {{
                                      [
                                          'pending'     => 'bg-warning text-dark',
                                          'confirmed'   => 'bg-success',
                                          'checked_in'  => 'bg-primary',
                                          'checked_out' => 'bg-secondary',
                                          'cancelled'   => 'bg-danger',
                                      ][$r->status] ?? 'bg-light'
                                  }}">
                                      {{ ucfirst(str_replace('_',' ', $r->status)) }}
                                  </span>
                              </td>
                              <td class="text-end">
                                  <a class="btn btn-sm btn-outline-secondary" href="{{ route('guest.reservations.show', $r) }}">View</a>
                              </td>
                          </tr>
                      @empty
                          <tr><td colspan="6" class="text-center text-muted p-4">No reservations yet.</td></tr>
                      @endforelse
                  </tbody>
              </table>
          </div>
      </div>

      @if(method_exists($reservations, 'links'))
      <div class="card-footer bg-white">
          {{ $reservations->links() }}
      </div>
      @endif
  </div>
@endsection
