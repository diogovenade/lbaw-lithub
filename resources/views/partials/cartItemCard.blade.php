<div class="cart-item" data-id="{{ $item->id }}">
    <div>
        @php
            $imagePath = public_path('images/book' . $item->book->id . '.jpeg');
        @endphp
        @if (file_exists($imagePath))
            <img src="{{ asset('images/book' . $item->book->id . '.jpeg') }}" alt="{{ $item->book->title }}">
        @else
            <img src="{{ asset('noBookCover.jpg') }}" alt="No Cover">
        @endif
    </div>
    <div class="cart-item-details">
        <p><strong>{{ $item->book->title }}</strong></p>
        <p>Stock:
            @if ($item->book->stock > 0)
                Available
            @else
                Not available
            @endif
        </p>
    </div>
    <div class="cart-item-quantity">
        <button>-</button>
        <span>{{ $item->quantity }}</span>
        <button>+</button>
    </div>
    <div class="cart-item-remove">
        <button class="remove-button"><i class="fas fa-trash-alt"></i></button>
    </div>
</div>