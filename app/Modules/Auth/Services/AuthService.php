<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Services\FirebaseAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthService
{
    protected $firebaseAuth;

    public function __construct(FirebaseAuthService $firebaseAuth)
    {
        $this->firebaseAuth = $firebaseAuth;
        Log::debug('AuthService initialized');
    }

    /**
     * Handle user registration
     */
    public function register(array $data): array
    {
        Log::debug('AuthService: Processing registration', ['email' => $data['email']]);
        
        $result = $this->firebaseAuth->register(
            $data['email'],
            $data['password'],
            $data['name'] ?? null
        );

        if ($result['success']) {
            Log::info('AuthService: Registration successful', ['user' => $result['user']]);
        } else {
            Log::error('AuthService: Registration failed', ['message' => $result['message']]);
        }

        return $result;
    }

    /**
     * Handle user login
     */
    public function login(array $credentials): array
    {
        Log::debug('AuthService: Processing login', ['email' => $credentials['email']]);
        
        $result = $this->firebaseAuth->signIn(
            $credentials['email'],
            $credentials['password']
        );

        if ($result['success']) {
            Log::info('AuthService: Login successful', ['user' => $result['user']]);
        } else {
            Log::error('AuthService: Login failed', ['message' => $result['message']]);
        }

        return $result;
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request): void
    {
        Log::debug('AuthService: Processing logout');
        $request->session()->forget('firebase_user');
        $request->session()->forget('firebase_token');
        Log::info('AuthService: User logged out successfully');
    }

    /**
     * Store user session
     */
    public function storeUserSession(Request $request, array $user, ?string $token = null): void
    {
        Log::debug('AuthService: Storing user session', ['user' => $user]);
        $request->session()->put('firebase_user', $user);
        if ($token) {
            $request->session()->put('firebase_token', $token);
        }
        Log::debug('AuthService: Session stored successfully');
    }
}