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

// ===========================================
// app/Models/DriverEarning.php
// ===========================================

class DriverEarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'ride_id',
        'earning_type',
        'amount',
        'currency',
        'commission_rate',
        'commission_amount',
        'net_amount',
        'bonus_amount',
        'tip_amount',
        'tax_amount',
        'description',
        'payment_status',
        'payment_date',
        'payment_method',
        'transaction_id',
        'earning_date',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'tip_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'payment_date' => 'datetime',
        'earning_date' => 'datetime',
        'metadata' => 'array',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function ride(): BelongsTo
    {
        return $this->belongsTo(Ride::class);
    }

    public function getTotalEarningAttribute(): float
    {
        return $this->net_amount + $this->bonus_amount + $this->tip_amount;
    }
}

