{{-- resources/views/dashboard/admin.blade.php --}}
@extends('layouts.app')

@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page">Admin</li>
@endsection

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">Admin Dashboard</h1>
          <div class="text-muted">Today: {{ $metrics['today'] }}</div>
      </div>
  </div>

  {{-- KPI cards --}}
  <div class="row g-3 mb-4">
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">Total rooms</div>
                  <div class="display-6 fw-bold">{{ $metrics['total_rooms'] }}</div>
              </div>
          </div>
      </div>
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">In-house</div>
                  <div class="display-6 fw-bold">{{ $metrics['in_house'] }}</div>
              </div>
          </div>
      </div>
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">Arrivals today</div>
                  <div class="display-6 fw-bold">{{ $metrics['arrivals_today'] }}</div>
              </div>
          </div>
      </div>
      <div class="col-md-3">
          <div class="card shadow-sm h-100">
              <div class="card-body">
                  <div class="text-muted small">Occupancy</div>
                  <div class="display-6 fw-bold">{{ $metrics['occupancy_rate'] }}%</div>
              </div>
          </div>
      </div>
  </div>

  <div class="row g-4">
      {{-- Arrivals vs Departures (14d) --}}
      <div class="col-lg-7">
          <div class="card shadow-sm h-100">
              <div class="card-header bg-white">
                  <strong>Arrivals vs Departures (last 14 days)</strong>
              </div>
              <div class="card-body">
                  <canvas id="chartFlow" height="140"></canvas>
              </div>
          </div>
      </div>

      {{-- Status distribution --}}
      <div class="col-lg-5">
          <div class="card shadow-sm h-100">
              <div class="card-header bg-white">
                  <strong>Reservations by Status</strong>
              </div>
              <div class="card-body">
                  <canvas id="chartStatus" height="140"></canvas>
              </div>
          </div>
      </div>

      {{-- In-house trend --}}
      <div class="col-lg-7">
          <div class="card shadow-sm h-100">
              <div class="card-header bg-white">
                  <strong>In-House Trend (last 14 days)</strong>
              </div>
              <div class="card-body">
                  <canvas id="chartInhouse" height="140"></canvas>
              </div>
          </div>
      </div>

      {{-- Revenue (checked-out per day) --}}
      <div class="col-lg-5">
          <div class="card shadow-sm h-100">
              <div class="card-header bg-white">
                  <strong>Revenue by Day (₱)</strong>
              </div>
              <div class="card-body">
                  <canvas id="chartRevenue" height="140"></canvas>
              </div>
          </div>
      </div>
  </div>

  {{-- Latest pending queue --}}
  <div class="card shadow-sm mt-4">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <strong>Latest Pending Reservations</strong>
          <a href="{{ route('admin.reservations.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-secondary">View all</a>
      </div>
      <div class="card-body p-0">
          <div class="list-group list-group-flush">
              @forelse($latestPending as $r)
                  <div class="list-group-item">
                      <div class="d-flex justify-content-between">
                          <div>
                              <div class="fw-semibold">{{ $r->user?->name ?? 'Guest' }} <span class="text-muted">— #{{ $r->id }}</span></div>
                              <div class="text-muted small">
                                  {{ \Illuminate\Support\Str::title($r->room?->type) }} · Room {{ $r->room?->number }}
                                  · Check-in {{ \Carbon\Carbon::parse($r->check_in)->isoFormat('MMM D') }}
                                  · Check-out {{ \Carbon\Carbon::parse($r->check_out)->isoFormat('MMM D') }}
                              </div>
                          </div>
                          <div class="text-end">
                              @if(!is_null($r->total_price))
                                  <div class="fw-semibold">₱{{ number_format((float)$r->total_price, 2) }}</div>
                              @endif
                              <a href="{{ route('admin.reservations.show', $r) }}" class="btn btn-sm btn-outline-primary mt-1">Open</a>
                          </div>
                      </div>
                  </div>
              @empty
                  <div class="list-group-item text-center text-muted">No pending reservations.</div>
              @endforelse
          </div>
      </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const labels     = @json($chart['labels']);
    const arrivals   = @json($chart['arrivals']);
    const departures = @json($chart['departures']);
    const inhouse    = @json($chart['in_house']);
    const revenue    = @json($chart['revenue']);
    const statusRaw  = @json($chart['status'] ?? []);

    // Normalize status data to a friendly order
    const statusOrder = ['pending','confirmed','checked_in','checked_out','cancelled'];
    const statusData  = statusOrder.map(k => statusRaw[k] ?? 0);

    // Arrivals vs Departures
    new Chart(document.getElementById('chartFlow'), {
        type: 'line',
        data: {
            labels,
            datasets: [
                { label: 'Arrivals',   data: arrivals,   tension: .3, borderWidth: 2, pointRadius: 2 },
                { label: 'Departures', data: departures, tension: .3, borderWidth: 2, pointRadius: 2 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
        }
    });

    // Status distribution
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: statusOrder.map(s => s.replace('_',' ').replace(/\b\w/g, c => c.toUpperCase())),
            datasets: [{ data: statusData }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });

    // In-house trend
    new Chart(document.getElementById('chartInhouse'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{ label: 'In-house', data: inhouse }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
        }
    });

    // Revenue chart
    new Chart(document.getElementById('chartRevenue'), {
        type: 'line',
        data: { labels, datasets: [{ label: 'Revenue', data: revenue, tension: .3, borderWidth: 2, pointRadius: 2 }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (v) => '₱' + v.toLocaleString() }
                }
            }
        }
    });
})();
</script>
@endpush
