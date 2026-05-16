@extends('layouts.app')

@section('title', 'Dashboard - ERP System')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h2">
                <i class="bi bi-speedometer2"></i> Dashboard
            </h1>
            <p class="text-muted">Welcome, {{ auth()->user()->name }}!</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <h2>${{ number_format($stats['total_revenue'], 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <h2>{{ $stats['total_orders'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Products</h5>
                    <h2>{{ $stats['total_products'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Expenses</h5>
                    <h2>${{ number_format($stats['total_expenses'], 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Recent Activities</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">No recent activities yet.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-sm btn-primary me-2 mb-2">New Invoice</button>
                    <button class="btn btn-sm btn-success me-2 mb-2">New Order</button>
                    <button class="btn btn-sm btn-info me-2 mb-2">New Product</button>
                    <button class="btn btn-sm btn-warning mb-2">New Customer</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
