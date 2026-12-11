<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user && $user->role === 'Cashier' && $request->filled('cashier_name') && $request->filled('starting_cash')) {
            $cleanFloat = (int) preg_replace('/\D/', '', (string) $request->input('starting_cash'));
            $request->session()->put('skinpos_active_shift', [
                'cashierName' => trim((string) $request->input('cashier_name')),
                'initialFloat' => $cleanFloat,
                'startTime' => now()->format('H:i'),
                'date' => now()->format('d/m/Y'),
            ]);
        }

        return redirect()->intended($user ? $user->portalRoute() : route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
