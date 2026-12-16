<?php

namespace App\Services;

use App\Enums\CashierSessionStatus;
use App\Models\CashierSession;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashierSessionService
{
    public function getFilteredSessions(array $filters = [], int $perPage = 10, ?int $userId = null): LengthAwarePaginator
    {
        return CashierSession::query()
            ->with(['user:id,name', 'shift:id,name,start_time,end_time'])
            ->filter($filters, $userId)
            ->latest('opened_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getSessionDetails(CashierSession $cashierSession, int $perPage = 10): array
    {
        $session = CashierSession::query()
            ->with([
                'user:id,name,email',
                'shift:id,name,start_time,end_time',
            ])
            ->findOrFail($cashierSession->id);
        $transactions = $session->transactions()
            ->with('items')
            ->latest('transaction_date')
            ->paginate($perPage)
            ->withQueryString();

        return compact('session', 'transactions');
    }

    public function getFormOptions(): array
    {
        return [
            'shifts' => Shift::query()->orderBy('start_time')->get(['id', 'name', 'start_time', 'end_time']),
        ];
    }

    public function hasOpenSession(int $userId): bool
    {
        return CashierSession::query()->where('user_id', $userId)->open()->exists();
    }

    public function openSession(array $data, User $cashier): CashierSession
    {
        return DB::transaction(function () use ($data, $cashier) {
            User::query()->lockForUpdate()->findOrFail($cashier->id);

            if ($this->hasOpenSession($cashier->id)) {
                throw ValidationException::withMessages([
                    'shift_id' => 'Tutup sesi aktif sebelum membuka sesi baru.',
                ]);
            }

            return CashierSession::create([
                ...$data,
                'user_id' => $cashier->id,
                'opened_at' => now(),
                'status' => CashierSessionStatus::OPEN,
                'ending_cash_system' => null,
                'ending_cash_actual' => null,
                'difference' => 0,
                'closed_at' => null,
            ]);
        });
    }

    public function getOpenSessionForClosing(CashierSession $cashierSession, int $userId): array
    {
        $session = CashierSession::query()
            ->open()
            ->where('user_id', $userId)
            ->with(['user:id,name', 'shift:id,name'])
            ->findOrFail($cashierSession->id);

        return [
            ...$session->toArray(),
            'ending_cash_system' => $this->expectedCash($session),
        ];
    }

    public function closeSession(CashierSession $cashierSession, array $data, int $userId): bool
    {
        return DB::transaction(function () use ($cashierSession, $data, $userId) {
            $session = CashierSession::query()
                ->open()
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->findOrFail($cashierSession->id);
            $closedAt = now();
            $systemCash = $this->expectedCash($session);
            $actualCash = (float) $data['ending_cash_actual'];

            return $session->update([
                'ending_cash_system' => $systemCash,
                'ending_cash_actual' => $actualCash,
                'difference' => $actualCash - $systemCash,
                'closed_at' => $closedAt,
                'notes' => $data['notes'] ?? $session->notes,
                'status' => CashierSessionStatus::CLOSED,
            ]);
        });
    }

    private function expectedCash(CashierSession $session): float
    {
        $cashSales = Transaction::query()
            ->cashSalesForSession($session->id)
            ->sum('grand_total');

        return (float) $session->starting_cash + (float) $cashSales;
    }
}
