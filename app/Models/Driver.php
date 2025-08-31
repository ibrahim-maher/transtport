<?php
// ===========================================
// app/Models/Driver.php
// ===========================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Driver extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firebase_uid',
        'name',
        'email',
        'phone',
        'bio',
        'location',
        'photo_url',
        'license_number',
        'license_expiry_date',
        'vehicle_type',
        'vehicle_make',
        'vehicle_model',
        'vehicle_year',
        'vehicle_color',
        'vehicle_plate_number',
        'vehicle_registration',
        'insurance_policy_number',
        'insurance_expiry_date',
        'background_check_status',
        'background_check_date',
        'verification_status',
        'verification_date',
        'rating',
        'total_rides',
        'total_earnings',
        'status', // active, inactive, suspended, offline, online
        'availability_status', // available, busy, offline
        'current_latitude',
        'current_longitude',
        'last_location_update',
        'join_date',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_by',
        'rejection_reason',
        'bank_account_number',
        'bank_routing_number',
        'bank_account_holder_name',
        'tax_id',
        'emergency_contact_name',
        'emergency_contact_phone',
        'preferred_areas',
        'working_hours',
        'documents_uploaded',
        'documents_verified',
        'last_active_at',
    ];

    protected $casts = [
        'license_expiry_date' => 'date',
        'insurance_expiry_date' => 'date',
        'background_check_date' => 'date',
        'verification_date' => 'date',
        'join_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'last_location_update' => 'datetime',
        'last_active_at' => 'datetime',
        'rating' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'preferred_areas' => 'array',
        'working_hours' => 'array',
        'documents_uploaded' => 'array',
        'documents_verified' => 'array',
    ];

    protected $dates = [
        'deleted_at',
        'license_expiry_date',
        'insurance_expiry_date',
        'background_check_date',
        'verification_date',
        'join_date',
        'approved_at',
        'rejected_at',
        'last_location_update',
        'last_active_at',
    ];

    /**
     * Get the driver's activities
     */
    public function activities(): HasMany
    {
        return $this->hasMany(DriverActivity::class);
    }

    /**
     * Get the driver's settings
     */
    public function settings(): HasOne
    {
        return $this->hasOne(DriverSettings::class);
    }

    /**
     * Get the driver's documents
     */
    public function documents(): HasMany
    {
        return $this->hasMany(DriverDocument::class);
    }

    /**
     * Get the driver's rides/trips
     */
    public function rides(): HasMany
    {
        return $this->hasMany(Ride::class);
    }

    /**
     * Get the driver's earnings
     */
    public function earnings(): HasMany
    {
        return $this->hasMany(DriverEarning::class);
    }

    /**
     * Get the driver's vehicle information
     */
    public function vehicle(): HasOne
    {
        return $this->hasOne(Vehicle::class);
    }

    /**
     * Scope for active drivers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for verified drivers
     */
    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'verified');
    }

    /**
     * Scope for online drivers
     */
    public function scopeOnline($query)
    {
        return $query->where('availability_status', 'available');
    }

    /**
     * Scope for drivers in specific area
     */
    public function scopeInArea($query, $latitude, $longitude, $radius = 10)
    {
        return $query->whereRaw(
            "ST_Distance_Sphere(point(current_longitude, current_latitude), point(?, ?)) <= ?",
            [$longitude, $latitude, $radius * 1000] // Convert km to meters
        );
    }

    /**
     * Check if driver is online and available
     */
    public function isAvailable(): bool
    {
        return $this->status === 'active' && 
               $this->availability_status === 'available' &&
               $this->verification_status === 'verified';
    }

    /**
     * Check if driver documents are expired or expiring soon
     */
    public function hasExpiringDocuments(int $daysThreshold = 30): bool
    {
        $threshold = now()->addDays($daysThreshold);
        
        return $this->license_expiry_date <= $threshold ||
               $this->insurance_expiry_date <= $threshold;
    }

    /**
     * Get driver's current rating
     */
    public function getCurrentRating(): float
    {
        return $this->rating ?? 0.0;
    }

    /**
     * Update driver's location
     */
    public function updateLocation(float $latitude, float $longitude): void
    {
        $this->update([
            'current_latitude' => $latitude,
            'current_longitude' => $longitude,
            'last_location_update' => now(),
        ]);
    }

    /**
     * Calculate distance to a point
     */
    public function distanceTo(float $latitude, float $longitude): float
    {
        if (!$this->current_latitude || !$this->current_longitude) {
            return 0;
        }

        // Haversine formula
        $earthRadius = 6371; // kilometers

        $latFrom = deg2rad($this->current_latitude);
        $lonFrom = deg2rad($this->current_longitude);
        $latTo = deg2rad($latitude);
        $lonTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Get formatted status
     */
    public function getFormattedStatusAttribute(): string
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }

    /**
     * Get formatted verification status
     */
    public function getFormattedVerificationStatusAttribute(): string
    {
        return ucfirst(str_replace('_', ' ', $this->verification_status));
    }

    /**
     * Check if driver needs document renewal
     */
    public function needsDocumentRenewal(): array
    {
        $expiring = [];
        $threshold = now()->addDays(30);

        if ($this->license_expiry_date && $this->license_expiry_date <= $threshold) {
            $expiring[] = 'license';
        }

        if ($this->insurance_expiry_date && $this->insurance_expiry_date <= $threshold) {
            $expiring[] = 'insurance';
        }

        return $expiring;
    }

    /**
     * Get driver's statistics
     */
    public function getStats(): array
    {
        return [
            'total_rides' => $this->total_rides ?? 0,
            'total_earnings' => $this->total_earnings ?? 0,
            'rating' => $this->rating ?? 0,
            'completion_rate' => $this->calculateCompletionRate(),
            'average_rating' => $this->calculateAverageRating(),
            'active_days' => $this->calculateActiveDays(),
        ];
    }

    /**
     * Calculate completion rate
     */
    private function calculateCompletionRate(): float
    {
        $totalRides = $this->rides()->count();
        if ($totalRides === 0) return 0;

        $completedRides = $this->rides()
            ->where('status', 'completed')
            ->count();

        return ($completedRides / $totalRides) * 100;
    }

    /**
     * Calculate average rating
     */
    private function calculateAverageRating(): float
    {
        return $this->rides()
            ->whereNotNull('rating')
            ->avg('rating') ?? 0;
    }

    /**
     * Calculate active days
     */
    private function calculateActiveDays(): int
    {
        return $this->activities()
            ->where('type', 'login')
            ->whereDate('created_at', '>=', now()->subDays(30))
            ->distinct('created_at')
            ->count();
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($driver) {
            if (!$driver->join_date) {
                $driver->join_date = now();
            }
        });
    }
}