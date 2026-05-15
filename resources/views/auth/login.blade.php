@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<div class="auth-container">
    <div class="auth-visual">
        <div class="auth-visual-content">
            <div class="brand-large">
                <i data-lucide="shopping-bag"></i>
                <span>ElectroServ</span>
            </div>
            <h1>Run your electronics and supermarket<br><span>operations with confidence.</span></h1>
            <p>Inventory, services, and retail workflows tailored for electronics stores, service desks, and supermarket shelves.</p>

            <div class="auth-features">
                <div class="auth-feature">
                    <i data-lucide="shopping-cart"></i>
                    <span>Multi-category retail inventory</span>
                </div>
                <div class="auth-feature">
                    <i data-lucide="clock"></i>
                    <span>Fast service desk and stock updates</span>
                </div>
                <div class="auth-feature">
                    <i data-lucide="truck"></i>
                    <span>Shop floor and backoffice sync</span>
                </div>
            </div>
        </div>
        <div class="auth-bg-shapes">
            <div class="shape s1"></div>
            <div class="shape s2"></div>
            <div class="shape s3"></div>
        </div>
    </div>

    <div class="auth-form-area">
        <div class="auth-form-box">
            <div class="auth-form-header">
                <h2>Welcome back</h2>
                <p>Sign in to your account to continue</p>
            </div>

            @if($errors->any())
                <div class="form-alert error">
                    <i data-lucide="alert-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email">Work email</label>
                    <div class="input-wrapper">
                        <i data-lucide="mail" class="input-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="team@electronicsupermarket.com"
                            required
                            class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="password">Password</label>
                    </div>
                    <div class="input-wrapper">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        >
                        <button type="button" class="input-toggle" id="togglePassword">
                            <i data-lucide="eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check-row">
                    <label class="custom-check">
                        <input type="checkbox" name="remember">
                        <span class="checkmark"></span>
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn-primary-full">
                    <span>Sign In</span>
                    <i data-lucide="arrow-right"></i>
                </button>
            </form>

            <div class="auth-divider">
                <span>Demo credentials</span>
            </div>

            <div class="demo-creds">
                <div class="demo-cred" data-email="admin@demo.com" data-pass="password">
                    <div class="demo-role admin">Admin</div>
                    <span>admin@demo.com</span>
                </div>
                <div class="demo-cred" data-email="staff@demo.com" data-pass="password">
                    <div class="demo-role staff">Staff</div>
                    <span>staff@demo.com</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection