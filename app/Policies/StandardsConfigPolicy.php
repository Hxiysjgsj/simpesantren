<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\StandardsConfig;
use App\Models\User;

class StandardsConfigPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function switchProfile(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function update(User $user, StandardsConfig $config): bool
    {
        return $user->hasRole(RoleName::SUPER_ADMIN->value);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::SUPER_ADMIN->value);
    }
}
