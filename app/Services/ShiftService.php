<?php

namespace App\Services;

use App\Models\Shift;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class ShiftService
{
    public function getFilteredShifts(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Shift::query()
            ->withCount('cashierSessions')
            ->filter($filters)
            ->orderBy('start_time')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createShift(array $data): Shift
    {
        return Shift::create($data);
    }

    public function updateShift(Shift $shift, array $data): bool
    {
        return $shift->update($data);
    }

    public function deleteShift(Shift $shift): bool
    {
        if ($shift->cashierSessions()->exists()) {
            throw ValidationException::withMessages([
                'shift' => 'Shift yang sudah digunakan pada sesi kasir tidak dapat dihapus.',
            ]);
        }

        return $shift->delete();
    }
}
