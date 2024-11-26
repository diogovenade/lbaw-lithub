@extends('layouts.app')

@section('title', $author->name)

@push('styles')
<link href="{{ url('css/author.css') }}" rel="stylesheet">
<link href="{{ url('css/book.css') }}" rel="stylesheet">
@endpush

@section('content')
<article id="author-details">
    <div class="hero-section">
        <div class="author-image">
            <img src="{{ asset('images/author/' . $author->id . '.jpg') }}" 
                 alt="Picture of {{ $author->name }}" 
                 onerror="this.onerror=null;this.src='{{ asset('images/default-author.png') }}';">
        </div>
        <div class="author-info">
            <h1>{{ $author->name }}</h1>
            <p class="biography">{{ $author->biography }}</p>
        </div>
    </div>

    <!-- Books Section -->
    <section class="books-section">
        <h2>Books by {{ $author->name }}</h2>
        <ul class="book-list">
            @forelse ($author->books as $book)
                <li class="book-item">
                    <a href="{{ route('book.show', $book->id) }}">
                        <!-- Book Cover -->
                        <div class="book-cover">
                            @php
                                $bookCoverPath = 'images/covers/' . $book->isbn . '.jpg';
                                $coverExists = file_exists(public_path($bookCoverPath));
                            @endphp
                            <img src="{{ $coverExists ? asset($bookCoverPath) : asset('images/covers/noBookCover.jpg') }}" 
                                 alt="{{ $book->title }} Cover">
                        </div>
                        
                        <!-- Book Title in Bold -->
                        <div class="book-title">
                            <strong>{{ $book->title }}</strong>
                        </div>
                        
                        <!-- Book Price in a New Row -->
                        <div class="book-price">
                            <p>Price: ${{ $book->price }}</p> <!-- Display Book Price -->
                        </div>
                        
                        <!-- Star Rating in a New Row -->
                        <div class="book-rating">
                            <span class="star-rating">
                                @php
                                    $avgRating = $book->reviews->avg('rating');
                                @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= floor($avgRating))
                                        <span class="star-filled">&#9733;</span>
                                    @else
                                        <span class="star">&#9733;</span>
                                    @endif
                                @endfor
                            </span>
                            <p>({{ $book->reviews->count() }} reviews)</p> <!-- Display Reviews Count -->
                        </div>
                    </a>
                </li>
            @empty
                <p>No books available for this author.</p>
            @endforelse
        </ul>
    </section>
</article>
@endsection
