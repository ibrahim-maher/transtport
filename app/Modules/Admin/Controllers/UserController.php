<?php
// app/Modules/Admin/Controllers/UserController.php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\UserManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected $userManagementService;

    public function __construct(UserManagementService $userManagementService)
    {
        $this->userManagementService = $userManagementService;
        Log::debug('UserController initialized');
    }

    /**
     * Delete a user
     */
    public function destroy(Request $request, string $firebaseUid)
    {
        Log::debug('UserController: Delete user request', ['uid' => $firebaseUid]);
        
        $result = $this->userManagementService->deleteUser($firebaseUid);
        
        if ($result['success']) {
            Log::info('UserController: User deleted successfully', ['uid' => $firebaseUid]);
            return back()->with('success', $result['message']);
        }
        
        Log::error('UserController: Failed to delete user', [
            'uid' => $firebaseUid,
            'message' => $result['message']
        ]);
        
        return back()->with('error', $result['message']);
    }

    /**
     * Toggle user status (enable/disable)
     */
    public function toggleStatus(Request $request, string $firebaseUid)
    {
        Log::debug('UserController: Toggle user status request', [
            'uid' => $firebaseUid,
            'disable' => $request->boolean('disable')
        ]);
        
        $disable = $request->boolean('disable');
        $result = $this->userManagementService->toggleUserStatus($firebaseUid, $disable);
        
        if ($result['success']) {
            Log::info('UserController: User status toggled successfully', [
                'uid' => $firebaseUid,
                'disabled' => $disable
            ]);
            return back()->with('success', $result['message']);
        }
        
        Log::error('UserController: Failed to toggle user status', [
            'uid' => $firebaseUid,
            'message' => $result['message']
        ]);
        
        return back()->with('error', $result['message']);
    }

    /**
     * Sync Firebase users to database
     */
    public function syncFirebaseUsers()
    {
        Log::debug('UserController: Sync Firebase users request');
        
        $result = $this->userManagementService->syncFirebaseUsers();
        
        if ($result['success']) {
            Log::info('UserController: Firebase users synced successfully', [
                'synced' => $result['synced_count'] ?? 0,
                'errors' => $result['error_count'] ?? 0
            ]);
            return back()->with('success', $result['message']);
        }
        
        Log::error('UserController: Failed to sync Firebase users', [
            'message' => $result['message']
        ]);
        
        return back()->with('error', $result['message']);
    }

    /**
     * API endpoint to get user details
     */
    public function show(string $firebaseUid)
    {
        Log::debug('UserController: API get user details', ['uid' => $firebaseUid]);
        
        try {
            $auth = app('firebase.auth');
            $firebaseUser = $auth->getUser($firebaseUid);
            
            $userData = [
                'uid' => $firebaseUser->uid,
                'email' => $firebaseUser->email,
                'displayName' => $firebaseUser->displayName,
                'emailVerified' => $firebaseUser->emailVerified,
                'disabled' => $firebaseUser->disabled,
                'photoUrl' => $firebaseUser->photoUrl,
                'metadata' => [
                    'createdAt' => $firebaseUser->metadata->createdAt?->format('Y-m-d H:i:s'),
                    'lastLoginAt' => $firebaseUser->metadata->lastLoginAt?->format('Y-m-d H:i:s'),
                    'lastRefreshAt' => $firebaseUser->metadata->lastRefreshAt?->format('Y-m-d H:i:s')
                ],
                'providerData' => array_map(function($provider) {
                    return [
                        'providerId' => $provider->providerId,
                        'uid' => $provider->uid,
                        'displayName' => $provider->displayName,
                        'email' => $provider->email,
                        'photoUrl' => $provider->photoUrl
                    ];
                }, $firebaseUser->providerData),
                'customClaims' => $firebaseUser->customClaims ?? []
            ];
            
            Log::info('UserController: User details retrieved successfully', ['uid' => $firebaseUid]);
            
            return response()->json([
                'success' => true,
                'user' => $userData
            ]);
        } catch (\Exception $e) {
            Log::error('UserController: Failed to get user details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get user details: ' . $e->getMessage()
            ], 500);
        }
    }
}