@extends('layouts.app')
@push('styles')
<link href="{{ url('css/error.css') }}" rel="stylesheet">    
@endpush

@section('content')

    <div class="errorWrapper">
        <span class="ErrorCode">401</span>
        <span class="ErrorDescription">You need to be authenticated to do that.</span>
    </div>
@endsection