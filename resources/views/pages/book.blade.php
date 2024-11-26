@extends('layouts.app')

@push('styles')
<link href="{{ url('css/book.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/book.js') }}"></script>
@endpush

@section('content')
<article id="bookdetails">
    <div class="top-section">
        <div class="top-left">
            <div style="background-color: #ccc; display: flex; align-items: center; justify-content: center;">
                <img class="bookCardInfo" src="{{ file_exists(public_path('images/covers/' . $book->isbn . '.jpg')) 
                                             ? url('images/covers/' . $book->isbn . '.jpg') 
                                             : url('images/covers/noBookCover.jpg') }}" width="250" height="400">
            </div>

        </div>

        <div class="top-right">
            <h1>{{ $book->title }}</h1>
            <h2>
                @foreach ($book->authors as $author)
                    <a href="{{ route('authors.show', $author->id) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                @endforeach
            </h2>
            <p>
                <span class="star-rating">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= floor($avgRating))
                            <span class="star-filled">&#9733;</span>
                        @else
                            <span class="star">&#9733;</span>
                        @endif
                    @endfor
                </span>
                 ({{ $book->reviews->count() }})
            </p>
            <button id="add-to-cart-button" data-book-id="{{ $book->id }}" data-is-logged-in="{{ Auth::check() ? '1' : '0' }}">Add to cart</button>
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
            <p>Dimensions: {{ $book->width }}cm x {{ $book->height }}cm x {{ $book->thickness }}cm</p>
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
        <div class ="single_review">
            <div class="review_info">
                <p>
                    <span class="star-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($review->rating))
                                <span class="star-filled">&#9733;</span>
                            @else
                                <span class="star">&#9733;</span>
                            @endif
                        @endfor
                    </span>
                </p>
                <p> {{ $review->user->name }} | {{ $review->date }}</p>
            </div>
            <p>{{ $review->comment }}</p>
        </div>
        @endforeach
    </div>

</article>
@endsection
