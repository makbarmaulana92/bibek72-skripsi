<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Create a new middleware instance.
     */
    public function __construct(protected JwtService $jwtService) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $this->extractToken($request);

        if ($token) {
            $user = $this->jwtService->getUserFromToken($token);

            if ($user) {
                Auth::login($user);
                $request->setUserResolver(fn () => $user);
            } else {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'message' => 'Token JWT tidak valid atau telah kedaluwarsa.',
                    ], Response::HTTP_UNAUTHORIZED);
                }

                return redirect()->route('login')
                    ->withoutCookie('jwt_token')
                    ->with('error', 'Sesi login telah kedaluwarsa. Silakan masuk kembali.');
            }
        }

        return $next($request);
    }

    /**
     * Extract JWT token from header or cookie.
     */
    protected function extractToken(Request $request): ?string
    {
        $bearerToken = $request->bearerToken();
        if ($bearerToken) {
            return $bearerToken;
        }

        $header = $request->header('Authorization');
        if ($header && str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }

        $cookieToken = $request->cookie('jwt_token');
        if (is_string($cookieToken) && $cookieToken !== '') {
            return $cookieToken;
        }

        return null;
    }
}
