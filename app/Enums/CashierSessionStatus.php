<?php

namespace App\Enums;

enum CashierSessionStatus: string
{
    case OPEN = 'open';
    case CLOSED = 'closed';
}
