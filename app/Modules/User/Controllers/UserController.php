<?php
// ===========================================
// app/Modules/User/Controllers/UserController.php
// ===========================================

namespace App\Modules\User\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\User\Services\UserManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected $userManagementService;

    public function __construct(UserManagementService $userManagementService)
    {
        $this->userManagementService = $userManagementService;
        Log::debug('UserController initialized for admin management');
    }

    /**
     * Display a listing of users (Admin only)
     */
    public function index(Request $request)
    {
        Log::debug('UserController: Loading users list for admin');
        
        $perPage = $request->get('per_page', 15);
        $search = $request->get('search');
        $status = $request->get('status');
        
        $result = $this->userManagementService->getUserList($perPage, $search, $status);
        
        if (!$result['success']) {
            Log::error('UserController: Failed to load users', ['message' => $result['message']]);
            return back()->with('error', $result['message']);
        }
        
        return view('user::index', [
            'users' => $result['users'],
            'search' => $search,
            'status' => $status
        ]);
    }

    /**
     * Show user details (Admin only)
     */
    public function show(string $firebaseUid)
    {
        Log::debug('UserController: Loading user details', ['uid' => $firebaseUid]);
        
        try {
            $result = $this->userManagementService->getUserDetails($firebaseUid);
            
            if (!$result['success']) {
                return back()->with('error', $result['message']);
            }
            
            return view('user::show', [
                'user' => $result['user'],
                'activities' => $result['activities'] ?? [],
                'stats' => $result['stats'] ?? []
            ]);
            
        } catch (\Exception $e) {
            Log::error('UserController: Failed to load user details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Failed to load user details');
        }
    }

    /**
     * Show the form for creating a new user (Admin only)
     */
    public function create()
    {
        Log::debug('UserController: Loading create user form');
        
        return view('user::create');
    }

    /**
     * Store a newly created user (Admin only)
     */
    public function store(Request $request)
    {
        Log::debug('UserController: Creating new user');
        
        try {
            $request->validate([
                'email' => 'required|email|unique:users,email',
                'name' => 'required|string|max:255',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
                'role' => 'required|in:user,admin,moderator'
            ]);

            $result = $this->userManagementService->createUser($request->all());
            
            if ($result['success']) {
                Log::info('UserController: User created successfully', [
                    'email' => $request->email
                ]);
                return redirect()->route('user.show', $result['user']['firebase_uid'])
                    ->with('success', $result['message']);
            }
            
            return back()->with('error', $result['message'])->withInput();
            
        } catch (\Exception $e) {
            Log::error('UserController: Failed to create user', [
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Failed to create user')->withInput();
        }
    }

    /**
     * Show the form for editing user (Admin only)
     */
    public function edit(string $firebaseUid)
    {
        Log::debug('UserController: Loading edit user form', ['uid' => $firebaseUid]);
        
        try {
            $result = $this->userManagementService->getUserDetails($firebaseUid);
            
            if (!$result['success']) {
                return back()->with('error', $result['message']);
            }
            
            return view('user::edit', [
                'user' => $result['user']
            ]);
            
        } catch (\Exception $e) {
            Log::error('UserController: Failed to load edit form', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Failed to load user');
        }
    }

    /**
     * Update user (Admin only)
     */
    public function update(Request $request, string $firebaseUid)
    {
        Log::debug('UserController: Updating user', ['uid' => $firebaseUid]);
        
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'nullable|string|max:20',
                'bio' => 'nullable|string|max:500',
                'location' => 'nullable|string|max:255',
                'website' => 'nullable|url|max:255',
                'birth_date' => 'nullable|date',
                'role' => 'required|in:user,admin,moderator',
                'status' => 'required|in:active,inactive,suspended'
            ]);

            $result = $this->userManagementService->updateUser($firebaseUid, $request->all());
            
            if ($result['success']) {
                Log::info('UserController: User updated successfully', [
                    'uid' => $firebaseUid
                ]);
                return back()->with('success', $result['message']);
            }
            
            return back()->with('error', $result['message'])->withInput();
            
        } catch (\Exception $e) {
            Log::error('UserController: Failed to update user', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Failed to update user')->withInput();
        }
    }

    /**
     * Delete user (Admin only)
     */
    public function destroy(string $firebaseUid)
    {
        Log::debug('UserController: Deleting user', ['uid' => $firebaseUid]);
        
        $result = $this->userManagementService->deleteUser($firebaseUid);
        
        if ($result['success']) {
            Log::info('UserController: User deleted successfully', ['uid' => $firebaseUid]);
            return redirect()->route('user.index')->with('success', $result['message']);
        }
        
        Log::error('UserController: Failed to delete user', [
            'uid' => $firebaseUid,
            'message' => $result['message']
        ]);
        
        return back()->with('error', $result['message']);
    }

    /**
     * Toggle user status (Admin only)
     */
    public function toggleStatus(Request $request, string $firebaseUid)
    {
        Log::debug('UserController: Toggle user status', [
            'uid' => $firebaseUid,
            'action' => $request->get('action')
        ]);
        
        $action = $request->get('action'); // 'disable', 'enable', 'suspend'
        $result = $this->userManagementService->toggleUserStatus($firebaseUid, $action);
        
        if ($result['success']) {
            Log::info('UserController: User status updated successfully', [
                'uid' => $firebaseUid,
                'action' => $action
            ]);
            return back()->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * Sync Firebase users to database (Admin only)
     */
    public function syncFirebaseUsers()
    {
        Log::debug('UserController: Syncing Firebase users');
        
        $result = $this->userManagementService->syncFirebaseUsers();
        
        if ($result['success']) {
            Log::info('UserController: Firebase users synced successfully', [
                'synced' => $result['synced_count'] ?? 0,
                'errors' => $result['error_count'] ?? 0
            ]);
            return back()->with('success', $result['message']);
        }
        
        return back()->with('error', $result['message']);
    }

    /**
     * Export users data (Admin only)
     */
    public function export(Request $request)
    {
        Log::debug('UserController: Exporting users data');
        
        try {
            $format = $request->get('format', 'csv'); // csv, excel, pdf
            $filters = $request->only(['status', 'role', 'created_from', 'created_to']);
            
            $result = $this->userManagementService->exportUsers($format, $filters);
            
            if ($result['success']) {
                return response()->download($result['file_path'])->deleteFileAfterSend(true);
            }
            
            return back()->with('error', $result['message']);
            
        } catch (\Exception $e) {
            Log::error('UserController: Failed to export users', [
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Failed to export users');
        }
    }

    /**
     * Bulk actions on users (Admin only)
     */
    public function bulkAction(Request $request)
    {
        Log::debug('UserController: Bulk action on users');
        
        try {
            $request->validate([
                'action' => 'required|in:delete,disable,enable,suspend',
                'user_ids' => 'required|array|min:1',
                'user_ids.*' => 'string'
            ]);

            $result = $this->userManagementService->bulkAction(
                $request->get('action'),
                $request->get('user_ids')
            );
            
            if ($result['success']) {
                Log::info('UserController: Bulk action completed', [
                    'action' => $request->get('action'),
                    'count' => count($request->get('user_ids'))
                ]);
                return back()->with('success', $result['message']);
            }
            
            return back()->with('error', $result['message']);
            
        } catch (\Exception $e) {
            Log::error('UserController: Bulk action failed', [
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Bulk action failed');
        }
    }

    /**
     * API endpoint to get user details
     */
    public function apiShow(string $firebaseUid)
    {
        Log::debug('UserController: API get user details', ['uid' => $firebaseUid]);
        
        try {
            $result = $this->userManagementService->getUserDetails($firebaseUid);
            
            return response()->json($result, $result['success'] ? 200 : 400);
            
        } catch (\Exception $e) {
            Log::error('UserController: API failed to get user details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get user details'
            ], 500);
        }
    }

    /**
     * API endpoint for user search
     */
    public function apiSearch(Request $request)
    {
        Log::debug('UserController: API user search');
        
        try {
            $query = $request->get('q', '');
            $limit = $request->get('limit', 10);
            
            $result = $this->userManagementService->searchUsers($query, $limit);
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            Log::error('UserController: API search failed', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Search failed'
            ], 500);
        }
    }
}
