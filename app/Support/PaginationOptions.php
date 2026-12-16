<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PaginationOptions
{
    public const PER_PAGE = [10, 25, 50, 100];

    public static function perPage(Request $request): int
    {
        $perPage = filter_var($request->query('per_page'), FILTER_VALIDATE_INT);

        if ($request->query->has('per_page') && ! in_array($perPage, self::PER_PAGE, true)) {
            throw ValidationException::withMessages([
                'per_page' => 'Ukuran halaman yang dipilih tidak valid.',
            ]);
        }

        return $perPage ?: self::PER_PAGE[0];
    }
}
