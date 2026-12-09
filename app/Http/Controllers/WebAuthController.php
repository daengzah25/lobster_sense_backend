<?php

namespace App\Http\Controllers;

use App\Exceptions\GoogleAuthException;
use App\Models\Device;
use App\Services\GoogleAccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function dashboard(): View
    {
        $device = Device::where('user_id', Auth::id())
            ->with(['readings' => fn ($query) => $query
                ->latest('recorded_at')
                ->limit(1)])
            ->first();

        return view('dashboard', compact('device'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function google(Request $request, GoogleAccountService $accounts): RedirectResponse
    {
        $data = $request->validate([
            'credential' => ['required', 'string'],
        ]);

        try {
            $user = $accounts->resolve($data['credential']);
        } catch (GoogleAuthException $exception) {
            return redirect()->route('login')->withErrors([
                'google' => $exception->getMessage(),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
