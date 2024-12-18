@extends('layouts.app')

@section('content')

<form method="POST" action="/recoverpassword/send">
    @csrf
    <label for="email">Your email</label>
    <input id="email" type="email" name="email" placeholder="Email" required>
    <button type="submit">Send</button>
</form>


@endsection