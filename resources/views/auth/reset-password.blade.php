@extends('layouts.app')

@section('title', 'Reset Password - ERP System')

@section('content')
<div class="card shadow-lg" style="width: 400px;">
    <div class="card-body p-5">
        <h2 class="text-center mb-4">
            <i class="bi bi-briefcase"></i> ERP System
        </h2>
        <h5 class="text-center text-muted mb-4">Reset Password</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Reset Password</button>

            <div class="text-center">
                <small><a href="{{ route('login') }}">Back to login</a></small>
            </div>
        </form>
    </div>
</div>
@endsection
