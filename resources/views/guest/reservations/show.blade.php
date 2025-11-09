{{-- resources/views/guest/reservations/show.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    use Carbon\Carbon;

    $r = $reservation;
    $room   = $r->room;
    $nights = Carbon::parse($r->check_in)->diffInDays(Carbon::parse($r->check_out));

    $statusClass = [
        'pending'     => 'bg-warning text-dark',
        'confirmed'   => 'bg-success',
        'checked_in'  => 'bg-primary',
        'checked_out' => 'bg-secondary',
        'cancelled'   => 'bg-danger',
    ][$r->status] ?? 'bg-light';

    $mainPhoto = $room?->main_photo_url;

    $checkedOut   = $r->status === 'checked_out';
    $hasFeedback  = (bool) $r->feedback;
@endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1">Reservation #{{ $r->id }}</h1>
        <div class="text-muted">
            {{ Carbon::parse($r->check_in)->isoFormat('MMM D') }}
            – {{ Carbon::parse($r->check_out)->isoFormat('MMM D, YYYY') }}
            • {{ $nights }} night{{ $nights === 1 ? '' : 's' }}
        </div>
    </div>
    <span class="badge {{ $statusClass }} px-3 py-2">{{ ucfirst(str_replace('_',' ', $r->status)) }}</span>
</div>

{{-- Post-stay Feedback CTA / Summary --}}
@if ($checkedOut && ! $hasFeedback)
    <div class="alert alert-success d-flex align-items-center justify-content-between">
        <div>
            <strong>Thanks for staying!</strong>
            You checked out on
            {{ Carbon::parse($r->check_out)->timezone('Asia/Manila')->toFormattedDateString() }}.
            We’d love your feedback.
        </div>
        @can('create', [\App\Models\Feedback::class, $r])
            <a class="btn btn-outline-dark ms-3"
               href="{{ route('guest.reservations.feedback.create', $r) }}">
               Leave feedback
            </a>
        @endcan
    </div>
@elseif($hasFeedback)
    <div id="feedback" class="alert alert-light d-flex align-items-center justify-content-between">
        <div>
            <span class="badge bg-success">{{ $r->feedback->rating }}★</span>
            <span class="ms-2">{{ $r->feedback->recommend ? 'Recommended' : 'Not recommended' }}</span>
            @if($r->feedback->comments)
                <span class="ms-2 text-muted">“{{ \Illuminate\Support\Str::limit($r->feedback->comments, 120) }}”</span>
            @endif
        </div>
        <span class="text-muted small">Submitted {{ $r->feedback->created_at?->timezone('Asia/Manila')->diffForHumans() }}</span>
    </div>
@endif

<div class="row g-4">
    {{-- LEFT: details + payments --}}
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                <strong>Booking details</strong>
                @if ($checkedOut && ! $hasFeedback)
                    @can('create', [\App\Models\Feedback::class, $r])
                        <a class="btn btn-sm btn-outline-primary"
                           href="{{ route('guest.reservations.feedback.create', $r) }}">
                            Leave feedback
                        </a>
                    @endcan
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Guest</div>
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="small text-muted">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Room</div>
                            <div class="fw-semibold">
                                {{ $room?->name ?: $room?->number ?: '—' }}
                            </div>
                            <div class="small text-muted">
                                {{ $room?->type ? ucfirst($room->type) : 'Room' }} • up to {{ (int)($room?->capacity ?? 1) }} guests
                            </div>
                            @if(!is_null($room?->rate ?? $room?->price_per_night))
                                @php
                                    $base = (float)($room->rate ?? $room->price_per_night ?? 0);
                                @endphp
                                @if($base)
                                    <div class="mt-2">
                                        <span class="text-muted small">Base rate</span>
                                        <div class="fw-semibold">₱{{ number_format($base, 2) }} <span class="text-muted small">/ night</span></div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Dates</div>
                            <div class="fw-semibold">
                                {{ Carbon::parse($r->check_in)->isoFormat('MMM D, YYYY') }}
                                – {{ Carbon::parse($r->check_out)->isoFormat('MMM D, YYYY') }}
                            </div>
                            <div class="small text-muted">{{ $nights }} night{{ $nights === 1 ? '' : 's' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Guests</div>
                            <div class="fw-semibold">{{ (int) $r->guests_count }}</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Notes</div>
                            <div class="fw-semibold">{{ $r->notes ?: '—' }}</div>
                        </div>
                    </div>

                    @if($hasFeedback)
                        <div class="col-12">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-muted small">Your Feedback</div>
                                    <span class="badge bg-success">{{ $r->feedback->rating }}★</span>
                                </div>
                                <div class="mt-2">
                                    <div class="small">
                                        <strong>Recommend:</strong> {{ $r->feedback->recommend ? 'Yes' : 'No' }}
                                    </div>
                                    <div class="small">
                                        @if($r->feedback->cleanliness)<span class="me-3">Cleanliness: {{ $r->feedback->cleanliness }}</span>@endif
                                        @if($r->feedback->staff)<span class="me-3">Staff: {{ $r->feedback->staff }}</span>@endif
                                        @if($r->feedback->comfort)<span class="me-3">Comfort: {{ $r->feedback->comfort }}</span>@endif
                                    </div>
                                    @if($r->feedback->comments)
                                        <div class="mt-2">{{ $r->feedback->comments }}</div>
                                    @endif
                                    <div class="text-muted small mt-2">
                                        Submitted {{ $r->feedback->created_at?->timezone('Asia/Manila')->toDayDateTimeString() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
                <div class="text-muted">Created {{ $r->created_at?->timezone('Asia/Manila')->diffForHumans() }}</div>
                <div class="fw-semibold">Total: ₱{{ number_format((float) $r->total_price, 2) }}</div>
            </div>
        </div>

        {{-- Payments block (your partial) --}}
        @include('guest.reservations._payments', ['reservation' => $reservation])
    </div>

    {{-- RIGHT: photo + quick summary --}}
    <div class="col-lg-4">
        <div class="card shadow-sm position-sticky" style="top: 84px;">
            @if($mainPhoto)
                <img src="{{ $mainPhoto }}" alt="Room photo" class="card-img-top" style="height: 220px; object-fit: cover;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px;">
                    <span class="text-muted small">No image</span>
                </div>
            @endif
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="text-muted">Rate x Nights</div>
                    <div class="fw-semibold">
                        @php
                          $nightly = (float)($room->rate ?? $room->price_per_night ?? 0);
                          $est = $nightly * $nights;
                        @endphp
                        {{ $nightly ? '₱' . number_format($nightly, 2) . ' × ' . $nights : '—' }}
                    </div>
                </div>
                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                    <div class="fw-semibold">Total (final)</div>
                    <div class="fw-bold">₱{{ number_format((float) $r->total_price, 2) }}</div>
                </div>
                <div class="small text-muted mt-2">
                    Final total already includes seasonal/override pricing where applicable.
                </div>

                @if ($checkedOut && ! $hasFeedback)
                    @can('create', [\App\Models\Feedback::class, $r])
                        <a class="btn btn-dark w-100 mt-3"
                           href="{{ route('guest.reservations.feedback.create', $r) }}">
                           Leave feedback
                        </a>
                    @endcan
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
