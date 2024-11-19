@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="profile-container">
        <form id="profile-form" method="POST" action="{{ route('user.update', $user->id) }}">
            @csrf
            @method('PUT')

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

    <script src="{{ asset('js/profile.js') }}"></script>
@endsection