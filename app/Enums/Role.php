<?php

namespace App\Enums;

enum Role: string
{
    case User = 'user';
    case Staff = 'staff';
    case Admin = 'admin';

    public function level(): int
    {
        return match ($this) {
            self::User => 1,
            self::Staff => 2,
            self::Admin => 3,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::User => 'Pengguna',
            self::Staff => 'Staff',
            self::Admin => 'Admin',
        };
    }

    public function hasAtLeast(Role $minimum): bool
    {
        return $this->level() >= $minimum->level();
    }
}
