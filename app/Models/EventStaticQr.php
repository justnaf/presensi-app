<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventStaticQr extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'label', 'code', 'expires_at'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    /**
     * Event that owns this static QR code.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
