@extends('layouts.app')

@section('title', 'Forgot Password - ERP System')

@section('content')
<div class="card shadow-lg" style="width: 400px;">
    <div class="card-body p-5">
        <h2 class="text-center mb-4">
            <i class="bi bi-briefcase"></i> ERP System
        </h2>
        <h5 class="text-center text-muted mb-4">Reset Password</h5>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <p class="text-muted mb-4">Enter your email address and we'll send you a password reset link.</p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Send Reset Link</button>

            <div class="text-center">
                <small><a href="{{ route('login') }}">Back to login</a></small>
            </div>
        </form>
    </div>
</div>
@endsection
