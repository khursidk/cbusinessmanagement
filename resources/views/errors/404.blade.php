@extends('layout.frontend')

@section('title', 'Page Not Found')

@section('content')

<div class="container text-center" style="padding:120px 0;">
    <h1 style="font-size:120px; font-weight:700;">404</h1>
    <h2>Oops! Page Not Found</h2>
    <p class="mt-3">
        The page you are looking for might have been removed,
        had its name changed, or is temporarily unavailable.
    </p>

    <div class="mt-4">
        <a href="{{ route('home') }}" class="theme-btn3">
            Go Back Home
        </a>
    </div>
</div>

@endsection
