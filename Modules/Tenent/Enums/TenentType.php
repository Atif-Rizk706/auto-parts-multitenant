<?php

namespace Modules\Tenent\Enums;

enum TenentType :string
{
    case Vendor  = 'vendor';
    case  ServiceCenter  = 'serviceCenter';



    // مساعد لإرجاع جميع القيم
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
