<?php

namespace App\Support;

use App\Enums\Role;

/**
 * Token aksen per role — dipakai layout panel, sidebar, dan dashboard.
 */
class Theme
{
    public static function accent(?Role $role = null): array
    {
        $role ??= auth()->user()?->role;

        return match ($role) {
            Role::Admin => [
                'key' => 'dusk',
                'wash' => 'wash-dusk',
                'chip' => 'from-dusk-500 to-dusk-400',
                'text' => 'text-dusk-700 dark:text-dusk-300',
                'active' => 'bg-gradient-to-r from-dusk-500 to-dusk-400 text-mountain-900 shadow-lg shadow-dusk-700/30',
                'icon' => 'perisai',
                'label' => 'Admin',
            ],
            Role::Staff => [
                'key' => 'pine',
                'wash' => 'wash-pine',
                'chip' => 'from-pine-600 to-pine-400',
                'text' => 'text-pine-700 dark:text-pine-300',
                'active' => 'bg-gradient-to-r from-pine-600 to-pine-500 text-white shadow-lg shadow-pine-900/40',
                'icon' => 'carrier',
                'label' => 'Staff',
            ],
            default => [
                'key' => 'glacier',
                'wash' => 'wash-glacier',
                'chip' => 'from-glacier-500 to-glacier-400',
                'text' => 'text-glacier-700 dark:text-glacier-300',
                'active' => 'bg-gradient-to-r from-glacier-500 to-glacier-400 text-mountain-900 shadow-lg shadow-glacier-700/30',
                'icon' => 'pengguna',
                'label' => 'Pengguna',
            ],
        };
    }
}
