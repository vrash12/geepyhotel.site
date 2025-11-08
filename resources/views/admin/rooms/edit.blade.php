{{-- resources/views/admin/rooms/edit.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0">Edit Room</h1>
      <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>

  @include('admin.rooms._form', [
      'route' => route('admin.rooms.update', $room),
      'method' => 'PUT',
      'room' => $room
  ])
@endsection
