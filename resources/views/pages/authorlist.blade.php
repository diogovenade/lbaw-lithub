@extends('layouts.app')

@section('title', 'LitHub - Authors')

@push('styles')
<link href="{{ asset('css/author.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/author.js') }}"></script>
@endpush

@section('content')
<section id="author-list">
    <div class="header">
        <h1>Discover Authors</h1>
        <p class="subtitle">Explore a collection of brilliant minds behind your favorite books.</p>
    </div>

    <!-- Alphabet Filter -->
    <div class="alphabet-filter">
        @foreach(range('A', 'Z') as $letter)
            <a href="{{ route('authorlist.filter', ['letter' => $letter]) }}" class="alphabet-link">{{ $letter }}</a>
        @endforeach
        <br></br>
    </div>

    <div class="author-container">
        @foreach($authors as $author)
        <div class="author-card">
            <div class="author-image">
                <!-- Dynamically use the author's profile picture -->
                <img src="{{ url('author/' . $author->picture) }}" alt="Picture of {{ $author->name }}" onerror="this.onerror=null;this.src='{{ asset('images/default-author.png') }}';">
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
