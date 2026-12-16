<?php

namespace App\Models;

use App\Enums\CashierSessionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashierSession extends Model
{
    protected $fillable = [
        'user_id',
        'shift_id',
        'starting_cash',
        'ending_cash_system',
        'ending_cash_actual',
        'difference',
        'opened_at',
        'closed_at',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'status' => CashierSessionStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeFilter(Builder $query, array $filters, ?int $userId = null): Builder
    {
        return $query
            ->when($userId !== null, fn (Builder $query) => $query->where('user_id', $userId))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->whereHas('user', fn (Builder $query) => $query->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('shift', fn (Builder $query) => $query->where('name', 'like', '%'.$search.'%'));
                });
            });
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', CashierSessionStatus::OPEN);
    }
}
