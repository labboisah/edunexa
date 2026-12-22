<?php

namespace App\Support;

use App\Models\User;

class SanitaryAccess
{
    public static function canManage(?User $user): bool
    {
        return self::eligible($user) && $user->hasPermission('manage-sanitary-material');
    }

    public static function canView(?User $user): bool
    {
        return self::eligible($user)
            && ($user->hasPermission('manage-sanitary-material') || $user->hasPermission('view-sanitary-material'));
    }

    private static function eligible(?User $user): bool
    {
        // Sanitary material access explicitly excludes super administrators,
        // including users who also hold an administrator or monitoring role.
        return $user && $user->status === 'Active' && !$user->isSuperAdmin();
    }
}
