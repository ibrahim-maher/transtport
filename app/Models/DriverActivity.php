<?php
// ===========================================
// app/Models/DriverActivity.php
// ===========================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'type',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
        'location_latitude',
        'location_longitude',
    ];

    protected $casts = [
        'metadata' => 'array',
        'location_latitude' => 'decimal:8',
        'location_longitude' => 'decimal:8',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
