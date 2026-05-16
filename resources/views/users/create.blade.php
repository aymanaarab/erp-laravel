@extends('layouts.app')
@section('title', 'Create User')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Create User</h5></div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                <div class="col-12"><label class="form-label">Roles</label><div class="row">@foreach($roles as $id=>$name)<div class="col-md-3"><div class="form-check"><input type="checkbox" name="roles[]" value="{{ $id }}" class="form-check-input" id="role{{ $id }}"><label class="form-check-label" for="role{{ $id }}">{{ $name }}</label></div></div>@endforeach</div></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary">Create</button><a href="{{ route('users.index') }}" class="btn btn-secondary ms-2">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
