<?php

namespace App\Http\Requests;

use App\Enums\CashierSessionStatus;
use App\Enums\UserRole;
use App\Models\CashierSession;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CashierSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user?->role !== UserRole::KASIR) {
            return false;
        }

        if ($this->isMethod('POST')) {
            return true;
        }

        if ($this->isMethod('GET') || $this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $session = $this->route('cashier_session');
            $sessionId = $session instanceof CashierSession ? $session->id : $session;

            return $sessionId !== null && CashierSession::query()
                ->whereKey($sessionId)
                ->where('user_id', $user->id)
                ->where('status', CashierSessionStatus::OPEN)
                ->exists();
        }

        return false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isMethod('POST')) {
            return [
                'shift_id' => ['required', 'exists:shifts,id'],
                'starting_cash' => ['required', 'numeric', 'min:0'],
                'notes' => ['nullable', 'string'],
            ];
        }

        return [
            'ending_cash_actual' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
