@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Housekeeping Tasks</h1>
        <form class="d-flex gap-2" method="GET">
            <select name="status" class="form-select form-select-sm">
                <option value="">All status</option>
                @foreach (['pending','in_progress','done','cancelled'] as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ $filters['date'] ?? '' }}">
            <select name="room_id" class="form-select form-select-sm">
                <option value="">All rooms</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(($filters['room_id'] ?? '') == $room->id)>Room {{ $room->number }}</option>
                @endforeach
            </select>
            <select name="assignee_id" class="form-select form-select-sm">
                <option value="">Any assignee</option>
                @foreach ($assignees as $a)
                    <option value="{{ $a->id }}" @selected(($filters['assignee_id'] ?? '') == $a->id)>{{ $a->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-primary">Filter</button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Create new task --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.housekeeping.store') }}" class="row g-3">
                @csrf
                <div class="col-12 col-md-2">
                    <label class="form-label">Room</label>
                    <select name="room_id" class="form-select" required>
                        <option value="">Select…</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">Room {{ $room->number }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        @foreach (['cleaning','inspection','maintenance','laundry','other'] as $t)
                            <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        @foreach (['low','normal','high'] as $p)
                            <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">Scheduled</label>
                    <input type="datetime-local" name="scheduled_for" class="form-control">
                    <div class="form-text">Asia/Manila time</div>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label">Assignee</label>
                    <select name="assignee_id" class="form-select">
                        <option value="">Unassigned</option>
                        @foreach ($assignees as $a)
                            <option value="{{ $a->id }}">{{ $a->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" maxlength="120" placeholder="e.g., Deep clean after checkout">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Notes</label>
                    <input type="text" name="notes" class="form-control" placeholder="Optional notes">
                </div>
                <input type="hidden" name="status" value="pending">
                <div class="col-12">
                    <button class="btn btn-primary">Create task</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Task list --}}
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Status</th>
                    <th>Type</th>
                    <th>Priority</th>
                    <th>Room</th>
                    <th>Assignee</th>
                    <th>Reservation</th>
                    <th>Title</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>
                            @if ($task->scheduled_for)
                                {{ $task->scheduled_for->timezone('Asia/Manila')->format('M j, Y g:ia') }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.housekeeping.update', $task) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    @foreach (['pending','in_progress','done','cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($task->status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>{{ ucfirst($task->type) }}</td>
                        <td>{{ ucfirst($task->priority) }}</td>
                        <td>Room {{ $task->room->number }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.housekeeping.update', $task) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <select name="assignee_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">Unassigned</option>
                                    @foreach ($assignees as $a)
                                        <option value="{{ $a->id }}" @selected($task->assignee_id === $a->id)>{{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            @if ($task->reservation_id)
                                #{{ $task->reservation_id }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.housekeeping.update', $task) }}" class="d-flex gap-2">
                                @csrf @method('PATCH')
                                <input type="text" name="title" value="{{ $task->title }}" class="form-control form-control-sm" maxlength="120" placeholder="Title">
                                <button class="btn btn-sm btn-outline-primary">Save</button>
                            </form>
                            @if ($task->notes)
                                <div class="small text-muted mt-1">{{ $task->notes }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.housekeeping.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-muted">No tasks found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tasks->links() }}
</div>
@endsection
