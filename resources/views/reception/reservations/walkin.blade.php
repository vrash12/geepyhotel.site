{{-- resources/views/reception/reservations/walkin.blade.php --}}
@extends('layouts.app')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('reception.reservations.index') }}">Reservations</a></li>
<li class="breadcrumb-item active" aria-current="page">New Walk-in</li>
@endsection

@section('content')
<div class="container py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-1">New Walk-in</h1>
            <div class="text-muted">Create and (optionally) check-in a guest on the spot</div>
        </div>
        <a href="{{ route('reception.reservations.index') }}" class="btn btn-outline-secondary">Back to list</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Please fix the following:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('reception.walkins.store') }}" class="row g-3">
        @csrf

        <div class="col-12">
            <h6 class="text-uppercase text-muted">Guest</h6>
            <hr class="mt-1 mb-2">
        </div>

        <div class="col-md-4">
            <label class="form-label">Full name <span class="text-danger">*</span></label>
            <input type="text" name="guest_name" class="form-control" required value="{{ old('guest_name') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="guest_email" class="form-control" required value="{{ old('guest_email') }}">
            <div class="form-text">If a user with this email exists, we’ll use that account.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Phone</label>
            <input type="text" name="guest_phone" class="form-control" value="{{ old('guest_phone') }}">
        </div>

        <div class="col-12 mt-3">
            <h6 class="text-uppercase text-muted">Stay</h6>
            <hr class="mt-1 mb-2">
        </div>

        <div class="col-md-3">
            <label class="form-label">Check-in <span class="text-danger">*</span></label>
            <input type="date" name="check_in" class="form-control" required value="{{ old('check_in', $defaults['check_in']) }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Check-out <span class="text-danger">*</span></label>
            <input type="date" name="check_out" class="form-control" required value="{{ old('check_out', $defaults['check_out']) }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">Guests <span class="text-danger">*</span></label>
            <input type="number" name="guests" min="1" class="form-control" required value="{{ old('guests', $defaults['guests']) }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status on save</label>
            <select name="status" class="form-select">
                <option value="checked_in" @selected(old('status', $defaults['status'])==='checked_in')>Checked-in (immediate)</option>
                <option value="confirmed"  @selected(old('status', $defaults['status'])==='confirmed')>Confirmed (arriving later)</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Room <span class="text-danger">*</span></label>
            <select name="room_id" class="form-select" required>
                <option value="">Select available room…</option>
                @foreach($rooms as $room)
                    @php
                        $label = trim('Room ' . ($room->number ?? '—') . ' • ' . ucfirst($room->type ?? 'room') . ' • ' . ($room->capacity ?? 1) . ' pax');
                    @endphp
                    <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $label }}</option>
                @endforeach
            </select>
            @if($rooms->isEmpty())
                <div class="form-text text-danger">No rooms available for the selected dates. Adjust dates and reload.</div>
            @else
                <div class="form-text">Only rooms with no overlapping stays are listed.</div>
            @endif
        </div>

        <div class="col-md-6">
            <label class="form-label">Notes</label>
            <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Optional notes (e.g., ID type, late arrival)">
        </div>

        <div class="col-12 mt-2">
            <button class="btn btn-primary">Create walk-in</button>
            <a href="{{ route('reception.reservations.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
@endsection
