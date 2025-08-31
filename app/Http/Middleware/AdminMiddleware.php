<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = $request->session()->get('firebase_user');
            
            if (!$user) {
                Log::warning('AdminMiddleware: No firebase_user in session');
                return redirect()->route('auth.login')
                    ->with('error', 'Please log in to access admin features');
            }

            $firebaseUid = $user['uid'] ?? null;
            
            if (!$firebaseUid) {
                Log::warning('AdminMiddleware: No firebase UID found in session');
                return redirect()->route('auth.login')->with('error', 'Invalid session data');
            }

            // Check if user exists in local database and has admin role
            $localUser = User::where('firebase_uid', $firebaseUid)->first();
            
            if (!$localUser) {
                Log::warning('AdminMiddleware: User not found in local database', [
                    'firebase_uid' => $firebaseUid
                ]);
                return redirect()->route('auth.login')->with('error', 'User not found');
            }

            // Check admin privileges
            $isAdmin = false;
            
            // Method 1: Check local database role
            if (in_array($localUser->role, ['admin', 'super_admin', 'moderator'])) {
                $isAdmin = true;
            }
            
            // Method 2: Check Firebase custom claims
            if (isset($user['customClaims']['admin']) && $user['customClaims']['admin'] === true) {
                $isAdmin = true;
            }
            
            // Method 3: Check admin emails from config
            $adminEmails = config('app.admin_emails', []);
            if (in_array($user['email'], $adminEmails)) {
                $isAdmin = true;
            }
            
            // Method 4: Check email domain (optional)
            if (str_ends_with($user['email'], '@admin.yourapp.com')) {
                $isAdmin = true;
            }
            
            if (!$isAdmin) {
                Log::warning('AdminMiddleware: Access denied - insufficient privileges', [
                    'firebase_uid' => $firebaseUid,
                    'role' => $localUser->role,
                    'email' => $user['email']
                ]);
                
                return redirect()->route('auth.login')
                    ->with('error', 'Access denied. Admin privileges required.');
            }

            // Check if account is active
            if ($localUser->status !== 'active') {
                Log::warning('AdminMiddleware: Access denied - account not active', [
                    'firebase_uid' => $firebaseUid,
                    'status' => $localUser->status
                ]);
                
                return redirect()->route('auth.login')
                    ->with('error', 'Your account is suspended. Please contact support.');
            }

            // Make user data available to controllers and views
            $request->attributes->set('admin_user', $localUser);
            $request->attributes->set('firebase_uid', $firebaseUid);
            
            // Share with views
            view()->share('user', [
                'displayName' => $localUser->name,
                'email' => $localUser->email,
                'photoUrl' => $localUser->photo_url,
                'role' => $localUser->role,
                'uid' => $firebaseUid
            ]);

            Log::debug('AdminMiddleware: Access granted', [
                'firebase_uid' => $firebaseUid,
                'email' => $localUser->email,
                'role' => $localUser->role
            ]);

            return $next($request);
            
        } catch (\Exception $e) {
            Log::error('AdminMiddleware: Unexpected error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('auth.login')
                ->with('error', 'An error occurred. Please try again.');
        }
    }
}