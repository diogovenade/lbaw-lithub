@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="profile-container">
        <div class="profile-picture">
            <img src="{{ $user->getProfileImage() }}" alt="Profile Picture">

            <div class="profile-picture-actions">
                <form method="POST" action="/file/upload" enctype="multipart/form-data">
                    @csrf
                    <input name="id" type="number" value="{{ $user->id }}" hidden>
                    <input name="type" type="text" value="profile" hidden>
                    <input name="file" type="file" required>
                    <button type="submit" class="action-button">Submit</button>
                </form>
                <form method="POST" action="/file/remove" enctype="multipart/form-data">
                    @csrf
                    <input name="id" type="number" value="{{ $user->id }}" hidden>
                    <input name="type" type="text" value="profile" hidden>
                    <button type="submit" class="action-button">Remove</button>
                </form>
            </div>
        </div>

        <form id="profile-form" method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @foreach (['name' => 'text', 'email' => 'email', 'address' => 'text'] as $field => $type)
            <div class="profile-section">
                <label for="{{ $field }}">{{ ucfirst($field) }}</label>
                <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ $user->$field }}">
            </div>
            @endforeach

            @foreach (['new_password' => 'password', 'new_password_confirmation' => 'password'] as $field => $type)
            <div class="profile-section">
                <label for="{{ $field }}">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}">
            </div>
            @endforeach

            <button type="submit">Save Changes</button>
        </form>

        @foreach (['success' => 'alert-success', 'new_password' => 'alert-error'] as $type => $class)
        @if (session($type) || $errors->has($type))
        <div class="alert {{ $class }}" id="{{ $type }}-message">
            {{ session($type) ?? $errors->first($type) }}
        </div>
        @endif
        @endforeach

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
                            @foreach (['Date' => $order->created_at, 'Status' => $order->status, 'Price' => '$' . number_format($order->amount, 2)] as $key => $value)
                            <strong>{{ $key }}:</strong> {{ $value }}<br>
                            @endforeach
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

    <script src="{{ asset('js/profile.js') }}"></script>
@endsection
