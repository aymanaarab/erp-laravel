@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="card shadow-lg border-0" style="width: 460px;">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-briefcase-fill text-primary" style="font-size: 2.5rem;"></i>
            <h4 class="mt-2 mb-0">ERP System</h4>
            <small class="text-muted">Create a new account</small>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2">
                @foreach($errors->all() as $error)
                    <div class="small">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label small">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label small">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label small">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label small">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Create Account</button>
            <div class="text-center small">
                Already have an account? <a href="{{ route('login') }}" class="text-decoration-none">Sign in</a>
            </div>
        </form>
    </div>
</div>
@endsection
