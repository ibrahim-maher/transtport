<?php
// app/Modules/Auth/Controllers/AuthController.php - UPDATED WITHOUT DASHBOARD

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
        Log::debug('AuthController initialized');
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        Log::debug('AuthController: Showing login form');
        return view('auth::login');
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        Log::debug('AuthController: Showing registration form');
        return view('auth::register');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        Log::debug('AuthController: Login attempt', $request->only('email'));

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            Log::warning('AuthController: Login validation failed', $validator->errors()->toArray());
            return back()->withErrors($validator)->withInput();
        }

        $result = $this->authService->login($request->only('email', 'password'));

        if ($result['success']) {
            $this->authService->storeUserSession($request, $result['user']);
            Log::info('AuthController: Login successful', ['user' => $result['user']['email']]);
            // Redirect to admin dashboard instead of regular dashboard
            return redirect()->route('admin.dashboard')->with('success', $result['message']);
        }

        Log::error('AuthController: Login failed', ['message' => $result['message']]);
        return back()->with('error', $result['message'])->withInput();
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        Log::debug('AuthController: Registration attempt', $request->only('email', 'name'));

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            Log::warning('AuthController: Registration validation failed', $validator->errors()->toArray());
            return back()->withErrors($validator)->withInput();
        }

        $result = $this->authService->register($request->all());

        if ($result['success']) {
            Log::info('AuthController: Registration successful', ['user' => $result['user']['email']]);
            return redirect()->route('login')->with('success', $result['message']);
        }

        Log::error('AuthController: Registration failed', ['message' => $result['message']]);
        return back()->with('error', $result['message'])->withInput();
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Log::debug('AuthController: Logout request');
        $this->authService->logout($request);
        Log::info('AuthController: User logged out');
        return redirect()->route('login')->with('success', 'Logged out successfully');
    }

    /**
     * Test Firebase connection
     */
    public function testFirebase()
    {
        Log::debug('AuthController: Testing Firebase connection');
        
        try {
            $auth = app('firebase.auth');
            $users = $auth->listUsers();
            
            $userList = [];
            foreach ($users as $user) {
                $userList[] = [
                    'uid' => $user->uid,
                    'email' => $user->email,
                    'displayName' => $user->displayName
                ];
            }
            
            Log::info('AuthController: Firebase test successful', ['user_count' => count($userList)]);
            
            return response()->json([
                'success' => true,
                'message' => 'Firebase connected successfully',
                'users' => $userList,
                'debug' => [
                    'timestamp' => now()->toIso8601String(),
                    'environment' => app()->environment()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('AuthController: Firebase test failed', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Firebase connection failed',
                'error' => $e->getMessage(),
                'debug' => [
                    'timestamp' => now()->toIso8601String(),
                    'environment' => app()->environment()
                ]
            ], 500);
        }
    }
}
