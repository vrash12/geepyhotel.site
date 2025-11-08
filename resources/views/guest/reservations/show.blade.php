{{-- resources/views/guest/reservations/show.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $r = $reservation;
    $room   = $r->room;
    $nights = \Carbon\Carbon::parse($r->check_in)->diffInDays(\Carbon\Carbon::parse($r->check_out));

    $statusClass = [
        'pending'     => 'bg-warning text-dark',
        'confirmed'   => 'bg-success',
        'checked_in'  => 'bg-primary',
        'checked_out' => 'bg-secondary',
        'cancelled'   => 'bg-danger',
    ][$r->status] ?? 'bg-light';

    $mainPhoto = $room?->main_photo_url;
@endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1">Reservation #{{ $r->id }}</h1>
        <div class="text-muted">
            {{ \Carbon\Carbon::parse($r->check_in)->isoFormat('MMM D') }}
            – {{ \Carbon\Carbon::parse($r->check_out)->isoFormat('MMM D, YYYY') }}
            • {{ $nights }} night{{ $nights === 1 ? '' : 's' }}
        </div>
    </div>
    <span class="badge {{ $statusClass }} px-3 py-2">{{ ucfirst(str_replace('_',' ', $r->status)) }}</span>
</div>

<div class="row g-4">
    {{-- LEFT: details + payments --}}
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong>Booking details</strong>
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
                            @if(!is_null($room?->rate))
                                <div class="mt-2">
                                    <span class="text-muted small">Base rate</span>
                                    <div class="fw-semibold">₱{{ number_format((float) $room->rate, 2) }} <span class="text-muted small">/ night</span></div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="text-muted small">Dates</div>
                            <div class="fw-semibold">
                                {{ \Carbon\Carbon::parse($r->check_in)->isoFormat('MMM D, YYYY') }}
                                – {{ \Carbon\Carbon::parse($r->check_out)->isoFormat('MMM D, YYYY') }}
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
                          $nightly = (float)($room->rate ?? 0);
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
            </div>
        </div>
    </div>
</div>
@endsection
