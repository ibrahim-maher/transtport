<?php
// ===========================================
// app/Models/Ride.php (Basic structure for reference)
// ===========================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'make',
        'model',
        'year',
        'color',
        'license_plate',
        'registration_number',
        'vin_number',
        'insurance_policy_number',
        'insurance_provider',
        'insurance_expiry_date',
        'registration_expiry_date',
        'vehicle_type',
        'seat_capacity',
        'fuel_type',
        'transmission',
        'features',
        'inspection_date',
        'inspection_expiry_date',
        'inspection_certificate',
        'photos',
        'status',
        'odometer_reading',
        'last_maintenance_date',
        'next_maintenance_due',
        'maintenance_history',
    ];

    protected $casts = [
        'insurance_expiry_date' => 'date',
        'registration_expiry_date' => 'date',
        'inspection_date' => 'date',
        'inspection_expiry_date' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_due' => 'date',
        'features' => 'array',
        'photos' => 'array',
        'maintenance_history' => 'array',
        'year' => 'integer',
        'seat_capacity' => 'integer',
        'odometer_reading' => 'integer',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->year} {$this->make} {$this->model}";
    }

    public function needsInspection(): bool
    {
        return $this->inspection_expiry_date && $this->inspection_expiry_date <= now()->addDays(30);
    }

    public function needsMaintenance(): bool
    {
        return $this->next_maintenance_due && $this->next_maintenance_due <= now();
    }
}

