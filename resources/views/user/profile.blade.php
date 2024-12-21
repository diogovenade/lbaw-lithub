@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    @if (session('image_success'))
        <div class="alert alert-success" id="image-success-message">
            {{ session('image_success') }}
        </div>
    @endif

    @if (session('image_error'))
        <div class="alert alert-error" id="image-error-message">
            {{ session('image_error') }}
        </div>
    @endif

    @foreach (['success' => 'alert-success', 'new_password' => 'alert-error'] as $type => $class)
        @if (session($type) || $errors->has($type))
        <div class="alert {{ $class }}" id="{{ $type }}-message">
            {{ session($type) ?? $errors->first($type) }}
        </div>
        @endif
    @endforeach

    @if (session('password_mismatch'))
    <div class="alert alert-error" id="password_mismatch-message">
        {{ session('password_mismatch') }}
    </div>
@else
    <div class="alert alert-error" id="password_mismatch-message" style="display: none;">
        Passwords do not match.
    </div>
@endif

    <div class="profile-summary">
        <div class="profile-picture">
            <img src="{{ $user->getProfileImage() }}" alt="Profile Picture">
        </div>
        <div class="profile-info">
            <h2>{{ $user->name }}</h2>
            <h3>{{ $user->email}}</h3>
            <button type="button" class="btn btn-primary" id="edit-profile-btn">Edit</button>
        </div>
    </div>

    <div class="profile-container profile-details" style="display: none;">
        <span class="close" id="cancel-edit-btn">&times;</span>

        <div class="profile-picture">
            <img src="{{ $user->getProfileImage() }}" alt="Profile Picture">
            <button type="button" class="btn btn-primary" id="change-picture-btn">Change Picture</button>
        </div>

        <div id="profilePictureModal" class="modal">
            <div class="modal-content">
                <h2>Change Profile Picture</h2>
                <div class="modal-profile-picture">
                    <img id="modal-profile-image" src="{{ $user->getProfileImage() }}" alt="Profile Picture">
                </div>
                <form method="POST" action="/file/upload" enctype="multipart/form-data" class="modal-form">
                    @csrf
                    <input name="id" type="number" value="{{ $user->id }}" hidden>
                    <input name="type" type="text" value="profile" hidden>
                    <input id="profile-picture-input" name="file" type="file" required>
                    <div class="modal-buttons">
                        <button type="submit" class="action-button">Submit</button>
                    </div>
                </form>
                @if ($user->profile_picture)
                <form method="POST" action="/file/remove" enctype="multipart/form-data" class="modal-form">
                    @csrf
                    <input name="id" type="number" value="{{ $user->id }}" hidden>
                    <input name="type" type="text" value="profile" hidden>
                    <div class="modal-buttons">
                        <button type="submit" class="action-button">Remove</button>
                    </div>
                </form>
                @endif
            </div>
        </div>

        <form id="profile-form" method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="profile-section">
                <label for="name">Name <span style="color: red;">*</span></label>
                <input id="name" type="text" name="name" value="{{ $user->name }}" placeholder="Enter your name" required>
            </div>

            <div class="profile-section">
                <label for="email">Email <span style="color: red;">*</span></label>
                <input id="email" type="email" name="email" value="{{ $user->email }}" placeholder="Enter your email address" required>
            </div>

            <div class="profile-section">
                <label for="address">Address</label>
                <input id="address" type="text" name="address" value="{{ $user->address }}" placeholder="Enter your address">
            </div>

            <div class="profile-section">
                <label for="new_password">New Password</label>
                <input id="new_password" type="password" name="new_password" placeholder="Change your password" autocomplete="new_password">
            </div>

            <div class="profile-section">
                <label for="confirm_new_password">Confirm New Password</label>
                <input id="confirm_new_password" type="password" name="new_password_confirmation" placeholder="Confirm new password" autocomplete="confirm_new_password">
            </div>

            <button type="submit">Save Changes</button>
        </form>

        <button type="button" id="delete-account">Delete account</button>
    </div>

    <div class="purchase-history">
        <h2>Purchase History</h2>
        @php
            $filteredPurchaseHistory = $purchaseHistory->filter(function($order) {
                return $order->status !== 'Cancelled';
            });
        @endphp
        @if($filteredPurchaseHistory->isEmpty())
            <p>No purchase history available.</p>
        @else
            <ul class="order-list">
                @foreach($filteredPurchaseHistory as $order)
                    <li class="order-item">
                        <div class="order-header">
                            @foreach (['Order ID' => $order->id, 'Date' => $order->created_at, 'Status' => $order->status, 'Price' => '$' . number_format($order->amount, 2)] as $key => $value)
                            <strong>{{ $key }}:</strong> {{ $value }}<br>
                            @endforeach
                            @if($order->status !== 'Delivered')
                                <form method="POST" action="{{ route('order.cancel', $order->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to cancel this order?');">Cancel Order</button>
                                </form>
                            @endif
                        </div>
                        <div class="order-books">
                            <strong>Books:</strong>
                            <ul>
                                @foreach($order->order_Books as $orderBook)
                                <li>
                                    <a href="{{ url('books/' . $orderBook->book->id) }}">{{ $orderBook->book->title }}</a>
                                    &nbsp;(Quantity: {{ $orderBook->quantity }})
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <form id="delete-account-form" method="POST" action="" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script src="{{ asset('js/profile.js') }}"></script>
@endsection
