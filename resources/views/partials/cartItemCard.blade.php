<div class="cart-item">
    <div>
        <img src="{{ asset('images/book' . $item->book->id . '.jpeg') }}" alt="{{ $item->book->title }}">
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
</div>