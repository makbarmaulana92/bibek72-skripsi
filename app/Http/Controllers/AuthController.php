<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     */
    public function __construct(protected JwtService $jwtService) {}

    /**
     * Show the login form.
     */
    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $token = $this->jwtService->generateToken($user);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Login berhasil.',
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => is_object($user->role) ? $user->role->value : (string) $user->role,
                    ],
                    'redirect' => $this->getRedirectUrlForRole($user),
                ])->cookie('jwt_token', $token, 1440, '/', null, false, true);
            }

            return $this->redirectBasedOnRole($user)
                ->withCookie(cookie('jwt_token', $token, 1440, '/', null, false, true));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Email atau kata sandi yang Anda masukkan salah.',
                'errors' => [
                    'email' => ['Email atau kata sandi yang Anda masukkan salah.'],
                ],
            ], 422);
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ])
            ->withInput($request->only('email', 'remember'));
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Berhasil keluar dari sistem.',
            ])->withoutCookie('jwt_token');
        }

        return redirect()->route('login')->withoutCookie('jwt_token');
    }

    /**
     * Redirect user to their respective dashboard based on role.
     */
    protected function redirectBasedOnRole(mixed $user): RedirectResponse
    {
        return redirect()->intended($this->getRedirectUrlForRole($user));
    }

    /**
     * Get target dashboard URL for a user based on role.
     */
    protected function getRedirectUrlForRole(mixed $user): string
    {
        // Satu sumber kebenaran, dipakai juga oleh route "/" dan middleware guest.
        return $user->dashboardUrl();
    }
}
