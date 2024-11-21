@extends('layouts.app')

@push('styles')
<link href="{{ asset('css/cart.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="cart">
    <h1>Your Cart</h1>
    @each('partials.cartItemCard', $cart, 'item')
</div>
@endsection