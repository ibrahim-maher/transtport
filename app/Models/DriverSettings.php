<?php

// ===========================================
// app/Models/DriverSettings.php
// ===========================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'notifications_email',
        'notifications_push',
        'notifications_sms',
        'auto_accept_rides',
        'max_ride_distance',
        'preferred_ride_types',
        'working_hours_monday',
        'working_hours_tuesday',
        'working_hours_wednesday',
        'working_hours_thursday',
        'working_hours_friday',
        'working_hours_saturday',
        'working_hours_sunday',
        'break_time_enabled',
        'break_time_start',
        'break_time_end',
        'language',
        'currency',
        'distance_unit',
        'navigation_app',
        'music_preferences',
        'car_temperature',
        'privacy_share_location',
        'privacy_show_rating',
        'emergency_contacts',
    ];

    protected $casts = [
        'notifications_email' => 'boolean',
        'notifications_push' => 'boolean',
        'notifications_sms' => 'boolean',
        'auto_accept_rides' => 'boolean',
        'preferred_ride_types' => 'array',
        'working_hours_monday' => 'array',
        'working_hours_tuesday' => 'array',
        'working_hours_wednesday' => 'array',
        'working_hours_thursday' => 'array',
        'working_hours_friday' => 'array',
        'working_hours_saturday' => 'array',
        'working_hours_sunday' => 'array',
        'break_time_enabled' => 'boolean',
        'break_time_start' => 'time',
        'break_time_end' => 'time',
        'privacy_share_location' => 'boolean',
        'privacy_show_rating' => 'boolean',
        'emergency_contacts' => 'array',
        'music_preferences' => 'array',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}

