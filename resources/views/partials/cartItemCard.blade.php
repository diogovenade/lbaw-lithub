<div class="cart-item" data-id="{{ $item->id }}" data-price="{{ $item->book->price }}">
    <div>
        @php
            $imagePath = public_path('images/covers/' . $item->book->isbn . '.jpg');
        @endphp
        @if (file_exists($imagePath))
            <img src="{{ asset('images/covers/' . $item->book->isbn . '.jpg') }}" alt="{{ $item->book->title }}">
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
        <span class="total" style="margin-left: 10px;">$<span>{{ number_format($item->book->price * $item->quantity, 2) }}</span></span>
    </div>
    <div class="cart-item-remove">
        <button class="remove-button"><i class="fas fa-trash-alt"></i></button>
    </div>
</div>
