<?php

namespace App\Modules\User\Services;

use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UserManagementService
{
    // Constructor without Firebase dependency for testing
    public function __construct()
    {
        // Firebase disabled for testing
    }

    /**
     * Get paginated user list with filters
     */
    public function getUserList(int $perPage = 15, ?string $search = null, ?string $status = null): array
    {
        Log::debug('UserManagementService: Getting user list', [
            'per_page' => $perPage,
            'search' => $search,
            'status' => $status
        ]);
        
        try {
            $query = User::query();
            
            // Apply search filter
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }
            
            // Apply status filter
            if ($status) {
                if ($status === 'verified') {
                    $query->where('email_verified', true);
                } elseif ($status === 'unverified') {
                    $query->where('email_verified', false);
                } elseif ($status === 'disabled') {
                    $query->where('status', 'disabled');
                } elseif ($status === 'active') {
                    $query->where('status', 'active');
                }
            }
            
            $users = $query->orderBy('created_at', 'desc')->paginate($perPage);
            
            return [
                'success' => true,
                'users' => $users
            ];
            
        } catch (\Exception $e) {
            Log::error('UserManagementService: Failed to get user list', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to load users: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get user details (local database only for testing)
     */
    public function getUserDetails(string $firebaseUid): array
    {
        Log::debug('UserManagementService: Getting user details', ['uid' => $firebaseUid]);
        
        try {
            $user = User::where('firebase_uid', $firebaseUid)->first();
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found in local database'
                ];
            }
            
            // Return only local data for testing
            $userData = [
                'id' => $user->id,
                'firebase_uid' => $user->firebase_uid,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'bio' => $user->bio,
                'location' => $user->location,
                'website' => $user->website,
                'birth_date' => $user->birth_date,
                'photo_url' => $user->photo_url,
                'email_verified' => $user->email_verified ?? false,
                'provider' => $user->provider,
                'role' => $user->role ?? 'user',
                'status' => $user->status ?? 'active',
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ];
            
            // Get user activities
            $activities = UserActivity::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function ($activity) {
                    return [
                        'type' => $activity->type,
                        'description' => $activity->description,
                        'created_at' => $activity->created_at->diffForHumans(),
                        'metadata' => $activity->metadata
                    ];
                });
                
            // Get user stats
            $stats = [
                'total_activities' => UserActivity::where('user_id', $user->id)->count(),
                'last_activity' => UserActivity::where('user_id', $user->id)
                    ->latest()
                    ->first()?->created_at?->diffForHumans(),
                'account_age' => $user->created_at->diffForHumans()
            ];
            
            return [
                'success' => true,
                'user' => $userData,
                'activities' => $activities,
                'stats' => $stats
            ];
            
        } catch (\Exception $e) {
            Log::error('UserManagementService: Failed to get user details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to get user details: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Create new user (local database only for testing)
     */
    public function createUser(array $userData): array
    {
        Log::debug('UserManagementService: Creating new user (local only)', [
            'email' => $userData['email']
        ]);
        
        try {
            DB::beginTransaction();
            
            // Generate a fake Firebase UID for testing
            $fakeFirebaseUid = 'test_' . uniqid();
            
            // Create local user
            $user = User::create([
                'firebase_uid' => $fakeFirebaseUid,
                'name' => $userData['name'],
                'email' => $userData['email'],
                'phone' => $userData['phone'] ?? null,
                'provider' => 'firebase',
                'role' => $userData['role'] ?? 'user',
                'status' => 'active',
                'email_verified' => false
            ]);
            
            // Create user settings
            UserSettings::create([
                'user_id' => $user->id,
                'notifications_email' => true,
                'notifications_push' => true,
                'privacy_profile_public' => false,
                'privacy_show_email' => false,
                'theme' => 'light',
                'language' => 'en',
                'timezone' => 'UTC'
            ]);
            
            // Log activity
            UserActivity::create([
                'user_id' => $user->id,
                'type' => 'account_created',
                'description' => 'User account created by admin (test mode)',
                'metadata' => ['created_by' => 'admin', 'test_mode' => true]
            ]);
            
            DB::commit();
            
            Log::info('UserManagementService: User created successfully (test mode)', [
                'uid' => $fakeFirebaseUid,
                'email' => $userData['email']
            ]);
            
            return [
                'success' => true,
                'message' => 'User created successfully (test mode - Firebase disabled)',
                'user' => [
                    'firebase_uid' => $fakeFirebaseUid,
                    'id' => $user->id
                ]
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('UserManagementService: Failed to create user', [
                'email' => $userData['email'],
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to create user: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Sync Firebase users (disabled for testing)
     */
    public function syncFirebaseUsers(): array
    {
        return [
            'success' => false,
            'message' => 'Firebase sync disabled in test mode'
        ];
    }
    
    /**
     * Export users to file
     */
    public function exportUsers(string $format, array $filters = []): array
    {
        Log::debug('UserManagementService: Exporting users', [
            'format' => $format,
            'filters' => $filters
        ]);
        
        try {
            $query = User::query();
            
            // Apply filters
            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }
            
            if (!empty($filters['role'])) {
                $query->where('role', $filters['role']);
            }
            
            if (!empty($filters['created_from'])) {
                $query->where('created_at', '>=', $filters['created_from']);
            }
            
            if (!empty($filters['created_to'])) {
                $query->where('created_at', '<=', $filters['created_to']);
            }
            
            $users = $query->get();
            
            $filename = 'users_export_' . now()->format('Y-m-d_H-i-s') . '.' . $format;
            $filePath = storage_path('app/exports/' . $filename);
            
            // Ensure directory exists
            if (!is_dir(dirname($filePath))) {
                mkdir(dirname($filePath), 0755, true);
            }
            
            if ($format === 'csv') {
                $this->exportToCsv($users, $filePath);
            } else {
                throw new \Exception('Only CSV export supported in test mode');
            }
            
            return [
                'success' => true,
                'message' => 'Users exported successfully',
                'file_path' => $filePath
            ];
            
        } catch (\Exception $e) {
            Log::error('UserManagementService: Export failed', [
                'format' => $format,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Export to CSV
     */
    private function exportToCsv($users, $filePath)
    {
        $handle = fopen($filePath, 'w');
        
        // Headers
        fputcsv($handle, [
            'ID', 'Firebase UID', 'Name', 'Email', 'Phone', 'Role', 'Status',
            'Email Verified', 'Provider', 'Created At', 'Updated At'
        ]);
        
        // Data
        foreach ($users as $user) {
            fputcsv($handle, [
                $user->id,
                $user->firebase_uid,
                $user->name,
                $user->email,
                $user->phone,
                $user->role,
                $user->status,
                $user->email_verified ? 'Yes' : 'No',
                $user->provider,
                $user->created_at->format('Y-m-d H:i:s'),
                $user->updated_at->format('Y-m-d H:i:s')
            ]);
        }
        
        fclose($handle);
    }
    
    /**
     * Search users
     */
    public function searchUsers(string $query, int $limit = 10): array
    {
        Log::debug('UserManagementService: Searching users', [
            'query' => $query,
            'limit' => $limit
        ]);
        
        try {
            $users = User::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function ($user) {
                return [
                    'firebase_uid' => $user->firebase_uid,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status,
                    'photo_url' => $user->photo_url
                ];
            });
            
            return [
                'success' => true,
                'users' => $users
            ];
            
        } catch (\Exception $e) {
            Log::error('UserManagementService: Search failed', [
                'query' => $query,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Search failed: ' . $e->getMessage()
            ];
        }
    }
}