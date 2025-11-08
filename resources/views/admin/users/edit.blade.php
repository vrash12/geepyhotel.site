{{-- resources/views/admin/users/edit.blade.php --}}
@extends('layouts.app')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0">Edit User</h1>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>

  @include('admin.users._form', ['route' => route('admin.users.update', $user), 'method' => 'PUT', 'mode' => 'edit'])
@endsection
