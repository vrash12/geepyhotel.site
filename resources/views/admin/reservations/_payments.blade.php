{{-- resources/views/admin/reservations/_payments.blade.php --}}
@php
    $total   = $reservation->total_price;
    $paid    = $reservation->paid_amount;
    $balance = is_null($total) ? null : max(0, (float)$total - (float)$paid);
@endphp

<div class="card shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center">
      <strong>Payments</strong>
      @if(!is_null($total))
          <span class="small text-muted">Total: ₱{{ number_format((float)$total,2) }}</span>
      @endif
  </div>

  <div class="card-body">
      <div class="row g-3 mb-3">
          <div class="col-md-4">
              <div class="border rounded p-2 h-100">
                  <div class="text-muted small">Paid</div>
                  <div class="h4 mb-0">₱{{ number_format((float)$paid, 2) }}</div>
              </div>
          </div>
          <div class="col-md-4">
              <div class="border rounded p-2 h-100">
                  <div class="text-muted small">Balance</div>
                  <div class="h4 mb-0">
                      @if(is_null($balance))
                          <span class="text-muted">—</span>
                      @else
                          ₱{{ number_format((float)$balance, 2) }}
                      @endif
                  </div>
              </div>
          </div>
      </div>

      {{-- New payment form --}}
      <form method="POST" action="{{ route('admin.reservations.payments.store', $reservation) }}" class="row g-3 align-items-end">
          @csrf
          <div class="col-md-3">
              <label class="form-label small">Amount (PHP)</label>
              <input type="number" step="0.01" min="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
              @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-3">
              <label class="form-label small">Method</label>
              <select name="method" class="form-select @error('method') is-invalid @enderror" required>
                  @foreach(\App\Models\Payment::METHODS as $m)
                      <option value="{{ $m }}" @selected(old('method')===$m)>{{ ucfirst($m) }}</option>
                  @endforeach
              </select>
              @error('method') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-3">
              <label class="form-label small">Posted at</label>
              <input type="datetime-local" name="posted_at" class="form-control @error('posted_at') is-invalid @enderror"
                     value="{{ old('posted_at', now('Asia/Manila')->format('Y-m-d\TH:i')) }}" required>
              @error('posted_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-3">
              <label class="form-label small">Reference (optional)</label>
              <input type="text" name="reference" class="form-control @error('reference') is-invalid @enderror" value="{{ old('reference') }}" placeholder="OR / txn #">
              @error('reference') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-12">
              <label class="form-label small">Notes (optional)</label>
              <input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes') }}" placeholder="Remarks">
              @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-12 d-flex justify-content-end">
              <button class="btn btn-primary">Record Payment</button>
          </div>
      </form>

      <hr>

      {{-- Payments table --}}
      <div class="table-responsive">
          <table class="table table-sm align-middle">
              <thead class="table-light">
                  <tr>
                      <th>Date</th>
                      <th>Method</th>
                      <th class="text-end">Amount</th>
                      <th>Reference</th>
                      <th>Notes</th>
                      <th></th>
                  </tr>
              </thead>
              <tbody>
                  @forelse($reservation->payments()->orderByDesc('posted_at')->get() as $p)
                      <tr>
                          <td>{{ $p->posted_at?->timezone('Asia/Manila')->format('M j, Y g:i A') }}</td>
                          <td class="text-capitalize">{{ $p->method }}</td>
                          <td class="text-end">₱{{ number_format((float)$p->amount, 2) }}</td>
                          <td>{{ $p->reference }}</td>
                          <td>{{ $p->notes }}</td>
                          <td class="text-end">
                              <form method="POST" action="{{ route('admin.reservations.payments.destroy', [$reservation, $p]) }}"
                                    onsubmit="return confirm('Delete this payment?');">
                                  @csrf @method('DELETE')
                                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                              </form>
                          </td>
                      </tr>
                  @empty
                      <tr>
                          <td colspan="6" class="text-center text-muted">No payments yet.</td>
                      </tr>
                  @endforelse
              </tbody>
          </table>
      </div>
  </div>
</div>
