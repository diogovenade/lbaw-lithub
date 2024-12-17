<div class="wishlist-item" data-context="wishlist">
    <a href="{{url('/books/' . $item->book->id )}}">
        @php
            $imagePath = public_path('images/covers/' . $item->book->isbn . '.jpg');
        @endphp
        @if (file_exists($imagePath))
            <img src="{{ asset('images/covers/' . $item->book->isbn . '.jpg') }}" alt="{{ $item->book->title }}">
        @else
            <img src="{{ asset('noBookCover.jpg') }}" alt="No Cover">
        @endif
    </a>
    <div class="wishlist-item-details">
        <p><strong><a href="{{url('/books/' . $item->book->id )}}">{{ $item->book->title }}</a></strong></p>
        <p>Stock:
            @if ($item->book->stock > 0)
                Available
            @else
                Not available
            @endif
        </p>
    </div>
    <div class="wishlist-actions">
            <button class="wishlist-heart filled-heart" data-book-id="{{ $item->book->id }}">
                <i class="fa-heart fa-solid"></i>
            </button>
            <button id="add-to-cart-button" data-book-id="{{ $item->book->id }}" data-is-logged-in="{{ Auth::check() ? '1' : '0' }}">Add to cart</button>
    </div>
</div>
