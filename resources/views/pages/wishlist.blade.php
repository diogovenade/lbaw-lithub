@extends('layouts.app')

@push('styles')
<link href="{{ url('css/wishlist.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('js/book.js') }}"></script>
@endpush

@section('content')
<div class="wishlist">
    @each('partials.wishlistItemCard', $wishlist, 'item')
</div>
@endsection
