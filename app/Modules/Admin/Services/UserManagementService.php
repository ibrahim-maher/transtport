<?php
// app/Modules/Admin/Services/UserManagementService.php

namespace App\Modules\Admin\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserManagementService
{
    /**
     * Delete user from both Laravel and Firebase
     */
    public function deleteUser(string $firebaseUid): array
    {
        Log::debug('UserManagementService: Deleting user', ['uid' => $firebaseUid]);
        
        try {
            // Delete from Laravel database
            $user = User::where('firebase_uid', $firebaseUid)->first();
            if ($user) {
                $user->delete();
                Log::info('UserManagementService: User deleted from database', ['uid' => $firebaseUid]);
            }
            
            // Delete from Firebase
            $auth = app('firebase.auth');
            $auth->deleteUser($firebaseUid);
            
            Log::info('UserManagementService: User deleted successfully', ['uid' => $firebaseUid]);
            
            return [
                'success' => true,
                'message' => 'User deleted successfully'
            ];
        } catch (\Exception $e) {
            Log::error('UserManagementService: Failed to delete user', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Toggle user status in Firebase
     */
    public function toggleUserStatus(string $firebaseUid, bool $disable): array
    {
        Log::debug('UserManagementService: Toggling user status', [
            'uid' => $firebaseUid,
            'disable' => $disable
        ]);
        
        try {
            $auth = app('firebase.auth');
            $auth->updateUser($firebaseUid, ['disabled' => $disable]);
            
            Log::info('UserManagementService: User status updated', [
                'uid' => $firebaseUid,
                'disabled' => $disable
            ]);
            
            return [
                'success' => true,
                'message' => $disable ? 'User disabled successfully' : 'User enabled successfully'
            ];
        } catch (\Exception $e) {
            Log::error('UserManagementService: Failed to update user status', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to update user status: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Sync Firebase users to Laravel database
     */
    public function syncFirebaseUsers(): array
    {
        Log::debug('UserManagementService: Starting Firebase user sync');
        
        try {
            $auth = app('firebase.auth');
            $firebaseUsers = $auth->listUsers();
            
            $synced = 0;
            $errors = 0;
            
            foreach ($firebaseUsers as $firebaseUser) {
                try {
                    User::updateOrCreate(
                        ['firebase_uid' => $firebaseUser->uid],
                        [
                            'email' => $firebaseUser->email,
                            'name' => $firebaseUser->displayName,
                            'email_verified' => $firebaseUser->emailVerified,
                            'photo_url' => $firebaseUser->photoUrl,
                            'provider' => 'firebase'
                        ]
                    );
                    $synced++;
                } catch (\Exception $e) {
                    Log::error('UserManagementService: Failed to sync user', [
                        'uid' => $firebaseUser->uid,
                        'error' => $e->getMessage()
                    ]);
                    $errors++;
                }
            }
            
            Log::info('UserManagementService: Firebase sync completed', [
                'synced' => $synced,
                'errors' => $errors
            ]);
            
            return [
                'success' => true,
                'message' => "Synced {$synced} users successfully" . ($errors > 0 ? " ({$errors} errors)" : ''),
                'synced_count' => $synced,
                'error_count' => $errors
            ];
        } catch (\Exception $e) {
            Log::error('UserManagementService: Firebase sync failed', ['error' => $e->getMessage()]);
            
            return [
                'success' => false,
                'message' => 'Failed to sync users: ' . $e->getMessage()
            ];
        }
    }
}