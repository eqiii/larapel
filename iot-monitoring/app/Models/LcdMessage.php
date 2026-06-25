<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LcdMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'line1',
        'line2',
        'topic',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
