@extends('layout.admin')
 
@section('title', 'User Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Admin Details</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">User ID:</label>
                    <p class="form-control-plaintext">{{ $user->id }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Name:</label>
                    <p class="form-control-plaintext">{{ $user->name }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email:</label>
                    <p class="form-control-plaintext">{{ $user->email }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Account Created:</label>
                    <p class="form-control-plaintext">{{ $user->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>

                <div class="d-grid gap-2 d-md-flex">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning me-md-2">Edit Admin</a>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Back to Admin list</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection