@extends('layouts.app')
@section('title', 'Profile')
@section('page-title', 'Profile')

@section('content')
<div class="profile-page">
    <div class="page-header">
        <h1>Profile Settings</h1>
        <p>Update your account information</p>
    </div>

    <div class="profile-card">
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <div class="role-badge {{ auth()->user()->role }}">
                    {{ ucfirst(auth()->user()->role) }}
                </div>
            </div>

            <button type="submit" class="btn-primary">Update Profile</button>
        </form>
    </div>
</div>
@endsection
