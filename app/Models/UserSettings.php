<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'notifications_email',
        'notifications_push',
        'privacy_profile_public',
        'privacy_show_email',
        'theme',
        'language',
        'timezone'
    ];

    protected $casts = [
        'notifications_email' => 'boolean',
        'notifications_push' => 'boolean',
        'privacy_profile_public' => 'boolean',
        'privacy_show_email' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}