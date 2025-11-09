@extends('layouts.app')

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-xl-10">
      <div class="row g-0 shadow rounded-4 overflow-hidden">

        {{-- Left: hotel hero --}}
        <div class="col-lg-6 d-none d-lg-flex position-relative bg-dark">
          <img
            src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=1860&auto=format&fit=crop"
            alt="Hotel lobby"
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
            style="object-fit: cover;"
          >
          <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,.45)"></div>

          <div class="position-relative text-white p-5 d-flex flex-column justify-content-end w-100">
            <div class="mb-4">
              <div class="d-inline-flex align-items-center gap-2 fs-5 fw-semibold">
                <span class="fs-3">🏨</span>
                <span>{{ config('app.name', 'Geepy Hotel') }}</span>
              </div>
              <h1 class="mt-3 h3 fw-semibold">Welcome to your next stay</h1>
              <p class="text-white-75 mb-0">
                Create your account to book rooms, manage reservations, and enjoy exclusive member perks.
              </p>
            </div>

            <div class="row row-cols-2 gy-2 text-white-75 small mb-4">
              <div class="col d-flex align-items-center gap-2"><span>🛏️</span> Premium bedding</div>
              <div class="col d-flex align-items-center gap-2"><span>📶</span> Fast Wi-Fi</div>
              <div class="col d-flex align-items-center gap-2"><span>🥐</span> Breakfast options</div>
              <div class="col d-flex align-items-center gap-2"><span>🕒</span> 24/7 front desk</div>
              <div class="col d-flex align-items-center gap-2"><span>🏊</span> Pool & gym</div>
              <div class="col d-flex align-items-center gap-2"><span>🅿️</span> Free parking</div>
            </div>

            <div class="text-white-50 small">
              📞 +63 2 1234 5678 · ✉️ reservations@geepyhotel.test
            </div>
          </div>
        </div>

        {{-- Right: form or OTP --}}
        <div class="col-lg-6 bg-white">
          <div class="p-4 p-md-5">

            {{-- Brand / heading --}}
            <div class="text-center mb-4">
              <a href="{{ url('/') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-2 fw-semibold">
                <span class="fs-3">🏨</span>
                <span>{{ config('app.name', 'Geepy Hotel') }}</span>
              </a>

              @if(!empty($pendingUser))
                <h2 class="h4 fw-semibold mt-3 mb-1">Verify your email</h2>
                <p class="text-muted small mb-0">
                  We sent a 6-digit code to <span class="fw-semibold">{{ $pendingUser->email }}</span>. Enter it below to finish creating your account.
                </p>
              @else
                <h2 class="h4 fw-semibold mt-3 mb-1">Create your account</h2>
                <p class="text-muted small mb-0">
                  You’ll be registered as a <span class="fw-semibold">guest</span>. Already have one?
                  <a href="{{ route('login') }}" class="link-primary">Log in</a>
                </p>
              @endif
            </div>

            {{-- Global flash --}}
            @if (session('status'))
              <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            {{-- Errors summary --}}
            @if ($errors->any())
              <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Please fix the following:</div>
                <ul class="mb-0 ps-3">
                  @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            @if(!empty($pendingUser))
              {{-- OTP VERIFY BOX --}}
              <form method="POST" action="{{ route('auth.verify.process') }}" class="mb-3">
                @csrf
                <div class="mb-3">
                  <label for="code" class="form-label">Verification code</label>
                  <input
                    id="code"
                    name="code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="6"
                    class="form-control @error('code') is-invalid @enderror"
                    placeholder="123456"
                    required
                    autofocus
                  >
                  @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">Verify</button>
              </form>

              <form method="POST" action="{{ route('auth.verify.resend') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary w-100">Resend code</button>
              </form>

              <p class="text-muted small mt-3 mb-0">
                Code expires in 10 minutes. You can resend after 60 seconds.
              </p>

              <div class="text-center mt-3">
                <a class="small text-muted text-decoration-underline" href="{{ route('login') }}">
                  Already verified? Log in
                </a>
              </div>

            @else
              {{-- ORIGINAL REGISTRATION FORM --}}
              <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                {{-- default role --}}
                <input type="hidden" name="role" value="guest">

                {{-- Name --}}
                <div class="mb-3">
                  <label for="name" class="form-label">Full name</label>
                  <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    autofocus
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Juan Dela Cruz"
                  >
                  @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                  <label for="email" class="form-label">Email address</label>
                  <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="you@example.com"
                  >
                  @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="At least 8 characters"
                  >
                  @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  <div class="form-text">Use at least 8 characters.</div>
                </div>

                {{-- Confirm Password --}}
                <div class="mb-4">
                  <label for="password_confirmation" class="form-label">Confirm password</label>
                  <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                  >
                  @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Terms --}}
                <div class="form-check mb-4">
                  <input class="form-check-input" type="checkbox" value="1" id="terms" required>
                  <label class="form-check-label small text-muted" for="terms">
                    I agree to the <a href="#" class="link-primary">Terms</a> and
                    <a href="#" class="link-primary">Privacy Policy</a>.
                  </label>
                </div>

                <div class="d-flex align-items-center justify-content-between">
                  <a class="small text-muted text-decoration-underline" href="{{ route('login') }}">
                    Already registered?
                  </a>
                  <button type="submit" class="btn btn-primary px-4">
                    Create account
                  </button>
                </div>
              </form>

              <p class="text-center text-muted small mt-4 mb-0">
                By creating an account you’ll be able to book faster, track reservations, and receive special offers.
              </p>
            @endif

          </div>
        </div>

      </div>
    </div>
  </div>
@endsection
