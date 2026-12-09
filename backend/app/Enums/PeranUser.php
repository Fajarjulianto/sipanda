<?php

namespace App\Enums;

enum PeranUser: string
{
    case Admin = 'admin';
    case Developer = 'developer';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Developer => 'Developer',
            self::Operator => 'Operator',
        };
    }
}
