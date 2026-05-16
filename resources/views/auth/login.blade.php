@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card shadow-lg border-0" style="width: 420px;">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-briefcase-fill text-primary" style="font-size: 2.5rem;"></i>
            <h4 class="mt-2 mb-0">ERP System</h4>
            <small class="text-muted">Sign in to your account</small>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2">
                @foreach($errors->all() as $error)
                    <div class="small">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label small">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Sign In</button>
            <div class="text-center small">
                <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot password?</a>
                <span class="mx-2 text-muted">|</span>
                <a href="{{ route('register') }}" class="text-decoration-none">Create account</a>
            </div>
        </form>
    </div>
</div>
@endsection
