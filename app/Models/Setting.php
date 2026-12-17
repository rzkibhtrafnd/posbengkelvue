<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'logo_path',
        'banks',
    ];

    protected function casts(): array
    {
        return [
            'banks' => 'array',
        ];
    }
}
