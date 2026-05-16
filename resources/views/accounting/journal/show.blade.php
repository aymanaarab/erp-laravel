@extends('layouts.app')
@section('title', 'Journal Entry Details')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between"><h5 class="mb-0">Journal Entry #{{ $entry->entry_number }}</h5><a href="{{ route('journal-entries.index') }}" class="btn btn-secondary btn-sm">Back</a></div>
    <div class="card-body">
        <div class="row mb-3"><div class="col-md-6"><strong>Entry #:</strong> {{ $entry->entry_number }}</div><div class="col-md-6"><strong>Date:</strong> {{ $entry->entry_date }}</div></div>
        <div class="row mb-3"><div class="col-12"><strong>Description:</strong> {{ $entry->description ?? '-' }}</div></div>
        <div class="row mb-3"><div class="col-12"><strong>Created By:</strong> {{ $entry->creator->name ?? 'N/A' }}</div></div>
    </div>
</div>
@endsection
