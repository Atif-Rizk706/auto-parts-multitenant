<?php

namespace Modules\User\Enums;

enum UserType :string
{
    case Admin  = 'admin';
    case Employee   = 'employee';
    case Owner = 'owner';
    case Customer='customer';


    // مساعد لإرجاع جميع القيم
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
