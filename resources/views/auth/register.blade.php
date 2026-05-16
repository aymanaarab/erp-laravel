@extends('layouts.app')

@section('title', 'Register - ERP System')

@section('content')
<div class="card shadow-lg" style="width: 450px;">
    <div class="card-body p-5">
        <h2 class="text-center mb-4">
            <i class="bi bi-briefcase"></i> ERP System
        </h2>
        <h5 class="text-center text-muted mb-4">Create Account</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Create Account</button>

            <div class="text-center">
                <small>Already have an account? <a href="{{ route('login') }}">Sign in here</a></small>
            </div>
        </form>
    </div>
</div>
@endsection
