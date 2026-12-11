@extends('pages.layout')

@section('title', 'Choose a New Password — BRX Agro Global')
@section('description', 'Set a new password for your BRX Agro Global buyer account.')
@section('robots', 'noindex, nofollow')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <a href="{{ route('login') }}" class="breadcrumb-link">Sign In</a> / <span class="text-white-50">Reset Password</span>
        </nav>
        <h1 class="display-6 mb-3">Choose a New Password</h1>
        <p class="lead mx-auto mb-0" style="max-width: 620px;">Your reset link is valid for a limited time. Create a strong password you have not used before.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 560px;">
    <div class="content-card p-4 p-md-5 content-section">
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    value="{{ old('email', $email) }}"
                    autocomplete="email"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">New password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                    autocomplete="new-password"
                    autofocus
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">
                    At least 8 characters with uppercase and lowercase letters, a number and a symbol.
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Confirm new password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control form-control-lg"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">
                <i class="bi bi-shield-lock me-2"></i>Reset Password
            </button>
        </form>

        <hr class="my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to Sign In</a>
            <a href="{{ route('password.request') }}" class="text-decoration-none">Request a new link</a>
        </div>

        <p class="small text-muted mt-4 mb-0">
            If your link has expired, request a new one. For urgent help, contact our trade desk at
            <a href="mailto:brxagroglobal@gmail.com">brxagroglobal@gmail.com</a>.
        </p>
    </div>
</main>
@endsection
