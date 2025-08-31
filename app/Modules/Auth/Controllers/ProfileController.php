<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function index(Request $request)
    {
        Log::debug('ProfileController: Showing profile');
        $user = $request->session()->get('firebase_user');
        return view('auth::profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        Log::debug('ProfileController: Updating profile', $request->all());
        
        try {
            $auth = app('firebase.auth');
            $user = $request->session()->get('firebase_user');
            
            $properties = [];
            if ($request->filled('name')) {
                $properties['displayName'] = $request->input('name');
            }
            if ($request->filled('photo_url')) {
                $properties['photoUrl'] = $request->input('photo_url');
            }
            
            if (!empty($properties)) {
                $auth->updateUser($user['uid'], $properties);
                
                // Update session
                $updatedUser = $auth->getUser($user['uid']);
                $formattedUser = [
                    'uid' => $updatedUser->uid,
                    'email' => $updatedUser->email,
                    'displayName' => $updatedUser->displayName,
                    'photoUrl' => $updatedUser->photoUrl,
                ];
                $request->session()->put('firebase_user', $formattedUser);
                
                Log::info('ProfileController: Profile updated successfully', ['uid' => $user['uid']]);
                return back()->with('success', 'Profile updated successfully');
            }
            
            return back()->with('info', 'No changes to update');
        } catch (\Exception $e) {
            Log::error('ProfileController: Profile update failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }
}