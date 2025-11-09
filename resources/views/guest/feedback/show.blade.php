@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.feedback.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Back</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h5 mb-1">Feedback #{{ $feedback->id }}</h1>
            <div class="text-muted mb-3">
                Submitted {{ $feedback->created_at?->timezone('Asia/Manila')->diffForHumans() }}
            </div>

            <dl class="row">
                <dt class="col-sm-3">Rating</dt>
                <dd class="col-sm-9">{{ $feedback->rating }}★</dd>

                <dt class="col-sm-3">Recommend</dt>
                <dd class="col-sm-9">{{ $feedback->recommend ? 'Yes' : 'No' }}</dd>

                @if($feedback->cleanliness)
                    <dt class="col-sm-3">Cleanliness</dt>
                    <dd class="col-sm-9">{{ $feedback->cleanliness }}</dd>
                @endif
                @if($feedback->staff)
                    <dt class="col-sm-3">Staff</dt>
                    <dd class="col-sm-9">{{ $feedback->staff }}</dd>
                @endif
                @if($feedback->comfort)
                    <dt class="col-sm-3">Comfort</dt>
                    <dd class="col-sm-9">{{ $feedback->comfort }}</dd>
                @endif

                @if($feedback->comments)
                    <dt class="col-sm-3">Comments</dt>
                    <dd class="col-sm-9">{{ $feedback->comments }}</dd>
                @endif

                <dt class="col-sm-3">Reservation</dt>
                <dd class="col-sm-9">#{{ $feedback->reservation_id }}</dd>

                <dt class="col-sm-3">Guest</dt>
                <dd class="col-sm-9">{{ $feedback->reservation->user->name ?? '—' }}</dd>

                <dt class="col-sm-3">Room</dt>
                <dd class="col-sm-9">{{ $feedback->reservation->room->number ?? '—' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
