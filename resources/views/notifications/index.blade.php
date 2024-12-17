@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Notifications</h1>
    @if($notifications->isEmpty())
        <p style="text-align: center;">You have no notifications.</p>
    @else
        <ul>
            @foreach($notifications as $notification)
                <li>
                    {{ $notification->notification_message }}
                    <form action="{{ route('notifications.delete') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $notification->id }}">
                        <button type="submit">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection