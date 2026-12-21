<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    /**
     * Immediately terminate active sessions whose account was disabled by an admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_active === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'تم تعطيل هذا الحساب مؤقتاً، يرجى التواصل مع الدعم الفني.',
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'تم تعطيل هذا الحساب مؤقتاً، يرجى التواصل مع الدعم الفني.',
            ]);
        }

        return $next($request);
    }
}
