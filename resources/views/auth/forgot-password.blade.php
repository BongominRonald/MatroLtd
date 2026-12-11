@extends('pages.layout')

@section('title', 'Forgot Password — BRX Agro Global')
@section('description', 'Request a secure password reset link for your BRX Agro Global buyer account.')
@section('robots', 'noindex, nofollow')

@section('content')
<header class="page-header text-center">
    <div class="container">
        <nav class="small mb-3" aria-label="breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb-link">Home</a> / <a href="{{ route('login') }}" class="breadcrumb-link">Sign In</a> / <span class="text-white-50">Forgot Password</span>
        </nav>
        <h1 class="display-6 mb-3">Forgot Your Password?</h1>
        <p class="lead mx-auto mb-0" style="max-width: 620px;">Enter the email address linked to your buyer account and we will send you a secure reset link.</p>
    </div>
</header>

<main class="container py-5" style="max-width: 560px;">
    <div class="content-card p-4 p-md-5 content-section">
        @if(session('status'))
            <div class="alert alert-success d-flex align-items-start gap-2" role="alert">
                <i class="bi bi-check-circle-fill mt-1"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="mb-4">For security, the reset link is valid for a limited time and can only be used once. Enter the email address you used when registering your account.</p>

        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="name@company.com"
                    autocomplete="email"
                    autofocus
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">
                <i class="bi bi-envelope-arrow-up me-2"></i>Send Reset Link
            </button>
        </form>

        <hr class="my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Back to Sign In</a>
            <a href="{{ route('register') }}" class="text-decoration-none">Create an account</a>
        </div>

        <p class="small text-muted mt-4 mb-0">
            The email may take a few minutes to arrive. If you do not see it, check your spam folder. Still stuck? Contact our trade desk at
            <a href="mailto:brxagroglobal@gmail.com">brxagroglobal@gmail.com</a> or WhatsApp
            <a href="https://wa.me/5511958353433" target="_blank" rel="noopener noreferrer">+55 11 95835-3433</a>.
        </p>
    </div>
</main>
@endsection
