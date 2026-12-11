<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Display the authentication portal in login mode.
     */
    public function showLogin(): View
    {
        return view('home', [
            'authenticatedUser' => Auth::user(),
            'initialMode' => 'login',
        ]);
    }

    /**
     * Display the authentication portal in register mode.
     */
    public function showRegister(): View
    {
        return view('home', [
            'authenticatedUser' => Auth::user(),
            'initialMode' => 'register',
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:20', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,name'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'username.required' => 'Please choose a username for your account.',
            'username.min' => 'Your username must be at least 3 characters long.',
            'username.max' => 'Your username cannot exceed 20 characters.',
            'username.regex' => 'Username can only contain letters, numbers, and underscores (no spaces or special characters).',
            'username.unique' => 'This username is already taken. Please try another one.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address (e.g., name@company.com).',
            'email.unique' => 'An account with this email address already exists. Please sign in instead.',
            'password.required' => 'Please create a password for your account.',
        ]);

        $user = User::create([
            'name' => $validated['username'],
            'email' => Str::lower($validated['email']),
            'password' => $validated['password'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Welcome! Your account has been created successfully. Please sign in to continue.',
                'username' => $user->name,
            ], 201);
        }

        return redirect()->route('login')
            ->with('toast_success', 'Welcome! Your account has been created successfully. Please sign in to continue.')
            ->with('registered_username', $user->name);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Please enter your username or email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($validated['username']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $message = "For your account security, too many sign-in attempts were made. Please wait {$seconds} seconds before trying again.";

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'locked',
                    'message' => $message,
                    'retry_after' => $seconds,
                ], 429);
            }

            return back()->withErrors(['username' => $message])->onlyInput('username');
        }

        $identifier = $validated['username'];
        $user = User::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($identifier)])
            ->orWhereRaw('LOWER(email) = ?', [Str::lower($identifier)])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 300);

            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                $seconds = RateLimiter::availableIn($throttleKey);

                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'locked',
                        'message' => "For your account security, sign-in is temporarily locked. Please wait {$seconds} seconds.",
                        'retry_after' => $seconds,
                    ], 429);
                }
            }

            $errorMessage = 'Incorrect username or password. Please double-check your credentials and try again.';

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $errorMessage,
                ], 422);
            }

            return back()->withErrors(['username' => $errorMessage])->onlyInput('username');
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user);
        $request->session()->regenerate();

        $redirectUrl = $user->isAdmin() ? route('admin.dashboard') : route('home');
        $intendedUrl = $request->input('redirect_to') ?: session()->pull('url.intended', $redirectUrl);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => "Welcome back, {$user->name}! You have signed in successfully.",
                'username' => $user->name,
                'redirect_url' => $intendedUrl,
            ]);
        }

        return redirect()->intended($redirectUrl)->with('toast_success', "Welcome back, {$user->name}! You have signed in successfully.");
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'You have been signed out safely. Have a great day!',
                'redirect_url' => route('home'),
            ]);
        }

        return redirect()->route('home')->with('toast_info', 'You have been signed out safely. Have a great day!');
    }

    /**
     * Display the password reset link request form.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password reset link to the given email address.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ], [
            'email.required' => 'Please enter the email address linked to your account.',
            'email.email' => 'Please enter a valid email address (e.g., name@company.com).',
        ]);

        try {
            PasswordBroker::sendResetLink([
                'email' => Str::lower(trim($validated['email'])),
            ]);
        } catch (\Throwable $e) {
            Log::error('Password reset link could not be sent.', [
                'email' => Str::lower(trim($validated['email'])),
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors([
                'email' => 'We could not send the reset email right now. Please try again in a moment or contact our trade desk.',
            ]);
        }

        return back()->withInput()->with(
            'status',
            'If an account exists for that email address, a password reset link has been sent. Please check your inbox and spam folder.'
        );
    }

    /**
     * Display the password reset form for the given token.
     */
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /**
     * Reset the user's password using the provided token.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'email.required' => 'Please enter the email address linked to your account.',
            'email.email' => 'Please enter a valid email address (e.g., name@company.com).',
            'password.required' => 'Please choose a new password.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        $status = PasswordBroker::reset(
            [
                'email' => Str::lower(trim($validated['email'])),
                'password' => $validated['password'],
                'password_confirmation' => (string) $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === PasswordBroker::PASSWORD_RESET) {
            return redirect()->route('login')->with(
                'toast_success',
                'Your password has been reset successfully. Please sign in with your new password.'
            );
        }

        $message = $status === PasswordBroker::RESET_THROTTLED
            ? 'Please wait a moment before requesting another password reset.'
            : 'This password reset link is invalid or has expired. Please request a new link.';

        return back()->withInput($request->only('email'))->withErrors(['email' => $message]);
    }

    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')
                ->with('toast_error', 'Google Sign-In is temporarily unavailable. Please sign in using your username and password, or contact our support team.');
        }

        try {
            return Socialite::driver('google')->redirect();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('toast_error', 'Unable to initiate Google sign-in at this time. Please try signing in with your username and password.');
        }
    }

    /**
     * Obtain the user information from Google and authenticate.
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')
                ->with('toast_error', 'Google Sign-In is temporarily unavailable. Please sign in using your username and password.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('toast_error', 'Google sign-in was cancelled or could not be completed. Please try again.');
        }

        if (! $googleUser || empty($googleUser->getEmail())) {
            return redirect()->route('login')
                ->with('toast_error', 'We could not retrieve a verified email address from your Google account. Please sign up with email.');
        }

        $email = Str::lower($googleUser->getEmail());

        // Find existing user by google_id or email (including soft-deleted accounts)
        $user = User::withTrashed()
            ->where(function ($query) use ($googleUser, $email) {
                $query->where('google_id', (string) $googleUser->getId())
                    ->orWhere('email', $email);
            })
            ->first();

        if ($user && $user->trashed()) {
            return redirect()->route('login')
                ->with('toast_error', 'Your account has been deactivated. Please contact our support team for assistance.');
        }

        if ($user) {
            $user->update([
                'google_id' => $user->google_id ?: (string) $googleUser->getId(),
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
            ]);
        } else {
            // Build unique, clean username
            $rawName = $googleUser->getName() ?: explode('@', $email)[0];
            $cleanBase = preg_replace('/[^a-zA-Z0-9_]/', '', Str::slug($rawName, '_')) ?: 'user';
            $cleanBase = Str::substr($cleanBase, 0, 16);
            $username = $cleanBase;
            $counter = 1;
            while (User::withTrashed()->where('name', $username)->exists()) {
                $username = Str::substr($cleanBase, 0, 14).$counter;
                $counter++;
            }

            $user = User::create([
                'name' => $username,
                'email' => $email,
                'google_id' => (string) $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(32)),
            ]);
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        $redirectUrl = $user->isAdmin() ? route('admin.dashboard') : route('home');

        return redirect()->intended($redirectUrl)
            ->with('toast_success', 'Welcome back, '.$user->name.'! Signed in successfully with Google.');
    }
}
