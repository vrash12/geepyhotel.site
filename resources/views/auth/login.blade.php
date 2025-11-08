{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6 col-xxl-5">
      <div class="card shadow rounded-4 overflow-hidden">
        <div class="row g-0">
          {{-- Left banner (hidden on small) --}}
          <div class="col-lg-5 d-none d-lg-block position-relative bg-dark">
            <img
              src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=1200&auto=format&fit=crop"
              alt="Hotel room"
              class="position-absolute top-0 start-0 w-100 h-100"
              style="object-fit: cover;"
            >
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,.45)"></div>

            <div class="position-relative text-white p-4 d-flex flex-column justify-content-end h-100">
              <div class="mb-3">
                <div class="d-inline-flex align-items-center gap-2 fs-6 fw-semibold">
                  <span class="fs-4">🏨</span>
                  <span>{{ config('app.name', 'Geepy Hotel') }}</span>
                </div>
                <h1 class="h5 fw-semibold mt-2 mb-1">Welcome back</h1>
                <p class="text-white-75 small mb-0">Sign in to manage your reservations and bookings.</p>
              </div>
              <ul class="text-white-75 small mb-0">
                <li>View and modify upcoming stays</li>
                <li>Faster check-in with saved details</li>
                <li>Exclusive member offers</li>
              </ul>
            </div>
          </div>

          {{-- Right: form --}}
          <div class="col-lg-7">
            <div class="p-4 p-md-5">
              <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="text-decoration-none text-reset d-inline-flex align-items-center gap-2 fw-semibold">
                  <span class="fs-3">🏨</span>
                  <span>{{ config('app.name', 'Geepy Hotel') }}</span>
                </a>
                <h2 class="h4 fw-semibold mt-3 mb-1">Log in to your account</h2>
                <p class="text-muted small mb-0">
                  Don’t have one?
                  @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="link-primary">Create an account</a>
                  @endif
                </p>
              </div>

              {{-- Session Status --}}
              @if (session('status'))
                <div class="alert alert-success mb-4" role="alert">
                  {{ session('status') }}
                </div>
              @endif

              {{-- Errors Summary (optional) --}}
              @if ($errors->any())
                <div class="alert alert-danger">
                  <div class="fw-semibold mb-1">Please check your details:</div>
                  <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                      <li class="small">{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="you@example.com"
                  >
                  @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <div class="input-group">
                    <input
                      id="password"
                      type="password"
                      name="password"
                      required
                      autocomplete="current-password"
                      class="form-control @error('password') is-invalid @enderror"
                      placeholder="Your password"
                    >
                    <button class="btn btn-outline-secondary" type="button" id="togglePwd" aria-label="Show password">Show</button>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                  </div>
                </div>

                {{-- Remember me + Forgot --}}
                <div class="d-flex align-items-center justify-content-between mb-4">
                  <div class="form-check">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label class="form-check-label small" for="remember_me">Remember me</label>
                  </div>

                  @if (Route::has('password.request'))
                    <a class="small text-muted text-decoration-underline" href="{{ route('password.request') }}">
                      Forgot your password?
                    </a>
                  @endif
                </div>

                <div class="d-grid">
                  <button type="submit" class="btn btn-primary btn-lg">Log in</button>
                </div>
              </form>

              <p class="text-center text-muted small mt-4 mb-0">
                Secure login • Your data is protected
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  @push('scripts')
  <script>
    (function () {
      const btn = document.getElementById('togglePwd');
      const input = document.getElementById('password');
      if (!btn || !input) return;
      btn.addEventListener('click', function () {
        const isPwd = input.type === 'password';
        input.type = isPwd ? 'text' : 'password';
        btn.textContent = isPwd ? 'Hide' : 'Show';
        btn.setAttribute('aria-label', isPwd ? 'Hide password' : 'Show password');
      });
    })();
  </script>
  @endpush
@endsection
