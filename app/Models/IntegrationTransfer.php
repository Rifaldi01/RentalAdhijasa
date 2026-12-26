<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntegrationTransfer extends Model
{
    protected static function booted(): void
    {
        static::created(function (self $transfer) {
            if ($transfer->direction !== 'incoming') {
                return;
            }

            \Illuminate\Support\Facades\DB::afterCommit(function () use ($transfer) {
                event(new \App\Events\IntegrationTransferUpdated($transfer));
            });
        });

        static::updated(function (self $transfer) {
            if (!$transfer->wasChanged('status') || $transfer->status !== 'return_requested' || $transfer->direction !== 'incoming') {
                return;
            }

            \Illuminate\Support\Facades\DB::afterCommit(function () use ($transfer) {
                event(new \App\Events\IntegrationTransferUpdated($transfer));
            });
        });
    }

    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
        'approved_at' => 'datetime',
        'shipped_at' => 'datetime',
        'received_at' => 'datetime',
        'returned_at' => 'datetime',
        'stock_moved_at' => 'datetime',
        'stock_returned_at' => 'datetime',
    ];

    public function lines(): HasMany
    {
        return $this->hasMany(IntegrationTransferLine::class);
    }

    public function scopeIncoming($query)
    {
        return $query->where('direction', 'incoming');
    }

    public function scopeOutgoing($query)
    {
        return $query->where('direction', 'outgoing');
    }
}
