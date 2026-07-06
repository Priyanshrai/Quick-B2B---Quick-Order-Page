@extends('layouts.app')

@section('title', 'Quick Order - Store Not Available')

@section('content')
<div class="container text-center py-5">
    <i class="bi bi-exclamation-circle" style="font-size: 4rem; color: var(--text-secondary);"></i>
    <h3 class="mt-3">Quick Order Not Available</h3>
    <p class="text-muted">This store is not active or the app has not been installed yet.</p>
    <p class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-primary">Go to Home</a>
    </p>
</div>
@endsection
