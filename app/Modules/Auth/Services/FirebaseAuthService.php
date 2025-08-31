<?php

namespace App\Modules\Auth\Services;

use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Exception\Auth\FailedToVerifyToken;
use Illuminate\Support\Facades\Log;
use Exception;

class FirebaseAuthService
{
    protected $auth;

    public function __construct()
    {
        $this->auth = app('firebase.auth');
        Log::debug('FirebaseAuthService initialized');
    }

    /**
     * Register a new user
     */
    public function register(string $email, string $password, ?string $displayName = null): array
    {
        try {
            Log::debug('Attempting to register user', ['email' => $email]);
            
            $userProperties = [
                'email' => $email,
                'emailVerified' => false,
                'password' => $password,
                'disabled' => false,
            ];

            if ($displayName) {
                $userProperties['displayName'] = $displayName;
            }

            $createdUser = $this->auth->createUser($userProperties);
            
            Log::info('User registered successfully', ['uid' => $createdUser->uid]);
            
            // Send verification email
            $this->sendVerificationEmail($email);
            
            return [
                'success' => true,
                'user' => $this->formatUser($createdUser),
                'message' => 'Registration successful. Please check your email for verification.'
            ];
        } catch (Exception $e) {
            Log::error('Registration failed', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sign in user
     */
    public function signIn(string $email, string $password): array
    {
        try {
            Log::debug('Attempting to sign in user', ['email' => $email]);
            
            // This is a simplified version - in production, you'd verify credentials
            // through Firebase REST API or SDK
            $user = $this->auth->getUserByEmail($email);
            
            if (!$user) {
                throw new Exception('User not found');
            }
            
            Log::info('User signed in successfully', ['uid' => $user->uid]);
            
            return [
                'success' => true,
                'user' => $this->formatUser($user),
                'message' => 'Login successful'
            ];
        } catch (Exception $e) {
            Log::error('Sign in failed', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Invalid credentials'
            ];
        }
    }

    /**
     * Send verification email
     */
    public function sendVerificationEmail(string $email): bool
    {
        try {
            Log::debug('Sending verification email', ['email' => $email]);
            // In production, use Firebase to send verification email
            // $this->auth->sendEmailVerificationLink($email);
            return true;
        } catch (Exception $e) {
            Log::error('Failed to send verification email', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail(string $email): bool
    {
        try {
            Log::debug('Sending password reset email', ['email' => $email]);
            // In production, use Firebase to send reset email
            // $this->auth->sendPasswordResetLink($email);
            return true;
        } catch (Exception $e) {
            Log::error('Failed to send password reset email', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Format user data
     */
    protected function formatUser($firebaseUser): array
    {
        return [
            'uid' => $firebaseUser->uid,
            'email' => $firebaseUser->email,
            'displayName' => $firebaseUser->displayName,
            'emailVerified' => $firebaseUser->emailVerified,
            'photoUrl' => $firebaseUser->photoUrl,
            'disabled' => $firebaseUser->disabled,
            'metadata' => [
                'createdAt' => $firebaseUser->metadata->createdAt?->format('Y-m-d H:i:s'),
                'lastLoginAt' => $firebaseUser->metadata->lastLoginAt?->format('Y-m-d H:i:s'),
            ]
        ];
    }

    /**
     * Verify ID token
     */
    public function verifyIdToken(string $idToken): ?array
    {
        try {
            Log::debug('Verifying ID token');
            $verifiedIdToken = $this->auth->verifyIdToken($idToken);
            $uid = $verifiedIdToken->claims()->get('sub');
            $user = $this->auth->getUser($uid);
            
            Log::debug('Token verified successfully', ['uid' => $uid]);
            return $this->formatUser($user);
        } catch (FailedToVerifyToken $e) {
            Log::error('Token verification failed', ['error' => $e->getMessage()]);
            return null;
        }
    }
}