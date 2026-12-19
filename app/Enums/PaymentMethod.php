<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'CASH';
    case BANK_TRANSFER = 'BANK_TRANSFER';
    case CARD = 'CARD';
    case INSTALLMENT = 'INSTALLMENT';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::CASH => 'Cash',
            self::BANK_TRANSFER => 'Bank Transfer',
            self::CARD => 'Card',
            self::INSTALLMENT => 'Installment',
            self::OTHER => 'Other',
        };
    }
}
