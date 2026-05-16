@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="card shadow-lg border-0" style="width: 420px;">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-briefcase-fill text-primary" style="font-size: 2.5rem;"></i>
            <h4 class="mt-2 mb-0">ERP System</h4>
            <small class="text-muted">Reset your password</small>
        </div>

        @if(session('status'))
            <div class="alert alert-success py-2 small">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2">
                @foreach($errors->all() as $error)
                    <div class="small">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <p class="text-muted small mb-4">Enter your email address and we'll send you a link to reset your password.</p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Send Reset Link</button>
            <div class="text-center small">
                <a href="{{ route('login') }}" class="text-decoration-none">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
