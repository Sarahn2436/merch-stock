<?php

namespace App\Enums;

enum MovementType: string
{
    case Received = 'Received';
    case Sold = 'Sold';
    case Damaged = 'Damaged';
    case Adjustment = 'Adjustment';
    case TransferOut = 'TransferOut';
    case TransferIn = 'TransferIn';

    public static function standardCases(): array
    {
        return [
            self::Received,
            self::Sold,
            self::Damaged,
            self::Adjustment,
        ];
    }
}
