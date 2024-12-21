@extends('layouts.app')
@push('styles')
<link href="{{ url('css/error.css') }}" rel="stylesheet">    
@endpush

@section('content')

    <div class="errorWrapper">
        <span class="ErrorCode">404</span>
        <span class="ErrorDescription">Could not find that page, please try again</span>
    </div>
@endsection