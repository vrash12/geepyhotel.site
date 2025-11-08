{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    use Illuminate\Contracts\Auth\MustVerifyEmail;

    $user = auth()->user();
    $isVerifiable = $user instanceof MustVerifyEmail;
    $isVerified   = $user?->hasVerifiedEmail();
@endphp

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1">My Profile</h1>
        <div class="text-muted">Manage your info, security, and account preferences</div>
    </div>
</div>

<div class="row g-4">
    <!-- LEFT: Profile + Security -->
    <div class="col-lg-8">
        {{-- Profile Information --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Profile Information</strong>
                @if($isVerifiable)
                    @if($isVerified)
                        <span class="badge bg-success">Email verified</span>
                    @else
                        <span class="badge bg-warning text-dark">Email unverified</span>
                    @endif
                @endif
            </div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if($isVerifiable && ! $isVerified)
                                <div class="form-text">
                                    Your email is not verified.
                                    @if (Route::has('verification.send'))
                                        <button form="send-verification" class="btn btn-link p-0 align-baseline">Click here to re-send verification</button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-end">
                    <button class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Save changes
                    </button>
                </div>
            </form>

            @if (Route::has('verification.send'))
                <form id="send-verification" method="POST" action="{{ route('verification.send') }}" class="d-none">
                    @csrf
                </form>
            @endif
        </div>

        {{-- Security (Change Password) --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong>Security</strong>
                <div class="small text-muted">Use a long, random password to keep your account secure</div>
            </div>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PATCH')

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6"></div>

                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex justify-content-end">
                    <button class="btn btn-primary">
                        <i class="bi bi-shield-lock me-1"></i> Update password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RIGHT: Avatar + Danger zone -->
    <div class="col-lg-4">
        {{-- Avatar / quick info (placeholder, extend later) --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-light border me-3 d-flex align-items-center justify-content-center" style="width:64px;height:64px;">
                    <i class="bi bi-person fs-3 text-secondary"></i>
                </div>
                <div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <div class="text-muted small">{{ $user->email }}</div>
                    <span class="badge bg-secondary mt-2 text-capitalize">{{ $user->role ?? 'guest' }}</span>
                </div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-white">
                <strong class="text-danger">Danger Zone</strong>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Deleting your account removes your data and reservations (where allowed).
                    This action cannot be undone.
                </p>
                <button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#confirmDelete">
                    <i class="bi bi-trash me-1"></i> Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Delete modal --}}
<div class="modal fade" id="confirmDelete" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content">
        @csrf
        @method('DELETE')
        <div class="modal-header">
            <h5 class="modal-title" id="confirmDeleteLabel">Delete Account</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p class="mb-3">Please confirm your password to continue.</p>
            <input type="password" name="password"
                   class="form-control @error('password','delete') is-invalid @enderror"
                   placeholder="Current password" required>
            @error('password','delete') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-danger">Delete</button>
        </div>
    </form>
  </div>
</div>
@endsection
