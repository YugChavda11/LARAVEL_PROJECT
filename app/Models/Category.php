<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'icon',
    ];

    /**
     * A category has many network devices.
     */
    public function networkDevices(): HasMany
    {
        return $this->hasMany(NetworkDevice::class);
    }

    /**
     * Convenience: count of devices assigned to this category.
     */
    public function getDeviceCountAttribute(): int
    {
        return $this->networkDevices()->count();
    }
}
