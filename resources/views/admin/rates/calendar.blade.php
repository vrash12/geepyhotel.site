{{-- resources/views/admin/rates/calendar.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="h4 mb-1">Rate Calendar</h1>
    <div class="text-muted">Seasonal (by type) & Overrides (by room)</div>
  </div>
  <div class="d-flex gap-2">
    <form method="GET" class="d-flex gap-2">
      <select name="type" class="form-select" style="max-width:160px" onchange="this.form.submit()">
        @foreach($types as $t)
          <option value="{{ $t }}" @selected($t===$type)>{{ ucfirst($t) }}</option>
        @endforeach
      </select>
      <select name="room_id" class="form-select" style="max-width:220px" onchange="this.form.submit()">
        <option value="">All rooms (type-level)</option>
        @foreach($rooms as $r)
          <option value="{{ $r->id }}" @selected($roomId===$r->id)>
            Room {{ $r->number }} ({{ ucfirst($r->type) }})
          </option>
        @endforeach
      </select>
      <input type="month" name="month" value="{{ $month->format('Y-m') }}" class="form-control" style="max-width:160px" onchange="this.form.submit()">
      <a class="btn btn-outline-secondary" href="{{ route('admin.rates.calendar') }}">Today</a>
    </form>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulkModal">Bulk Update</button>
  </div>
</div>

@php
  $firstDow = $start->copy()->startOfWeek(); // Mon by default; change as needed
  $lastDow  = $end->copy()->endOfWeek();
  $cursor   = $firstDow->copy();
@endphp

<div class="row row-cols-1 row-cols-md-7 g-2">
  @while($cursor->lte($lastDow))
    @php
      $inMonth = $cursor->isSameMonth($month);
      $d = $cursor->toDateString();

      // find seasonal price covering $d (latest start_date wins)
      $season = $seasons->where('start_date','<=',$d)->where('end_date','>=',$d)
                        ->sortByDesc('start_date')->first();
      $seasonPrice = $season?->price; // null = blackout
      $ovr = $roomId ? ($overrides[$d] ?? null) : null;
      $ovrPrice = $ovr?->price;       // null = blackout
    @endphp

    <div class="col">
      <div class="border rounded p-2 h-100 {{ $inMonth ? '' : 'bg-light' }}">
        <div class="d-flex justify-content-between align-items-start">
          <div class="fw-semibold">{{ $cursor->format('j') }}</div>
          @if($ovr)
            <span class="badge bg-info">OVR</span>
          @elseif(!is_null($seasonPrice))
            <span class="badge bg-secondary">SEA</span>
          @else
            <span class="badge bg-dark">BLK</span>
          @endif
        </div>

        <div class="small mt-1">
          <div class="{{ $ovr ? 'text-decoration-line-through text-muted' : '' }}">
            Type rate:
            @if(is_null($seasonPrice))
              <span class="text-danger">BLACKOUT</span>
            @else
              ₱{{ number_format((float)$seasonPrice,2) }}
            @endif
          </div>

          @if($roomId)
            <div class="mt-1">
              Room {{ $rooms->firstWhere('id',$roomId)?->number }}:
              @if(!is_null($ovrPrice))
                <strong>₱{{ number_format((float)$ovrPrice,2) }}</strong>
              @elseif($ovr) {{-- override exists but null => blackout --}}
                <span class="text-danger">BLACKOUT</span>
              @else
                <em class="text-muted">—</em>
              @endif
            </div>

            {{-- Inline override form --}}
            <form method="POST" action="{{ route('admin.rates.override.store') }}" class="mt-2 d-flex gap-1">
              @csrf
              <input type="hidden" name="room_id" value="{{ $roomId }}">
              <input type="hidden" name="date" value="{{ $d }}">
              <input type="number" step="0.01" name="price" class="form-control form-control-sm" placeholder="Price (blank=blackout)">
              <button class="btn btn-sm btn-outline-primary">Set</button>
              @if($ovr)
                <a class="btn btn-sm btn-outline-danger"
                   onclick="event.preventDefault(); document.getElementById('del-ovr-{{ $ovr->id }}').submit();">X</a>
              @endif
            </form>
            @if($ovr)
              <form id="del-ovr-{{ $ovr->id }}" method="POST" action="{{ route('admin.rates.override.destroy', $ovr) }}">
                @csrf @method('DELETE')
              </form>
            @endif
          @endif
        </div>
      </div>
    </div>

    @php $cursor->addDay(); @endphp
  @endwhile
</div>

{{-- Bulk Modal --}}
<div class="modal fade" id="bulkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" action="{{ old('scope')==='override' ? route('admin.rates.override.store') : route('admin.rates.season.store') }}">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Bulk Update</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label small">Scope</label>
          <select name="scope" class="form-select" id="bulkScope" onchange="toggleScopeFields(this.value)">
            <option value="season" selected>Season (room type)</option>
            <option value="override" @selected(old('scope')==='override')>Override (single room)</option>
          </select>
        </div>

        <div id="seasonFields">
          <label class="form-label small">Room type</label>
          <select name="room_type" class="form-select mb-2">
            @foreach($types as $t)
              <option value="{{ $t }}" @selected($t===$type)>{{ ucfirst($t) }}</option>
            @endforeach
          </select>
        </div>

        <div id="overrideFields" style="display:none">
          <label class="form-label small">Room</label>
          <select name="room_id" class="form-select mb-2">
            @foreach($rooms as $r)
              <option value="{{ $r->id }}" @selected($roomId===$r->id)>Room {{ $r->number }}</option>
            @endforeach
          </select>
        </div>

        <div class="row g-2">
          <div class="col">
            <label class="form-label small">Start</label>
            <input type="date" class="form-control" name="start_date" value="{{ $start->toDateString() }}" required>
          </div>
          <div class="col">
            <label class="form-label small">End</label>
            <input type="date" class="form-control" name="end_date" value="{{ $end->toDateString() }}" required>
          </div>
        </div>

        <div class="mt-2">
          <label class="form-label small">Price</label>
          <input type="number" step="0.01" name="price" class="form-control" placeholder="Leave blank for BLACKOUT">
        </div>

        <div class="mt-2">
          <label class="form-label small">Notes (optional)</label>
          <input type="text" name="notes" class="form-control">
        </div>

        <div class="form-text">Blackout = empty price. For overrides, this will create per-day records in the range.</div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Apply</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function toggleScopeFields(scope) {
  document.getElementById('seasonFields').style.display   = (scope === 'season') ? '' : 'none';
  document.getElementById('overrideFields').style.display = (scope === 'override') ? '' : 'none';
}
// default state
toggleScopeFields('season');
document.getElementById('bulkScope')?.addEventListener('change', function() {
  const form = this.closest('form');
  if (!form) return;
  form.action = (this.value === 'override')
    ? @json(route('admin.rates.override.store'))
    : @json(route('admin.rates.season.store'));
});
</script>
@endpush
@endsection
