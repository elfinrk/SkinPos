<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * The resolved rate limiting throttle key.
     */
    protected ?string $throttleKey = null;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required_without:email', 'nullable', 'string'],
            'email' => ['required_without:username', 'nullable', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Resolve login identifier (username or email fallback).
     */
    protected function loginCredentials(): array
    {
        $identifier = trim((string) ($this->input('username') ?: $this->input('email')));
        $field = str_contains($identifier, '@') ? 'email' : 'username';

        return [
            $field => Str::lower($identifier),
            'password' => (string) $this->input('password'),
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->loginCredentials();
        $errorField = $this->has('username') ? 'username' : 'email';

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            $failedMsg = trans('auth.failed');

            throw ValidationException::withMessages([
                $errorField => $failedMsg === 'auth.failed' ? 'Password salah.' : $failedMsg,
            ]);
        }

        if (Auth::user() && ! Auth::user()->is_active) {
            Auth::logout();

            throw ValidationException::withMessages([
                $errorField => 'Akun Anda sedang dinonaktifkan oleh Manager.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());
        $errorField = $this->has('username') ? 'username' : 'email';

        throw ValidationException::withMessages([
            $errorField => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        if ($this->throttleKey !== null) {
            return $this->throttleKey;
        }

        $identifier = Str::lower(trim((string) ($this->input('username') ?: $this->input('email'))));
        $field = str_contains($identifier, '@') ? 'email' : 'username';

        $user = $identifier !== ''
            ? Auth::getProvider()->retrieveByCredentials([$field => $identifier])
            : null;

        return $this->throttleKey = $user
            ? 'user:'.$user->getAuthIdentifier().'|'.$this->ip()
            : Str::transliterate($identifier.'|'.$this->ip());
    }
}
