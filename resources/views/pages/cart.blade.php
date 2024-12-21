@extends('layouts.app')

@push('styles')
<link href="{{ url('css/cart.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
@endpush

@section('content')
<div class="cart">
    <h1>Your Cart</h1>

    {{-- Display success message --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
            <br>
            <a href="{{ route('user.profile', ['user' => auth()->user()->id]) }}" class="btn btn-link">
                <b>Click here to check your purchase history and status updates</b>
            </a>
        </div>
    @endif

    @if ($cart->isNotEmpty())
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Book Title</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($cart as $item)
                @php
                    $discountedPrice = $item->book->discount 
                        ? $item->book->price * (1 - $item->book->discount->percentage / 100) 
                        : $item->book->price;
                    $itemTotal = $discountedPrice * $item->quantity;
                @endphp
                    <tr data-id="{{ $item->id }}">
                        <td>
                            @php
                                $imagePath = public_path('images/covers/' . $item->book->isbn . '.jpg');
                            @endphp
                            @if (file_exists($imagePath))
                                <a class="cart-item" href="{{ route('book.show', ['id' => $item->book->id]) }}">
                                    <img src="{{ asset('images/covers/' . $item->book->isbn . '.jpg') }}" alt="{{ $item->book->title }}" style="width: 60px; height: auto;">
                                </a>
                            @else
                                <a class="cart-item" href="{{ route('book.show', ['id' => $item->book->id]) }}">
                                    <img src="{{ asset('images/covers/noBookCover.jpg') }}" alt="No Cover" style="width: 60px; height: auto;">
                                </a>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('book.show', ['id' => $item->book->id]) }}">
                                {{ $item->book->title }}
                            </a>
                        </td>
                        <td>
                            <div class="cart-item-quantity">
                                <button class="btn btn-sm btn-outline-secondary quantity-decrement">-</button>
                                <span class="quantity">{{ $item->quantity }}</span>
                                <button class="btn btn-sm btn-outline-secondary quantity-increment">+</button>
                            </div>
                        </td>
                        <td data-price="{{ $item->book->price }}">${{ number_format($itemTotal, 2) }}</td>
                        <td>
                            <button class="btn btn-danger btn-sm remove-button"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                    @php $total += $itemTotal; @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><strong>${{ number_format($total, 2) }}</strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="checkout mt-4">
            <form id="checkout-form" method="POST" action="{{ route('cart.paypal') }}">
                @csrf
                <input type="hidden" name="total_amount" value="{{ $total }}">
                <div class="checkout-details mb-3">
                    <label for="address">Shipping Address:</label>
                    <input type="text" id="address" name="address" class="form-control" value="{{ $user->address }}" required>

                    <label for="zip_code" class="mt-3">Zip Code:</label>
                    <input type="text" id="zip_code" name="zip_code" class="form-control" required>

                    <label for="phone" class="mt-3">Phone Number:</label>
                    <input type="text" id="phone" name="phone" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Proceed to Payment</button>
            </form>
        </div>
    @else
        @if (!session('success'))
            <p>Your cart is empty! <a href="{{ route('mainpage') }}" class="btn btn-link"><b>Click here</b></a> to explore books on the main page.</p>
        @endif
    @endif
</div>
@endsection