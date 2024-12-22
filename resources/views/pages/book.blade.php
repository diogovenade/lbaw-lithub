@extends('layouts.app')

@push('styles')
<link href="{{ url('css/book.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/book.js') }}"></script>
<script src="{{ asset('js/review.js') }}"></script>
@endpush

@section('content')

{{-- Display Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    
{{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (session('error'))
    <div class="alert alert-error">
        <p>{{ session('error') }}</p>
    </div>
@endif

<article id="bookdetails">
    <div class="top-section">
        <div class="top-left">
                <img src="{{ $book->getCoverImage() }}" width="250" height="400" alt="{{$book->title}}">

        </div>

        <div class="top-right">
            <h2>{{ $book->title }}</h2>
            <h3>
                @foreach ($book->authors as $author)
                    <a href="{{ route('authors.show', $author->id) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                @endforeach
            </h3>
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
            @if ($book->discount && $book->discount->percentage > 0)
                <span class="bookPrice" style="text-decoration: line-through;">{{ $book->price }}€</span>
                <span class="bookPrice">{{ number_format($book->price * (1 - $book->discount->percentage / 100), 2) }}€</span>
                <span class="discountPercentage">(-{{ $book->discount->percentage }}%)</span>
            @else
                <span class="bookPrice">{{ $book->price }}€</span>
            @endif
            <div class="bookPageActions">
                @if ($isAdmin)
                <a href="{{ url('editBook/' . $book->id) }}" id="edit-book-button" class="button" data-book-id="{{ $book->id }}">Edit Book</a>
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

    <div class="reviews">
    <h3>Reviews</h3>
    @if ($book->reviews->isNotEmpty())
        @foreach ($book->reviews as $review)
            <div class="single_review" data-review-id="{{ $review->id }}">
                <div class="review_info">
                    <p>
                        <span class="star-rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= floor($review->rating) ? 'star-filled' : 'star' }}">&#9733;</span>
                            @endfor
                        </span>
                    </p>
                    <p>
                        {{ is_null($review->user_id) ? 'Anonymous' : $review->user->name }}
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
        @endforeach
    @else
        <p>No reviews yet!</p>
    @endif

    @if (Auth::check() && !Auth::user()->is_admin)
        @if (Auth::user()->hasReceivedBook($book->id))
            @if (!$book->reviews->contains('user_id', Auth::id()))
                <button id="add-review-button">Add Review</button>
            @else
                <p><strong>You have already reviewed this book.</strong></p>
            @endif
        @else
            <p><strong>You can only review a purchased and delivered book.</strong></p>
        @endif
    @endif
</div>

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
