{{-- resources/views/admin/rooms/_form.blade.php --}}
<form method="POST" action="{{ $route }}" enctype="multipart/form-data" class="card shadow-sm">
    @csrf
    @if(in_array($method, ['PUT','PATCH'])) @method($method) @endif

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Please fix the following:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Room number</label>
                <input type="text" name="number" class="form-control @error('number') is-invalid @enderror"
                       value="{{ old('number', $room->number) }}" required>
                @error('number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Name (optional)</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $room->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Type</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    @foreach(\App\Models\Room::TYPES as $t)
                        <option value="{{ $t }}" @selected(old('type', $room->type) === $t)>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Capacity</label>
                <input type="number" name="capacity" min="1" class="form-control @error('capacity') is-invalid @enderror"
                       value="{{ old('capacity', $room->capacity ?? 1) }}" required>
                @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Price per night (PHP)</label>
                <input type="number" step="0.01" name="price_per_night" class="form-control @error('price_per_night') is-invalid @enderror"
                       value="{{ old('price_per_night', $room->price_per_night) }}" required>
                @error('price_per_night') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach(\App\Models\Room::STATUSES as $s)
                        <option value="{{ $s }}" @selected(old('status', $room->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Amenities</label>
                @php
                    $allAmenities = ['wifi','breakfast','pool','parking','aircon','tv','minibar','kitchenette'];
                    $chosen = collect(old('amenities', $room->amenities ?? []))->map(fn($a)=>strtolower($a))->all();
                @endphp
                <div class="d-flex flex-wrap gap-3">
                    @foreach($allAmenities as $a)
                        <label class="form-check form-check-inline">
                            <input type="checkbox" class="form-check-input" name="amenities[]" value="{{ $a }}" @checked(in_array($a, $chosen, true))>
                            <span class="form-check-label text-capitalize">{{ $a }}</span>
                        </label>
                    @endforeach
                </div>
                @error('amenities') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                          placeholder="Short description">{{ old('description', $room->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Photos</label>
                <input type="file" name="photos[]" class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" accept="image/*" multiple>
                <div class="form-text">You can upload multiple images (JPG/PNG/WEBP, up to 4MB each).</div>
                @error('photos') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                @error('photos.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            @if($room->photos)
                <div class="col-12">
                    <div class="border rounded p-2">
                        <div class="mb-2 fw-semibold">Current photos</div>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($room->photos as $p)
                                <div class="text-center">
                                    <img src="{{ asset('storage/'.$p) }}" style="width:120px;height:90px;object-fit:cover" class="rounded mb-1" alt="Room photo">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="main_photo_pick" value="{{ $p }}" @checked($room->main_photo === $p)>
                                        <label class="form-check-label small">Main</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="delete_photos[]" value="{{ $p }}">
                                        <label class="form-check-label small text-danger">Delete</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="card-footer bg-white d-flex justify-content-end gap-2">
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">{{ $method === 'POST' ? 'Create' : 'Save changes' }}</button>
    </div>
</form>

@push('scripts')
<script>
// Note: Run "php artisan storage:link" once so images load from /storage
</script>
@endpush
