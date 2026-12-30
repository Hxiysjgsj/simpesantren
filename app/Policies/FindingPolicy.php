<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Finding;
use App\Models\User;

class FindingPolicy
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

    public function view(User $user, Finding $finding): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function update(User $user, Finding $finding): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function delete(User $user, Finding $finding): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }
}
