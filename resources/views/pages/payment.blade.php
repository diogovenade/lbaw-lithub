@extends('layouts.app')

@section('content')
<div class="payment">
    <h1>Select Payment Method</h1>
    <form id="payment-form" method="POST" action="{{ route('cart.checkout') }}">
        @csrf
        <input type="hidden" name="address" value="{{ $address }}">
        <input type="hidden" name="zip_code" value="{{ $zip_code }}">
        <input type="hidden" name="phone" value="{{ $phone }}">

        <div class="payment-method">
            <label>
                <input type="radio" name="payment_type" value="Transfer" required>
                Transfer
            </label>
            <div id="transfer-details" class="payment-details transfer-details">
                <label for="iban">IBAN:</label>
                <input type="text" id="iban" name="iban">
                
                <label for="account_id">Account ID:</label>
                <input type="text" id="account_id" name="account_id">
                
                <label for="swift">SWIFT:</label>
                <input type="text" id="swift" name="swift">
            </div>
        </div>

        <div class="payment-method">
            <label>
                <input type="radio" name="payment_type" value="Card" required>
                Card
            </label>
            <div id="card-details" class="payment-details card-details">
                <label for="card_number">Card Number:</label>
                <input type="text" id="card_number" name="card_number">
            </div>
        </div>

        <div class="payment-method">
            <label>
                <input type="radio" name="payment_type" value="MBWay" required>
                MBWay
            </label>
            <div id="mbway-details" class="payment-details mbway-details">
                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Checkout</button>
    </form>
</div>

<script src="{{ asset('js/payment.js') }}"></script>
@endsection