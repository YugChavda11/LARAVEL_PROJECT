<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    use HasFactory;
    protected $fillable = [
        'network_device_id',
        'maintenance_date',
        'issue_description',
        'action_taken',
        'technician_name',
        'repair_cost',
        'status',
        'notes',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'repair_cost'      => 'decimal:2',
    ];

    /**
     * A maintenance record belongs to one network device.
     */
    public function networkDevice(): BelongsTo
    {
        return $this->belongsTo(NetworkDevice::class);
    }

    /**
     * Available statuses.
     */
    public static function statuses(): array
    {
        return ['Pending', 'In Progress', 'Completed'];
    }
}
