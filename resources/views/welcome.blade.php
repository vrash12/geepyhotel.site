<!-- resources/views/welcome.blade.php -->
@extends('layouts.app')

@push('styles')
<style>
    .hero {
        position: relative;
        border-radius: 1rem;
        overflow: hidden;
        min-height: 480px;
        background:
          linear-gradient(180deg, rgba(0,0,0,.45), rgba(0,0,0,.15)),
          url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=1600&auto=format&fit=crop') center/cover no-repeat;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        color: #fff;
        padding: 4rem 3rem;
    }
    .hero .badge {
        backdrop-filter: blur(4px);
        background: rgba(255,255,255,.2);
        border: 1px solid rgba(255,255,255,.35);
    }
    .search-card {
        margin-top: -64px;
        border-radius: 1rem;
    }
    .amenities i, .amenities span.emoji {
        font-size: 1.15rem;
        line-height: 1;
    }
    .amenity-badge {
        border: 1px solid rgba(0,0,0,.075);
        background: #fff;
        border-radius: 50rem;
        padding: .5rem .9rem;
        box-shadow: 0 1px 2px rgba(0,0,0,.05);
    }
    .room-card img {
        height: 160px;
        object-fit: cover;
        border-top-left-radius: .5rem;
        border-top-right-radius: .5rem;
    }
    .quote {
        position: relative;
        padding-left: 2.25rem;
    }
    .quote::before {
        content: "“";
        position: absolute;
        left: .5rem; top: -.5rem;
        font-size: 3rem; opacity: .15; line-height: 1;
    }
    .map-embed {
        width: 100%; height: 280px; border: 0; border-radius: .75rem;
        filter: grayscale(10%) contrast(95%);
    }
</style>
@endpush

@section('content')
@php
    $roomsUrl = \Illuminate\Support\Facades\Route::has('rooms.index') ? route('rooms.index') : url('/rooms');
    $bookUrl = auth()->check() && (auth()->user()->role === 'guest')
        ? route('guest.reservations.create')
        : (\Illuminate\Support\Facades\Route::has('login') ? route('login') : $roomsUrl);
@endphp

<!-- Hero -->
<section class="hero mb-5 shadow-sm">
    <div class="hero-content container">
        <span class="badge text-white mb-3">Welcome to {{ config('app.name', 'Geepy Hotel') }}</span>
        <h1 class="display-5 fw-bold mb-3">Your Manila getaway starts here</h1>
        <p class="fs-5 mb-4 col-lg-7">
            Thoughtfully designed rooms, warm service, and a perfect city location.
            Book in minutes and enjoy a seamless stay.
        </p>
        <div class="d-flex gap-2">
            <a href="{{ $roomsUrl }}" class="btn btn-primary btn-lg">Explore Rooms</a>
            <a href="{{ $bookUrl }}" class="btn btn-outline-light btn-lg">Book Now</a>
        </div>
    </div>
</section>

<!-- Quick booking widget -->
<div class="container">
    <div class="card search-card shadow-lg border-0">
        <div class="card-body p-3 p-lg-4">
            <form class="row g-3 align-items-end" action="{{ $roomsUrl }}" method="GET">
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold">Check-in</label>
                    <input type="date" class="form-control" name="check_in" min="{{ now('Asia/Manila')->toDateString() }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold">Check-out</label>
                    <input type="date" class="form-control" name="check_out" min="{{ now('Asia/Manila')->addDay()->toDateString() }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold">Guests</label>
                    <input type="number" class="form-control" name="guests" min="1" value="2">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold">Room Type</label>
                    <select class="form-select" name="type">
                        <option value="">Any</option>
                        <option value="standard">Standard</option>
                        <option value="deluxe">Deluxe</option>
                        <option value="suite">Suite</option>
                    </select>
                </div>
                <div class="col-12 col-md-1 d-grid">
                    <button class="btn btn-primary btn-lg">Search</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Amenities strip -->
