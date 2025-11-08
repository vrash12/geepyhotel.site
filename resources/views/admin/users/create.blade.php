{{-- resources/views/admin/users/create.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0">New User</h1>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>

  @include('admin.users._form', ['route' => route('admin.users.store'), 'method' => 'POST', 'mode' => 'create'])
@endsection
