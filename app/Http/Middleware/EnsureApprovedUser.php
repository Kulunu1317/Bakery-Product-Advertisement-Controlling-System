<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->approval_status !== 'approved') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is not approved by admin yet.',
            ]);
        }

        return $next($request);
    }
}
