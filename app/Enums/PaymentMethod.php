<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Sandbox = 'sandbox';
    case Cash = 'cash';
    case Transfer = 'transfer';

    public function label(): string
    {
        return match ($this) {
            self::Sandbox => 'Sandbox (Simulasi)',
            self::Cash => 'Tunai',
            self::Transfer => 'Transfer Bank',
        };
    }
}
