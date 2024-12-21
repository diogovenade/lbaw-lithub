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
                <div id="bookPriceWrapper">
                    @if ($book->discount && $book->discount->percentage > 0)
                        <p class="bookCardInfo align-text-right" style="text-decoration: line-through;">{{ $book->price }}€</p>
                        <p class="bookCardInfo align-text-right">{{ number_format($book->price * (1 - $book->discount->percentage / 100), 2) }}€</p>
                    @else
                        <p class="bookCardInfo align-text-right">{{ $book->price }}€</p>
                    @endif
                </div>
            </a>
        </div>
    </div>
</article>
