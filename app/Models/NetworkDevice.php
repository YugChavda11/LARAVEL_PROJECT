<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class NetworkDevice extends Model
{
    use HasFactory;
    protected $fillable = [
        'device_name',
        'ip_address',
        'category_id',
        'location',
        'manufacturer',
        'model_number',
        'serial_number',
        'purchase_date',
        'warranty_expiry_date',
        'status',
        'image_path',
        'description',
    ];

    protected $casts = [
        'purchase_date'        => 'date',
        'warranty_expiry_date' => 'date',
    ];

    /**
     * This device belongs to a category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * This device has many maintenance records.
     */
    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    /**
     * Available status options.
     */
    public static function statuses(): array
    {
        return ['Active', 'Inactive', 'Maintenance'];
    }

    /**
     * Returns the public URL for the device image, or null if none.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            return Storage::disk('public')->url($this->image_path);
        }
        return null;
    }

    /**
     * Delete the stored image from disk.
     */
    public function deleteImage(): void
    {
        if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
            Storage::disk('public')->delete($this->image_path);
        }
    }

    /**
     * Total maintenance cost for this device.
     */
    public function getTotalMaintenanceCostAttribute(): float
    {
        return (float) $this->maintenanceRecords()->sum('repair_cost');
    }
}