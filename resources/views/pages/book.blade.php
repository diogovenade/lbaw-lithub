@extends('layouts.app')

@section('title', 'Book Details')

<!--  Adicionar o footer e o navbar-->

@push('styles')
<link href="{{ url('css/book.css') }}" rel="stylesheet">
@endpush

@section('content')
<article id="bookdetails">
    <div class="top-section">
        <div class="top-left">
            <div style="width: 150px; height: 200px; background-color: #ccc; display: flex; align-items: center; justify-content: center;">
                <span>Image Placeholder</span>
            </div>
        </div>

        <div class="top-right">
            <h1>{{ $book->title }}</h1>
            <h2>
                @foreach ($book->authors as $author)
                    {{ $author->name }} @if(!$loop->last), @endif
                @endforeach
            </h2>
            <p>Average Rating: {{ $avgRating ? number_format($avgRating, 2) : 'No ratings yet' }} ({{ $book->reviews->count() }})</p>
            <button>Add to cart</button>
        </div>
    </div>

    <div class="bottom-section">
        <div class="bottom-left">
            <h3>Book Details</h3>
            <p>ISBN: {{ $book->isbn }}</p>
            <p>Genre(s): 
                @foreach($book->categories as $category)
                    {{ $category->name }}@if(!$loop->last), @endif
                @endforeach
            </p>
            <p>Language: {{ $book->language }}</p>
            <p>Editor: {{ $book->publisher->name }}</p>
            <p>Publish date: {{ $book->pub_date }}</p>
            <p>Dimensions: {{ $book-> width }}cm x {{ $book->height }}cm x {{ $book->thickness }}cm</p>
            <p>Binding: {{ $book->binding }}</p>
        </div>

        <div class="bottom-right">
            <h3> Overview: </h3>
            <p> {{ $book->synopsis }} </p>
        </div>
    </div>

    <div class="reviews">
        <h3>Reviews:</h3>
        @foreach ($book->reviews as $review)
            <p>{{ $review->date}} {{ $review->rating}} starts: {{ $review->comment }}</p>
        @endforeach
    </div>

</article>
@endsection