<div class="container my-5">
    <div class="d-flex flex-wrap gap-2 amenities justify-content-center">
        <span class="amenity-badge"><span class="emoji">📶</span> Fast Wi-Fi</span>
        <span class="amenity-badge"><span class="emoji">🥐</span> Free Breakfast</span>
        <span class="amenity-badge"><span class="emoji">🏊‍♂️</span> Pool Access</span>
        <span class="amenity-badge"><span class="emoji">🧼</span> Daily Housekeeping</span>
        <span class="amenity-badge"><span class="emoji">🅿️</span> On-site Parking</span>
        <span class="amenity-badge"><span class="emoji">🕒</span> 24/7 Front Desk</span>
    </div>
</div>

<!-- Highlights / Room types -->
<div class="container">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm room-card">
                <img src="https://images.unsplash.com/photo-1551776235-dde6d4829808?q=80&w=1200&auto=format&fit=crop" alt="Standard Room" class="w-100">
                <div class="card-body">
                    <h5 class="card-title mb-1">Standard</h5>
                    <p class="text-muted small mb-2">Cozy comfort for quick city breaks.</p>
                    <a class="stretched-link" href="{{ $roomsUrl }}?type=standard">Browse standard rooms</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm room-card">
                <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1200&auto=format&fit=crop" alt="Deluxe Room" class="w-100">
                <div class="card-body">
                    <h5 class="card-title mb-1">Deluxe</h5>
                    <p class="text-muted small mb-2">Extra space and elevated amenities.</p>
                    <a class="stretched-link" href="{{ $roomsUrl }}?type=deluxe">Browse deluxe rooms</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm room-card">
                <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1200&auto=format&fit=crop" alt="Suite" class="w-100">
                <div class="card-body">
                    <h5 class="card-title mb-1">Suite</h5>
                    <p class="text-muted small mb-2">Separate lounge for longer stays.</p>
                    <a class="stretched-link" href="{{ $roomsUrl }}?type=suite">Browse suites</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Why book with us -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2 fs-3">🛎️</div>
                    <h5 class="card-title">Friendly, local service</h5>
                    <p class="card-text text-muted">A dedicated team ready to help with tips, transport, and anything you need.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2 fs-3">🧳</div>
                    <h5 class="card-title">Seamless check-in</h5>
                    <p class="card-text text-muted">Fast, flexible arrivals — we keep things simple so you relax sooner.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-2 fs-3">📍</div>
                    <h5 class="card-title">Prime location</h5>
                    <p class="card-text text-muted">Close to business hubs, shopping, and culture — perfect for any trip.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="quote">
                        <p class="mb-2">Rooms were spotless and the breakfast was a great start to our day. Staff were amazing!</p>
                        <div class="text-muted small">— Maria D., Cebu</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="quote">
                        <p class="mb-2">Booked last minute and check-in took minutes. Wi-Fi was fast for my calls.</p>
                        <div class="text-muted small">— Kenji S., Tokyo</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="my-5">

<!-- Location & contact -->
<div class="container">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <h3 class="mb-3">Find us in Manila</h3>
            <p class="text-muted mb-3">
                {{ config('app.name', 'Geepy Hotel') }} sits near key transport lines and popular attractions.
                Reach out anytime — we’re happy to help plan your stay.
            </p>
            <div class="d-flex gap-3">
                <a href="{{ $bookUrl }}" class="btn btn-primary">Book your stay</a>
                <a href="{{ url('/about') }}" class="btn btn-outline-secondary">About &amp; Contact</a>
            </div>
        </div>
        <div class="col-lg-6">
            <iframe
                class="map-embed"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30891.64401366061!2d120.973!3d14.5995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397ca0d6c9b62c1%3A0xf9c9e66f0b!2sManila!5e0!3m2!1sen!2sPH!4v1689150000000">
            </iframe>
        </div>
    </div>
</div>
@endsection
