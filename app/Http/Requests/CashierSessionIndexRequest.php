<?php

namespace App\Http\Requests;

use App\Enums\CashierSessionStatus;
use App\Enums\UserRole;
use App\Support\PaginationOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CashierSessionIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, [UserRole::ADMIN, UserRole::KASIR], true);
    }

    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', Rule::enum(CashierSessionStatus::class)],
            'per_page' => ['sometimes', 'integer', Rule::in(PaginationOptions::PER_PAGE)],
        ];
    }
}
