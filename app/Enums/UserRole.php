<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'ADMIN';
    case MANAGER = 'MANAGER';
    case SALES_STAFF = 'SALES_STAFF';
    case CUSTOMER = 'CUSTOMER';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::SALES_STAFF => 'Sales Staff',
            self::CUSTOMER => 'Customer',
        };
    }
}
