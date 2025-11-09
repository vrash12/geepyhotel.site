@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Guest Feedback</h1>
        <form class="d-flex gap-2" method="GET">
            <select name="rating" class="form-select form-select-sm">
                <option value="">All ratings</option>
                @for ($i=5; $i>=1; $i--)
                    <option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }} ★</option>
                @endfor
            </select>
            <select name="recommend" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="1" @selected(request('recommend')==='1')>Recommended</option>
                <option value="0" @selected(request('recommend')==='0')>Not recommended</option>
            </select>
            <button class="btn btn-sm btn-outline-primary">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Rating</th>
                    <th>Recommend</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Reservation</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($feedback as $f)
                    <tr>
                        <td>{{ $f->created_at?->timezone('Asia/Manila')->format('M j, Y g:ia') }}</td>
                        <td><span class="fw-semibold">{{ $f->rating }}★</span></td>
                        <td>
                            @if($f->recommend)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>{{ $f->reservation->user->name ?? '—' }}</td>
                        <td>{{ $f->reservation->room->number ?? '—' }}</td>
                        <td>#{{ $f->reservation_id }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary"
                               href="{{ route('admin.feedback.show', $f) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">No feedback yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $feedback->links() }}
</div>
@endsection
