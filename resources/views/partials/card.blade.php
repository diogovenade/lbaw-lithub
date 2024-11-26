@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/cart.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
@endpush

@section('content')
<div class="cart">
    <h1>Your Cart</h1>
    @each('partials.cartItemCard', $cart, 'item')

    @if ($cart->isNotEmpty())
        <div class="checkout">
            <form id="checkout-form" method="POST" action="{{ route('cart.checkout') }}">
                @csrf
                <div class="checkout-details">
                    <label for="address">Shipping Address:</label>
                    <input type="text" id="address" name="address" required>

                    <label for="zip_code">Zip Code:</label>
                    <input type="text" id="zip_code" name="zip_code" required>

                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                <button type="submit" class="btn btn-primary">Checkout</button>
            </form>
        </div>
    @else
        <p>Your cart is empty!</p>
    @endif
</div>
@endsection
