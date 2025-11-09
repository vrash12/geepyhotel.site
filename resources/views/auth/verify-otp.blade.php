@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h1 class="h4 mb-2">Verify your email</h1>
        <p class="text-muted mb-4">
          We sent a 6-digit code to <strong>{{ $user->email }}</strong>. Enter it below to finish creating your account.
        </p>

        @if (session('status'))
          <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @error('resend')
          <div class="alert alert-warning">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('auth.verify.process') }}" class="mb-3">
          @csrf
          <div class="mb-3">
            <label for="code" class="form-label">Verification code</label>
            <input type="text"
                   inputmode="numeric"
                   pattern="[0-9]*"
                   maxlength="6"
                   class="form-control @error('code') is-invalid @enderror"
                   id="code" name="code"
                   placeholder="123456"
                   value="{{ old('code') }}"
                   required>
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
      </div>
    </div>
  </div>
</div>
@endsection
