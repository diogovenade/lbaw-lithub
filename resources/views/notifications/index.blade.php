@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Notifications</h1>
    @if($notifications->isEmpty())
        <p style="text-align: center;">You're all caught up!</p>
    @else
        <ul>
            @foreach($notifications as $notification)
                <li class="notification-item">
                    {{ $notification->notification_message }}
                    <form action="{{ route('notifications.delete') }}" method="POST" class="delete-notification-form">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $notification->id }}">
                        <button type="submit" class="delete-notification-button">&times;</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection