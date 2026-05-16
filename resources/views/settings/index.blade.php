@extends('layouts.app')

@section('title', 'Settings - ERP System')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1"><i class="bi bi-gear me-2"></i>Settings</h1>
            <p class="text-muted mb-0">Configure system-wide settings</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">General Settings</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="app_name" class="form-label fw-medium">App Name</label>
                            <input type="text" class="form-control @error('app_name') is-invalid @enderror" id="app_name" name="app_name" value="{{ old('app_name', config('app.name')) }}">
                            @error('app_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="currency" class="form-label fw-medium">Currency</label>
                                <select class="form-select @error('currency') is-invalid @enderror" id="currency" name="currency">
                                    <option value="USD" {{ old('currency', config('app.currency')) == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                    <option value="EUR" {{ old('currency', config('app.currency')) == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="GBP" {{ old('currency', config('app.currency')) == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                    <option value="MAD" {{ old('currency', config('app.currency')) == 'MAD' ? 'selected' : '' }}>MAD - Moroccan Dirham</option>
                                    <option value="CAD" {{ old('currency', config('app.currency')) == 'CAD' ? 'selected' : '' }}>CAD - Canadian Dollar</option>
                                    <option value="AUD" {{ old('currency', config('app.currency')) == 'AUD' ? 'selected' : '' }}>AUD - Australian Dollar</option>
                                    <option value="JPY" {{ old('currency', config('app.currency')) == 'JPY' ? 'selected' : '' }}>JPY - Japanese Yen</option>
                                    <option value="CNY" {{ old('currency', config('app.currency')) == 'CNY' ? 'selected' : '' }}>CNY - Chinese Yuan</option>
                                </select>
                                @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="timezone" class="form-label fw-medium">Timezone</label>
                                <select class="form-select @error('timezone') is-invalid @enderror" id="timezone" name="timezone">
                                    <option value="UTC" {{ old('timezone', config('app.timezone')) == 'UTC' ? 'selected' : '' }}>UTC</option>
                                    <option value="America/New_York" {{ old('timezone', config('app.timezone')) == 'America/New_York' ? 'selected' : '' }}>America/New_York (EST)</option>
                                    <option value="America/Chicago" {{ old('timezone', config('app.timezone')) == 'America/Chicago' ? 'selected' : '' }}>America/Chicago (CST)</option>
                                    <option value="America/Denver" {{ old('timezone', config('app.timezone')) == 'America/Denver' ? 'selected' : '' }}>America/Denver (MST)</option>
                                    <option value="America/Los_Angeles" {{ old('timezone', config('app.timezone')) == 'America/Los_Angeles' ? 'selected' : '' }}>America/Los_Angeles (PST)</option>
                                    <option value="Europe/London" {{ old('timezone', config('app.timezone')) == 'Europe/London' ? 'selected' : '' }}>Europe/London</option>
                                    <option value="Europe/Paris" {{ old('timezone', config('app.timezone')) == 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                                    <option value="Europe/Berlin" {{ old('timezone', config('app.timezone')) == 'Europe/Berlin' ? 'selected' : '' }}>Europe/Berlin</option>
                                    <option value="Europe/Madrid" {{ old('timezone', config('app.timezone')) == 'Europe/Madrid' ? 'selected' : '' }}>Europe/Madrid</option>
                                    <option value="Asia/Dubai" {{ old('timezone', config('app.timezone')) == 'Asia/Dubai' ? 'selected' : '' }}>Asia/Dubai</option>
                                    <option value="Asia/Tokyo" {{ old('timezone', config('app.timezone')) == 'Asia/Tokyo' ? 'selected' : '' }}>Asia/Tokyo</option>
                                    <option value="Asia/Shanghai" {{ old('timezone', config('app.timezone')) == 'Asia/Shanghai' ? 'selected' : '' }}>Asia/Shanghai</option>
                                    <option value="Asia/Kolkata" {{ old('timezone', config('app.timezone')) == 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                                    <option value="Africa/Casablanca" {{ old('timezone', config('app.timezone')) == 'Africa/Casablanca' ? 'selected' : '' }}>Africa/Casablanca</option>
                                    <option value="Africa/Cairo" {{ old('timezone', config('app.timezone')) == 'Africa/Cairo' ? 'selected' : '' }}>Africa/Cairo</option>
                                    <option value="Australia/Sydney" {{ old('timezone', config('app.timezone')) == 'Australia/Sydney' ? 'selected' : '' }}>Australia/Sydney</option>
                                    <option value="Pacific/Auckland" {{ old('timezone', config('app.timezone')) == 'Pacific/Auckland' ? 'selected' : '' }}>Pacific/Auckland</option>
                                </select>
                                @error('timezone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tax_rate" class="form-label fw-medium">Tax Rate (%)</label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control @error('tax_rate') is-invalid @enderror" id="tax_rate" name="tax_rate" value="{{ old('tax_rate', config('app.tax_rate', 0)) }}">
                            @error('tax_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Default tax rate applied to invoices and orders.</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2"></i>System Info</h5>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt class="text-muted small text-uppercase">Laravel Version</dt>
                        <dd class="mb-3">{{ app()->version() }}</dd>
                        <dt class="text-muted small text-uppercase">PHP Version</dt>
                        <dd class="mb-3">{{ phpversion() }}</dd>
                        <dt class="text-muted small text-uppercase">Environment</dt>
                        <dd class="mb-3"><span class="badge bg-{{ app()->environment('production') ? 'danger' : 'info' }}">{{ app()->environment() }}</span></dd>
                        <dt class="text-muted small text-uppercase">Debug Mode</dt>
                        <dd>{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</dd>
                    </dl>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-shield-check me-2"></i>Cache Controls</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Clear cached data to apply recent changes.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('settings.cache.clear') }}" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-arrow-clockwise me-1"></i>Clear Cache
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
