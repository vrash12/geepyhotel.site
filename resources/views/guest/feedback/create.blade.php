@extends('layouts.guest')

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-1">Leave Feedback</h1>
    <p class="text-muted mb-4">
        Reservation #{{ $reservation->id }} • Room {{ $reservation->room->number }}
        • Checked out: {{ optional($reservation->check_out)->timezone('Asia/Manila')->format('M j, Y') }}
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">Please fix the following:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('guest.reservations.feedback.store', $reservation) }}" class="row g-3">
        @csrf

        <div class="col-12 col-md-4">
            <label class="form-label">Overall rating <span class="text-danger">*</span></label>
            <input type="number" name="rating" min="1" max="5" required
                   value="{{ old('rating', 5) }}" class="form-control">
            <div class="form-text">1 = poor, 5 = excellent</div>
        </div>

        <div class="col-12">
            <label class="form-label">Would you recommend us?</label>
            <div class="form-check form-switch">
                <input type="hidden" name="recommend" value="0">
                <input class="form-check-input" type="checkbox" id="recommendSwitch" name="recommend" value="1"
                       {{ old('recommend', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="recommendSwitch">Yes, I recommend this hotel</label>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <label class="form-label">Cleanliness</label>
            <input type="number" name="cleanliness" min="1" max="5" value="{{ old('cleanliness') }}" class="form-control">
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label">Staff</label>
            <input type="number" name="staff" min="1" max="5" value="{{ old('staff') }}" class="form-control">
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label">Comfort</label>
            <input type="number" name="comfort" min="1" max="5" value="{{ old('comfort') }}" class="form-control">
        </div>

        <div class="col-12">
            <label class="form-label">Comments</label>
            <textarea name="comments" rows="4" class="form-control" placeholder="Tell us anything else…">{{ old('comments') }}</textarea>
        </div>

        <div class="col-12">
            <button class="btn btn-primary">Submit feedback</button>
            <a href="{{ route('guest.reservations.show', $reservation) }}" class="btn btn-outline-secondary ms-2">Back</a>
        </div>
    </form>
</div>
@endsection
