@extends('layouts.app')

@section('title', 'Book Details')

@push('styles')
<link href="{{ url('css/author.css') }}" rel="stylesheet">
@endpush

@section('content')
<article id="author-details">
    <div class="hero-section">
        <div class="author-image">
            <div class="image-placeholder">
                <span>Image Placeholder</span>
            </div>
        </div>
        <div class="author-info">
            <h1>{{ $author->name }}</h1>
            <p class="biography">{{ $author->biography }}</p>
        </div>
    </div>

</article>
@endsection