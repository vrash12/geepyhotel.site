{{-- resources/views/admin/rooms/index.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">Rooms</h1>
          <div class="text-muted">Manage hotel rooms</div>
      </div>
      <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">New Room</a>
  </div>

  <form method="GET" class="card shadow-sm mb-3">
      <div class="card-body row g-3 align-items-end">
          <div class="col-md-5">
              <label class="form-label small">Search</label>
              <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Name or number">
          </div>
          <div class="col-md-3">
              <label class="form-label small">Type</label>
              <select name="type" class="form-select">
                  <option value="">All</option>
                  @foreach(\App\Models\Room::TYPES as $t)
                      <option value="{{ $t }}" @selected($type===$t)>{{ ucfirst($t) }}</option>
                  @endforeach
              </select>
          </div>
          <div class="col-md-3">
              <label class="form-label small">Status</label>
              <select name="status" class="form-select">
                  <option value="">All</option>
                  @foreach(\App\Models\Room::STATUSES as $s)
                      <option value="{{ $s }}" @selected($status===$s)>{{ ucfirst($s) }}</option>
                  @endforeach
              </select>
          </div>
          <div class="col-md-1">
              <button class="btn btn-outline-secondary w-100">Go</button>
          </div>
      </div>
  </form>

  <div class="row g-4">
      @forelse($rooms as $room)
          <div class="col-md-6 col-xl-4">
              <div class="card h-100 shadow-sm">
                  @php $thumb = $room->main_photo_url; @endphp
                  @if($thumb)
                      <img src="{{ $thumb }}" class="card-img-top" alt="Room photo" style="height:180px;object-fit:cover;">
                  @else
                      <div class="bg-light" style="height:180px;"></div>
                  @endif
                  <div class="card-body">
                      <h5 class="card-title mb-1">{{ $room->display_name }}</h5>
                      <div class="text-muted small mb-2">#{{ $room->number }} • {{ ucfirst($room->type) }} • {{ (int)$room->capacity }} pax</div>
                      <div class="fw-semibold mb-2">₱{{ number_format((float) $room->rate, 2) }} / night</div>
                      @if($room->amenities)
                          <div class="small text-muted">
                              {!! collect($room->amenities)->take(4)->map(fn($a)=>ucfirst($a))->implode(' · ') !!}
                              @if(count($room->amenities) > 4) · … @endif
                          </div>
                      @endif
                  </div>
                  <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                      <span class="badge bg-{{ ['available'=>'success','occupied'=>'primary','maintenance'=>'warning'][$room->status] ?? 'secondary' }}">
                          {{ ucfirst($room->status) }}
                      </span>
                      <div class="btn-group">
                          <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                          <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Delete this room?');">
                              @csrf @method('DELETE')
                              <button class="btn btn-sm btn-danger">Delete</button>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
      @empty
          <div class="col-12"><p class="text-center text-muted">No rooms found.</p></div>
      @endforelse
  </div>

  <div class="mt-3">
      {{ $rooms->links() }}
  </div>
@endsection
