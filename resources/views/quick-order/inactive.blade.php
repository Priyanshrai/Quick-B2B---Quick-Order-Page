@extends('layouts.app')

@section('title', 'Quick Order — Not Available')

@section('content')

<div class="sl-empty-state">
    <i class="bi bi-exclamation-circle"></i>
    <h4>Quick Order Not Available</h4>
    <p>This store is not active or the app has not been installed yet.</p>
    <a href="{{ route('home') }}" class="sl-btn sl-btn-primary" style="margin-top:12px">Go to Home</a>
</div>

@endsection
