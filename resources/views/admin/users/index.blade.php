{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
          <h1 class="h3 mb-1">Users</h1>
          <div class="text-muted">Manage application users</div>
      </div>
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary">New User</a>
  </div>

  <form method="GET" class="card shadow-sm mb-3">
      <div class="card-body row g-3 align-items-end">
          <div class="col-md-6">
              <label class="form-label small">Search</label>
              <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Name or email">
          </div>
          <div class="col-md-3">
              <label class="form-label small">Role</label>
              <select name="role" class="form-select">
                  <option value="">All</option>
                  @foreach(\App\Models\User::ROLES as $r)
                      <option value="{{ $r }}" @selected($role===$r)>{{ ucfirst($r) }}</option>
                  @endforeach
              </select>
          </div>
          <div class="col-md-3">
              <button class="btn btn-outline-secondary">Filter</button>
              @if(request()->hasAny(['q','role']))
                  <a href="{{ route('admin.users.index') }}" class="btn btn-link">Reset</a>
              @endif
          </div>
      </div>
  </form>

  <div class="card shadow-sm">
      <div class="table-responsive">
          <table class="table align-middle mb-0">
              <thead class="table-light">
                  <tr>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Role</th>
                      <th>Phone</th>
                      <th>Created</th>
                      <th class="text-end">Actions</th>
                  </tr>
              </thead>
              <tbody>
                  @forelse($users as $u)
                      <tr>
                          <td class="fw-medium">{{ $u->name }}</td>
                          <td class="text-muted">{{ $u->email }}</td>
                          <td>{{ ucfirst($u->role) }}</td>
                          <td class="text-muted">{{ $u->phone ?? '—' }}</td>
                          <td class="text-muted small">{{ optional($u->created_at)->timezone('Asia/Manila')->isoFormat('MMM D, YYYY') }}</td>
                          <td class="text-end">
                              <div class="btn-group">
                                  <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                  <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                        onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                      @csrf @method('DELETE')
                                      <button class="btn btn-sm btn-danger" @disabled(auth()->id()===$u->id)>Delete</button>
                                  </form>
                              </div>
                          </td>
                      </tr>
                  @empty
                      <tr><td colspan="6" class="text-center text-muted p-4">No users found.</td></tr>
                  @endforelse
              </tbody>
          </table>
      </div>

      @if(method_exists($users, 'links'))
          <div class="card-footer bg-white">
              {{ $users->links() }}
          </div>
      @endif
  </div>
@endsection
