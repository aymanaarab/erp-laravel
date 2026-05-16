@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Edit User</h5></div>
    <div class="card-body">
        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Password <small>(leave empty to keep current)</small></label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" {{ $user->status==='active'?'selected':'' }}>Active</option><option value="inactive" {{ $user->status==='inactive'?'selected':'' }}>Inactive</option></select></div>
                <div class="col-12"><label class="form-label">Roles</label><div class="row">@foreach($roles as $id=>$name)<div class="col-md-3"><div class="form-check"><input type="checkbox" name="roles[]" value="{{ $id }}" class="form-check-input" id="role{{ $id }}" {{ in_array($id, $userRoles ?? [])?'checked':'' }}><label class="form-check-label" for="role{{ $id }}">{{ $name }}</label></div></div>@endforeach</div></div>
            </div>
            <div class="mt-4"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('users.index') }}" class="btn btn-secondary ms-2">Cancel</a></div>
        </form>
    </div>
</div>
@endsection
