@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="profile-container">
        
        <form id="profile-form" method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="profile-picture">
                <img src="{{ $user->profile_picture ? asset('/storage/images/' . $user->profile_picture) : asset('images/profile.jpg') }}" alt="Profile Picture">
                <input type="file" id="profile-picture-input" name="profile_picture" style="display: none;">
                <div class="profile-picture-actions">
                    <button type="button" id="change-profile-picture">Change Picture</button>
                    <button type="submit" name="remove_profile_picture" value="true">Remove Picture</button>
                </div>
            </div>

            <div class="profile-section">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ $user->name }}">
            </div>

            <div class="profile-section">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ $user->email }}">
            </div>

            <div class="profile-section">
                <label for="address">Address</label>
                <input id="address" type="text" name="address" value="{{ $user->address }}">
            </div>

            <div class="profile-section">
                <label for="new_password">New Password</label>
                <input id="new_password" type="password" name="new_password">
            </div>

            <div class="profile-section">
                <label for="confirm_new_password">Confirm New Password</label>
                <input id="confirm_new_password" type="password" name="new_password_confirmation">
            </div>

            <button type="submit">Save Changes</button>
        </form>

        @if (session('success'))
            <div class="alert alert-success" id="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('new_password'))
            <div class="alert alert-error" id="error-message">{{ $errors->first('new_password') }}</div>
        @endif

        <div class="alert alert-error" id="password-mismatch-error" style="display: none;">Passwords do not match!</div>
    </div>

    <div class="purchase-history">
        <h2>Purchase History</h2>
        @if($purchaseHistory->isEmpty())
            <p>No purchase history available.</p>
        @else
            <ul class="order-list">
                @foreach($purchaseHistory as $order)
                    <li class="order-item">
                        <div class="order-header">
                            <strong>Date:</strong> {{ $order->created_at }}<br>
                            <strong>Status:</strong> {{ $order->status }}<br>
                            <strong>Price:</strong> ${{ number_format($order->amount, 2) }}<br>
                        </div>
                        <div class="order-books">
                            <strong>Books:</strong>
                            <ul>
                                @foreach($order->order_Books as $orderBook)
                                <li>
                                    <a href="{{ url('books/' . $orderBook->book->id) }}">{{ $orderBook->book->title }}</a>&nbsp;(Quantity: {{ $orderBook->quantity }})
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <script src="{{ asset('js/profile.js') }}"></script>
@endsection