@extends('layouts.app')

@section('title', 'LitHub - Authors')

@push('styles')
<link href="{{ asset('css/author.css') }}" rel="stylesheet">
@endpush

@section('content')
<section id="author-list">
    <div class="header">
        <h1>Discover Authors</h1>
        <p class="subtitle">Explore a collection of brilliant minds behind your favorite books.</p>
    </div>

    <div class="author-container">
        @foreach($authors as $author)
        <div class="author-card">
            <div class="author-image">
                <!-- Always use the default image -->
                <img src="{{ asset('images/default-author.png') }}" alt="Author Picture">
            </div>
            <div class="author-info">
                <h2 class="author-name">{{ $author->name }}</h2>
                <p class="author-bio">{{ Str::limit($author->biography, 100) }}</p>
                <a href="{{ url('/authors', $author->id) }}" class="author-link">View Profile</a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection
