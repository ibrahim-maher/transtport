<?php
// app/Http/Middleware/AuthMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('firebase_user')) {
            Log::debug('AuthMiddleware: No firebase_user in session');
            return redirect()->route('auth.login')->with('error', 'Please login to continue');
        }

        $user = $request->session()->get('firebase_user');
        
        if (empty($user['uid']) || empty($user['email'])) {
            Log::warning('AuthMiddleware: Invalid user data in session');
            $request->session()->forget('firebase_user');
            return redirect()->route('auth.login')->with('error', 'Invalid session');
        }

        view()->share('user', [
            'uid' => $user['uid'],
            'displayName' => $user['displayName'] ?? $user['name'] ?? 'User',
            'email' => $user['email'],
            'photoUrl' => $user['photoURL'] ?? $user['photo_url'] ?? null,
        ]);

        return $next($request);
    }
}