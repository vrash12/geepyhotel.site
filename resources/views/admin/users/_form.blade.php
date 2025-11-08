{{-- resources/views/admin/users/_form.blade.php --}}
<form method="POST" action="{{ $route }}" class="card shadow-sm">
    @csrf
    @if(in_array($method, ['PUT','PATCH'])) @method($method) @endif

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $user->name ?? '') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $user->email ?? '') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    @foreach($roles as $r)
                        <option value="{{ $r }}" @selected(old('role', $user->role ?? 'guest') === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $user->phone ?? '') }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Date of birth</label>
                <input type="date" name="dob" class="form-control @error('dob') is-invalid @enderror"
                       value="{{ old('dob', optional($user->dob ?? null)->toDateString()) }}">
                @error('dob') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nationality</label>
                <input type="text" name="nationality" class="form-control @error('nationality') is-invalid @enderror"
                       value="{{ old('nationality', $user->nationality ?? '') }}">
                @error('nationality') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror"
                       value="{{ old('country', $user->country ?? '') }}">
                @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Address line 1</label>
                <input type="text" name="address_line1" class="form-control @error('address_line1') is-invalid @enderror"
                       value="{{ old('address_line1', $user->address_line1 ?? '') }}">
                @error('address_line1') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Address line 2 (optional)</label>
                <input type="text" name="address_line2" class="form-control @error('address_line2') is-invalid @enderror"
                       value="{{ old('address_line2', $user->address_line2 ?? '') }}">
                @error('address_line2') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                       value="{{ old('city', $user->city ?? '') }}">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">State/Province</label>
                <input type="text" name="state" class="form-control @error('state') is-invalid @enderror"
                       value="{{ old('state', $user->state ?? '') }}">
                @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Postal code</label>
                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror"
                       value="{{ old('postal_code', $user->postal_code ?? '') }}">
                @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">{{ $mode === 'create' ? 'Password' : 'New password (optional)' }}</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       @if($mode === 'create') required @endif>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if($mode !== 'create')
                    <div class="form-text">Leave blank to keep current password.</div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Confirm password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2">
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">{{ $mode === 'create' ? 'Create' : 'Save changes' }}</button>
    </div>
</form>
