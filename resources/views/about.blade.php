@extends('layouts.app')

@section('content')
    <div class="row g-4 align-items-start">
        <div class="col-lg-7">
            <h1 class="h3">About Geepy Hotel</h1>
            <p class="lead">Modern amenities, friendly staff, and a comfortable stay in the heart of the city.</p>
            <p>We’re migrating from a legacy PHP app to a clean Laravel setup. As we progress, this page will show real content and policies.</p>
            <a href="{{ route('rooms.index') }}" class="btn btn-primary mt-2">Explore Rooms</a>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Contact Us</h2>
                    <ul class="list-unstyled mb-3">
                        <li><strong>Email:</strong> <a href="mailto:info@geepy-hotel.test">info@geepy-hotel.test</a></li>
                        <li><strong>Phone:</strong> +63 900 000 0000</li>
                        <li><strong>Hours:</strong> 24/7 Front Desk</li>
                    </ul>
                    <form class="row g-2" onsubmit="return false;">
                        <div class="col-12">
                            <label class="form-label">Your Email</label>
                            <input type="email" class="form-control" placeholder="you@example.com" disabled>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="3" placeholder="How can we help?" disabled></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-secondary w-100" disabled>Send (coming soon)</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
