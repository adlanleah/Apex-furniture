<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class GoogleController extends Controller
{
    /**
     * Redirect the visitor to Google's authentication page.
     */
    public function redirect(): RedirectResponse
    {
        // Do not allow an authenticated user to switch accounts through OAuth.
        if (Auth::check()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    /**
     * Authenticate an existing, active and email-verified Apex user.
     *
     * Google sign-in is strictly login-only.
     * It must never register users or verify Apex accounts.
     */
    public function callback(): RedirectResponse
    {
        // Prevent OAuth from replacing an existing authenticated session.
        if (Auth::check()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $exception) {
            return $this->reject(
                'Google sign-in could not be completed. Please try again.'
            );
        } catch (Throwable $exception) {
            Log::warning('Google sign-in failed.', [
                'exception' => $exception::class,
            ]);

            return $this->reject(
                'Unable to sign in with Google right now. Please try again.'
            );
        }

        // Require Google to provide an email address.
        $email = $googleUser->getEmail();

        if (! $email) {
            return $this->reject(
                'Google did not provide a usable email address.'
            );
        }

        // Google may expose this claim under either field name.
        $verificationClaim = $googleUser->user['email_verified']
            ?? $googleUser->user['verified_email']
            ?? false;

        $googleEmailVerified = filter_var(
            $verificationClaim,
            FILTER_VALIDATE_BOOLEAN
        );

        if (! $googleEmailVerified) {
            return $this->reject(
                'Your Google email address must be verified before signing in.'
            );
        }

        // Find an existing Apex account. Never create one here.
        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->first();

        if (! $user) {
            return $this->reject(
                'No Apex account is registered with this Google email address.'
            );
        }

        // Require the Apex account's own email-verification record.
        if (! $user->hasVerifiedEmail()) {
            return $this->reject(
                'Your Apex account email has not been verified. Please verify it before signing in.'
            );
        }

        // Reject suspended or inactive Apex accounts.
        if (! $user->is_active) {
            return $this->reject(
                'This Apex account is inactive. Please contact an administrator.'
            );
        }

        // Authenticate the existing account only.
        Auth::guard('web')->login($user);

        request()->session()->regenerate();

        return redirect()->intended(
            route('dashboard', absolute: false)
        );
    }

    /**
     * Return a safe login error without authenticating the visitor.
     */
    private function reject(string $message): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['email' => $message]);
    }
}
