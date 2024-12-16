@extends('layouts.app')

@push('styles')
<link href="{{ url('css/wishlist.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="wishlist">
    @each('partials.wishlistItemCard', $wishlist, 'item')
</div>
@endsection
