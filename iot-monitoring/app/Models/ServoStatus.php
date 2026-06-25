<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServoStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'angle',
        'topic',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
