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


class DriverDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'type',
        'file_path',
        'file_url',
        'original_filename',
        'file_size',
        'mime_type',
        'verification_status',
        'verified_at',
        'verified_by',
        'rejection_reason',
        'expiry_date',
        'document_number',
        'issuing_authority',
        'metadata',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'expiry_date' => 'date',
        'metadata' => 'array',
        'file_size' => 'integer',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date < now();
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        return $this->expiry_date && $this->expiry_date <= now()->addDays($days);
    }
}