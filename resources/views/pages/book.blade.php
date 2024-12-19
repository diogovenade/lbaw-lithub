@extends('layouts.app')

@push('styles')
<link href="{{ url('css/book.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/book.js') }}"></script>
<script src="{{ asset('js/review.js') }}"></script>
@endpush

@section('content')
<article id="bookdetails">
    <div class="top-section">
        <div class="top-left">
                <img src="{{ file_exists(public_path('images/covers/' . $book->isbn . '.jpg')) 
                                             ? url('images/covers/' . $book->isbn . '.jpg') 
                                             : url('images/covers/noBookCover.jpg') }}" width="250" height="400">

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
            <p><span class="bookPrice">{{ $book->price }}€</span></p>
            <div class="bookPageActions">
                @if ($isAdmin)
                    <a href="/editBook/{{str($book->id)}}"><button id="edit-book-button" data-book-id="{{ $book->id }}" >Edit Book</button></a>
                @else
                    <button id="add-to-cart-button" data-book-id="{{ $book->id }}" data-is-logged-in="{{ Auth::check() ? '1' : '0' }}">Add to cart</button>
                    @auth
                        <button class="wishlist-heart {{ $inWishlist ? 'filled-heart' : '' }}" data-book-id="{{ $book->id }}">
                            <i class="fa-heart {{ $inWishlist ? 'fa-solid' : 'fa-regular' }}"></i>
                        </button>
                    @endauth
                @endif
            </div>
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

    @if ($book->reviews->isNotEmpty())
        <div class="reviews">
            <h3>Reviews</h3>
            @foreach ($book->reviews as $review)
            <div class ="single_review" data-review-id="{{ $review->id }}">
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
                    <p>
                        @if (is_null($review->user_id))
                            Anonymous
                        @else
                            {{ $review->user->name }}
                        @endif
                        | {{ \Carbon\Carbon::parse($review->date)->format('Y-m-d') }}
                    </p>
                </div>
                <p class="review-comment">{{ $review->comment }}</p>
                @if (Auth::check() && Auth::id() === $review->user_id)
                    <form method="POST" action="{{ route('reviews.delete', $review->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete this review?')">Delete</button>
                    </form>
                    <button type="button" class="edit-button" data-review-id="{{ $review->id }}">Edit</button>
                    
                    <form method="POST" action="{{ route('reviews.update', $review->id) }}" class="edit-form">
                        @csrf
                        @method('PUT')
                        <label for="rating">Rating:</label>
                        <select name="rating" id="rating" required>
                            @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ $i === $review->rating ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                        <label for="comment">Comment:</label>
                            <textarea name="comment" rows="4">{{ $review->comment }}</textarea>
                            <button type="submit">Submit</button>
                            <button type="button" class="cancel-button">Cancel</button>
                    </form>
                @elseif (Auth::check() && Auth::user()->is_admin)
                    <form class="remove-user-form" method="POST" action="/reviews/{{$review->id}}">
                        <input type="hidden" name="user_id" value="{{Auth::id()}}" >
                        @csrf
                        @method('DELETE')
                        <button class="remove-review-btn" type="submit">Remove Review</button>
                    </form>
                @endif
                
            </div>
            @if (Auth::check() && !Auth::user()->is_admin && !$book->reviews->contains('user_id', Auth::id()) && Auth::user()->hasReceivedBook($book->id))
            <button id="add-review-button">Add Review</button>
            @endif
            @endforeach
        </div>
    @else
        <div class="reviews">
            <h3>Reviews</h3>
            <p>No reviews yet!</p>
            @if (Auth::check() && !Auth::user()->is_admin && !$book->reviews->contains('user_id', Auth::id()) && Auth::user()->hasReceivedBook($book->id))
            <button id="add-review-button">Add Review</button>
            @endif
        </div>
    @endif

    @if (Auth::check() && !Auth::user()->is_admin && !$book->reviews->contains('user_id', Auth::id()))
    <div id="reviewModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Write a Review:</h3>
            <form method="POST" action="{{ route('reviews.store') }}">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <label for="rating">Rating:</label>
                <select name="rating" id="rating" required>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                <label for="comment">Comment:</label>
                <textarea name="comment" id="comment" rows="4"></textarea>
                <button type="submit">Submit Review</button>
            </form>
        </div>
    </div>
    @endif

</article>
@endsection
