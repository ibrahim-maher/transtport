<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class User extends Model
{
    protected $fillable = [
        'firebase_uid',
        'email',
        'name',
        'email_verified',
        'photo_url',
        'provider',
        'created_at',
        'updated_at',
         'role',        // Add this
        'status'       // Add this
    ];
    
     protected $casts = [
        'email_verified' => 'boolean',
        'birth_date' => 'date'
    ];

    protected $hidden = [
        'remember_token',
    ];

    public function activities()
    {
        return $this->hasMany(UserActivity::class);
    }

    public function settings()
    {
        return $this->hasOne(UserSettings::class);
    }

    public function getAvatarUrlAttribute()
    {
        return $this->photo_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
    /**
     * Create user from Firebase data
     */
    public static function createFromFirebase(array $firebaseUser): self
    {
        Log::debug('Creating user from Firebase data', $firebaseUser);
        
        return self::updateOrCreate(
            ['firebase_uid' => $firebaseUser['uid']],
            [
                'email' => $firebaseUser['email'] ?? null,
                'name' => $firebaseUser['displayName'] ?? null,
                'email_verified' => $firebaseUser['emailVerified'] ?? false,
                'photo_url' => $firebaseUser['photoURL'] ?? null,
                'provider' => $firebaseUser['providerData'][0]['providerId'] ?? 'password'
            ]
        );
    }
}