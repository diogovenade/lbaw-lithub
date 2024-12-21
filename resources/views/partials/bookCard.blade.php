<article data-id="{{ $book->id }}" class="bookCard">
    <a href="{{url('books/' . $book->id)}}">
        <img class="bookCardInfo" src="{{ file_exists(public_path('images/covers/' . $book->isbn . '.jpg')) 
                                             ? url('images/covers/' . $book->isbn . '.jpg') 
                                             : url('images/covers/noBookCover.jpg') }}">
    </a>
    <div class="bookInfo">
        <a class="overflow-hidden" href="{{url('books/' . $book->id)}}">
            <p class="bookCardInfo"><strong>{{ $book->title }}</strong></p>
        </a>
        <div class="bookActions">
            @if (Auth::check() && !Auth::user()->is_admin)
                @auth
                    <button class="wishlist-heart {{ $book->in_wishlist ? 'filled-heart' : '' }}" data-book-id="{{ $book->id }}">
                        <i class="fa-heart {{ $book->in_wishlist ? 'fa-solid' : 'fa-regular' }}"></i>
                    </button>
                @endauth
            @endif
            <a class="overflow-hidden" href="{{url('books/' . $book->id)}}">
                <div id="bookPriceWrapper" >
                    <p class="bookCardInfo align-text-right">{{$book->price}}€</p>
                </div>
            </a>
        </div>
    </div>
</article>
