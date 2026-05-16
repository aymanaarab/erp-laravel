@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="card shadow-lg border-0" style="width: 420px;">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-briefcase-fill text-primary" style="font-size: 2.5rem;"></i>
            <h4 class="mt-2 mb-0">ERP System</h4>
            <small class="text-muted">Set a new password</small>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2">
                @foreach($errors->all() as $error)
                    <div class="small">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label small">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required readonly>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label small">New Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label small">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Reset Password</button>
            <div class="text-center small">
                <a href="{{ route('login') }}" class="text-decoration-none">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
