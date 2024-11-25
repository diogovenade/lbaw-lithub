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
                <img class="bookCardInfo" src="{{ file_exists(public_path('images/covers/' . $book->isbn . '.jpg')) 
                                             ? url('images/covers/' . $book->isbn . '.jpg') 
                                             : url('images/covers/noBookCover.jpg') }}">
            </div>
        </div>

        <div class="top-right">
            <h1>{{ $book->title }}</h1>
            <h2>
                @foreach ($book->authors as $author)
                    {{ $author->name }} @if(!$loop->last), @endif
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
            @if (!Auth::check())
                <a><button>Add to cart</button></a>
            @elseif (Auth::user()->is_admin)
                <a><button>Edit book</button></a>
                <a><button>Remove Book</button></a>
                <div class="confirmationPop-up" hidden>
                    <span>Are you sure you want to remove this book?</span>
                    <a><button>YES</button></a>
                    <a><button>NO</button></a>
                </div>
            @else
                <a><button>Add to cart</button></a>
            @endif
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