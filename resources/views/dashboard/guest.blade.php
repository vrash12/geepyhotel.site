{{-- resources/views/dashboard/guest.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">Welcome back!</h1>
          <div class="text-muted">Manage your bookings with ease.</div>
      </div>
      <a href="{{ route('guest.reservations.create') }}" class="btn btn-primary">Book a Room</a>
  </div>

  <div class="card shadow-sm">
      <div class="card-body">
          <p class="mb-3 text-muted">View, create, and track reservations.</p>
          <a class="btn btn-outline-secondary" href="{{ route('guest.reservations.index') }}">My Reservations</a>
      </div>
  </div>
@endsection
