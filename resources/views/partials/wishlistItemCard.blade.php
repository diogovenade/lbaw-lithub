<div class="wishlist-item">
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
        <div class="wishlist-item-remove">
            <button class="remove-button"><i class="fa-heart fa-solid filled-heart"></i></button>
        </div>
        <div class="wishlist-item-add">
            <button class="add-to-cart">Add to cart</button>
        </div>
    </div>
</div>
