@extends('layouts.app')

@section('title', 'Login - ERP System')

@section('content')
<div class="card shadow-lg" style="width: 400px;">
    <div class="card-body p-5">
        <h2 class="text-center mb-4">
            <i class="bi bi-briefcase"></i> ERP System
        </h2>
        <h5 class="text-center text-muted mb-4">Sign In</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Sign In</button>

            <div class="text-center">
                <small>Don't have an account? <a href="{{ route('register') }}">Register here</a></small><br>
                <small><a href="{{ route('password.request') }}">Forgot password?</a></small>
            </div>
        </form>
    </div>
</div>
@endsection
