<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\SanitationUnit;
use App\Models\User;

class SanitationUnitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::TEKNISI->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function updateCondition(User $user, SanitationUnit $unit): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function delete(User $user, SanitationUnit $unit): bool
    {
        return $this->create($user);
    }
}
