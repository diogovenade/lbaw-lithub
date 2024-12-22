@extends('layouts.app')
@push('styles')
<link href="{{ url('css/error.css') }}" rel="stylesheet">    
@endpush

@section('content')

    <div class="errorWrapper">
        <span class="ErrorCode">403</span>
        <span class="ErrorDescription">Whatever you tried to do is beyond your permissions, please dont try that again.</span>
    </div>
@endsection