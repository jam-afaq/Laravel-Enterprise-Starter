<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case USER = 'user';
    case MODERATOR = 'moderator';
    case GUEST = 'guest';

    /**
     * @return string
     */
    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::USER => 'User',
            self::MODERATOR => 'Moderator',
            self::GUEST => 'Guest',
        };
    }

    /**
     * @return string[]
     */
    public function permissions(): array
    {
        return match($this) {
            self::ADMIN => ['create', 'read', 'update', 'delete', 'manage'],
            self::MODERATOR => ['create', 'read', 'update', 'moderate'],
            self::USER => ['create', 'read', 'update'],
            self::GUEST => ['read'],
        };
    }

    /**
     * @param string $permission
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions());
    }

    /**
     * @return array
     */
    public static function options(): array
    {
        return array_map(
            fn(self $role) => [
                'value' => $role->value,
                'label' => $role->label(),
            ],
            self::cases()
        );
    }
}
