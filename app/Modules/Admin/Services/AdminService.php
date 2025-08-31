<?php
// app/Modules/Admin/Services/AdminService.php

namespace App\Modules\Admin\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminService
{
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(): array
    {
        Log::debug('AdminService: Fetching dashboard statistics');
        
        try {
            $stats = [
                'total_users' => User::count(),
                'verified_users' => User::where('email_verified', true)->count(),
                'unverified_users' => User::where('email_verified', false)->count(),
                'recent_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
                'last_updated' => now()->format('Y-m-d H:i:s')
            ];
            
            Log::debug('AdminService: Dashboard stats retrieved', $stats);
            return $stats;
        } catch (\Exception $e) {
            Log::error('AdminService: Failed to get dashboard stats', ['error' => $e->getMessage()]);
            return [
                'total_users' => 0,
                'verified_users' => 0,
                'unverified_users' => 0,
                'recent_users' => 0,
                'error' => 'Failed to load statistics'
            ];
        }
    }
    
    /**
     * Get user list with pagination
     */
    public function getUserList(int $perPage = 15): array
    {
        Log::debug('AdminService: Fetching user list', ['per_page' => $perPage]);
        
        try {
            $users = User::orderBy('created_at', 'desc')->paginate($perPage);
            
            Log::debug('AdminService: User list retrieved', [
                'total' => $users->total(),
                'current_page' => $users->currentPage()
            ]);
            
            return [
                'success' => true,
                'users' => $users,
                'message' => 'Users retrieved successfully'
            ];
        } catch (\Exception $e) {
            Log::error('AdminService: Failed to get user list', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'users' => collect(),
                'message' => 'Failed to load users: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get Firebase connection status
     */
    public function getFirebaseStatus(): array
    {
        Log::debug('AdminService: Checking Firebase status');
        
        try {
            $auth = app('firebase.auth');
            $users = $auth->listUsers(100); // Get first 100 users
            
            $userList = [];
            $count = 0;
            foreach ($users as $user) {
                $userList[] = [
                    'uid' => $user->uid,
                    'email' => $user->email,
                    'displayName' => $user->displayName,
                    'emailVerified' => $user->emailVerified,
                    'disabled' => $user->disabled
                ];
                $count++;
            }
            
            Log::info('AdminService: Firebase status check successful', ['user_count' => $count]);
            
            return [
                'success' => true,
                'message' => 'Firebase connected successfully',
                'firebase_users_count' => $count,
                'firebase_users' => $userList,
                'connection_time' => now()->toIso8601String()
            ];
        } catch (\Exception $e) {
            Log::error('AdminService: Firebase status check failed', ['error' => $e->getMessage()]);
            
            return [
                'success' => false,
                'message' => 'Firebase connection failed: ' . $e->getMessage(),
                'error_time' => now()->toIso8601String()
            ];
        }
    }
    
    /**
     * Get system information
     */
    public function getSystemInfo(): array
    {
        Log::debug('AdminService: Fetching system information');
        
        return [
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'debug_mode' => config('app.debug'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
            'session_driver' => config('session.driver'),
            'cache_driver' => config('cache.default'),
            'database_connection' => config('database.default'),
            'firebase_config' => [
                'project_id' => env('FIREBASE_PROJECT_ID', 'Not Set'),
                'auth_domain' => env('FIREBASE_AUTH_DOMAIN', 'Not Set'),
                'credentials_file' => env('FIREBASE_CREDENTIALS', 'Not Set'),
                'credentials_exists' => file_exists(base_path(env('FIREBASE_CREDENTIALS', '')))
            ],
            'server_time' => now()->format('Y-m-d H:i:s T'),
            'uptime' => $this->getServerUptime()
        ];
    }
    
    /**
     * Get server uptime (simple version)
     */
    private function getServerUptime(): string
    {
        try {
            if (function_exists('sys_getloadavg')) {
                $uptime = shell_exec('uptime');
                return $uptime ? trim($uptime) : 'Uptime not available';
            }
            return 'Uptime not available on this system';
        } catch (\Exception $e) {
            return 'Uptime check failed';
        }
    }
}

// ========================================
